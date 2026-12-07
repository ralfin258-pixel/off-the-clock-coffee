@extends('layout')

@section('title', 'Tentang Kami')

@section('content')
<section class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            @if($profile && $profile->gambar)
                <img
                    src="{{ asset(
                        str_starts_with($profile->gambar, 'uploads/')
                            ? $profile->gambar
                            : 'uploads/' . $companyProfile->gambar
                    ) }}"
                    alt="{{ $profile->nama_perusahaan }}"
                    class="img-fluid rounded-4 shadow"
                    style="width:100%; height:380px; object-fit:cover;">
            @else
                <img
                    src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=900"
                    alt="Barista sedang menyiapkan kopi"
                    class="img-fluid rounded-4 shadow"
                    style="width:100%; height:380px; object-fit:cover;">
            @endif
        </div>

        <div class="col-lg-6">
            <p class="text-uppercase fw-bold"
               style="color:#9b6b43; letter-spacing:2px;">
                Our Story
            </p>

            <h1 class="fw-bold mb-3">
                {{ $profile?->nama_perusahaan ?? 'Tentang Off the Clock Coffee' }}
            </h1>

            @if($profile?->tagline)
                <h5 class="fw-semibold mb-4" style="color:#9b6b43;">
                    {{ $profile->tagline }}
                </h5>
            @endif

            <p>
                {{ $profile?->tentang ?? 'Off the Clock Coffee menghadirkan tempat nyaman untuk menikmati kopi dan beristirahat dari kesibukan sehari-hari.' }}
            </p>

            @if($profile?->visi)
                <h5 class="fw-bold mt-4">Visi Kami</h5>
                <p>{{ $profile->visi }}</p>
            @endif

            @if($profile?->misi)
                <h5 class="fw-bold mt-4">Misi Kami</h5>
                <p>{{ $profile->misi }}</p>
            @endif

            <p class="fw-bold">
                Take a break. Enjoy your moment.
            </p>
        </div>
    </div>
</section>
@endsection
