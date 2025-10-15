<x-app-layout>
    <x-slot:title>
        Data Barang Keluar
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Barang Keluar</h3>
                    <p class="text-subtitle text-muted">Data Barang Keluar</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Barang Keluar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Data Barang Keluar</h5>
                    <div class="d-flex gap-2">

                        <a href="{{ route('stock_outs.create') }}" class="btn btn-sm btn-primary">
                            + Tambah
                        </a>

                    </div>
                </div>

                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Tanggal Keluar</th>
                                <th>Total Cly</th>
                                <th>Total Pcs</th>
                                <th>Merk</th>
                                <th>Nama Staff/Admin</th>
                                <th>Note</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stockOuts as $stockOut)
                                <tr>
                                    <td>{{ $stockOut->date ? \Carbon\Carbon::parse($stockOut->date)->translatedFormat('d F Y') : '-' }}
                                    </td>
                                    <td>{{ $stockOut->total_cly ?? '-' }}</td>
                                    <td>{{ $stockOut->total_pcs ?? '-' }}</td>
                                    <td>{{ $stockOut->merk->name ?? '-' }}</td>
                                    <td>{{ $stockOut->user->name ?? '-' }}</td>
                                    <td>{{ $stockOut->note ?? '-' }}</td>
                                    <td class="d-flex">
                                        <a href="{{ route('stock_outs.print.pdf', $stockOut->id) }}" target="_blank"
                                            class="btn btn-sm btn-primary me-2">
                                            <i class="fa-solid fa-file-pdf me-1"></i> 
                                        </a>
                                        <a href="{{ route('stock_outs.edit', $stockOut->id) }}"
                                            class="btn me-2 btn-sm btn-warning">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('stock_outs.destroy', $stockOut->id) }}"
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


    <!-- Script untuk isi data ke modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const detailButtons = document.querySelectorAll('.btn-detail');
            detailButtons.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('detailProduct').textContent = this.dataset.product;
                    document.getElementById('detailQuantity').textContent = this.dataset.quantity;
                    document.getElementById('detailDate').textContent = this.dataset.date;
                    document.getElementById('detailDestination').textContent = this.dataset
                        .destination;
                    document.getElementById('detailUser').textContent = this.dataset.user;
                    document.getElementById('detailNote').textContent = this.dataset.note;
                });
            });
        });
    </script>
</x-app-layout>
