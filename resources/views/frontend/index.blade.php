@extends('frontend.master')

@section('title', settings('name'))

@section('mainContent')

@include('backend.partials.alert-message')

@include('frontend.include.hero')

@include('frontend.include.banner')


<x-frontend.category-items />

<x-frontend.new-category />

<x-frontend.trending-products />

<x-frontend.new-collection />

<x-frontend.popular-product />

@include('frontend.include.parallax')

  @include('frontend.include.footer')


@endsection
