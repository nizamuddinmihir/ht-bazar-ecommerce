@extends('frontend.master')

@section('title', ___('menus.Reviews') . ' | ' . settings('name'))

@section('maincontent')

<main id="maincontent">

    <x-frontend.page-banner title="Reviews" :iamgeUrl="asset('frontend/assets/img/beadcrumbBanner2.png')" />

    <section class="review-gallery section-padding">
        <div class="container">

            <x-frontend.reviews.review />

        </div>
    </section>

</main>
@endsection
