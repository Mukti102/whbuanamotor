<?php

namespace App\Livewire;

use App\Helpers\ActivityLogger;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class UpdateBoxStockIn extends Component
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
    public $stockIn;
    public $file;
    public $search = '';
    public $filteredProducts;
    public $suppliers = [];
    public $note = '';

    public function mount($products, $stockIn)
    {
        $this->products = $products;
        $this->stockIn = $stockIn;
        $stockIn->items->each(function ($item) {
            $this->cart[] = [
                'product_id' => $item->product_id,
                'code'       => $item->product->merk->code ?? '',
                'name'       => $item->product->merk->name ?? '',
                'pcs'   => $item->stock_pcs,
                'cly' => $item->stock_cly,
            ];
        });
        $this->suppliers = Supplier::all();
        $this->date = $stockIn->date;
        $this->supplier_id = $stockIn->supplier_id;
        $this->note = $stockIn->note;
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

    public function selectProduct($id)
    {
        $this->selectedProduct = $id;
        $product = Product::with('merk')->find($id);
        $this->search = $product->merk->name;
        $this->filteredProducts = [];
        $this->onProductChange();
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
                })
                    ->first();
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
            $this->file = '';
            session()->flash('success', 'Data berhasil diimport ke cart.');
        } catch (Exception $e) {
            $this->addError('import_error', 'Gagal mengimpor file: ' . $e->getMessage());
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

        $this->search = '';

        // Reset form
        $this->selectedProduct = null;
        $this->productCode = '';
        $this->productName = '';
        $this->productPrice = null;
        $this->pcs = 1;
        $this->cly = 0;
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
        $this->validate([
            'date'          => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'note' => 'nullable',
        ]);

        if (count($this->cart) === 0) {
            $this->addError('cart_empty', 'Cart tidak boleh kosong.');
            return;
        }

        DB::beginTransaction();

        try {
            // Ambil data stockIn yang mau diupdate
            $stockIn = $this->stockIn;

            // 🔹 Kembalikan stok produk lama dulu (rollback stok lama)
            foreach ($stockIn->items as $oldItem) {
                $product = Product::find($oldItem->product_id);
                if ($product) {
                    $product->stock_pcs -= $oldItem->stock_pcs;
                    $product->stock_cly -= $oldItem->stock_cly;
                    $product->save();
                }
            }

            // 🔹 Hapus semua item lama
            $stockIn->items()->delete();
            // kurangi stock produk lama


            // 🔹 Update data utama stock_in
            $stockIn->update([
                'date'          => $this->date,
                'supplier_id' => $this->supplier_id,
                'note'     => $this->note,
                'total_pcs'     => $this->getTotalPcsProperty(),
                'total_cly'     => $this->getTotalClyProperty(),
                'user_id'       => auth()->id(),
            ]);

            // 🔹 Tambahkan item baru dan update stok produk
            foreach ($this->cart as $item) {
                $stockIn->items()->create([
                    'product_id' => $item['product_id'],
                    'stock_pcs'  => $item['pcs'],
                    'stock_cly'  => $item['cly'],
                ]);

                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->stock_pcs += $item['pcs'];
                    $product->stock_cly += $item['cly'];
                    $product->save();
                }
            }

            ActivityLogger::log('Update', 'Update Barang Masuk Dengan Id ' . $stockIn->id);


            DB::commit();

            // 🔹 Reset form
            $this->cart = [];
            $this->date = null;
            $this->supplier_id = '';

            session()->flash('success', 'Transaksi berhasil diperbarui.');

            return redirect()->route('stock_ins.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('submit_error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }





    public function render()
    {
        return view('livewire.update-box-stock-in');
    }
}
