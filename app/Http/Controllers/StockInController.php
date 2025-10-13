<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function store(Request $request) {}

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
        $stockIn->load('product', 'user', 'items');
        return view('pages.barangMasuk.edit', compact('stockIn', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockIn $stockIn) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        try {
            DB::beginTransaction();
            foreach ($stockIn->items as $item) {
                $this->updateStockProduct($item->product_id, -$item->stock_pcs, -$item->stock_cly);
            }
            $stockIn->delete();
            DB::commit();
            return redirect()->route('stock_ins.index')->with('success', 'Data barang masuk berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()]);
        }
    }

    public function printPdf()
    {
        $stockIns = \App\Models\StockIn::with('user')->get();

        $pdf = Pdf::loadView('pages.barangMasuk.print', compact('stockIns'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('data-barang-masuk.pdf');
        // Jika ingin langsung download:
        // return $pdf->download('data-barang-masuk.pdf');
    }

    protected function updateStockProduct($productId, $pcs, $cly)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->stock_pcs += $pcs;
            $product->stock_cly += $cly;
            $product->save();
        }
    }
}
