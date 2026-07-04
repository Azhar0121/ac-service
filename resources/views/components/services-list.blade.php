<section class="services-list reveal">

    <div class="container">

        <div class="section-title-center">

            <span class="section-subtitle">
                Layanan Kami
            </span>

            <h2>
                Solusi Lengkap Untuk Semua Kebutuhan AC Anda
            </h2>

            <p>
                Kami menyediakan berbagai layanan servis AC dengan teknisi profesional,
                harga transparan, serta garansi pengerjaan.
            </p>

        </div>

        <div class="row g-4 mt-3">

            @forelse($services as $service)

                <div class="col-lg-4 col-md-6">

                    <div class="service-card-page">

                        <a href="{{ route('services.show', $service) }}">

                            <img src="{{ asset('storage/' . $service->image) }}"
                                alt="{{ $service->name }}">

                        </a>

                        <div class="service-card-body">

                            <h4>{{ $service->name }}</h4>

                            <p>
                                {{ $service->short_description }}
                            </p>
                            <div class="service-price">
                                Mulai Rp{{ number_format($service->starting_price,0,',','.') }}
                            </div>
                            <a href="{{ route('booking.create', $service) }}"
                                class="btn btn-primary">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <h5>Belum ada layanan tersedia.</h5>
                </div>
            @endforelse
        </div>
    </div>

</section>