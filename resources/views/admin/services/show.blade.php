@extends('layouts.admin')

@section('title', 'Detail Layanan')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>Detail Layanan</h3>

    <div>

        <a href="{{ route('admin.services.edit', $service) }}"
            class="btn btn-warning">

            <i class="bi bi-pencil me-1"></i> Edit

        </a>

        <a href="{{ route('admin.services.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i> Kembali

        </a>

    </div>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <img
                src="{{ asset('storage/' . $service->image) }}"
                class="card-img-top"
                alt="{{ $service->name }}">

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="180">Nama Layanan</th>
                        <td>{{ $service->name }}</td>
                    </tr>

                    <tr>
                        <th>Slug</th>
                        <td><code>{{ $service->slug }}</code></td>
                    </tr>

                    <tr>
                        <th>Icon</th>
                        <td>
                            @if($service->icon)
                                <i class="bi {{ $service->icon }} me-1"></i>
                                {{ $service->icon }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Harga Mulai</th>
                        <td>Rp {{ number_format($service->starting_price, 0, ',', '.') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($service->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Urutan</th>
                        <td>{{ $service->display_order }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi Singkat</th>
                        <td>{{ $service->short_description }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi Lengkap</th>
                        <td>{{ $service->description }}</td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $service->created_at->format('d M Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $service->updated_at->format('d M Y H:i') }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
