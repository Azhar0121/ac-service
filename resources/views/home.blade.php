@extends('layouts.app')

@section('title','Home')

@section('content')

@include('components.hero')

@include('components.why-us')

@include('components.services-home',[
    'services'=>$services
])

@include('components.testimonials')

@include('components.cta')

@endsection