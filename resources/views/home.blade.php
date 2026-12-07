
@extends('layout')

@section('title', 'Beranda')

@section('content')
<section class="container py-5">
    <div class="row align-items-center g-5 py-lg-5">
        <div class="col-lg-6">
            <p class="text-uppercase fw-bold"
               style="letter-spacing: 3px; color: #9b6b43;">
                Your Time, Your Coffee
            </p>

            <h1 class="display-3 fw-bold mb-4">
                Leave Work Behind.<br>
                Enjoy Your Coffee.
            </h1>

            <p class="lead mb-4">
                Tempat untuk berhenti sejenak dari kesibukan,
                menikmati kopi berkualitas, dan mengisi kembali energi.
            </p>

            <a href="/menu-kopi"
               class="btn btn-lg text-white px-4"
               style="background-color: #6f4932;">
                Jelajahi Menu
            </a>
        </div>

        <div class="col-lg-6">
            <img
                src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1000"
                alt="Suasana kedai kopi"
                class="img-fluid rounded-4 shadow"
                style="width: 100%; height: 420px; object-fit: cover;">
        </div>
    </div>
</section>

<section class="container py-5 text-center">
    <h2 class="fw-bold mb-3">Your Everyday Escape</h2>
    <p class="mx-auto" style="max-width: 650px;">
        Off the Clock Coffee hadir untuk menemani waktu istirahatmu
        dengan pilihan kopi dan minuman favorit.
    </p>
</section>
@endsection
