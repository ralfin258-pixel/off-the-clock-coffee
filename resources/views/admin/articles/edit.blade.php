@extends('layout')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 style="color: #35251e;">Edit Artikel</h2>
        <p class="text-muted">Perbarui informasi artikel Off the Clock Coffee</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.update', $article->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text" name="judul" class="form-control"
                           value="{{ old('judul', $article->judul) }}" required>
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control"
                           value="{{ old('kategori', $article->kategori) }}" required>
                    @error('kategori')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan Artikel</label>
                    <textarea name="ringkasan" class="form-control" rows="3" required>{{ old('ringkasan', $article->ringkasan) }}</textarea>
                    @error('ringkasan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konten Artikel</label>
                    <textarea name="konten" class="form-control" rows="7" required>{{ old('konten', $article->konten) }}</textarea>
                    @error('konten')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if($article->gambar)
                        <img src="{{ asset(
                            str_starts_with($article->gambar, 'uploads/')
                                ? $article->gambar
                                : 'uploads/' . $article->gambar
                        ) }}"
                             width="150"
                             class="rounded mb-2">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <input type="file" name="gambar" class="form-control mt-2"
                           accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Artikel</label>
                    <select name="status" class="form-select" required>
                        <option value="Draft" {{ old('status', $article->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Terbit" {{ old('status', $article->status) == 'Terbit' ? 'selected' : '' }}>Terbit</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn text-white"
                            style="background-color: #35251e;">
                        Simpan Perubahan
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
