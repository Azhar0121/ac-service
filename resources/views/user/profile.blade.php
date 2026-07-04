@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold mb-0">Edit Profil</h2>

            <a href="{{ route('user.dashboard') }}"
                class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i> Dashboard

            </a>

        </div>

        @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

        @endif

        <div class="row g-4">

            {{-- Form Profil --}}

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white">

                        <strong>Informasi Profil</strong>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('user.profile.update') }}" method="POST">

                            @csrf

                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">Nama <span class="text-danger">*</span></label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Email <span class="text-danger">*</span></label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                    required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Nomor HP</label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $user->phone) }}">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">Alamat</label>

                                <textarea
                                    name="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    rows="3">{{ old('address', $user->address) }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <button class="btn btn-primary">

                                <i class="bi bi-check-lg me-1"></i> Simpan Profil

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            {{-- Form Ubah Password --}}

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white">

                        <strong>Ubah Password</strong>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('user.profile.password') }}" method="POST">

                            @csrf

                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">Password Lama <span class="text-danger">*</span></label>

                                <input
                                    type="password"
                                    name="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror"
                                    required>

                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Password Baru <span class="text-danger">*</span></label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    required>

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    required>

                            </div>

                            <button class="btn btn-warning">

                                <i class="bi bi-key me-1"></i> Ubah Password

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
