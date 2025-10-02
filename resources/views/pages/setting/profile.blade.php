<x-app-layout>
    <x-slot:title>
        Profile
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Profile</h3>
                    <p class="text-subtitle text-muted">Profile Pages</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="section">
            <form enctype="multipart/form-data" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Edit Profile</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Foto Profil -->
                            <div class="mb-3 col-md-12 text-center">
                                @if(Auth::user()->profile)
                                    <img src="{{ asset('storage/' . Auth::user()->profile) }}" 
                                         alt="Profile Picture" class="rounded-circle mb-3" width="120">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" 
                                         alt="Profile Picture" class="rounded-circle mb-3" width="120">
                                @endif
                            </div>
                            
                            <!-- Nama -->
                            <div class="mb-3 col-md-6">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" 
                                name="name" value="{{ old('name', Auth::user()->name) }}" required>
                            </div>
                            
                            <!-- Username -->
                            <div class="mb-3 col-md-6">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" 
                                       name="username" value="{{ old('username', Auth::user()->username) }}" required>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="mb-3 col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" 
                                        name="email" value="{{ old('email', Auth::user()->email) }}" required>
                                    </div>

                            <!-- Password -->
                            <div class="mb-3 col-md-6">
                                <label for="password" class="form-label">Password (Kosongkan jika tidak diganti)</label>
                                <input type="password" class="form-control" id="password" name="password">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="profile" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control mt-2" name="profile">
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
