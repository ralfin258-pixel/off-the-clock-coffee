@extends('layout')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 style="color: #35251e;">Tambah Artikel</h2>
        <p class="text-muted">Tambahkan artikel baru Off the Clock Coffee</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul artikel"
                           required>
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text"
                           name="kategori"
                           class="form-control"
                           value="{{ old('kategori') }}"
                           placeholder="Masukkan kategori artikel"
                           required>
                    @error('kategori')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan Artikel</label>
                    <textarea name="ringkasan"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan ringkasan artikel"
                              required>{{ old('ringkasan') }}</textarea>
                    @error('ringkasan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konten Artikel</label>
                    <textarea name="konten"
                              class="form-control"
                              rows="7"
                              placeholder="Masukkan konten artikel"
                              required>{{ old('konten') }}</textarea>
                    @error('konten')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Artikel</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">
                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Artikel</label>
                    <select name="status" class="form-select" required>
                        <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Terbit" {{ old('status') == 'Terbit' ? 'selected' : '' }}>Terbit</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn text-white"
                            style="background-color: #35251e;">
                        Simpan Artikel
                    </button>

                    <a href="{{ route('admin.articles.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
