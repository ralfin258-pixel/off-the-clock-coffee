@extends('layout')

@section('title', 'Login Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 65vh;">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Admin Login</h3>
                        <p class="text-muted mb-0">
                            Off the Clock Coffee
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="/login" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                Password
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-dark w-100 py-2"
                            style="background-color: #35251e;"
                        >
                            Login
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="/" class="text-decoration-none"
                           style="color: #35251e;">
                            Kembali ke Website
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
