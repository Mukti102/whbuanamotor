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
            <form class="card" action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Edit Data Product</h5>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="code" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="code" name="code" 
                                value="{{ old('code', $product->code) }}" required>
                        </div>
                        <div class="mb-3 col-6">
                            <label for="name" class="form-label">Merk</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                value="{{ old('name', $product->name) }}" required>
                                {{-- error --}}
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option disabled>Pilih Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- error --}}
                            @error('category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3 col-6">
                            <label for="stock_pcs" class="form-label">Stok Pcs</label>
                            <input type="number" class="form-control" id="stock_pcs" name="stock_pcs" 
                                value="{{ old('stock_pcs', $product->stock) }}" required>
                                {{-- error --}}
                                @error('stock_pcs')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="stock_cly" class="form-label">Stok Cly</label>
                            <input type="number" class="form-control" id="stock_cly" name="stock_cly" 
                                value="{{ old('stock_cly', $product->stock) }}" required>
                                {{-- error --}}
                                @error('stock_cly')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="mb-3 col-6">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select class="form-select" id="supplier_id" name="supplier_id" required>
                                <option disabled>Pilih Supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" 
                                        {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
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
                    <button type="submit" class="btn me-2 btn-primary">Update</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
