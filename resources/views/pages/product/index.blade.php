<x-app-layout>
    <x-slot:title>
        Data Barang
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Barang</h3>
                    <p class="text-subtitle text-muted">Data Barang</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Barang</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Data Barang</h5>
                    <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
                        + Tambah
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Category</th>
                                <th>Stock Pcs</th>
                                <th>Stock Cly</th>
                                <th>Harga Satuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->code }}</td>
                                    <td>{{ $product->name ?? '-' }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->stock_pcs ?? '-' }}</td>
                                    <td>{{ $product->stock_cly ?? '-' }}</td>
                                    <td>{{ $product->price ?? '-' }}</td>
                                    <td class="d-flex">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="btn me-2 btn-sm btn-info">
                                            <i class="fa-solid fa-eye text-white"></i>
                                        </a>

                                        <a href="{{ route('products.edit', $product->id) }}"
                                            class="btn me-2 btn-sm btn-warning">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('products.destroy', $product->id) }}" class="delete-form"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


        </section>
    </div>
</x-app-layout>
