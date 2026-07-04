@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>Detail Pesan Kontak</h3>

    <a href="{{ route('admin.contacts.index') }}"
        class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i> Kembali

    </a>

</div>

<div class="row g-4">

    {{-- Detail Pesan --}}

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Isi Pesan</strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="120">Nama</th>
                        <td>{{ $contact->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>
                            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                        </td>
                    </tr>

                    <tr>
                        <th>Telepon</th>
                        <td>{{ $contact->phone }}</td>
                    </tr>

                    <tr>
                        <th>Subjek</th>
                        <td><strong>{{ $contact->subject }}</strong></td>
                    </tr>

                    <tr>
                        <th>Pesan</th>
                        <td>{!! nl2br(e($contact->message)) !!}</td>
                    </tr>

                    <tr>
                        <th>Dikirim</th>
                        <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            @if($contact->is_read)

                                <span class="badge bg-success">Dibaca</span>

                            @else

                                <span class="badge bg-warning text-dark">Belum Dibaca</span>

                            @endif

                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    {{-- Aksi --}}

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Aksi</strong>

            </div>

            <div class="card-body">

                <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
                    class="btn btn-primary w-100 mb-3">

                    <i class="bi bi-reply me-1"></i> Balas via Email

                </a>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}"
                    target="_blank"
                    class="btn btn-success w-100 mb-3">

                    <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp

                </a>

                <hr>

                <form
                    action="{{ route('admin.contacts.destroy', $contact) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">

                    @csrf

                    @method('DELETE')

                    <button class="btn btn-danger w-100">

                        <i class="bi bi-trash me-1"></i> Hapus Pesan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
