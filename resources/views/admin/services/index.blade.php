@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>

        Data Layanan

    </h3>

    <a
        href="{{ route('admin.services.create') }}"
        class="btn btn-primary">

        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan

    </a>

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

                    <th width="60">No</th>

                    <th width="100">Gambar</th>

                    <th>Nama</th>

                    <th>Harga Mulai</th>

                    <th>Urutan</th>

                    <th>Status</th>

                    <th width="200">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($services as $service)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            class="img-fluid rounded"
                            width="80"
                            alt="{{ $service->name }}">

                    </td>

                    <td>

                        <strong>{{ $service->name }}</strong>

                        <br>

                        <small class="text-muted">{{ Str::limit($service->short_description, 50) }}</small>

                    </td>

                    <td>

                        Rp {{ number_format($service->starting_price, 0, ',', '.') }}

                    </td>

                    <td>{{ $service->display_order }}</td>

                    <td>
                        @if($service->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif

                    </td>

                    <td>
                        <a
                            href="{{ route('admin.services.show', $service) }}"
                            class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>

                        </a>

                        <a
                            href="{{ route('admin.services.edit', $service) }}"
                            class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form
                            action="{{ route('admin.services.destroy', $service) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus layanan {{ $service->name }}?')">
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

                        Belum ada layanan. Silakan tambahkan layanan baru.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection