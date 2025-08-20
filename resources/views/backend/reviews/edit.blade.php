@extends('backend.partials.master')
@section('title')
{{ ___('menus.reviews') }} {{ ___('label.edit') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">

    <div class="page-breadcrumb">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{route('reviews.index')}}" class="breadcrumb-link">{{ ___('label.reviews') }}</a></li>
                <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.edit') }}</a></li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <div class="form-input-header">
                        <h4 class="title-site"> {{ ___('menus.reviews') }} {{ ___('label.edit') }} </h4>
                    </div>
                    <form action="{{ route('reviews.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <input type="hidden" name="id" value="{{ $reviews->id }}">

                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.title') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title',$reviews->title) }}">
                                @error('title') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6 d-none">
                                <label class="label-style-1">{{ ___('label.image') }} </label>
                                <div class="ot_fileUploader left-side">
                                    <img loading="lazy" src="{{ getImage(@$reviews->image,'image_one') }}" alt="">
                                    <input class="form-control input-style-1 placeholder" type="text" placeholder="{{ ___('label.image') }}" readonly>
                                    <button class="primary-btn-small-input" type="button">
                                        <label class="j-td-btn" for="file_id">{{ ___('label.Browse') }}</label>
                                        <input type="file" class="d-none form-control" name="file_id" id="file_id" accept="image/jpg, image/jpeg, image/png, image/webp">
                                    </button>
                                </div>
                                @error('file_id') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.position') }} <span class="text-danger">*</span></label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position', $reviews->position ?? 0) }}">
                                @error('position') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.remarks') }}</label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_remarks') }}" class="form-control input-style-1" name="remarks" value="{{ old('remarks', $reviews->remarks) }}">
                                @error('remarks') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="label-style-1" for="rating">{{ ___('label.rating') }} </label>
                                <select name="rating" id="rating" class="form-control input-style-1 select2" data-placeholder="{{ ___("placeholder.Choose rating") }}">
                                    <option></option>
                                    @foreach (App\Enums\ReviewRating::cases() as $case)
                                        <option value="{{ $case->value }}" {{ @$reviews->rating->value === $case->value ? 'selected' : '' }}>
                                            {{ $case->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rating') <small class="text-danger mt-2">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.user') }} </label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_user_name') }}" class="form-control input-style-1" name="user" value="{{ old('user', $reviews->user) }}">
                                @error('user') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1">{{ ___('label.link') }} </label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_link') }}" class="form-control input-style-1" name="link" value="{{ old('link', $reviews->link) }}">
                                @error('link') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div>
                        

                            <div class="form-group col-md-6">
                                <label class="label-style-1">{{ ___('label.date') }} </label>
                                <input type="date" placeholder="{{ ___('placeholder.enter_date') }}" class="form-control input-style-1 flatpickr" name="date" value="{{ old('date', $reviews->date) }}">
                                @error('date') <small class="pt-2 text-danger">{{ $message }}</small> @enderror
                            </div> 

                            <div class="form-group col-md-6">
                                <label class="label-style-1" for="status">{{ ___('label.status') }}</label> <span class="text-danger">*</span>
                                <select name="status" class="form-control input-style-1 select2">
                                    @foreach (App\Enums\Status::cases() as $item)
                                        <option value="{{ $item->value }}" @selected(old('status', @$reviews->status->value)== $item->value )>{{ ___("label.{$item->name}") }}</option>
                                    @endforeach
                                </select>
                                @error('status') <small class="text-danger mt-2">{{ $message }}</small> @enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label>{{ ___('label.review') }} </label>
                                <textarea class="form-control input-style-1" name="review" placeholder="{{ ___('placeholder.enter_review') }}">{{ @$reviews->review }}</textarea>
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
