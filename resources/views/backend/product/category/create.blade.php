@extends('backend.partials.master')

@section('title')
{{ ___('menus.category') }} {{ ___('label.create') }}
@endsection

@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{route('category.index')}}" class="breadcrumb-link">{{ ___('menus.category') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.create') }}</a></li>
        </ol>
    </nav>

    <div class="card">

        <div class="card-body">

            <div class="form-input-header">
                <h4 class="title-site">{{ ___('label.create') }} {{ ___('menus.Category') }} </h4>
            </div>

            <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ route('category.index') }}">
                @csrf

                <div class="form-row">
                    <x-form.input col="col-md-6" name="title" :required="true" />

                    <x-form.input-file col="col-md-6" name="image" :required="false" />
                    
                    <x-form.input col="col-md-6" name="icon" :required="false" />

                    <x-form.input col="col-md-6" name="position" type="number" value="0" />

                    <x-form.select-status col="col-md-6" name="status" :required="true" />
                </div>

                {{-- SEO Details --}}
                <div class="form-input-header mt-4">
                    <h4 class="title-site">{{ ___('label.seo_details') }} </h4>
                </div>

                <div class="form-row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>{{ ___('label.meta_title') }} </label>
                            <input type="text" maxlength="60" placeholder="{{ ___('placeholder.enter_meta_title') }}" class="form-control input-style-1" name="meta_title" value="{{ old('meta_title') }}">
                        </div>
                        <div class="form-group d-none">
                            <label>{{ ___('label.meta_tags') }} </label>
                            <input type="text" placeholder="{{ ___('placeholder.enter_meta_tags') }}" class="form-control input-style-1" name="meta_tags" value="{{ old('meta_tags') }}">
                        </div>
                        <div class="form-group">
                            <label>{{ ___('label.keywords') }} </label>
                            <input type="text" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" class="form-control input-style-1" name="seo_keywords" value="{{ old('keywords') }}">
                        </div>
                    </div>
                    <div class="form-group col-md-6 ">
                        <label>{{ ___('label.meta_description') }} </label>
                        <textarea class="form-control input-style-1" name="meta_description" rows="6" placeholder="{{ ___('placeholder.enter_meta_description') }}" maxlength="160"></textarea>
                    </div>
                </div>

                @include('backend.partials.form-buttons', ['cancelRoute' => route('category.index')])

            </form>
        </div>
    </div>
</div>


@endsection


@pushOnce('scripts')

<script src="{{ asset('backend/js/custom/submit_form.js')}}"></script>

@endPushOnce
