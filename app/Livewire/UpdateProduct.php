<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Supplier;
use Exception;
use Livewire\Component;

class UpdateProduct extends Component
{

    public $merks;
    public $stock_cly;
    public $stock_pcs;
    public $supplier;
    public $selectedMerk;
    public $search = '';
    public $filterMerks = [];
    public $merkCode;
    public $merkName;
    public $merkCategory;
    public $product;


    public function mount($merks,$product)
    {       
        $this->merks = $merks;
        $this->product = $product;
        $this->supplier = $product->supplier;
        $this->stock_pcs = $product->stock_pcs;
        $this->stock_cly = $product->stock_cly;
        $this->selectedMerk = $product->supplier_id;
        $this->merkCode = $product->merk->code;
        $this->merkName = $product->merk->name;
        $this->merkCategory = $product->merk->category;
        $this->search = $product->merk->code;
    }



    public function updated($propertyName)
    {
        if ($propertyName === 'search') {
            if (!empty($this->search)) {
                $this->filterMerks = Supplier::where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%')
                    ->limit(10)
                    ->get();
            } else {
                $this->filterMerks = [];
            }
        }
    }

    public function selectMerk($id)
    {
        $this->selectedMerk = $id;
        $merk = Supplier::find($id);
        $this->search = $merk->code;
        $this->filterMerks = [];
        $this->onMerkChange();
    }

    public function onMerkChange()
    {
        $selected = collect($this->merks)->firstWhere('id', $this->selectedMerk);
        $this->merkCode = $selected ? $selected['code'] : '';
        $this->merkName = $selected ? $selected['name'] : '';
        $this->merkCategory = $selected ? $selected['category'] : null;
    }

    public function handleSubmit()
    {
        $this->validate([
            'supplier' => 'required|string|min:3',
            'selectedMerk' => 'required|exists:suppliers,id',
            'stock_cly' => 'required',
            'stock_pcs' => 'required',
        ]);

        try {
            $this->product->update([
                'supplier' => $this->supplier,
                'stock_cly' => $this->stock_cly,
                'stock_pcs' => $this->stock_pcs,
                'supplier_id' => $this->selectedMerk,
            ]);
            return redirect()->route('products.index')->with('success', "Berhasil Mengupdate Product");
        } catch (Exception $e) {
            return redirect()->route('products.index')->with('Gagal mengupdate Product');
        }
    }


    public function render()
    {
        return view('livewire.update-product');
    }
}
