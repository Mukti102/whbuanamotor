<x-app-layout>
    <x-slot:title>
        Setting
    </x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Setting</h3>
                    <p class="text-subtitle text-muted">Setting Pages</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Setting</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <form class="section" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pengaturan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Nama Company -->
                        <div class="mb-3 col-md-6">
                            <label for="site_name" class="form-label">Nama Company</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3 col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" required>
                        </div>

                        <!-- No. Telepon -->
                        <div class="mb-3 col-md-6">
                            <label for="phone" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}">
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3 col-md-6">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>

                        <!-- Logo -->
                        <div class="mb-3 col-md-6">
                            <label for="logo" class="form-label">Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo">
                            @if(!empty($settings['logo']))
                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="img-thumbnail mt-2" width="100">
                            @endif
                        </div>

                        <!-- Favicon -->
                        <div class="mb-3 col-md-6">
                            <label for="favicon" class="form-label">Favicon</label>
                            <input type="file" class="form-control" id="favicon" name="favicon">
                            @if(!empty($settings['favicon']))
                                <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Favicon" class="img-thumbnail mt-2" width="50">
                            @endif
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3 col-12">
                            <label for="description" class="form-label">Deskripsi / Tagline</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $settings['description'] ?? '') }}</textarea>
                        </div>


                    </div>
                </div>
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
