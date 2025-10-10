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
           @livewire('update-box-stock-in', ['products' => $products, 'stockIn' => $stockIn])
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
