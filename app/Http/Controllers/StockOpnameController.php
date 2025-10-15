<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\Product;
use App\Models\StockOpname;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockOpnames = StockOpname::with(['product', 'user'])->latest()->get();
        $products = Product::all();
        return view('pages.stockOpname.index', compact('stockOpnames', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required|date',
            'system_qty_pcs' => 'required|integer|min:0',
            'system_qty_cly' => 'required|integer|min:0',
            'actual_qty_pcs' => 'required|integer|min:0',
            'actual_qty_cly' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $stockOpname = StockOpname::create([
            'product_id' => $request->product_id,
            'date' => $request->date,
            'system_qty_pcs' => $request->system_qty_pcs,
            'system_qty_cly' => $request->system_qty_cly,
            'actual_qty_pcs' => $request->actual_qty_pcs,
            'actual_qty_cly' => $request->actual_qty_cly,
            'notes' => $request->notes,
            'user_id' => auth()->id(),
        ]);

        ActivityLogger::log('Create', 'Create StockOpname Dengan Id ' . $stockOpname->id);



        return redirect()->route('stock_opnames.index')->with('success', 'Stock Opname berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOpname $stockOpname)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required|date',
            'system_qty_pcs' => 'required|integer|min:0',
            'system_qty_cly' => 'required|integer|min:0',
            'actual_qty_pcs' => 'required|integer|min:0',
            'actual_qty_cly' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $stockOpname->update([
            'product_id' => $request->product_id,
            'date' => $request->date,
            'system_qty_pcs' => $request->system_qty_pcs,
            'system_qty_cly' => $request->system_qty_cly,
            'actual_qty_pcs' => $request->actual_qty_pcs,
            'actual_qty_cly' => $request->actual_qty_cly,
            'notes' => $request->notes,
            'user_id' => auth()->id(), // kalau mau update selalu dicatat user terakhir yang update
        ]);

        ActivityLogger::log('Update', 'Updated StockOpname Dengan Id ' . $stockOpname->id);


        return redirect()->route('stock_opnames.index')->with('success', 'Stock Opname berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOpname $stockOpname)
    {
        $stockOpname->delete();

        ActivityLogger::log('Delete', 'Deleted StockOpname Dengan Id ' . $stockOpname->id);

        return redirect()->route('stock_opnames.index')->with('success', 'Stock Opname berhasil dihapus.');
    }
}
