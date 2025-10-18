<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Supplier;
use Exception;
use Livewire\Component;

class CreateProduct extends Component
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


    public function amount($merks)
    {
        $this->merks = $merks;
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
            Product::create([
                'supplier' => $this->supplier,
                'stock_cly' => $this->stock_cly,
                'stock_pcs' => $this->stock_pcs,
                'supplier_id' => $this->selectedMerk,
            ]);
            return redirect()->route('products.index')->with('success', "Berhasil Menambahkan Product");
        } catch (Exception $e) {
            return redirect()->route('products.index')->with('Gagal menambahkan Product');
        }
    }

    public function render()
    {
        return view('livewire.create-product');
    }
}
