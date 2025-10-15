<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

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
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);
        try {
            $product = Product::create($validated);
            ActivityLogger::log('Create', 'Create Pproduct/Barang Dengan Id ' . $product->id);
            return redirect()->route('products.index')->with('success', 'Berhasil Menambahkan Product');
        } catch (\Throwable $th) {
            Log::info('Error Create Product: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Gagal Menambahkan Product');
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $data = Excel::toArray([], $request->file('file'))[0]; // sheet pertama

            foreach ($data as $index => $row) {
                if ($index === 0) continue; // skip header

                $code = trim($row[0] ?? '');
                $name = trim($row[1] ?? '');
                $category_name = trim($row[2] ?? '');
                $stock_cly = (int)($row[3] ?? 0);
                $stock_pcs = (int)($row[4] ?? 0);
                $supplier_name = trim($row[5] ?? '');

                // Pastikan kategori & supplier ditemukan atau dibuat
                $category = Category::firstOrCreate(['name' => $category_name]);
                $supplier = Supplier::firstOrCreate(['name' => $supplier_name]);

                // Insert/update produk
                Product::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'stock_cly' => $stock_cly,
                        'stock_pcs' => $stock_pcs,
                        'category_id' => $category->id,
                        'supplier_id' => $supplier->id,
                    ]
                );
            }

            ActivityLogger::log('Import', 'Import Products' );

            return redirect()->back()->with('success', 'Data produk berhasil diimport.');
        } catch (Exception $e) {
            Log::info('error import product', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }

    public function printPdf()
    {
        $products = \App\Models\Product::with('category')->get();

        $pdf = Pdf::loadView('pages.product.print', compact('products'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('data-barang.pdf');
        // Atau jika ingin langsung download:
        // return $pdf->download('data-barang.pdf');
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
            ActivityLogger::log('Update', 'Updated Product Dengan Id ' . $product->id);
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
            ActivityLogger::log('Delete', 'Delete Product Dengan Id ' . $product->id);
            return redirect()->back()->with('success', 'Berhasil Menghapus Product');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Menghapus Product');
        }
    }
}
