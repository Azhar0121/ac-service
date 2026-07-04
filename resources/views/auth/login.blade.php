@extends('layouts.app')

@section('content')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card auth-card">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="auth-left">
                                <span class="auth-badge">Selamat Datang</span>
                                <h2>Login ke akun Anda</h2>
                                <p>
                                    Masuk untuk melakukan booking servis AC,
                                    melihat riwayat pesanan,
                                    dan mengelola akun Anda.
                                </p>
                                <ul class="auth-benefits">
                                    <li><i class="bi bi-check-circle"></i> Layanan cepat dan terjadwal</li>
                                    <li><i class="bi bi-check-circle"></i> Pantau status booking</li>
                                    <li><i class="bi bi-check-circle"></i> Akses history layanan</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="auth-right">
                                <h3 class="auth-title">Login</h3>
                                <p class="auth-subtitle">Silakan masukkan email dan password Anda.</p>

                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login.authenticate') }}" novalidate>
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password</label>
                                        <div class="input-group">
                                            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                                            <button class="btn btn-outline-secondary password-toggle" type="button" onclick="togglePassword('password')" aria-label="Tampilkan password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember">
                                            Ingat saya
                                        </label>
                                    </div>

                                    <button class="btn btn-primary w-100">
                                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                                    </button>
                                </form>

                                <hr>

                                <p class="text-center mb-0">
                                    Belum punya akun?
                                    <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection