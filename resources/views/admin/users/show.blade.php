@extends('layouts.admin')

@section('title', 'Detail Pelanggan')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>Detail Pelanggan</h3>

    <a href="{{ route('admin.users.index') }}"
        class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i> Kembali

    </a>

</div>

<div class="row g-4">

    {{-- Informasi Pelanggan --}}

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Informasi Pelanggan</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="100">Nama</th>
                        <td>{{ $user->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>

                    <tr>
                        <th>Telepon</th>
                        <td>{{ $user->phone ?: '-' }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $user->address ?: '-' }}</td>
                    </tr>

                    <tr>
                        <th>Terdaftar</th>
                        <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    {{-- Riwayat Booking --}}

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Riwayat Booking (10 Terakhir)</strong>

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

                        @forelse($user->bookings as $booking)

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

                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                    class="btn btn-info btn-sm">

                                    <i class="bi bi-eye"></i>

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center py-4">

                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                                Pelanggan ini belum memiliki booking.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
