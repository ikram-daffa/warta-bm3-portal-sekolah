<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EditorialCategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('categories', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
            'accent_tone' => ['required', Rule::in(['vermilion', 'forest', 'amber', 'ink'])],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'rubrik';
        $slug = $baseSlug;
        $counter = 2;
        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Category::query()->create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'accent_tone' => $validated['accent_tone'],
            'sort_order' => ((int) Category::query()->max('sort_order')) + 1,
        ]);

        return redirect()->route('dashboard.index')
            ->with('status', 'Rubrik berita baru berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);

        $category->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('dashboard.index')
            ->with('status', 'Nama rubrik berita berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        if ($category->posts()->exists()) {
            return redirect()->route('dashboard.index')
                ->withErrors(['category' => 'Rubrik yang masih memiliki artikel berita tidak dapat dihapus.']);
        }

        $category->delete();

        return redirect()->route('dashboard.index')
            ->with('status', 'Rubrik kosong berhasil dihapus.');
    }
}
