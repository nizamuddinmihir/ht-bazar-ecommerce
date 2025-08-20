@extends('backend.partials.master')

@section('title')
    {{ ___('menus.sliding_notice') }} {{ ___('label.edit') }}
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
                            <li class="breadcrumb-item"><a href="{{route('header.notice.index')}}" class="breadcrumb-link active">{{ ___('label.sliding_notice') }}</a></li>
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
                        <h4 class="title-site"> {{ ___('label.edit') }} {{ ___('menus.sliding_notice') }} </h4>
                    </div>
                    <form action="{{ route('header.notice.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <input type="hidden" name="id" value="{{ $sliding_notice->id }}">

                        <div class="form-row">

                            <div class="form-group col-md-12">
                                <label>{{ ___('label.notice') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="notice" placeholder="{{ ___('placeholder.enter_notice_here') }}">{{$sliding_notice->notice}}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="notice"></small>
                            </div>
                            
                            <x-form.select-status col="col-md-6" name="status" required="true" value="{{ $sliding_notice->status->value }}"/>

                        </div>

                        @include('backend.partials.form-buttons', ['cancelRoute' => route('header.notice.index')])
                        
                    </form>

                </div>
            </div>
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