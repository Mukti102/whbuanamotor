<x-app-layout>
    <x-slot:title>
        Tambah Product
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Tambah Product</h3>
                    <p class="text-subtitle text-muted">Tambah Data Product</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Product</a></li>
                            <li class="breadcrumb-item active" aria-current="page">/Tambah Product</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <form class="card" action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Tambah Data Product</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-6 ">
                            <label for="code" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="code" name="code" required>
                            {{-- error --}}
                            @error('code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="name" class="form-label">Merk</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            {{-- error --}}
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id" required
                                aria-label="Default select example">
                                <option selected disabled>Pilih Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            {{-- error --}}
                            @error('category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="stock_pcs" class="form-label">Stok PCS</label>
                            <input type="number" class="form-control" id="stock_pcs" name="stock_pcs" required>
                            {{-- error --}}
                            @error('stock_pcs')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="stock_cly" class="form-label">Stok Cly</label>
                            <input type="number" class="form-control" id="stock_cly" name="stock_cly" required>
                            {{-- error --}}
                            @error('stock_cly')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select class="form-select" id="supplier_id" name="supplier_id" required
                                aria-label="Default select example">
                                <option selected disabled>Pilih Supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            {{-- error --}}
                            @error('supplier_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer justify-content-end d-flex">
                    <button type="submit" class="btn me-2 btn-primary">Simpan</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
        </section>
    </div>
</x-app-layout>
