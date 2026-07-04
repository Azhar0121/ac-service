@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<h2 class="mb-4">

Dashboard

</h2>

<div class="row g-4">

    <div class="col-lg-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <h6>Total Booking</h6>

                <h2>{{ $totalBooking }}</h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <h6>Pending</h6>

                <h2>{{ $pending }}</h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <h6>Selesai</h6>

                <h2>{{ $completed }}</h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <h6>Total Pelanggan</h6>

                <h2>{{ $totalUsers }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card mt-5 shadow-sm">

    <div class="card-header">

        Booking Terbaru

    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>

                <tr>

                    <th>Kode</th>

                    <th>Pelanggan</th>

                    <th>Layanan</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($latestBookings as $booking)

                    <tr>

                        <td>{{ $booking->booking_code }}</td>

                        <td>{{ $booking->customer_name }}</td>

                        <td>{{ $booking->service->name }}</td>

                        <td>{{ $booking->status }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center">

                            Belum ada booking.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection