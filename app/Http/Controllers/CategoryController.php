<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', ['categories' => auth()->user()->categories()->withCount('transactions')->orderBy('type')->orderBy('position')->get()]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $request->user()->categories()->create($request->validated());

        return to_route('categories.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);
        if ($category->transactions()->exists() && ($request->input('name') !== $category->name || $request->input('type') !== $category->type->value)) {
            return back()->withErrors(['category' => 'Kategori yang sudah dipakai tidak bisa diubah namanya.']);
        }
        $category->update($request->validated());

        return to_route('categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);
        if ($category->transactions()->exists()) {
            return back()->withErrors(['category' => 'Kategori ini sudah dipakai. Nonaktifkan saja.']);
        }
        $category->delete();

        return to_route('categories.index')->with('status', 'Kategori berhasil dihapus.');
    }
}
