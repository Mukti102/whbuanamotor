<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockOuts = StockOut::with('product', 'user')->get();
        return view('pages.barangKeluar.index', compact('stockOuts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('pages.barangKeluar.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required',
            'quantity' => 'required|integer|min:1',
            'destination' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        try {
            $validated['user_id'] = auth()->id();
            StockOut::create($validated);
            $this->updateStockProduct($validated['product_id'], $validated['quantity']);
            return redirect()->route('stock_outs.index')->with('success', 'Data barang keluar berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOut $stockOut)
    {
        //
    }

    public function print(Request $request)
    {
        $query = StockOut::with(['product', 'user']);

        // Filter berdasarkan tanggal jika ada
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $stockOuts = $query->orderBy('date', 'desc')->get();

        $pdf = Pdf::loadView('pages.barangKeluar.print', compact('stockOuts'));

        // Set paper size dan orientasi
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-barang-keluar-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOut $stockOut)
    {
        $products = Product::all();
        $stockOut->load('product','items','user');
        return view('pages.barangKeluar.edit', compact('stockOut', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOut $stockOut)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required',
            'quantity' => 'required|integer|min:1',
            'destination' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        try {
            $oldQuantity = $stockOut->quantity;
            $stockOut->update($validated);
            // Update stock product
            $this->updateStockProduct($validated['product_id'], $validated['quantity'] - $oldQuantity);
            return redirect()->route('stock_outs.index')->with('success', 'Data barang keluar berhasil diperbarui');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOut $stockOut)
    {
        try {
            $quantity = $stockOut->quantity;
            $productId = $stockOut->product_id;
            $stockOut->delete();
            $this->updateStockProduct($productId, -$quantity);
            return redirect()->route('stock_outs.index')->with('success', 'Data barang keluar berhasil dihapus');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()]);
        }
    }
    protected function updateStockProduct($productId, $quantity)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->stock -= $quantity;
            $product->save();
        }
    }
}
