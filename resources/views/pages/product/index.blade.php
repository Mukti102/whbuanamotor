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
                    <div class="d-flex">
                        <button type="button" class="btn me-2 btn-md btn-primary" data-bs-toggle="modal"
                            data-bs-target="#importModal">
                            <i class="fa-solid fa-file-import me-1"></i> Import
                        </button>

                        <a href="{{ route('products.print.pdf') }}" target="_blank" class="btn me-2 btn-md btn-danger">
                            <i class="fa-solid fa-file-pdf me-1"></i> Print PDF
                        </a>

                        <a href="{{ route('products.create') }}" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-plus me-1"></i> Tambah
                        </a>
                    </div>

                </div>

                {{-- modal --}}
                <div wire:ignore.self class="modal fade" id="importModal" tabindex="-1"
                    aria-labelledby="importModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title mb-1" id="importModalLabel">Import dari Excel</h5>
                                    <p class="text-muted small mb-0">
                                        Pastikan format sesuai. Unduh template
                                        <a href="{{ asset('assets/templates/produk_import_template.xlsx') }}"
                                            class="text-primary text-decoration-underline">
                                            di sini
                                        </a>.
                                    </p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>


                            <div class="modal-body">

                                <form action="{{ route('product.import') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls">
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

                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Merk</th>
                                <th>Category</th>
                                <th>Stock Pcs</th>
                                <th>Stock Cly</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->merk->code }}</td>
                                    <td>{{ $product->merk->name ?? '-' }}</td>
                                    <td>{{ $product->merk->category ?? '-' }}</td>
                                    <td>{{ $product->stock_pcs ?? '-' }}</td>
                                    <td>{{ $product->stock_cly ?? '-' }}</td>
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
                                        <form action="{{ route('products.destroy', $product->id) }}"
                                            class="delete-form" method="POST">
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
