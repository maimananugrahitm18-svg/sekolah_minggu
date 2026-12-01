<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Game;
use App\Models\GameAnswer;
use App\Models\GameSession;
use App\Models\PointTransaction;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class GameScoringService
{
    /**
     * Memulai sesi permainan baru untuk anak.
     */
    public function startSession(Child $child, Game $game): GameSession
    {
        return GameSession::create([
            'child_id' => $child->id,
            'game_id' => $game->id,
            'started_at' => now(),
            'score' => 0,
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'status' => 'in_progress',
        ]);
    }

    /**
     * Memvalidasi dan menyimpan satu jawaban anak di server.
     */
    public function submitAnswer(
        GameSession $session,
        Question $question,
        ?int $selectedOptionId = null,
        ?string $answerText = null
    ): GameAnswer {
        if ($session->isCompleted()) {
            throw new InvalidArgumentException('Sesi permainan sudah selesai.');
        }

        if ($question->game_id !== $session->game_id) {
            throw new InvalidArgumentException('Pertanyaan tidak sesuai dengan permainan.');
        }

        $existing = GameAnswer::where('session_id', $session->id)
            ->where('question_id', $question->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $isCorrect = false;
        $validOptionId = null;

        if ($question->question_type === 'verse_arrange') {
            $correctOption = $question->options()->where('is_correct', true)->first();
            if ($correctOption && $answerText !== null) {
                $normalizedInput = $this->normalizeVerseText($answerText);
                $normalizedTarget = $this->normalizeVerseText($correctOption->option_text);
                $isCorrect = ($normalizedInput === $normalizedTarget);
            }
        } else {
            if ($selectedOptionId !== null) {
                $option = QuestionOption::where('id', $selectedOptionId)
                    ->where('question_id', $question->id)
                    ->first();

                if ($option) {
                    $validOptionId = $option->id;
                    $isCorrect = (bool) $option->is_correct;
                }
            }
        }

        $earnedPoints = $isCorrect ? ($question->points > 0 ? $question->points : 10) : 0;

        return GameAnswer::create([
            'session_id' => $session->id,
            'question_id' => $question->id,
            'selected_option_id' => $validOptionId,
            'answer_text' => $answerText,
            'is_correct' => $isCorrect,
            'earned_points' => $earnedPoints,
            'answered_at' => now(),
        ]);
    }

    /**
     * Menyelesaikan sesi permainan dalam transaksi database dan mencegah poin ganda.
     *
     * @return array{session: GameSession, stars_earned: int, bonus_points: int, total_earned: int}
     */
    public function completeSession(GameSession $session): array
    {
        return DB::transaction(function () use ($session) {
            $lockedSession = GameSession::where('id', $session->id)->lockForUpdate()->firstOrFail();

            if ($lockedSession->isCompleted()) {
                $totalQuestions = max(1, $lockedSession->correct_answers + $lockedSession->wrong_answers);

                return [
                    'session' => $lockedSession,
                    'stars_earned' => $this->calculateStars($lockedSession->correct_answers, $totalQuestions),
                    'bonus_points' => 0,
                    'total_earned' => $lockedSession->score,
                ];
            }

            $answers = GameAnswer::where('session_id', $lockedSession->id)->get();
            $correctCount = $answers->where('is_correct', true)->count();
            $totalQuestions = max(1, $lockedSession->game->activeQuestions()->count());
            $wrongCount = max(0, $totalQuestions - $correctCount);
            $baseScore = (int) $answers->sum('earned_points');

            // Bonus penyelesaian permainan jika anak menjawab semua soal dan minimal 50% benar
            $bonusPoints = 0;
            if ($answers->count() >= $totalQuestions && ($correctCount / $totalQuestions) >= 0.5) {
                $bonusPoints = 10;
            } elseif ($answers->count() >= $totalQuestions && $correctCount > 0) {
                $bonusPoints = 5;
            }

            $totalEarned = $baseScore + $bonusPoints;
            $starsEarned = $this->calculateStars($correctCount, $totalQuestions);

            $lockedSession->update([
                'completed_at' => now(),
                'score' => $totalEarned,
                'correct_answers' => $correctCount,
                'wrong_answers' => $wrongCount,
                'status' => 'completed',
            ]);

            if ($totalEarned > 0) {
                $child = Child::where('id', $lockedSession->child_id)->lockForUpdate()->firstOrFail();
                $newTotalPoints = $child->total_points + $totalEarned;
                $newTotalStars = $child->total_stars + $starsEarned;
                $newLevel = $this->calculateLevel($newTotalPoints);

                $child->update([
                    'total_points' => $newTotalPoints,
                    'total_stars' => $newTotalStars,
                    'level' => $newLevel,
                ]);

                PointTransaction::firstOrCreate(
                    [
                        'session_id' => $lockedSession->id,
                        'description' => 'Menyelesaikan permainan: ' . $lockedSession->game->title,
                    ],
                    [
                        'child_id' => $child->id,
                        'points' => $totalEarned,
                    ]
                );
            }

            return [
                'session' => $lockedSession->fresh(),
                'stars_earned' => $starsEarned,
                'bonus_points' => $bonusPoints,
                'total_earned' => $totalEarned,
            ];
        });
    }

    public function calculateStars(int $correct, int $total): int
    {
        if ($total <= 0 || $correct <= 0) {
            return 0;
        }

        $ratio = $correct / $total;
        if ($ratio >= 0.85) {
            return 3;
        }
        if ($ratio >= 0.60) {
            return 2;
        }

        return 1;
    }

    public function calculateLevel(int $totalPoints): int
    {
        if ($totalPoints < 100) {
            return 1;
        }

        return (int) floor($totalPoints / 100) + 1;
    }

    private function normalizeVerseText(string $text): string
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', '', mb_strtoupper(trim($text)));

        return preg_replace('/\s+/', ' ', $clean ?? '');
    }
}
