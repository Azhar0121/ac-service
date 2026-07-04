@extends('layouts.app')

@section('title', $service->name)

@section('content')

<section class="py-5">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <img src="{{ asset('storage/' . $service->image) }}"
                    class="img-fluid rounded shadow"
                    alt="{{ $service->name }}">

            </div>

            <div class="col-lg-6">

                <span class="badge bg-primary mb-3">

                    Layanan

                </span>

                <h2 class="fw-bold">

                    {{ $service->name }}

                </h2>

                <h4 class="text-primary my-3">

                    Mulai Rp{{ number_format($service->starting_price, 0, ',', '.') }}

                </h4>

                <p class="text-muted">

                    {{ $service->description }}

                </p>

                @guest

                    <a href="{{ route('login') }}"
                        class="btn btn-primary btn-lg">

                        Login untuk Memesan

                    </a>

                @else

                    <a href="{{ route('booking.create', $service) }}"
                        class="btn btn-primary btn-lg">

                        <i class="bi bi-calendar-check me-2"></i>
                        Pesan Sekarang

                    </a>

                @endguest

                <a href="{{ route('services') }}"
                    class="btn btn-outline-secondary btn-lg ms-2">

                    <i class="bi bi-arrow-left me-1"></i> Kembali

                </a>

            </div>

        </div>

    </div>

</section>

@endsection