@extends('backend.partials.master')

@section('title')
{{ ___('menus.category') }} {{ ___('label.edit') }}
@endsection

@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('category.index')}}" class="breadcrumb-link">{{ ___('label.category') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.edit') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <div class="form-input-header">
                        <h4 class="title-site"> {{ ___('label.edit') }} {{ ___('menus.category') }} </h4>
                    </div>
                    <form action="{{ route('category.update') }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ route('category.index') }}">
                        @csrf
                        @method('put')

                        <input type="hidden" name="id" value="{{ $Category->id }}">

                        <div class="form-row">
                            <x-form.input col="col-md-6" name="title" :required="true" value="{{ $Category->title}}" />

                            <x-form.input-file name="image" col="col-md-6" :required="true" url="{{ getImage($Category->image) }}" />

                            <x-form.input col="col-md-6" name="position" type="number" value="{{ $Category->position ?? 0 }}" />

                            <x-form.select-status col="col-md-6" name="status" :required="true" value="{{ @$Category->status->value }}" />
                        </div>

                        {{-- SEO Details --}}
                        <div class="form-input-header mt-4">
                            <h4 class="title-site">{{ ___('label.seo_details') }} </h4>
                        </div>

                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ ___('label.meta_title') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_title') }}" class="form-control input-style-1" name="meta_title" value="{{ old('meta_title', $Category->meta_title) }}" maxlength="60">
                                </div>
                                <div class="form-group d-none">
                                    <label>{{ ___('label.meta_tags') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_tags') }}" class="form-control input-style-1" name="meta_tags" value="{{ old('meta_tags', $Category->meta_tags) }}">
                                </div>
                                <div class="form-group">
                                    <label>{{ ___('label.keywords') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" class="form-control input-style-1" name="seo_keywords" value="{{ old('keywords', $Category->seo_keywords) }}">
                                </div>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.meta_description') }} </label>
                                <textarea class="form-control input-style-1" name="meta_description" rows="6" placeholder="{{ ___('placeholder.enter_meta_description') }}" maxlength="160">{{ old('keywords', $Category->meta_description) }}</textarea>
                            </div>
                        </div>

                        @include('backend.partials.form-buttons', ['cancelRoute' => route('category.index')])

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection


@pushOnce('scripts')

<script src="{{ asset('backend/js/custom/submit_form.js')}}"></script>

@endPushOnce

