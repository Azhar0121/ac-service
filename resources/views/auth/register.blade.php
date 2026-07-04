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
                                <span class="auth-badge">Buat Akun</span>
                                <h2>Daftar sekarang</h2>
                                <p>
                                    Booking servis AC jadi lebih cepat, aman, dan mudah dilacak.
                                </p>
                                <ul class="auth-benefits">
                                    <li><i class="bi bi-check-circle"></i> Riwayat booking tersimpan</li>
                                    <li><i class="bi bi-check-circle"></i> Notifikasi status pengerjaan</li>
                                    <li><i class="bi bi-check-circle"></i> Proses booking lebih praktis</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="auth-right">
                                <h3 class="auth-title">Daftar Akun</h3>
                                <p class="auth-subtitle">Isi data berikut untuk memulai layanan kami.</p>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register.store') }}" novalidate>
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="name">Nama Lengkap</label>
                                            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                                            @error('name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="email">Email</label>
                                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                                            @error('email')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="phone">Nomor HP</label>
                                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required autocomplete="tel">
                                            @error('phone')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="password">Password</label>
                                            <div class="input-group">
                                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                                                <button class="btn btn-outline-secondary password-toggle" type="button" onclick="togglePassword('password')" aria-label="Tampilkan password">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-3">
                                            <label class="form-label" for="address">Alamat</label>
                                            <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 mb-4">
                                            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                                            <div class="input-group">
                                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                                                <button class="btn btn-outline-secondary password-toggle" type="button" onclick="togglePassword('password_confirmation')" aria-label="Tampilkan password">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <button class="btn btn-primary w-100">
                                        <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
                                    </button>
                                </form>

                                <hr>

                                <p class="text-center mb-0">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}" class="auth-link">Login di sini</a>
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