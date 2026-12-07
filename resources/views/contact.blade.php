
@extends('layout')

@section('title', 'Kontak')

@section('content')
<section class="container py-5">
    <div class="text-center mb-5">
        <p class="text-uppercase fw-bold"
           style="color:#9b6b43; letter-spacing:2px;">
            Get In Touch
        </p>
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p>Temukan informasi Off the Clock Coffee di sini.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <h4>Alamat</h4>
                    <p class="mb-0">
                    Gjáarvegur, Gjógv, Faroe Islands                    
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <h4>Telepon</h4>
                    <p class="mb-0">0881-0244-16575</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <h4>Jam Operasional</h4>
                    <p class="mb-0">Senin–Minggu, 09.00–22.00</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
