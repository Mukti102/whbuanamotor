<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('pages.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'keterangan' => ['nullable', 'string', 'min:5'],
        ]);
        try {
            Category::create($validated);
            return redirect()->back()->with('success', 'Berhasil Menambahkan');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Menambahkan Kategori');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'keterangan' => ['nullable', 'string', 'min:5'],
        ]);
        try {
            $category->update($validated);
            return redirect()->back()->with('success', 'Berhasil Mengubah');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Mengubah Kategori');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->back()->with('success','Berhasil Menghapus');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Gagal Menghapus Kategori');
        }
    }
}
