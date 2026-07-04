@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold mb-0">Riwayat Booking</h2>

            <a href="{{ route('user.dashboard') }}"
                class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i> Dashboard

            </a>

        </div>

        @if($bookings->count())

        <div class="card border-0 shadow-sm">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Kode</th>

                            <th>Layanan</th>

                            <th>Tanggal</th>

                            <th>Jam</th>

                            <th>Status</th>

                            <th></th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($bookings as $booking)

                        <tr>

                            <td>

                                <strong>{{ $booking->booking_code }}</strong>

                            </td>

                            <td>{{ $booking->service->name ?? '-' }}</td>

                            <td>{{ $booking->booking_date->format('d M Y') }}</td>

                            <td>{{ $booking->booking_time }}</td>

                            <td>

                                @include('partials.status-badge', ['status' => $booking->status])

                            </td>

                            <td>

                                <a
                                    href="{{ route('user.bookings.show', $booking) }}"
                                    class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-eye me-1"></i> Detail

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="mt-3">

            {{ $bookings->links() }}

        </div>

        @else

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>

                <h5>Belum ada booking</h5>

                <p class="text-muted">Anda belum pernah melakukan booking layanan.</p>

                <a href="{{ route('services') }}" class="btn btn-primary">

                    <i class="bi bi-tools me-1"></i> Lihat Layanan

                </a>

            </div>

        </div>

        @endif

    </div>

</section>

@endsection
