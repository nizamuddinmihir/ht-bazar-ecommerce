@extends('backend.profile.master')

@section('title')
{{ ___('menus.profile') }}
@endsection

@section('content')
<div id="update_profile">
    <div class="settings-form j-text-body">
        {{-- <h4 class="text-primary">Account Setting</h4> --}}
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="form-row">

                <div class="form-group col-md-6">
                    <label class=" label-style-1" for="name">{{ ___('label.name') }}</label> <span class="text-danger">*</span>
                    <input id="name" type="text" name="name" placeholder="{{ ___('placeholder.enter_name') }}" class="form-control input-style-1" value="{{ old('name', $user->name) }}">
                    @error('name') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-6">
                    <label class="label-style-1">{{ ___('label.date_of_birth') }} <span class="text-danger">*</span></label>
                    <input type="date" id="dob" name="date_of_birth" class="form-control input-style-1 flatpickr" value="{{ old('date_of_birth', $user->date_of_birth) }}" placeholder="{{ ___('placeholder.enter_dob') }}">
                    @error('date_of_birth') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-6">
                    <label class="label-style-1">{{ ___('label.gender') }} <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-control input-style-1 select2">
                        @foreach (App\Enums\Gender::cases() as $gender)
                            <option value="{{ $gender->value }}" @selected($user->gender == $gender) > {{ ___("label.{$gender->name}") }}</option>
                        @endforeach
                    </select>
                    @error('gender') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6">
                    <label class="label-style-1" for="image">{{ ___('label.image') }}<span class="fillable"></span></label>
                    <div class="ot_fileUploader left-side mb-3">
                        <input class="form-control input-style-1 placeholder" type="text" placeholder="{{ ___('label.image') }}" readonly>
                        <button class="primary-btn-small-input" type="button">
                            <label class="j-td-btn" for="image">{{ ___('label.Browse') }}</label>
                            <input type="file" class="d-none form-control" name="image" id="image" accept="image/jpg, image/jpeg, image/png, image/webp">
                        </button>
                    </div>
                    @error('image') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>


                <div class="form-group col-md-6">
                    <label class=" label-style-1" for="address">{{ ___('label.address') }}</label> <span class="text-danger">*</span>
                    <textarea name="address" class="form-control input-style-1" rows="3" placeholder="{{ ___('placeholder.enter_address') }}">{{ old('address', $user->address) }}</textarea>
                    @error('address') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-6">
                    <label class="label-style-1">{{ ___('label.about') }} </label>
                    <textarea name="about" class="form-control input-style-1" rows="3" placeholder="{{ ___('placeholder.about_me') }}">{{ old('about', $user->about) }}</textarea>
                    @error('about') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

            </div>

            @include('backend.partials.form-buttons', ['cancelRoute' => route('profile')])
            
        </form>
    </div>
</div>
@endsection()
