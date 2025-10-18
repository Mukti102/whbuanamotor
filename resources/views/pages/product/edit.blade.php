<x-app-layout>
    <x-slot:title>
        Edit Product
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Product</h3>
                    <p class="text-subtitle text-muted">Ubah Data Product</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Product</a></li>
                            <li class="breadcrumb-item active" aria-current="page">/Edit Product</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            @livewire('update-product', ['merks' => $merks,'product' => $product]);
        </section>
    </div>
</x-app-layout>
