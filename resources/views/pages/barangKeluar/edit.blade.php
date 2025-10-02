<x-app-layout>
    <x-slot:title>
        Edit Stock Barang Keluar
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Stock Barang Keluar</h3>
                    <p class="text-subtitle text-muted">Perbarui Data Barang Keluar</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('stock_outs.index') }}">Barang Keluar</a></li>
                            <li class="breadcrumb-item active" aria-current="page">/Edit Stock Barang Keluar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <form class="card" action="{{ route('stock_outs.update', $stockOut->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Edit Data Stock Keluar</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- Pilih Produk --}}
                        <div class="mb-3 col-6">
                            <label for="product_id" class="form-label">Pilih Product/Barang</label>
                            <select class="form-select" id="product_id" name="product_id" required>
                                <option disabled>Pilih Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ $product->id == $stockOut->product_id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Quantity --}}
                        <div class="mb-3 col-6">
                            <label for="quantity" class="form-label">Quantity</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="quantity" name="quantity"
                                    value="{{ $stockOut->quantity }}" required>
                                <span class="input-group-text">
                                    {{ $stockOut->product->unit ?? '' }}
                                </span>
                            </div>
                        </div>

                        {{-- Tanggal Keluar --}}
                        <div class="mb-3 col-6">
                            <label for="date" class="form-label">Tanggal Keluar</label>
                            <input type="date" class="form-control" id="date" name="date"
                                value="{{ $stockOut->date }}" required>
                        </div>

                        {{-- Tujuan Barang --}}
                        <div class="mb-3 col-6">
                            <label for="destination" class="form-label">Tujuan Barang</label>
                            <input type="text" class="form-control" id="destination" name="destination"
                                value="{{ $stockOut->destination }}" placeholder="Contoh: Cabang A / Customer X">
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3 col-12">
                            <label for="note" class="form-label">Keterangan</label>
                            <textarea name="note" class="form-control" id="note">{{ $stockOut->note }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer justify-content-end d-flex">
                    <button type="submit" class="btn me-2 btn-primary">Update</button>
                    <a href="{{ route('stock_outs.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </section>
    </div>

    <script>
        const products = @json($products);
        const selectProductId = document.getElementById('product_id');
        const prefix = document.querySelector('.input-group-text');

        selectProductId.addEventListener('change', function() {
            const selectedProduct = products.find(product => product.id == this.value);
            if (selectedProduct) {
                prefix.textContent = selectedProduct.unit;
            } else {
                prefix.textContent = '';
            }
        });
    </script>
</x-app-layout>
