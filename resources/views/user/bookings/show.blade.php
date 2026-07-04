@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')

<section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold mb-0">Detail Booking</h2>

            <a href="{{ route('user.bookings.index') }}"
                class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i> Kembali

            </a>

        </div>

        <div class="row g-4">

            <div class="col-lg-8">

                {{-- Informasi Booking --}}

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white">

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

                {{-- Data Pelanggan --}}

                <div class="card border-0 shadow-sm mt-4">

                    <div class="card-header bg-white">

                        <strong>Data Pelanggan</strong>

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

                        </table>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                {{-- Status Timeline --}}

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white">

                        <strong>Status Booking</strong>

                    </div>

                    <div class="card-body">

                        @php
                            $statuses = ['Pending', 'Diproses', 'Teknisi Berangkat', 'Selesai'];
                            $currentIndex = array_search($booking->status, $statuses);
                            $isCancelled = $booking->status === 'Dibatalkan';
                        @endphp

                        @if($isCancelled)

                            <div class="text-center py-3">

                                <i class="bi bi-x-circle fs-1 text-danger"></i>

                                <h5 class="mt-2 text-danger">Booking Dibatalkan</h5>

                            </div>

                        @else

                            @foreach($statuses as $index => $status)

                                <div class="d-flex align-items-center mb-3">

                                    @if($index <= $currentIndex)

                                        <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>

                                    @else

                                        <i class="bi bi-circle text-muted fs-5 me-3"></i>

                                    @endif

                                    <span class="{{ $index <= $currentIndex ? 'fw-semibold' : 'text-muted' }}">

                                        {{ $status }}

                                    </span>

                                </div>

                            @endforeach

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
