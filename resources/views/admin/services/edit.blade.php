@extends('layouts.admin')

@section('title','Edit Layanan')

@section('content')

<h3 class="mb-4">
Edit Layanan
</h3>

<form
    action="{{ route('admin.services.update',$service) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')
    @include('admin.services.form')
</form>
@endsection