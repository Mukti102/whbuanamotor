<x-app-layout>
    <x-slot:title>
        Edit Stock Barang Masuk
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Stock Product Masuk</h3>
                    <p class="text-subtitle text-muted">Perbarui data stock barang masuk</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('stock_ins.index') }}">Barang Masuk</a></li>
                            <li class="breadcrumb-item active" aria-current="page">/Edit Stock Barang Masuk</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <form class="card" action="{{ route('stock_ins.update', $stockIn->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Edit Data Stock Product</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Product -->
                        <div class="mb-3 col-6">
                            <label for="product_id" class="form-label">Pilih Product/Barang</label>
                            <select class="form-select" id="product_id" name="product_id" required>
                                <option disabled>Pilih Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ $stockIn->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div class="mb-3 col-6">
                            <label for="quantity" class="form-label">Quantity</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="quantity" name="quantity"
                                    value="{{ old('quantity', $stockIn->quantity) }}" required>
                                <span class="input-group-text">
                                    {{ $stockIn->product->unit ?? '' }}
                                </span>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="mb-3 col-6">
                            <label for="date" class="form-label">Tanggal Masuk</label>
                            <input type="date" class="form-control" id="date" name="date"
                                value="{{ old('date', $stockIn->date) }}" required>
                        </div>

                        <!-- Note -->
                        <div class="mb-3 col-6">
                            <label for="note" class="form-label">Keterangan</label>
                            <textarea name="note" class="form-control" id="note">{{ old('note', $stockIn->note) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer justify-content-end d-flex">
                    <button type="submit" class="btn me-2 btn-primary">Update</button>
                    <a href="{{ route('stock_ins.index') }}" class="btn btn-secondary">Batal</a>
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
