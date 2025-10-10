<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('pages.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('pages.product.create', compact('categories', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'unique:products,code'],
            'name' => ['required', 'string', 'min:3'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock_pcs' => ['required', 'integer', 'min:0'],
            'stock_cly' => ['required', 'integer', 'min:0'],
            'price' => ['numeric', 'min:0'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);
        try {
            Product::create($validated);
            return redirect()->route('products.index')->with('success', 'Berhasil Menambahkan Product');
        } catch (\Throwable $th) {
            Log::info('Error Create Product: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Gagal Menambahkan Product');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product = Product::with('category', 'supplier')->find($product->id);
        return view('pages.product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $suppliers = Supplier::all();
        $categories = Category::all();
        return view('pages.product.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'unique:products,code,' . $product->id],
            'name' => ['required', 'string', 'min:3'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock_pcs' => ['required', 'integer', 'min:0'],
            'stock_cly' => ['required', 'integer', 'min:0'],
            'price' => ['numeric', 'min:0'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);
        try {
            $product->update($validated);
            return redirect()->route('products.index')->with('success', 'Berhasil Mengubah Product');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Mengubah Product');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->back()->with('success', 'Berhasil Menghapus Product');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Menghapus Product');
        }
    }
}
