@extends('layouts.admin')

@section('title', 'Pelanggan')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>

        Data Pelanggan

    </h3>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    {{ session('error') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="card shadow-sm">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th width="50">No</th>

                    <th>Nama</th>

                    <th>Email</th>

                    <th>Telepon</th>

                    <th>Total Booking</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($users as $user)

                <tr>

                    <td>{{ $users->firstItem() + $loop->index }}</td>

                    <td>

                        <strong>{{ $user->name }}</strong>

                    </td>

                    <td>{{ $user->email }}</td>

                    <td>{{ $user->phone ?: '-' }}</td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $user->bookings_count ?? $user->bookings()->count() }}

                        </span>

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.users.show', $user) }}"
                            class="btn btn-info btn-sm">

                            <i class="bi bi-eye"></i> Detail

                        </a>

                        <form
                            action="{{ route('admin.users.destroy', $user) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ $user->name }}?')">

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

                    <td colspan="6" class="text-center py-4">

                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                        Belum ada pelanggan terdaftar.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">

    {{ $users->links() }}

</div>

@endsection
