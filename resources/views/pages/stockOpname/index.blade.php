<x-app-layout>
    <x-slot:title>
        Data Stock Opname
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Stock Opname</h3>
                    <p class="text-subtitle text-muted">Data Stock Opname Barang</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Stock Opname</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Data Stock Opname</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalStockOpname">
                        + Tambah
                    </button>
                </div>

                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Tanggal</th>
                                <th>Qty Sistem</th>
                                <th>Qty Aktual</th>
                                <th>Selisih</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stockOpnames as $opname)
                                <tr>
                                    <td>{{ $opname->product->name }}</td>
                                    <td>{{ $opname->date }}</td>
                                    <td>{{ $opname->system_quantity }}</td>
                                    <td>{{ $opname->actual_quantity }}</td>
                                    <td class="{{ $opname->difference < 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $opname->difference }}
                                    </td>
                                    <td>{{ $opname->notes ?? '-' }}</td>
                                    <td class="d-flex">
                                        {{-- View --}}
                                        <button type="button" class="btn me-2 btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#viewOpnameModal{{ $opname->id }}">
                                            <i class="fa-solid fa-eye text-white"></i>
                                        </button>
                                        {{-- Edit --}}
                                        <button type="button" class="btn me-2 btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#modalEditOpname{{ $opname->id }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        {{-- Delete --}}
                                        <form action="{{ route('stock_opnames.destroy', $opname->id) }}" method="POST"
                                            class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Modal View --}}
                                <div class="modal fade" id="viewOpnameModal{{ $opname->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-3 shadow">
                                            <div class="modal-header bg-primary">
                                                <h5 class="modal-title text-white">Detail Stock Opname</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item"><strong>Produk:</strong>
                                                        {{ $opname->product->name }}</li>
                                                    <li class="list-group-item"><strong>Tanggal:</strong>
                                                        {{ $opname->date }}</li>
                                                    <li class="list-group-item"><strong>Qty Sistem:</strong>
                                                        {{ $opname->system_quantity }}</li>
                                                    <li class="list-group-item"><strong>Qty Aktual:</strong>
                                                        {{ $opname->actual_quantity }}</li>
                                                    <li class="list-group-item"><strong>Selisih:</strong>
                                                        {{ $opname->difference }}</li>
                                                    <li class="list-group-item"><strong>Catatan:</strong>
                                                        {{ $opname->notes ?? '-' }}</li>
                                                </ul>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Modal Edit --}}
                                <div class="modal fade" id="modalEditOpname{{ $opname->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('stock_opnames.update', $opname->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Stock Opname</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Produk</label>
                                                        <select class="form-select" name="product_id" required>
                                                            @foreach ($products as $product)
                                                                <option value="{{ $product->id }}"
                                                                    {{ $opname->product_id == $product->id ? 'selected' : '' }}>
                                                                    {{ $product->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal</label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ $opname->date }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Qty Sistem</label>
                                                        <input type="number" class="form-control"
                                                            name="system_quantity" readonly
                                                            value="{{ $opname->system_quantity }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Qty Aktual</label>
                                                        <input type="number" class="form-control"
                                                            name="actual_quantity"
                                                            value="{{ $opname->actual_quantity }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Catatan</label>
                                                        <textarea class="form-control" name="notes" rows="3">{{ $opname->notes }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-warning">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Modal Tambah --}}
            <div class="modal fade" id="modalStockOpname" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('stock_opnames.store') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Stock Opname</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Produk</label>
                                    <select class="form-select" name="product_id" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" name="date" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Qty Sistem</label>
                                    <input type="number" class="form-control" name="system_quantity" readonly required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Qty Aktual</label>
                                    <input type="number" class="form-control" name="actual_quantity" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Catatan</label>
                                    <textarea class="form-control" name="notes" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const products = @json($products);

            const productSelects = document.querySelectorAll("select[name='product_id']");

            productSelects.forEach(select => {
                select.addEventListener("change", function() {
                    const productId = this.value;
                    const form = this.closest("form");
                    const systemQtyInput = form.querySelector("input[name='system_quantity']");

                    if (productId) {
                        const product = products.find(p => p.id == productId);
                        systemQtyInput.value = product ? product.stock : 0;
                    } else {
                        systemQtyInput.value = "";
                    }
                });
            });
        });
    </script>

</x-app-layout>
