<div class="row">
    <div class="col-9 mb-4">
        <div class="card" wire:submit.prevent="save">
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">Tambah Data Stock Product</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-lg-12 row">
                        <div class="mb-3 col-4">
                            <label for="product_id" class="form-label">Pilih Product/Barang</label>
                            <select wire:model="selectedProduct" wire:change="onProductChange" class="form-select"
                                id="product_id" name="product_id" required>
                                <option>Pilih Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->code . ' - ' . $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 col-4">
                            <label for="product_id" class="form-label">Kode Barang</label>
                            <input type="text" wire:model="productCode" value="" class="form-control"
                                id="code" name="code" readonly>
                        </div>
                        <div class="mb-3 col-4">
                            <label for="product_id" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" wire:model="productName" id="name_barang"
                                name="name_barang" readonly>
                        </div>
                        <div class="mb-3 col-4 ">
                            <label for="quantity" class="form-label">Jumlah</label>
                            <div class="input-group ">
                                <input type="number" wire:change="changeQuantity" wire:model="quantity"
                                    class="form-control" id="quantity" name="quantity" required>
                            </div>
                        </div>
                        <div class="mb-3 col-4 ">
                            <label for="quantity" class="form-label">Harga</label>
                            <div class="input-group ">
                                <input type="number" wire:model="productPrice" readonly class="form-control"
                                    id="quantity" name="quantity" required>
                            </div>
                        </div>
                        <div class="mb-3 col-4 ">
                            <label for="quantity" class="form-label">Total Harga</label>
                            <div class="input-group ">
                                <input type="number" wire:model="totalPrice" readonly class="form-control"
                                    id="quantity" name="quantity" required>
                            </div>
                        </div>
                        <div class="mb-3 col-12 d-flex justify-content-end">
                            <button type="button" wire:click="save" wire:loading.attr="disabled"
                                wire:loading.class="opacity-50" class="btn btn-md btn-warning">
                                <span wire:loading.remove wire:target="save">Simpan</span>
                                <span wire:loading wire:target="save">Loading...</span>
                            </button>
                        </div>


                        {{-- table --}}
                        <div class="col-12">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Total Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $index => $item)
                                        <tr>
                                            <td>{{ $item['code'] . '-' . $item['name'] }}</td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <button wire:click="decrementItem({{ $index }})"
                                                        type="button" class="btn btn-sm btn-danger">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                    <span class="mx-2">{{ $item['quantity'] }}</span>
                                                    <button wire:click="incrementItem({{ $index }})"
                                                        type="button" class="btn text-sm btn-sm btn-primary">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>

                                                </div>
                                            </td>
                                            <td>{{ number_format($item['price'], 0, ',', '.') }}</td>
                                            <td>{{ number_format($item['total_price'], 0, ',', '.') }}</td>
                                            <td>
                                                <button wire:click="removeFromCart({{ $loop->index }})"
                                                    class="btn btn-sm btn-danger">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <form wire:submit.prevent="submitStock" class="col-12 col-lg-3">
        <div class="card p-4">
            <div class="mb-3">
                <label for="date" class="form-label">Tanggal Masuk</label>
                <input type="date" wire:model="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="costumer_name" class="form-label">Destionation / Nama Costumer</label>
                <input type="text" wire:model="costumer_name" class="form-control" id="costumer_name"
                    name="costumer_name" required>
            </div>
            {{-- <div class="mb-3">
                <label for="tax" class="form-label">Pajak (%)</label>
                <input type="number" wire:model="tax" class="form-control" id="tax" name="tax" required>
            </div> --}}
        </div>

        <div class="card p-3 bg-danger text-white mt-4">
            <table>
                <tr>
                    <td>Total Item</td>
                    <td>:</td>
                    <td>{{ $this->totalItems }}</td>
                </tr>
                <tr>
                    <td>Subtotal</td>
                    <td>:</td>
                    <td>Rp. {{ number_format($this->subTotal, 0, ',', '.') }}</td>
                </tr>
                {{-- <tr>
                    <td>Pajak</td>
                    <td>:</td>
                    <td>{{$tax}}</td>
                </tr> --}}
                <tr>
                    <td>Total</td>
                    <td>:</td>
                    <td>Rp. {{ number_format($this->totalBayar, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100" wire:loading.attr="disabled"
            wire:loading.class="opacity-50">
            <span wire:loading.remove wire:target="submitStock">Simpan Transaksi</span>
            <span wire:loading wire:target="submitStock">Loading...</span>
        </button>

        @error('cart_empty')
            <div class="text-danger mt-2">{{ $message }}</div>
        @enderror
        @error('submit_error')
            <div class="text-danger mt-2">{{ $message }}</div>
        @enderror
    </form>

</div>
