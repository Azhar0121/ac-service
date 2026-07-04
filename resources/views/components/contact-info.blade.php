<section class="contact-section reveal">

    <div class="container">

        <div class="row g-5">

            {{-- Informasi Kontak --}}
            <div class="col-lg-5">

                <div class="contact-info">

                    <h2>Informasi Kontak</h2>

                    <p>

                        Jangan ragu menghubungi kami apabila Anda membutuhkan
                        layanan servis, instalasi, atau perawatan AC. Tim kami
                        siap membantu Anda dengan pelayanan yang cepat dan profesional.

                    </p>

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>

                        <div class="contact-text">

                            <h5>Alamat</h5>

                            <p>

                                Jl. Contoh No.123, Yogyakarta, Indonesia

                            </p>

                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </div>

                        <div class="contact-text">

                            <h5>Telepon</h5>

                            <p>

                                +62 812-3456-7890

                            </p>

                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </div>

                        <div class="contact-text">

                            <h5>Email</h5>

                            <p>

                                info@coolbreeze.com

                            </p>

                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="bi bi-clock-fill"></i>

                        </div>

                        <div class="contact-text">

                            <h5>Jam Operasional</h5>

                            <p>

                                Senin - Sabtu<br>

                                08.00 - 17.00 WIB

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Form Kontak --}}
            <div class="col-lg-7">

                <div class="contact-form">

                    <h2>Kirim Pesan</h2>

                    <p>

                        Isi formulir berikut dan kami akan segera menghubungi Anda.

                    </p>

                    @if(session('success'))

                    <div class="alert alert-success alert-dismissible fade show">

                        {{ session('success') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                    </div>

                    @endif

                    @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Nama Lengkap"
                                    value="{{ old('name') }}"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Email"
                                    value="{{ old('email') }}"
                                    required>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Nomor Telepon"
                                    value="{{ old('phone') }}"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Subjek"
                                    value="{{ old('subject') }}"
                                    required>

                            </div>

                        </div>

                        <div class="mb-4">

                            <textarea
                                name="message"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Tulis pesan Anda..."
                                required>{{ old('message') }}</textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-send-fill me-2"></i>

                            Kirim Pesan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>