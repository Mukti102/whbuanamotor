<x-app-layout>
    <x-slot:title>
        Data Pengguna
    </x-slot>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Pengguna</h3>
                    <p class="text-subtitle text-muted">Data Pengguna</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Pengguna</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Data Pengguna</h5>
                    </div>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
                        + Tambah
                    </button>
                </div>

                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Hak Akses</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        @if ($user->role == 'admin')
                                            <span class="badge bg-info">Admin</span>
                                        @else
                                            <span class="badge bg-success">Karyawan</span>
                                        @endif
                                    </td>
                                    <td class="d-flex">
                                        <button type="button" class="btn me-2 btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#viewUserModal{{ $user->id }}">
                                            <i class="fa-solid fa-eye" style="color: white"></i>
                                        </button>
                                        <button type="button" class="btn me-2 btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $user->id }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <form action="{{ route('users.destroy', $user->id) }}" class="delete-form"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger ">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Modal Edit User -->
                                <div class="modal fade" id="modalEditUser{{ $user->id }}" tabindex="-1"
                                    aria-labelledby="modalEditUserLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('users.update', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditUserLabel{{ $user->id }}">
                                                        Edit Pengguna</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ $user->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Username</label>
                                                        <input type="text" value="{{ $user->username }}"
                                                            class="form-control" name="username" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email"
                                                            value="{{ $user->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">No. HP</label>
                                                        <input type="text" class="form-control" name="phone"
                                                            value="{{ $user->phone }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Password <small>(isi jika ingin
                                                                diganti)</small></label>
                                                        <input type="password" class="form-control" name="password">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Hak Akses</label>
                                                        <select name="role" id="" class="form-control">
                                                            <option value="" selected disabled>Pilih Hak Akses
                                                            </option>
                                                            <option {{ $user->role == 'admin' ? "selected" : '' }} value="admin">Admin</option>
                                                            <option {{ $user->role == 'user' ? "selected" : '' }} value="user">Karyawan</option>
                                                        </select>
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

                                {{-- modal view --}}
                                <div class="modal fade" id="viewUserModal{{ $user->id }}" tabindex="-1"
                                    aria-labelledby="viewUserLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-3 shadow">
                                            <div class="modal-header bg-primary">
                                                <h5 class="modal-title" style="color: white"
                                                    id="viewUserLabel{{ $user->id }}">Detail
                                                    User</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">

                                                <div class="d-flex flex-column align-items-center mb-3">
                                                    @if ($user->profile)
                                                        <img src="{{ asset('storage/' . $user->profile) }}"
                                                            alt="Profile" class="rounded-circle mb-2" width="100"
                                                            height="100">
                                                    @else
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}"
                                                            alt="Profile" class="rounded-circle mb-2" width="100"
                                                            height="100">
                                                    @endif
                                                    <h5 class="fw-bold">{{ $user->name }}</h5>
                                                </div>

                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item"><strong>Nama:</strong>
                                                        {{ $user->name }}</li>
                                                    <li class="list-group-item"><strong>Username:</strong>
                                                        {{ $user->username }}</li>
                                                    <li class="list-group-item"><strong>Email:</strong>
                                                        {{ $user->email }}</li>
                                                    <li class="list-group-item"><strong>Phone:</strong>
                                                        {{ $user->phone ?? '-' }}</li>
                                                    <li class="list-group-item"><strong>Role:</strong>
                                                        {{ ucfirst($user->role) }}</li>
                                                </ul>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <td>Tidak Ada Data</td>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Tambah User -->
            <div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('users.store') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalAddUserLabel">Tambah Pengguna</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">No. HP</label>
                                    <input type="text" class="form-control" name="phone">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hak Akses</label>
                                    <select name="role" id="" class="form-control">
                                        <option value="" selected disabled>Pilih Hak Akses</option>
                                        <option value="admin">Admin</option>
                                        <option value="user">Karyawan</option>
                                    </select>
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
</x-app-layout>
