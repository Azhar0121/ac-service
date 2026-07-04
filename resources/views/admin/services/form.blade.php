{{-- Menampilkan error validasi --}}
@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="row">

    <div class="col-lg-8">

        <div class="mb-3">

            <label class="form-label">Nama Layanan <span class="text-danger">*</span></label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $service->name ?? '') }}"
                placeholder="Contoh: Cuci AC"
                required>

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Icon Bootstrap Icons</label>

            <input
                type="text"
                name="icon"
                class="form-control @error('icon') is-invalid @enderror"
                value="{{ old('icon', $service->icon ?? '') }}"
                placeholder="Contoh: bi-wind">

            <small class="text-muted">
                Lihat daftar icon di
                <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>
            </small>

            @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Harga Mulai <span class="text-danger">*</span></label>

            <div class="input-group">

                <span class="input-group-text">Rp</span>

                <input
                    type="number"
                    name="starting_price"
                    class="form-control @error('starting_price') is-invalid @enderror"
                    value="{{ old('starting_price', $service->starting_price ?? '') }}"
                    placeholder="75000"
                    min="0"
                    required>

                @error('starting_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Gambar
                @if(!isset($service)) <span class="text-danger">*</span> @endif
            </label>

            <input
                type="file"
                name="image"
                class="form-control @error('image') is-invalid @enderror"
                accept="image/jpeg,image/png,image/webp">

            <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</small>

            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if(isset($service) && $service->image)

                <div class="mt-2">

                    <img
                        src="{{ asset('storage/' . $service->image) }}"
                        class="img-thumbnail"
                        width="150"
                        alt="{{ $service->name }}">

                    <small class="d-block text-muted mt-1">Gambar saat ini</small>

                </div>

            @endif

        </div>

        <div class="mb-3">

            <label class="form-label">Deskripsi Singkat <span class="text-danger">*</span></label>

            <textarea
                name="short_description"
                class="form-control @error('short_description') is-invalid @enderror"
                rows="3"
                placeholder="Deskripsi singkat layanan..."
                required>{{ old('short_description', $service->short_description ?? '') }}</textarea>

            @error('short_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>

            <textarea
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="6"
                placeholder="Deskripsi lengkap layanan..."
                required>{{ old('description', $service->description ?? '') }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Urutan Tampil</label>

            <input
                type="number"
                name="display_order"
                class="form-control @error('display_order') is-invalid @enderror"
                value="{{ old('display_order', $service->display_order ?? 0) }}"
                min="0">

            <small class="text-muted">Semakin kecil angka, semakin atas posisinya.</small>

            @error('display_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="form-check mb-4">

            <input
                type="checkbox"
                class="form-check-input"
                name="is_active"
                id="is_active"
                {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="is_active">

                Aktif (tampil di halaman publik)

            </label>

        </div>

        <div class="d-flex gap-2">

            <button class="btn btn-primary">

                <i class="bi bi-check-lg me-1"></i> Simpan

            </button>

            <a href="{{ route('admin.services.index') }}"
                class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i> Kembali

            </a>

        </div>

    </div>

</div>