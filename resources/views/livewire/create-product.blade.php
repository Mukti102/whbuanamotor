<form class="card" wire:submit.prevent="handleSubmit">
    <div class="card-header d-flex justify-content-between">
        <h5 class="card-title">Tambah Data Product</h5>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="mb-3 col-6">
                <label for="supplier_id" class="form-label">Kode</label>
                <input type="text" wire:model.live.debounce.500ms="search" class="form-control"
                    placeholder="Ketik nama code atau name...">
                @if (!empty($search))
                    <ul class="list-group mt-2">
                        @forelse ($filterMerks as $merk)
                            <li class="list-group-item" style="cursor: pointer"
                                wire:click="selectMerk('{{ $merk->id }}')">
                                {{ $merk->code }} - {{ $merk->name }}
                            </li>
                        @empty
                            <li class="list-group-item">Merk tidak ditemukan.</li>
                        @endforelse
                    </ul>
                @endif
            </div>

            <div class="mb-3 col-6">
                <label for="stock_pcs" class="form-label">Merk</label>
                <input type="text" readonly wire:model="merkName" value="" class="form-control" name="merk" id="merk">
            </div>

            <div class="mb-3 col-6">
                <label for="category" class="form-label">Category</label>
                <input type="text" readonly wire:model="merkCategory" value="" class="form-control" name="category" id="category">
            </div>

            <div class="mb-3 col-6">
                <label for="stock_cly" class="form-label">Stock Cly</label>
                <input type="number" required wire:model="stock_cly" class="form-control" name="stock_cly"
                    id="stock_cly">
            </div>

            <div class="mb-3 col-6">
                <label for="stock_pcs" class="form-label">Stock Pcs</label>
                <input type="number" required wire:model="stock_pcs" class="form-control" name="stock_pcs"
                    id="stock_pcs">
            </div>

            <div class="mb-3 col-6">
                <label for="supplier" class="form-label">Supplier</label>
                <input type="text" required wire:model="supplier" class="form-control" name="supplier"
                    id="supplier">
            </div>
        </div>
    </div>

    <div class="card-footer justify-content-end d-flex">
        <button type="submit" class="btn me-2 btn-primary">Tambah</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
