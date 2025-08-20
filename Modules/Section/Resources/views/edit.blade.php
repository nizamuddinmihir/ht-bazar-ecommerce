@extends('backend.partials.master')

@section('title', ___('label.Edit ' . $typeEnum->name) )

@section('maincontent')

<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{route('section.index')}}" class="breadcrumb-link">{{ ___('label.section') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link">{{ ___('label.' . $typeEnum->name) }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.edit') }}</a></li>
        </ol>
    </nav>

    <div class="card">
        <div class="form-input-header">
            <h4 class="title-site"> {{ ___('label.Edit ' . $typeEnum->name) }} </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('section.update') }}" method="post" enctype="multipart/form-data">
                @csrf

                @method('put')

                <input type="hidden" name="type" value="{{ $typeEnum->value }}">

                <div class="row">

                    @switch($typeEnum)

                    @case(Modules\Section\Enums\Type::REVIEWS)
                    @include('section::form.reviews')
                    @break

                    @case(Modules\Section\Enums\Type::FOOTER_CONTENT)
                    @include('section::form.footer_about')
                    @break


                    @case(Modules\Section\Enums\Type::PRODUCT_DETAILS)
                    @include('section::form.product_details')
                    @break


                    {{-- @case(Modules\Section\Enums\Type::PRIVACY_POLICY)
                    @include('section::form.privacy_policy')
                    @break --}}

                    @case(Modules\Section\Enums\Type::RETURN_POLICY)
                    @include('section::form.return_policy')
                    @break

                    {{-- @case(Modules\Section\Enums\Type::TERMS_AND_CONDITION)
                    @include('section::form.terms_condition')
                    @break --}}

                    @case(Modules\Section\Enums\Type::ABOUT_US)
                    @include('section::form.about_us')
                    @break

                    {{-- @case(Modules\Section\Enums\Type::HOW_WE_WORK)
                    @include('section::form.how_we_work')
                    @break

                    @case(Modules\Section\Enums\Type::QUICK_SUPPORT)
                    @include('section::form.quick_support')
                    @break

                    @case(Modules\Section\Enums\Type::HOME_PAGE_NOTICE)
                    @include('section::form.home_page_notice')
                    @break

                    @case(Modules\Section\Enums\Type::VACATION_MODE)
                    @include('section::form.vacation_mode')
                    @break --}}

                    @endswitch

                    <div class="col-12 text-right">
                        <button type="submit" class="btn btn-primary text-white save"><i class="icofont-save"></i> {{ ___('label.update') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection

@pushOnce('styles')

<link rel="stylesheet" href="{{ asset('backend/vendor/summernote/summernote-lite.min.css')}}" />

@endPushOnce

@pushOnce('scripts')

<script src="{{ asset('backend/vendor/summernote/summernote-lite.min.js')}}"></script>
<script src="{{ asset('backend/js/custom/_create_product.js')}}"></script>

@endPushOnce
