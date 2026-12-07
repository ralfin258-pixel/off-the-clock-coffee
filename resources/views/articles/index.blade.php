@extends('layout')

@section('title', 'Artikel')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #35251e;">
            Cerita Seputar Kopi
        </h1>
        <p class="text-muted">
            Temukan informasi, inspirasi, dan cerita menarik dari dunia kopi.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">

                    @if ($article->gambar)
                        <img src="{{ asset(
                            str_starts_with($article->gambar, 'uploads/')
                                ? $article->gambar
                                : 'uploads/' . $article->gambar
                        ) }}"
                             class="card-img-top"
                             alt="{{ $article->judul }}"
                             style="height: 220px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height: 220px; background-color: #e8ded1;">
                            <span class="text-muted">Tidak ada gambar</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column p-4">

                        <small class="mb-2"
                               style="color: #8b624b;">
                            {{ $article->kategori }}
                        </small>

                        <h5 class="fw-bold"
                            style="color: #35251e;">
                            {{ $article->judul }}
                        </h5>

                        <p class="text-muted">
                            {{ $article->ringkasan }}
                        </p>

                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="btn text-white mt-auto"
                           style="background-color: #35251e;">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>
            </div>
        @empty

            <div class="col-12 text-center py-5">
                <h5 style="color: #35251e;">
                    Belum Ada Artikel
                </h5>
                <p class="text-muted">
                    Artikel terbaru akan segera hadir.
                </p>
            </div>

        @endforelse

    </div>
</div>
@endsection
