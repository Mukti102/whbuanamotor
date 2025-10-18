<?php

namespace App\Livewire;

use App\Helpers\ActivityLogger;
use App\Models\Product;
use App\Models\StockOut;
use App\Models\Supplier;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class BoxCreateStockOut extends Component
{

    use WithFileUploads;


    public $date;
    public $supplier_id;
    public $products;
    public $selectedProduct = null;
    public $productPrice = null;
    public $productCode = '';
    public $productName = '';
    public $pcs = 1;
    public $cly = 1;
    public $cart = [];
    public $file;
    public $search;
    public $filteredProducts;
    public $suppliers = [];
    public $note = "";

    public function mount($products)
    {
        $this->products = $products;
        $this->suppliers = Supplier::all();
    }

    public function importExcel()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $data = Excel::toArray([], $this->file)[0]; // Ambil sheet pertama

            // Struktur data Excel yang diharapkan:
            // kode_produk | nama_produk | pcs | cly

            foreach ($data as $index => $row) {
                if ($index === 0) continue; // skip header

                $code = trim($row[0] ?? '');
                $name = trim($row[1] ?? '');
                $pcs = (int)($row[2] ?? 0);
                $cly = (int)($row[3] ?? 0);

                $product = Product::whereHas('merk', function ($query) use ($name, $code) {
                    $query->where('name', 'like', '%' . $name . '%')
                        ->orWhere('code', 'like', '%' . $code . '%');
                });
                if ($product) {
                    $this->cart[] = [
                        'product_id' => $product->id,
                        'code'       => $product->merk->code,
                        'name'       => $product->merk->name,
                        'pcs'        => $pcs,
                        'cly'        => $cly,
                    ];
                }
            }

            session()->flash('success', 'Data berhasil diimport ke cart.');
        } catch (Exception $e) {
            $this->addError('import_error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }

    public function selectProduct($id)
    {
        $this->selectedProduct = $id;
        $product = Product::with('merk')->find($id);
        $this->search = $product->merk->name;
        $this->filteredProducts = [];
        $this->onProductChange();
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'search') {
            if (!empty($this->search)) {
                $this->filteredProducts = Product::whereHas('merk', function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                })
                    ->limit(10)
                    ->get();
            } else {
                $this->filteredProducts = [];
            }
        }
    }

    public function onProductChange()
    {
        $selected = Product::with('merk')->find($this->selectedProduct);
        $this->productCode = $selected ? $selected->merk->code : '';
        $this->productName = $selected ? $selected->merk->name : '';
    }


    public function save()
    {
        $this->validate([
            'selectedProduct' => 'required|exists:products,id',
            'pcs' => 'required|integer|min:1',
            'cly' => 'required|numeric|min:0',
        ]);


        $this->cart[] = [
            'product_id' => $this->selectedProduct,
            'code'       => $this->productCode,
            'name'       => $this->productName,
            'pcs'   => $this->pcs,
            'cly' => $this->cly,
        ];

        // Reset form
        $this->selectedProduct = null;
        $this->productCode = '';
        $this->productName = '';
        $this->productPrice = null;
        $this->pcs = 1;
        $this->cly = 0;
        $this->search = '';
    }

    public function removeFromCart($index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function incrementPcs($index)
    {
        if (isset($this->cart[$index])) {
            $this->cart[$index]['pcs']++;
        }
    }

    public function decrementPcs($index)
    {
        if (isset($this->cart[$index]) && $this->cart[$index]['pcs'] > 1) {
            $this->cart[$index]['pcs']--;
        }
    }
    public function incrementCly($index)
    {
        if (isset($this->cart[$index])) {
            $this->cart[$index]['cly']++;
        }
    }

    public function decrementCly($index)
    {
        if (isset($this->cart[$index]) && $this->cart[$index]['pcs'] > 1) {
            $this->cart[$index]['cly']--;
        }
    }

    // Computed / helper methods

    public function getTotalPcsProperty()
    {
        // jumlahkan pcs semua item
        return array_sum(array_map(fn($item) => $item['pcs'], $this->cart));
    }

    public function getTotalClyProperty()
    {
        // jumlahkan cly semua item
        return array_sum(array_map(fn($item) => $item['cly'], $this->cart));
    }

    // submit form  
    public function submitStock()
    {

        // Validasi input transaksi
        $this->validate([
            'date'             => 'required|date',
            'supplier_id'    => 'required|string|max:255',
            'note' => 'nullable'
        ]);

        if (count($this->cart) === 0) {
            $this->addError('cart_empty', 'Cart tidak boleh kosong.');
            return;
        }


        DB::beginTransaction();
        try {
            // Buat data transaksi utama
            $stockOut = StockOut::create([
                'date'          => $this->date,
                'note' => $this->note,
                'supplier_id' => $this->supplier_id,
                'total_pcs'    => $this->getTotalPcsProperty(),
                'user_id'      => auth()->id(),
                'total_cly'   => $this->getTotalClyProperty(),
            ]);

            foreach ($this->cart as $item) {
                $stockOut->items()->create([
                    'product_id'   => $item['product_id'],
                    'stock_pcs'     => $item['pcs'],
                    'stock_cly'  => $item['cly'],
                ]);

                // Update stok produk
                $product = Product::find($item['product_id']);
                if ($product) {
                    // stock pcs 
                    $product->stock_pcs -= $item['pcs'];
                    $product->stock_cly -= $item['pcs'];
                    $product->save();
                }
            }

            ActivityLogger::log('Create', 'Create Barang Keluar Dengan Id ' . $stockOut->id);

            DB::commit();

            // Reset semua
            $this->cart = [];
            $this->date = null;
            $this->supplier_id = '';

            session()->flash('success', 'Transaksi berhasil disimpan.');

            // Bisa redirect, misalnya ke halaman transaksi
            return redirect()->route('stock_outs.index')->with('success', 'Transaksi berhasil disimpan.');
        } catch (Exception $e) {
            DB::rollBack();
            // Tambahkan error
            $this->addError('submit_error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.box-create-stock-out');
    }
}
