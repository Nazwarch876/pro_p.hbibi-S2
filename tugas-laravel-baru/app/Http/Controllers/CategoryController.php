<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('categories.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect('/categories');
    }

    // FORM EDIT
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // UPDATE DATA
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name
        ]);

        return redirect('/categories');
    }

    // HAPUS DATA
    public function destroy(string $id)
    {
        Category::destroy($id);
        return redirect('/categories');
    }
}