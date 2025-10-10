<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockIns = StockIn::with('product', 'user')->get();
        return view('pages.barangMasuk.index', compact('stockIns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('pages.barangMasuk.create', compact('products'));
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
            // 'source' => 'nullable|string',
            'note' => 'nullable|string',
        ]);
        try {
            $validated['user_id'] = auth()->id();
            StockIn::create($validated);
            $this->updateStockProduct($validated['product_id'], $validated['quantity']);
            return redirect()->route('stock_ins.index')->with('success', 'Data barang masuk berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StockIn $stockIn)
    {
        //
    }

    public function print(Request $request)
    {
        $query = StockIn::with(['product', 'user']);

        // Filter berdasarkan tanggal jika ada
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $stockIns = $query->orderBy('date', 'desc')->get();

        $pdf = Pdf::loadView('pages.barangMasuk.print', compact('stockIns'));

        // Set paper size dan orientasi
        $pdf->setPaper('a4', 'landscape'); // atau 'portrait'

        return $pdf->stream('laporan-stok-masuk-' . date('Y-m-d') . '.pdf');
        // Atau gunakan download() untuk langsung download
        // return $pdf->download('laporan-stok-masuk.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockIn $stockIn)
    {
        $products = Product::all();
        $stockIn->load('product','user','items');
        return view('pages.barangMasuk.edit', compact('stockIn', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockIn $stockIn)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required',
            'quantity' => 'required|integer|min:1',
            // 'source' => 'nullable|string',
            'note' => 'nullable|string',
        ]);
        try {
            $validated['user_id'] = auth()->id();
            $oldQuantity = $stockIn->quantity;
            $stockIn->update($validated);
            $quantityDifference = $validated['quantity'] - $oldQuantity;
            if ($quantityDifference != 0) {
                $this->updateStockProduct($validated['product_id'], $quantityDifference);
            }
            return redirect()->route('stock_ins.index')->with('success', 'Data barang masuk berhasil diupdate');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        try {
            $quantity = $stockIn->quantity;
            $productId = $stockIn->product_id;
            $stockIn->delete();
            $this->updateStockProduct($productId, -$quantity);
            return redirect()->route('stock_ins.index')->with('success', 'Data barang masuk berhasil dihapus');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()]);
        }
    }

    protected function updateStockProduct($productId, $quantity)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->stock += $quantity;
            $product->save();
        }
    }
}
