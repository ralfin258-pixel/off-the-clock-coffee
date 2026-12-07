
@extends('layout')

@section('title', 'Menu Kopi')

@section('content')
<section class="container py-5">
    <div class="text-center mb-5">
        <p class="text-uppercase fw-bold"
           style="color:#9b6b43; letter-spacing:2px;">
            Our Signature Drinks
        </p>
        <h1 class="display-5 fw-bold">Discover Our Menu</h1>
        <p>Nikmati minuman favorit untuk menemani waktu istirahatmu.</p>
    </div>

    <div class="row g-4">
        @forelse ($menus as $menu)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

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

                    <img
                        src="{{ $gambarUrl }}"
                        class="card-img-top"
                        alt="{{ $menu->nama_menu }}"
                        style="height:220px; object-fit:cover;"
                        loading="lazy">

                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge align-self-start mb-2"
                              style="background-color:#eee0d0; color:#62432f;">
                            {{ $menu->kategori }}
                        </span>

                        <h5 class="card-title fw-bold">
                            {{ $menu->nama_menu }}
                        </h5>

                        <p class="text-secondary small">
                            {{ $menu->deskripsi }}
                        </p>

                        <p class="small mb-2">
                            Ukuran: {{ $menu->ukuran }}
                        </p>

                        <p class="small mb-3">
                            Status: {{ $menu->status }}
                        </p>

                        <div class="mt-auto">
                            <h5 class="fw-bold mb-0"
                                style="color:#805536;">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada menu yang tersedia.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
