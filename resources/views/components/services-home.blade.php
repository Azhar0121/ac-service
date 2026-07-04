<section class="services-home py-100 reveal">

    <div class="container">

        <div class="section-title-center">

            <span class="section-subtitle">

                Layanan Kami

            </span>

            <h2>

                Solusi Lengkap Untuk Semua
                Kebutuhan AC Anda

            </h2>

            <p>

                Kami melayani berbagai jenis perawatan,
                perbaikan, hingga instalasi AC
                dengan kualitas terbaik.

            </p>

        </div>

        <div class="row g-4">

            @foreach($services as $service)

            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi {{ $service->icon ?? 'bi-tools' }}"></i>

                    </div>

                    <h4>{{ $service->name }}</h4>

                    <p>

                        {{ $service->short_description }}

                    </p>

                    <a href="{{ route('services.show', $service) }}"
                        class="service-link">

                        Selengkapnya

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

            @endforeach

        </div>

        <div class="services-button">

            <a href="{{ route('services') }}"
                class="btn btn-primary">

                Lihat Semua Layanan

            </a>

        </div>

    </div>

</section>