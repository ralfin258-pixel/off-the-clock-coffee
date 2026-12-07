
@extends('layout')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold" style="color: #35251e;">Edit Menu</h2>
        <p class="text-muted">Perbarui informasi menu Off the Clock Coffee</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.menus.update', $menu->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Menu</label>
                    <input type="text"
                           name="nama_menu"
                           class="form-control"
                           value="{{ old('nama_menu', $menu->nama_menu) }}"
                           required>
                    @error('nama_menu')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Coffee" {{ old('kategori', $menu->kategori) == 'Coffee' ? 'selected' : '' }}>Coffee</option>
                        <option value="Non-Coffee" {{ old('kategori', $menu->kategori) == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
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
                           value="{{ old('harga', $menu->harga) }}"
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
                              required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ukuran</label>
                    <select name="ukuran" class="form-select" required>
                        <option value="Regular" {{ old('ukuran', $menu->ukuran) == 'Regular' ? 'selected' : '' }}>Regular</option>
                        <option value="Large" {{ old('ukuran', $menu->ukuran) == 'Large' ? 'selected' : '' }}>Large</option>
                    </select>
                    @error('ukuran')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia" {{ old('status', $menu->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Habis" {{ old('status', $menu->status) == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>
                    @if($menu->gambar)
                        @php
                            $gambar = trim($menu->gambar);

                            if (str_starts_with($gambar, 'http')) {
                                $gambarUrl = $gambar;
                            } elseif (str_starts_with($gambar, 'uploads/')) {
                                $gambarUrl = asset($gambar);
                            } else {
                                $gambarUrl = asset('uploads/' . $gambar);
                            }
                        @endphp

                        <div class="mb-2">
                            <img src="{{ $gambarUrl }}"
                                 alt="{{ $menu->nama_menu }}"
                                 width="150"
                                 style="height: 120px; object-fit: cover; border-radius: 8px;">
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('gambar')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color: #35251e;">
                    Simpan Perubahan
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
