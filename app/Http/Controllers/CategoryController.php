<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'kategori' => $kategori,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pages.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        CategoryProduct::create($validated);

        return redirect()->route('category.index')->with('message', 'Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoryProduct $category): View
    {
        return view('pages.category.detail', ['category' => $category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CategoryProduct $category): View
    {
        return view('pages.category.edit', ['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoryProduct $category): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $category->update($validated);

        return redirect()->route('category.index')->with('message', 'Data Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryProduct $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('category.index')->with('message', 'Data Berhasil Dihapus');
    }
}
