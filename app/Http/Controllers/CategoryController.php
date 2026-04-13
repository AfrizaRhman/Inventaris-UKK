<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division_pj' => 'required|in:sarpras,tata usaha,tefa'
        ]);
        Category::create($validated);
        return back()->with('success', 'Category berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division_pj' => 'required|in:sarpras,tata usaha,tefa'
        ]);
        Category::findOrFail($id)->update($validated);
        return back()->with('success', 'Category berhasil diupdate');
    }
}