@extends('layout')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 style="color: #35251e;">Detail Artikel</h2>
        <p class="text-muted">Informasi lengkap artikel</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 style="color: #35251e;">{{ $article->judul }}</h3>

            <div class="mb-3">
                <span class="badge bg-secondary">{{ $article->kategori }}</span>

                @if($article->status == 'Terbit')
                    <span class="badge bg-success">Terbit</span>
                @else
                    <span class="badge bg-secondary">Draft</span>
                @endif
            </div>

            @if($article->gambar)
                <img src="{{ asset(
                    str_starts_with($article->gambar, 'uploads/')
                        ? $article->gambar
                        : 'uploads/' . $article->gambar
                ) }}"
                     class="img-fluid rounded mb-4"
                     style="max-height: 350px;">
            @endif

            <h5>Ringkasan</h5>
            <p>{{ $article->ringkasan }}</p>

            <hr>

            <h5>Konten Artikel</h5>
            <p style="white-space: pre-line;">{{ $article->konten }}</p>

            <div class="mt-4">
                <a href="{{ route('admin.articles.edit', $article->id) }}"
                   class="btn btn-warning">
                    Edit Artikel
                </a>

                <a href="{{ route('admin.articles.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
