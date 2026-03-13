@extends('layouts.app')

@section('content')

    {{-- Hero Banner --}}
    @include('partials.hero')

    {{-- about section --}}
    @include('partials.about')

     {{-- service section --}}
    @include('partials.services')

     {{-- product section --}}
    @include('partials.product')

    @include('partials.social')

    @include('partials.enquiry')

@endsection