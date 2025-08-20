@extends('backend.partials.master')
@section('title')
{{ ___('menus.return_policy') }} {{ ___('label.edit') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('menus.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('return_policy.index')}}" class="breadcrumb-link active">{{ ___('menus.return_policy') }}</a></li>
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
                        <h4 class="title-site"> {{ ___('label.edit') }} {{ ___('menus.return_policy') }} </h4>
                    </div>
                    <form action="{{ route('return_policy.update', ['id' => $policy->id]) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="form-group col-md-12">
                                <label>{{ ___('label.description') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="description" placeholder="{{ ___('placeholder.enter_description_here') }}">{{$policy->description}}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="description"></small>
                            </div>
                            
                            <x-form.select-status col="col-md-6" name="status" required="true" value="{{ $policy->status->value }}"/>

                        </div>
                        
                        @include('backend.partials.form-buttons', [ 'cancelRoute' => route('return_policy.index'), ])
                        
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

@endPushOnce