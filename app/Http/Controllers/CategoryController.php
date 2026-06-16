<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:categories,nama',
            'deskripsi' => 'nullable|string',
        ], [
            'nama.unique' => 'Kategori sudah ada'
        ]);

        Category::create($request->only(['nama','deskripsi']));

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'nama')->ignore($category->id),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama.unique' => 'Kategori sudah ada'
        ]);

        $category->update($request->only(['nama', 'deskripsi']));

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
