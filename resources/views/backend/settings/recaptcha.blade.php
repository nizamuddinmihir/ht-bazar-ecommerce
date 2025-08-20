
@extends('backend.settings.index')
 
@section('title', ___('menus.recaptcha_setting'))

@section('settingsContent')

<div class="card">
    <div class="card-body">

        <div class="form-input-header">
            <h4 class="title-site"> {{ ___('recaptcha.recaptcha_setting') }} </h4>
        </div>

        <form action="{{ route('settings.update') }}" method="post">
            @csrf
            @method('put')

            <div class="form-row">

                <div class="col-md-12 form-group ">
                    <label class="label-style-1">{{ ___('recaptcha.site_key') }}</label>
                    <input type="text" placeholder="{{ ___('recaptcha.enter_site_key') }}" class="form-control input-style-1" name="recaptcha_site_key" value="{{ old('recaptcha_site_key',settings('recaptcha_site_key')) }}" @if(!hasPermission('recaptcha_settings_update')) disabled @endif>
                    @error('recaptcha_site_key') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-12 form-group ">
                    <label class="label-style-1">{{ ___('recaptcha.secret_key') }}</label>
                    <input type="text" placeholder="{{ ___('recaptcha.enter_secret_key') }}" class="form-control input-style-1" name="recaptcha_secret_key" value="{{ old('recaptcha_secret_key',settings('recaptcha_secret_key')) }}" @if(!hasPermission('recaptcha_settings_update')) disabled @endif>
                    @error('recaptcha_secret_key') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-12">
                    <label class="label-style-1" class=" label-style-1" for="recaptcha_status">{{ ___('label.status') }}</label>
                    <select name="recaptcha_status" id="recaptcha_status" class="form-control input-style-1 input-style-1 select2" @disabled(!hasPermission('recaptcha_settings_update'))>

                        @foreach(config('site.status.default') as $key => $status)
                        <option value="{{ $key }}" @selected(old('recaptcha_status',@settings('recaptcha_status'))==$key)>{{ ___('label.'.$status) }}</option>
                        @endforeach

                    </select>
                    @error('recaptcha_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                @if(hasPermission('recaptcha_settings_update'))
                    <div class="form-group col-md-12 j-create-btns">
                        <div class="drp-btns">
                            <button type="submit" class="j-td-btn"><i class="fa-solid fa-floppy-disk"></i> {{ ___('label.save') }}</button>
                        </div>
                    </div>
                @endif
                
            </div>
        </form>

    </div>
</div>



@endsection
