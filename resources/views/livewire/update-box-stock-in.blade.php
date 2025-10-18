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
                            <label for="search" class="form-label">Cari Produk</label>
                            <input type="text" wire:model.live.debounce.500ms="search" class="form-control"
                                placeholder="Ketik nama produk...">
                            @if (!empty($search))
                                <ul class="list-group mt-2">
                                    @forelse ($filteredProducts as $product)
                                        <li class="list-group-item" style="cursor: pointer"
                                            wire:click="selectProduct('{{ $product->id }}')">
                                            {{ $product->merk->code }} - {{ $product->merk->name }}

                                        </li>
                                    @empty
                                        <li class="list-group-item">Produk tidak ditemukan.</li>
                                    @endforelse
                                </ul>
                            @endif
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

                        <div class="mb-3 col-6 ">
                            <label for="cly" class="form-label">Cly</label>
                            <div class="input-group ">
                                <input type="number" wire:model="cly" class="form-control" id="cly"
                                    name="cly" required>
                            </div>
                        </div>
                        <div class="mb-3 col-6 ">
                            <label for="pcs" class="form-label">Pcs</label>
                            <div class="input-group ">
                                <input type="number" wire:model="pcs" class="form-control" id="pcs"
                                    name="pcs" required>
                            </div>
                        </div>
                        <div class="mb-3 col-12 d-flex justify-content-end">
                            <button type="button" class="btn me-2 btn-md btn-primary" data-bs-toggle="modal"
                                data-bs-target="#importModal">
                                Import
                            </button>
                            <button type="button" wire:click="save" wire:loading.attr="disabled"
                                wire:loading.class="opacity-50" class="btn btn-md btn-warning">
                                <span wire:loading.remove wire:target="save">Simpan</span>
                                <span wire:loading wire:target="save">Loading...</span>
                            </button>
                        </div>

                        <div wire:ignore.self class="modal fade" id="importModal" tabindex="-1"
                            aria-labelledby="importModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div>
                                            <h5 class="modal-title mb-1" id="importModalLabel">Import dari Excel</h5>
                                            <p class="text-muted small mb-0">
                                                Pastikan format sesuai. Unduh template
                                                <a href="{{ asset('assets/templates/template.xlsx') }}"
                                                    class="text-primary text-decoration-underline">
                                                    di sini
                                                </a>.
                                            </p>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>


                                    <div class="modal-body">

                                        <form wire:submit.prevent="importExcel">
                                            <div class="input-group mb-3">
                                                <input type="file" class="form-control" wire:model="file"
                                                    accept=".xlsx,.xls">
                                                <button type="submit" class="btn btn-success">Import</button>
                                            </div>
                                            @error('file')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                            @error('import_error')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- table --}}
                        <div class="col-12">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Cly</th>
                                        <th>Pcs</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $index => $item)
                                        <tr>
                                            <td>{{ $item['code'] . '-' . $item['name'] }}</td>

                                            <td>
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <button wire:click="decrementCly({{ $index }})"
                                                        type="button" class="btn btn-sm btn-danger">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                    <span class="mx-2">{{ $item['cly'] }}</span>
                                                    <button wire:click="incrementCly({{ $index }})"
                                                        type="button" class="btn text-sm btn-sm btn-primary">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>

                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <button wire:click="decrementPcs({{ $index }})"
                                                        type="button" class="btn btn-sm btn-danger">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                    <span class="mx-2">{{ $item['pcs'] }}</span>
                                                    <button wire:click="incrementPcs({{ $index }})"
                                                        type="button" class="btn text-sm btn-sm btn-primary">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>

                                                </div>
                                            </td>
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
                <input type="date" wire:model="date" class="form-control" id="date" name="date"
                    required>
            </div>
            <div class="mb-3">
                <label for="supplier_name" class="form-label">Pilih Merk</label>
                <select class="form-control" wire:model="supplier_id" name="supllier_id" id="">
                    <option selected value="" disabled>Pilih Merk</option>
                    @foreach ($suppliers as $supplier)
                        <option {{ $supplier_id == $supplier->id ? 'selected' : '' }} value="{{ $supplier->id }}">
                            {{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="note" class="form-label">Note</label>
                <textarea name="note" class="form-control" wire:model='note' id="" cols="10" rows="5"
                    placeholder="Catatan...">{{ $note }}</textarea>
            </div>
        </div>

        <div class="card p-3 bg-success text-white mt-4">
            <table>
                <tr>
                    <td>Total Pcs</td>
                    <td>:</td>
                    <td>{{ $this->totalPcs }}</td>
                </tr>
                <tr>
                    <td>Total Cly</td>
                    <td>:</td>
                    <td>{{ $this->total_cly }}</td>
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
