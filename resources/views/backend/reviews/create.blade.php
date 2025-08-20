@extends('backend.partials.master')
@section('title')
{{ ___('menus.reviews') }} {{ ___('label.create') }}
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
                            <li class="breadcrumb-item"><a href="{{route('reviews.index')}}" class="breadcrumb-link">{{ ___('menus.reviews') }}</a></li>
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
                        <h4 class="title-site">{{ ___('label.create') }} {{ ___('label.reviews') }} </h4>
                    </div>
                    <form action="{{ route('reviews.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.title') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title') }}">
                                @error('title') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 d-none">
                                <label class="label-style-1">{{ ___('label.image') }} <span class="text-danger">*</span> </label>
                                <div class="ot_fileUploader left-side">
                                    <input class="form-control input-style-1 placeholder" type="text" placeholder="{{ ___('label.image') }}" readonly>
                                    <button class="primary-btn-small-input" type="button">
                                        <label class="j-td-btn" for="file_id">{{ ___('label.Browse') }}</label>
                                        <input type="file" class="d-none form-control" name="file_id" id="file_id" accept="image/jpg, image/jpeg, image/png, image/webp">
                                    </button>
                                </div>
                                @error('file_id') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.position') }} </label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position',0) }}">
                                @error('position') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.remarks') }} </label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_remarks') }}" class="form-control input-style-1" name="remarks" value="{{ old('remarks') }}">
                                @error('remarks') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="label-style-1" for="rating">{{ ___('label.rating') }} </label>
                                <select name="rating" id="rating" class="form-control input-style-1 select2" data-placeholder="{{ ___("placeholder.Choose rating") }}">
                                    <option></option>
                                    @foreach (App\Enums\ReviewRating::cases() as $case)
                                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('rating') <small class="text-danger mt-2">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.user') }} </label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_user_name') }}" class="form-control input-style-1" name="user" value="{{ old('user') }}">
                                @error('user') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.link') }} </label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_link') }}" class="form-control input-style-1" name="link" value="{{ old('link') }}">
                                @error('link') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

         

                            <div class="form-group col-md-6">
                                <label class="label-style-1">{{ ___('label.date') }} </label>
                                <input type="date" placeholder="{{ ___('placeholder.enter_date') }}" class="form-control input-style-1 flatpickr" name="date">
                                @error('date') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div> 
                            
                            <div class="form-group col-md-6">
                                <label class="label-style-1" for="status">{{ ___('label.status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control input-style-1 select2">
                                    @foreach(config('site.status.default') as $key => $status)
                                    <option value="{{ $key }}" @selected(old('status', 1)==$key)>{{ ___('label.'.$status) }}</option>
                                    @endforeach
                                </select>
                                @error('status') <small class="text-danger mt-2">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>{{ ___('label.review') }} </label>
                                <textarea class="form-control input-style-1" name="review" placeholder="{{ ___('placeholder.enter_review') }}"></textarea>
                                <small class="text-danger d-none mt-2" data-error-for="review"></small>
                            </div>

                        </div>

                        @include('backend.partials.form-buttons', ['cancelRoute' => route('reviews.index')])

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection
