<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Supplier::all();
        return view('pages.supplier.index', compact('suppliers'));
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
            'code' => ['required', 'string', 'min:5','unique:suppliers,code'],
            'category' => ['required', 'string', 'min:5'],
        ]);
        try {
            $supplier = Supplier::create($validated);
            ActivityLogger::log('Create', 'Create Merk Dengan Id ' . $supplier->id);
            return redirect()->back()->with('success', 'Berhasil Menambahkan');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Menambahkan Supplier');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'code' => ['required', 'unique:suppliers,code,' . $supplier->id],
            'category' => ['required','string']
        ]);
        try {
            $supplier->update($validated);
            ActivityLogger::log('Update', 'Updated Merk Dengan Id ' . $supplier->id);
            return redirect()->back()->with('success', 'Berhasil Mengubah');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal Mengubah Supplier');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            ActivityLogger::log('Delete', 'Destroyed Merk Dengan Id ' . $supplier->id);
            return redirect()->back()->with('success','Berhasil Menghapus');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Gagal Menghapus Supplier');
        }
    }
}
