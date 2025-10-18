<x-app-layout>
    <x-slot:title>
        Log Activity
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Log Aktifitas</h3>
                    <p class="text-subtitle text-muted">Log Activity</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Log Activity</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Log Aktifitas</h5>
                    <form action="{{route('logs.clear')}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Clear
                        </button>
                    </form>
                </div>


                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Deskripsi</th>
                                <th>Ip Address</th>
                                <th>Created At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td>{{ $log->user->name }}</td>
                                    <td>{{ $log->action ?? '-' }}</td>
                                    <td>{{ $log->Description ?? '-' }}</td>
                                    <td>{{ $log->ip_address ?? '-' }}</td>
                                    <td>{{ $log->created_at ?? '-' }}</td>
                                    <td class="d-flex">

                                        {{-- Delete --}}
                                        <form action="{{ route('logs.destroy', $log->id) }}" class="delete-form"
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
