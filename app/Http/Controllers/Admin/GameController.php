<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameCategory;
use App\Models\MediaAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::with('category')->withCount('questions')->latest()->paginate(15);
        $categories = GameCategory::where('status', 'active')->get();
        $mediaAssets = MediaAsset::latest()->limit(50)->get();

        return view('admin.games.index', compact('games', 'categories', 'mediaAssets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:game_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail' => ['nullable', 'string', 'max:500'],
            'game_type' => ['required', Rule::in(['tebak_gambar', 'tebak_tokoh', 'kuis', 'susun_ayat', 'tebak_cerita', 'mewarnai'])],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'duration' => ['required', 'integer', 'min:0', 'max:3600'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));

        Game::create(array_merge($validated, ['slug' => $slug]));

        return back()->with('success', 'Permainan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:game_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail' => ['nullable', 'string', 'max:500'],
            'game_type' => ['required', Rule::in(['tebak_gambar', 'tebak_tokoh', 'kuis', 'susun_ayat', 'tebak_cerita', 'mewarnai'])],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'duration' => ['required', 'integer', 'min:0', 'max:3600'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $game->update($validated);

        return back()->with('success', 'Data permainan berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $game->delete();

        return back()->with('success', 'Permainan berhasil dihapus.');
    }
}
