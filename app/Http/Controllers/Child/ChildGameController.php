<?php

namespace App\Http\Controllers\Child;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\Question;
use App\Services\GameScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChildGameController extends Controller
{
    public function __construct(private GameScoringService $scoringService)
    {
    }

    public function play(Game $game): View|RedirectResponse
    {
        if ($game->status !== 'active') {
            return redirect()->route('child.games')->with('error', 'Permainan ini sedang tidak aktif.');
        }

        $child = Auth::user()->child;

        $questionsQuery = $game->activeQuestions()->with(['image', 'options']);
        $questions = $game->game_type === 'kuis'
            ? $questionsQuery->inRandomOrder()->get()
            : $questionsQuery->get();

        if ($questions->isEmpty()) {
            return redirect()->route('child.games')->with('error', 'Belum ada soal untuk permainan ini.');
        }

        $session = $this->scoringService->startSession($child, $game);

        // Siapkan payload soal yang aman tanpa membocorkan is_correct ke browser
        $preparedQuestions = $questions->map(function (Question $q) {
            $data = [
                'id' => $q->id,
                'question' => $q->question,
                'question_type' => $q->question_type,
                'image_url' => $q->image?->public_url,
                'points' => $q->points,
            ];

            if ($q->question_type === 'verse_arrange') {
                $targetVerse = $q->options->firstWhere('is_correct', true)?->option_text ?? '';
                $words = preg_split('/\s+/', trim($targetVerse)) ?: [];
                shuffle($words);
                $data['shuffled_words'] = $words;
                $data['options'] = [];
            } else {
                $data['options'] = $q->options->map(fn ($opt) => [
                    'id' => $opt->id,
                    'text' => $opt->option_text,
                ])->values()->all();
            }

            return $data;
        })->values();

        return view('games.play', compact('child', 'game', 'session', 'preparedQuestions'));
    }

    public function submitAnswer(Request $request, GameSession $session): JsonResponse
    {
        $child = Auth::user()->child;
        if ($session->child_id !== $child->id) {
            abort(403);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'selected_option_id' => ['nullable', 'integer'],
            'answer_text' => ['nullable', 'string', 'max:500'],
        ]);

        $question = Question::with('options')->findOrFail($validated['question_id']);

        $answer = $this->scoringService->submitAnswer(
            $session,
            $question,
            $validated['selected_option_id'] ?? null,
            $validated['answer_text'] ?? null
        );

        $correctOption = $question->options->firstWhere('is_correct', true);

        return response()->json([
            'is_correct' => (bool) $answer->is_correct,
            'earned_points' => $answer->earned_points,
            'explanation' => $question->explanation,
            'correct_option_id' => $correctOption?->id,
            'correct_text' => $question->question_type === 'verse_arrange' ? $correctOption?->option_text : null,
        ]);
    }

    public function complete(GameSession $session): JsonResponse|RedirectResponse
    {
        $child = Auth::user()->child;
        if ($session->child_id !== $child->id) {
            abort(403);
        }

        $this->scoringService->completeSession($session);

        if (request()->expectsJson()) {
            return response()->json([
                'redirect_url' => route('child.games.result', $session),
            ]);
        }

        return redirect()->route('child.games.result', $session);
    }

    public function result(GameSession $session): View
    {
        $child = Auth::user()->child;
        if ($session->child_id !== $child->id) {
            abort(403);
        }

        $session->load('game');
        $totalQuestions = max(1, $session->correct_answers + $session->wrong_answers);
        $starsEarned = $this->scoringService->calculateStars($session->correct_answers, $totalQuestions);

        return view('child.result', compact('child', 'session', 'starsEarned', 'totalQuestions'));
    }
}
