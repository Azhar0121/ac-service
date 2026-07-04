@extends('layouts.admin')

@section('title', 'Daftar Booking')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>Data Booking</h3>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="card shadow-sm">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th width="50">No</th>

                    <th>Kode Booking</th>

                    <th>Pelanggan</th>

                    <th>Layanan</th>

                    <th>Tanggal</th>

                    <th>Status</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                <tr>

                    <td>{{ $bookings->firstItem() + $loop->index }}</td>

                    <td>

                        <strong>{{ $booking->booking_code }}</strong>

                    </td>

                    <td>

                        {{ $booking->customer_name }}

                        <br>

                        <small class="text-muted">{{ $booking->customer_phone }}</small>

                    </td>

                    <td>{{ $booking->service->name ?? '-' }}</td>

                    <td>

                        {{ $booking->booking_date->format('d M Y') }}

                        <br>

                        <small class="text-muted">{{ $booking->booking_time }}</small>

                    </td>

                    <td>

                        @include('partials.status-badge', ['status' => $booking->status])

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.bookings.show', $booking) }}"
                            class="btn btn-info btn-sm">

                            <i class="bi bi-eye"></i> Detail

                        </a>

                        <form
                            action="{{ route('admin.bookings.destroy', $booking) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus booking {{ $booking->booking_code }}?')">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-4">

                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                        Belum ada booking.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">

    {{ $bookings->links() }}

</div>

@endsection
