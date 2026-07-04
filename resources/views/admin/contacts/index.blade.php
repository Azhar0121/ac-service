@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>

        Data Pesan Kontak

    </h3>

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

                    <th>Nama</th>

                    <th>Subjek</th>

                    <th>Email</th>

                    <th>Tanggal</th>

                    <th>Status</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($contacts as $contact)

                <tr class="{{ !$contact->is_read ? 'fw-bold' : '' }}">

                    <td>{{ $contacts->firstItem() + $loop->index }}</td>

                    <td>{{ $contact->name }}</td>

                    <td>{{ Str::limit($contact->subject, 40) }}</td>

                    <td>{{ $contact->email }}</td>

                    <td>{{ $contact->created_at->format('d M Y') }}</td>

                    <td>

                        @if($contact->is_read)

                            <span class="badge bg-success">Dibaca</span>

                        @else

                            <span class="badge bg-warning text-dark">Belum Dibaca</span>

                        @endif

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.contacts.show', $contact) }}"
                            class="btn btn-info btn-sm">

                            <i class="bi bi-eye"></i> Detail

                        </a>

                        <form
                            action="{{ route('admin.contacts.destroy', $contact) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus pesan dari {{ $contact->name }}?')">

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

                        Belum ada pesan kontak.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">

    {{ $contacts->links() }}

</div>

@endsection
