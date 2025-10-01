<x-app-layout>
    <x-slot:title>
        Detail Product
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detail Product</h3>
                    <p class="text-subtitle text-muted">Informasi Lengkap Product</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Product</a></li>
                            <li class="breadcrumb-item active" aria-current="page">/Detail Product</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ $product->name }}</h5>
                    <div>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- Foto Produk --}}
                        <div class="col-md-4 text-center mb-3">
                            @if($product->photo)
                                <img src="{{ asset('storage/products/' . $product->photo) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 250px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/250x250.png?text=No+Image" 
                                     alt="No Image" 
                                     class="img-fluid rounded shadow-sm">
                            @endif
                        </div>

                        {{-- Detail Produk --}}
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 150px;">Kode</th>
                                    <td>: {{ $product->code }}</td>
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td>: {{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>: {{ $product->category->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Satuan</th>
                                    <td>: {{ strtoupper($product->unit) }}</td>
                                </tr>
                                <tr>
                                    <th>Stok</th>
                                    <td>: {{ number_format($product->stock, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td>: Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Supplier</th>
                                    <td>: {{ $product->supplier->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat</th>
                                    <td>: {{ $product->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Diupdate</th>
                                    <td>: {{ $product->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
