@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<section class="py-5">

    <div class="container">

        @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

        @endif

        @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

        @endif

        <h2 class="fw-bold mb-2">

            Halo, {{ $user->name }}! 👋

        </h2>

        <p class="text-muted mb-4">

            Selamat datang di dashboard Anda.

        </p>

        {{-- Statistik --}}

        <div class="row g-4 mb-5">

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <i class="bi bi-calendar-check fs-1 text-primary"></i>

                        <h3 class="fw-bold mt-2">{{ $statistics['total_booking'] }}</h3>

                        <p class="text-muted mb-0">Total Booking</p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <i class="bi bi-hourglass-split fs-1 text-warning"></i>

                        <h3 class="fw-bold mt-2">{{ $statistics['pending'] }}</h3>

                        <p class="text-muted mb-0">Pending</p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <i class="bi bi-gear-wide-connected fs-1 text-info"></i>

                        <h3 class="fw-bold mt-2">{{ $statistics['diproses'] }}</h3>

                        <p class="text-muted mb-0">Diproses</p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center">

                        <i class="bi bi-check-circle fs-1 text-success"></i>

                        <h3 class="fw-bold mt-2">{{ $statistics['selesai'] }}</h3>

                        <p class="text-muted mb-0">Selesai</p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Menu Cepat --}}

        <div class="row g-4 mb-5">

            <div class="col-lg-4 col-md-6">

                <a href="{{ route('user.bookings.index') }}" class="text-decoration-none">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center py-4">

                            <i class="bi bi-list-check fs-1 text-primary"></i>

                            <h5 class="fw-semibold mt-3 text-dark">Riwayat Booking</h5>

                            <p class="text-muted mb-0">Lihat semua riwayat booking Anda</p>

                        </div>

                    </div>

                </a>

            </div>

            <div class="col-lg-4 col-md-6">

                <a href="{{ route('user.profile.edit') }}" class="text-decoration-none">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center py-4">

                            <i class="bi bi-person-gear fs-1 text-primary"></i>

                            <h5 class="fw-semibold mt-3 text-dark">Edit Profil</h5>

                            <p class="text-muted mb-0">Perbarui data diri Anda</p>

                        </div>

                    </div>

                </a>

            </div>

            <div class="col-lg-4 col-md-6">

                <a href="{{ route('services') }}" class="text-decoration-none">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center py-4">

                            <i class="bi bi-tools fs-1 text-primary"></i>

                            <h5 class="fw-semibold mt-3 text-dark">Pesan Layanan</h5>

                            <p class="text-muted mb-0">Booking layanan servis AC baru</p>

                        </div>

                    </div>

                </a>

            </div>

        </div>

        {{-- Booking Terbaru --}}

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <strong>Booking Terbaru</strong>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Kode</th>

                            <th>Layanan</th>

                            <th>Tanggal</th>

                            <th>Status</th>

                            <th></th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($latestBookings as $booking)

                        <tr>

                            <td>

                                <strong>{{ $booking->booking_code }}</strong>

                            </td>

                            <td>{{ $booking->service->name ?? '-' }}</td>

                            <td>{{ $booking->booking_date->format('d M Y') }}</td>

                            <td>

                                @include('partials.status-badge', ['status' => $booking->status])

                            </td>

                            <td>

                                <a href="{{ route('user.bookings.show', $booking) }}"
                                    class="btn btn-outline-primary btn-sm">

                                    Detail

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center py-4">

                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                                Belum ada booking. <a href="{{ route('services') }}">Pesan sekarang</a>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection