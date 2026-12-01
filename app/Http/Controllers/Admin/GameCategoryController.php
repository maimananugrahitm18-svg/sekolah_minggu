<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameCategoryController extends Controller
{
    public function index(): View
    {
        $categories = GameCategory::withCount('games')->latest()->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:64'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        GameCategory::create($validated);

        return back()->with('success', 'Kategori permainan berhasil ditambahkan.');
    }

    public function update(Request $request, GameCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:64'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $category->update($validated);

        return back()->with('success', 'Kategori permainan berhasil diperbarui.');
    }

    public function destroy(GameCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Kategori permainan berhasil dihapus.');
    }
}
