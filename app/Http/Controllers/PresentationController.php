<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Question;
use Illuminate\View\View;

class PresentationController extends Controller
{
    public function index(): View
    {
        $games = Game::with('category')
            ->withCount('activeQuestions')
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        return view('presentation.index', compact('games'));
    }

    public function show(Game $game): View
    {
        $questions = $game->activeQuestions()
            ->with(['image', 'options'])
            ->get();

        $slides = $questions->map(function (Question $q, int $index) {
            $correctOption = $q->options->firstWhere('is_correct', true);
            $data = [
                'number' => $index + 1,
                'question' => $q->question,
                'question_type' => $q->question_type,
                'image_url' => $q->image?->public_url,
                'explanation' => $q->explanation,
                'points' => $q->points,
                'correct_text' => $correctOption?->option_text ?? '',
                'correct_option_id' => $correctOption?->id,
                'options' => [],
                'shuffled_words' => [],
            ];

            if ($q->question_type === 'verse_arrange') {
                $words = preg_split('/\s+/', trim($data['correct_text'])) ?: [];
                shuffle($words);
                $data['shuffled_words'] = $words;
            } else {
                $data['options'] = $q->options->values()->map(fn ($opt, $i) => [
                    'id' => $opt->id,
                    'label' => chr(65 + $i),
                    'text' => $opt->option_text,
                    'is_correct' => (bool) $opt->is_correct,
                ])->all();
            }

            return $data;
        })->values();

        return view('presentation.show', compact('game', 'slides'));
    }
}
