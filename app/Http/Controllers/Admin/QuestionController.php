<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\MediaAsset;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function __construct(private MediaStorageService $mediaService)
    {
    }
    public function index(Request $request): View
    {
        $games = Game::orderBy('title')->get();
        $mediaAssets = MediaAsset::latest()->get();

        $questions = Question::with(['game', 'image', 'options'])
            ->when($request->game_id, fn ($q, $id) => $q->where('game_id', $id))
            ->orderBy('game_id')
            ->orderBy('order_number')
            ->paginate(20);

        return view('admin.questions.index', compact('questions', 'games', 'mediaAssets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'game_id' => ['required', 'exists:games,id'],
            'question' => ['required', 'string', 'max:2000'],
            'question_type' => ['required', Rule::in(['multiple_choice', 'verse_arrange'])],
            'image_id' => ['nullable', 'required_without:upload_image', 'exists:media_assets,id'],
            'upload_image' => ['nullable', 'required_without:image_id', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
            'order_number' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:500'],
            'correct_option' => ['nullable', 'integer', 'min:0', 'max:3'],
            'verse_text' => ['nullable', 'string', 'max:500'],
        ], [
            'image_id.required_without' => 'Gambar pertanyaan wajib diisi (pilih gambar tersimpan atau upload gambar baru).',
            'upload_image.required_without' => 'Gambar pertanyaan wajib diisi (pilih gambar tersimpan atau upload gambar baru).',
            'upload_image.mimes' => 'Format gambar harus JPG, PNG, WebP, GIF, atau BMP.',
        ]);

        $imageId = $validated['image_id'] ?? null;
        if ($request->hasFile('upload_image')) {
            $asset = $this->mediaService->uploadImage($request->file('upload_image'), 'soal', Auth::user());
            $imageId = $asset->id;
        }

        DB::transaction(function () use ($validated, $imageId) {
            $question = Question::create([
                'game_id' => $validated['game_id'],
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'image_id' => $imageId,
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
                'order_number' => $validated['order_number'],
                'status' => $validated['status'],
            ]);

            if ($validated['question_type'] === 'verse_arrange') {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => trim((string) ($validated['verse_text'] ?? '')),
                    'is_correct' => true,
                    'order_number' => 1,
                ]);
            } else {
                $options = $validated['options'] ?? [];
                $correctIndex = (int) ($validated['correct_option'] ?? 0);
                foreach ($options as $idx => $text) {
                    if (trim((string) $text) === '') {
                        continue;
                    }
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => trim($text),
                        'is_correct' => $idx === $correctIndex,
                        'order_number' => $idx + 1,
                    ]);
                }
            }
        });

        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $validated = $request->validate([
            'game_id' => ['required', 'exists:games,id'],
            'question' => ['required', 'string', 'max:2000'],
            'question_type' => ['required', Rule::in(['multiple_choice', 'verse_arrange'])],
            'image_id' => ['nullable', 'required_without:upload_image', 'exists:media_assets,id'],
            'upload_image' => ['nullable', 'required_without:image_id', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
            'order_number' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:500'],
            'correct_option' => ['nullable', 'integer', 'min:0', 'max:3'],
            'verse_text' => ['nullable', 'string', 'max:500'],
        ], [
            'image_id.required_without' => 'Gambar pertanyaan wajib diisi (pilih gambar tersimpan atau upload gambar baru).',
            'upload_image.required_without' => 'Gambar pertanyaan wajib diisi (pilih gambar tersimpan atau upload gambar baru).',
            'upload_image.mimes' => 'Format gambar harus JPG, PNG, WebP, GIF, atau BMP.',
        ]);

        $imageId = $validated['image_id'] ?? null;
        if ($request->hasFile('upload_image')) {
            $asset = $this->mediaService->uploadImage($request->file('upload_image'), 'soal', Auth::user());
            $imageId = $asset->id;
        }

        DB::transaction(function () use ($validated, $question, $imageId) {
            $question->update([
                'game_id' => $validated['game_id'],
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'image_id' => $imageId,
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
                'order_number' => $validated['order_number'],
                'status' => $validated['status'],
            ]);

            $question->options()->delete();

            if ($validated['question_type'] === 'verse_arrange') {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => trim((string) ($validated['verse_text'] ?? '')),
                    'is_correct' => true,
                    'order_number' => 1,
                ]);
            } else {
                $options = $validated['options'] ?? [];
                $correctIndex = (int) ($validated['correct_option'] ?? 0);
                foreach ($options as $idx => $text) {
                    if (trim((string) $text) === '') {
                        continue;
                    }
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => trim($text),
                        'is_correct' => $idx === $correctIndex,
                        'order_number' => $idx + 1,
                    ]);
                }
            }
        });

        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
