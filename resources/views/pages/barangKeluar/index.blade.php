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
                        <a href="{{ route('stock_outs.print.pdf') }}" target="_blank" class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-file-pdf me-1"></i> Print PDF
                        </a>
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
                                <th>Tujuan</th>
                                <th>Nama Staff/Admin</th>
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
                                    <td>{{ $stockOut->costumer_name ?? '-' }}</td>
                                    <td>{{ $stockOut->user->name ?? '-' }}</td>
                                    <td class="d-flex">
                                        {{-- <button type="button" class="btn me-2 btn-sm btn-info btn-detail"
                                            data-bs-toggle="modal" data-bs-target="#detailModal"
                                            data-product="{{ $stockOut->product->name }}"
                                            data-quantity="{{ $stockOut->quantity }}"
                                            data-date="{{ $stockOut->date ? \Carbon\Carbon::parse($stockOut->date)->translatedFormat('d F Y') : '-' }}"
                                            data-destination="{{ $stockOut->destination ?? '-' }}"
                                            data-user="{{ $stockOut->user->name ?? '-' }}"
                                            data-note="{{ $stockOut->note ?? '-' }}">
                                            <i class="fa-solid fa-eye text-white"></i>
                                        </button> --}}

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

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Barang Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Barang</th>
                            <td id="detailProduct"></td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td id="detailQuantity"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Keluar</th>
                            <td id="detailDate"></td>
                        </tr>
                        <tr>
                            <th>Tujuan</th>
                            <td id="detailDestination"></td>
                        </tr>
                        <tr>
                            <th>Staff/Admin</th>
                            <td id="detailUser"></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td id="detailNote"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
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
