<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\StockIn;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class UpdateBoxStockIn extends Component
{
    public $date;
    public $supplier_name;
    public $tax = 0;  // kamu bisa gunakan sebagai persentase (misalnya 10 untuk 10%) atau nilai tetap
    public $products;
    public $selectedProduct = null;
    public $productPrice = null;
    public $productCode = '';
    public $productName = '';
    public $quantity = 1;
    public $totalPrice = 0;
    public $cart = [];
    public $stockIn;

    public function mount($products, $stockIn)
    {
        $this->stockIn = $stockIn;
        $this->products = $products;
        $this->date = $stockIn->date;
        $this->supplier_name = $stockIn->supplier_name;
        $this->tax = $stockIn->tax;
        // fill cart from existing stockIn items
        $stockIn->items->each(function ($item) {
            $this->cart[] = [
                'product_id' => $item->product_id,
                'code'       => $item->product->code ?? '',
                'name'       => $item->product->name ?? '',
                'price'      => $item->product->price ?? 0,
                'quantity'   => $item->quantity,
                'total_price' => $item->total_price,
            ];
        });
    }

    public function onProductChange()
    {
        $selected = collect($this->products)->firstWhere('id', $this->selectedProduct);
        $this->productCode = $selected ? $selected['code'] : '';
        $this->productName = $selected ? $selected['name'] : '';
        $this->productPrice = $selected ? $selected['price'] : null;
        $this->totalPrice = $this->quantity * ($this->productPrice ?? 0);
    }

    public function changeQuantity()
    {
        if ($this->quantity < 1) {
            $this->quantity = 1;
        }
        if ($this->productPrice !== null) {
            $this->totalPrice = $this->quantity * $this->productPrice;
        } else {
            $this->totalPrice = 0;
        }
    }

    public function save()
    {
        $this->validate([
            'selectedProduct' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'productPrice' => 'required|numeric|min:0',
        ]);


        $this->cart[] = [
            'product_id' => $this->selectedProduct,
            'code'       => $this->productCode,
            'name'       => $this->productName,
            'price'      => $this->productPrice,
            'quantity'   => $this->quantity,
            'total_price' => $this->totalPrice,
        ];

        // Reset form
        $this->selectedProduct = null;
        $this->productCode = '';
        $this->productName = '';
        $this->productPrice = null;
        $this->quantity = 1;
        $this->totalPrice = 0;
    }

    public function removeFromCart($index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function incrementItem($index)
    {
        if (isset($this->cart[$index])) {
            $this->cart[$index]['quantity']++;
            $this->cart[$index]['total_price'] = $this->cart[$index]['quantity'] * $this->cart[$index]['price'];
        }
    }

    public function decrementItem($index)
    {
        if (isset($this->cart[$index]) && $this->cart[$index]['quantity'] > 1) {
            $this->cart[$index]['quantity']--;
            $this->cart[$index]['total_price'] = $this->cart[$index]['quantity'] * $this->cart[$index]['price'];
        }
    }

    // Computed / helper methods

    public function getTotalItemsProperty()
    {
        // jumlahkan quantity semua item
        return array_sum(array_map(fn($item) => $item['quantity'], $this->cart));
    }

    public function getSubTotalProperty()
    {
        // jumlahkan total_price semua item
        return array_sum(array_map(fn($item) => $item['total_price'], $this->cart));
    }

    public function getTaxAmountProperty()
    {
        // ambil pajak berdasarkan persentase atau nilai tetap
        // asumsikan $this->tax adalah persentase misalnya 10 → 10%
        $subtotal = $this->getSubTotalProperty();
        return ($this->tax / 100) * $subtotal;
    }

    public function getTotalBayarProperty()
    {
        return $this->getSubTotalProperty() + $this->getTaxAmountProperty();
    }

    // submit form
    public function submitStock()
    {
        // Validasi input transaksi
        $this->validate([
            'date'             => 'required|date',
            'supplier_name'    => 'required|string|max:255',
            'tax'              => 'required|numeric|min:0',
        ]);

        if (count($this->cart) === 0) {
            $this->addError('cart_empty', 'Cart tidak boleh kosong.');
            return;
        }

        DB::beginTransaction();

        try {
            // Update data transaksi utama
            // Pastikan $this->stockIn adalah instance model yang valid (StockIn)
            $this->stockIn->update([
                'date'           => $this->date,
                'supplier_name'  => $this->supplier_name,
                'total_items'    => $this->getTotalItemsProperty(),
                'tax'            => $this->tax,
                'user_id'        => auth()->id(),
                'total_price'    => $this->getSubTotalProperty(),
                'final_price'    => $this->getTotalBayarProperty(),
            ]);


            // Ambil semua item lama
            $existingItems = $this->stockIn->items()->get();

            // (Opsional) Hapus item lama jika ingin replace
            $this->stockIn->items()->delete();

            // Simpan tiap item transaksi baru
            foreach ($this->cart as $item) {
                $this->stockIn->items()->create([
                    'product_id'   => $item['product_id'],
                    'quantity'     => $item['quantity'],
                    'total_price'  => $item['total_price'],
                ]);

                // Cari item lama untuk produk yang sama
                $oldItem = $existingItems->firstWhere('product_id', $item['product_id']);

                $oldQty = $oldItem ? $oldItem->quantity : 0;
                $diff = $item['quantity'] - $oldQty;


                // Update stok produk
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->stock_pcs += $diff;
                    $product->stock_cly += $diff;
                    $product->save();
                }
            }

            // Untuk produk yang di item lama tapi sekarang sudah dihapus dalam cart baru, 
            // kita juga harus mengurangi stok:
            foreach ($existingItems as $oldItem) {
                $found = collect($this->cart)->firstWhere('product_id', $oldItem->product_id);
                if (!$found) {
                    // Artinya item lama sekarang dihapus => kurangi stok sebanyak old quantity
                    $product = Product::find($oldItem->product_id);
                    if ($product) {
                        $product->stock_pcs -= $oldItem->quantity;
                        $product->stock_cly -= $oldItem->quantity;
                        $product->save();
                    }
                }
            }

            DB::commit();

            // Reset semua
            $this->cart = [];
            $this->date = null;
            $this->supplier_name = '';
            $this->tax = 0;

            session()->flash('success', 'Transaksi berhasil diperbarui.');

            return redirect()->route('stock_ins.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('submit_error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.update-box-stock-in');
    }
}
