@extends('layout')

@section('title', $article->judul)

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('articles.index') }}"
           class="text-decoration-none"
           style="color: #35251e;">
            ← Kembali ke Artikel
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="mb-4">
                <span class="badge text-white mb-3"
                      style="background-color: #8b624b;">
                    {{ $article->kategori }}
                </span>

                <h1 class="fw-bold mb-3"
                    style="color: #35251e;">
                    {{ $article->judul }}
                </h1>

                <small class="text-muted">
                    Dipublikasikan pada
                    {{ $article->created_at->format('d F Y') }}
                </small>
            </div>

            @if ($article->gambar)
                <img src="{{ asset(
                    str_starts_with($article->gambar, 'uploads/')
                        ? $article->gambar
                        : 'uploads/' . $article->gambar
                ) }}"
                     alt="{{ $article->judul }}"
                     class="img-fluid rounded-3 w-100 mb-4"
                     style="max-height: 450px; object-fit: cover;">
            @endif

            <div class="p-4 rounded-3 mb-4"
                 style="background-color: #eee5d9;">
                <p class="mb-0 fw-semibold"
                   style="color: #35251e;">
                    {{ $article->ringkasan }}
                </p>
            </div>

            <div style="color: #51443b; line-height: 1.9; white-space: pre-line;">
                {{ $article->konten }}
            </div>

            <div class="mt-5">
                <a href="{{ route('articles.index') }}"
                   class="btn text-white"
                   style="background-color: #35251e;">
                    ← Kembali ke Artikel
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
