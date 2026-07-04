@extends('layouts.admin')

@section('title','Tambah Layanan')

@section('content')

<h3 class="mb-4">

Tambah Layanan

</h3>

<form
    action="{{ route('admin.services.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    @include('admin.services.form')

</form>

@endsection