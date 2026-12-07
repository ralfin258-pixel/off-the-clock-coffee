@extends('layout')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 style="color: #35251e;">Profil Perusahaan</h2>
            <p class="text-muted mb-0">Kelola informasi Off the Clock Coffee</p>
        </div>

        <a href="/admin/dashboard" class="btn btn-outline-dark">
            ← Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.company-profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan', $profile?->nama_perusahaan) }}"
                           required>
                    @error('nama_perusahaan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline"
                           class="form-control"
                           value="{{ old('tagline', $profile?->tagline) }}"
                           placeholder="Contoh: Take a Break, Enjoy Your Coffee">
                    @error('tagline')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tentang Perusahaan</label>
                    <textarea name="tentang" class="form-control"
                              rows="4" required>{{ old('tentang', $profile?->tentang) }}</textarea>
                    @error('tentang')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Visi</label>
                    <textarea name="visi" class="form-control"
                              rows="3">{{ old('visi', $profile?->visi) }}</textarea>
                    @error('visi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Misi</label>
                    <textarea name="misi" class="form-control"
                              rows="4">{{ old('misi', $profile?->misi) }}</textarea>
                    @error('misi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat"
                           class="form-control"
                           value="{{ old('alamat', $profile?->alamat) }}">
                    @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email', $profile?->email) }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon"
                               class="form-control"
                               value="{{ old('telepon', $profile?->telepon) }}">
                        @error('telepon')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Gambar Perusahaan</label>

                    @if($profile?->gambar)
                        <div class="mb-2">
                            <img src="{{ asset(
                                str_starts_with($profile->gambar, 'uploads/')
                                    ? $profile->gambar
                                    : 'uploads/' . $profile->gambar
                            ) }}"
                                width="180"
                                class="rounded">
                        </div>
                    @endif

                    <input type="file" name="gambar"
                           class="form-control" accept="image/*">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn text-white"
                        style="background-color: #35251e;">
                    Simpan Profil
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
