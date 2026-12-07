@extends('layout')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold" style="color: #35251e;">Tambah Menu Baru</h2>
        <p class="text-muted">Tambahkan menu baru ke Off the Clock Coffee</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.menus.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Menu</label>
                    <input type="text"
                           name="nama_menu"
                           class="form-control"
                           value="{{ old('nama_menu') }}"
                           placeholder="Masukkan nama menu..."
                           required>
                    @error('nama_menu')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Coffee" {{ old('kategori') == 'Coffee' ? 'selected' : '' }}>Coffee</option>
                        <option value="Non-Coffee" {{ old('kategori') == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
                    </select>
                    @error('kategori')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number"
                           name="harga"
                           class="form-control"
                           value="{{ old('harga') }}"
                           placeholder="Rp 0"
                           min="0"
                           required>
                    @error('harga')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan deskripsi menu..."
                              required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ukuran</label>
                    <select name="ukuran" class="form-select" required>
                        <option value="">Pilih Ukuran</option>
                        <option value="Regular" {{ old('ukuran') == 'Regular' ? 'selected' : '' }}>Regular</option>
                        <option value="Large" {{ old('ukuran') == 'Large' ? 'selected' : '' }}>Large</option>
                    </select>
                    @error('ukuran')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Habis" {{ old('status') == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Gambar Menu</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp"
                           required>
                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('gambar')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color: #35251e;">
                    Simpan Menu
                </button>

                <a href="{{ route('admin.menus.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

            </form>
        </div>
    </div>
</div>
@endsection
