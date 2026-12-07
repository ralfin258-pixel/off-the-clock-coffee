@extends('layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Admin</h2>
            <p class="text-muted mb-0">
                Selamat datang, {{ session('admin_name') }}!
            </p>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-dark">
                Logout
            </button>
        </form>
    </div>

    <div class="row g-4">

        {{-- Kelola Menu --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Menu Kopi</p>
                    <h2 class="fw-bold">{{ $totalMenu }}</h2>
                    <a href="{{ route('admin.menus.index') }}"
                       class="text-decoration-none"
                       style="color: #35251e;">
                        Kelola Menu →
                    </a>
                </div>
            </div>
        </div>

        {{-- Kelola Artikel --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Konten Website</p>
                    <h4 class="fw-bold">Artikel</h4>
                    <p class="text-muted">
                        Kelola berita dan informasi seputar kopi.
                    </p>
                    <a href="{{ route('admin.articles.index') }}"
                       class="text-decoration-none"
                       style="color: #35251e;">
                        Kelola Artikel →
                    </a>
                </div>
            </div>
        </div>

        {{-- Kelola Company Profile --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Informasi Perusahaan</p>
                    <h4 class="fw-bold">Company Profile</h4>
                    <p class="text-muted">
                        Atur informasi, visi, misi, dan identitas perusahaan.
                    </p>
                    <a href="{{ route('admin.company-profile.index') }}"
                       class="text-decoration-none"
                       style="color: #35251e;">
                        Kelola Profil →
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
