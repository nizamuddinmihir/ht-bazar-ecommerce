@extends('backend.partials.master')
@section('title')
{{ ___('menus.faqs') }} {{ ___('label.create') }}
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
                            <li class="breadcrumb-item"><a href="{{route('faqs.index')}}" class="breadcrumb-link active">{{ ___('menus.faqs') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.create') }}</a></li>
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
                        <h4 class="title-site">{{ ___('label.create') }} {{ ___('menus.faqs') }} </h4>
                    </div>
                    <form action="{{ route('faqs.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.question') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_question') }}" class="form-control input-style-1" name="question" value="{{ old('question') }}">
                                @error('question')
                                    <small class="pt-1 text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.position') }} <span class="text-danger">*</span></label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position') }}">
                                @error('position')
                                    <small class="pt-1 text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-12">
                                <label>{{ ___('label.answer') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="answer" placeholder="{{ ___('placeholder.enter_answer_here') }}"></textarea>
                                <small class="text-danger d-none mt-2" data-error-for="answer"></small>
                            </div>

                            <div class="form-group col-md-6">
                                <label class=" label-style-1" for="status">{{ ___('label.status') }}</label>
                                <select name="status" id="status" class="form-control input-style-1 select2">
                                    @foreach(config('site.status.default') as $key => $status)
                                        <option value="{{ $key }}" @selected(old('status', 1)==$key)>{{ ___('label.'.$status) }}</option>
                                    @endforeach
                                </select>
                                @error('status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                            </div>

                        </div>
                        
                        @include('backend.partials.form-buttons', [ 'cancelRoute' => route('faqs.index'), ])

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