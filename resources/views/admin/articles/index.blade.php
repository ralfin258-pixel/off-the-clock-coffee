@extends('layout')

@section('title', 'Kelola Artikel')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 style="color: #35251e;">Kelola Artikel</h2>
            <p class="text-muted mb-0">Daftar artikel Off the Clock Coffee</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="/admin/dashboard"
               class="btn btn-outline-dark">
                ← Dashboard
            </a>

            <a href="{{ route('admin.articles.create') }}"
               class="btn text-white"
               style="background-color: #35251e;">
                + Tambah Artikel
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f3eb;">
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($article->gambar)
                                <img src="{{ asset(
                                    str_starts_with($article->gambar, 'uploads/')
                                        ? $article->gambar
                                        : 'uploads/' . $article->gambar
                                ) }}"
                                    width="65"
                                    height="50"
                                    style="object-fit: cover; border-radius: 6px;">
                            @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td>{{ $article->judul }}</td>
                            <td>{{ $article->kategori }}</td>

                            <td>
                                @if($article->status == 'Terbit')
                                    <span class="badge bg-success">Terbit</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.articles.show', $article->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>

                                <a href="{{ route('admin.articles.edit', $article->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
