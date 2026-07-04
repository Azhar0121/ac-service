@extends('layouts.app')

@section('content')

<section class="py-5">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-sm border-0">

<div class="card-body p-5">

<h2 class="fw-bold mb-4">

Booking Layanan

</h2>

<div class="alert alert-primary">

<strong>{{ $service->name }}</strong>

<br>

Harga mulai

<strong>

Rp{{ number_format($service->starting_price,0,',','.') }}

</strong>

</div>

<form method="POST"
action="{{ route('booking.store') }}">

@csrf

<input
type="hidden"
name="service_id"
value="{{ $service->id }}">

<div class="mb-3">

<label>Tanggal Booking</label>

<input
type="date"
name="booking_date"
class="form-control"
min="{{ date('Y-m-d') }}"
required>

</div>

<div class="mb-3">

<label>Jam Booking</label>

<input
type="time"
name="booking_time"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="customer_name"
value="{{ auth()->user()->name }}"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nomor HP</label>

<input
type="text"
name="customer_phone"
value="{{ auth()->user()->phone }}"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="customer_address"
rows="3"
class="form-control"
required>{{ auth()->user()->address }}</textarea>

</div>

<div class="mb-4">

<label>Catatan</label>

<textarea
name="notes"
rows="4"
class="form-control"></textarea>

</div>

<button
class="btn btn-primary w-100">

Konfirmasi Booking

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</section>

@endsection