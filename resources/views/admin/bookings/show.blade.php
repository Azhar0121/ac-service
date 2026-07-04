@extends('layouts.admin')

@section('title', 'Detail Booking')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>Detail Booking</h3>

    <a href="{{ route('admin.bookings.index') }}"
        class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i> Kembali

    </a>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="row g-4">

    {{-- Informasi Booking --}}

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Informasi Booking</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="180">Kode Booking</th>
                        <td>
                            <strong>{{ $booking->booking_code }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Layanan</th>
                        <td>{{ $booking->service->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $booking->booking_date->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <th>Jam</th>
                        <td>{{ $booking->booking_time }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @include('partials.status-badge', ['status' => $booking->status])
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat pada</th>
                        <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                    </tr>

                </table>

            </div>

        </div>

        {{-- Informasi Pelanggan --}}

        <div class="card shadow-sm mt-4">

            <div class="card-header">

                <strong>Informasi Pelanggan</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="180">Nama</th>
                        <td>{{ $booking->customer_name }}</td>
                    </tr>

                    <tr>
                        <th>Telepon</th>
                        <td>{{ $booking->customer_phone }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $booking->customer_address }}</td>
                    </tr>

                    <tr>
                        <th>Catatan</th>
                        <td>{{ $booking->notes ?: '-' }}</td>
                    </tr>

                    <tr>
                        <th>Akun User</th>
                        <td>
                            {{ $booking->user->name ?? '-' }}
                            <br>
                            <small class="text-muted">{{ $booking->user->email ?? '' }}</small>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    {{-- Ubah Status --}}

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Ubah Status</strong>

            </div>

            <div class="card-body">

                <form
                    action="{{ route('admin.bookings.updateStatus', $booking) }}"
                    method="POST">

                    @csrf

                    @method('PATCH')

                    <div class="mb-3">

                        <label class="form-label">Status Saat Ini</label>

                        <div>
                            @include('partials.status-badge', ['status' => $booking->status])
                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Ubah ke</label>

                        <select name="status" class="form-select">

                            @foreach(['Pending', 'Diproses', 'Teknisi Berangkat', 'Selesai', 'Dibatalkan'] as $status)

                                <option
                                    value="{{ $status }}"
                                    {{ $booking->status === $status ? 'selected' : '' }}>

                                    {{ $status }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <button class="btn btn-primary w-100">

                        <i class="bi bi-check-lg me-1"></i> Update Status

                    </button>

                </form>

            </div>

        </div>

        {{-- Hapus Booking --}}

        <div class="card shadow-sm mt-4">

            <div class="card-header">

                <strong>Zona Berbahaya</strong>

            </div>

            <div class="card-body">

                <p class="text-muted small">

                    Menghapus booking ini bersifat permanen dan tidak dapat dikembalikan.

                </p>

                <form
                    action="{{ route('admin.bookings.destroy', $booking) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus booking ini?')">

                    @csrf

                    @method('DELETE')

                    <button class="btn btn-danger w-100">

                        <i class="bi bi-trash me-1"></i> Hapus Booking

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
