
@extends('backend.settings.index')
 
@section('title', ___('menus.sms_setting'))

@section('settingsContent')

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('menus.sms_setting') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('menus.alpha_api_url') }}</label>
                            <input type="text" name="alpha_api_url" value="{{ old('alpha_api_url', settings('alpha_api_url')) }}" placeholder="{{ ___('menus.enter_alpha_api_url') }}" class="form-control input-style-1" @if(!hasPermission('sms_setting_update')) disabled @endif>
                            @error('alpha_api_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('menus.alpha_api_key') }}</label>
                            <input type="text" name="alpha_api_key" value="{{ old('alpha_api_key',settings('alpha_api_key')) }}" placeholder="{{ ___('menus.enter_alpha_api_key') }}" class="form-control input-style-1"  @if(!hasPermission('sms_setting_update')) disabled @endif>
                            @error('alpha_api_key') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label class="label-style-1" class=" label-style-1" for="alpha_api_status">{{ ___('label.status') }}</label>
                            <select name="alpha_api_status" id="alpha_api_status" class="form-control input-style-1 input-style-1 select2" @disabled(!hasPermission('sms_setting_update'))>

                                @foreach(config('site.status.default') as $key => $status)
                                <option value="{{ $key }}" @selected(old('alpha_api_status',@settings('alpha_api_status'))==$key)>{{ ___('label.'.$status) }}</option>
                                @endforeach

                            </select>
                            @error('alpha_api_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        @if(hasPermission('sms_setting_update'))
                        <div class="form-group col-md-12 j-create-btns">
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn  pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('menus.whatsApp_setting') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('menus.whatsapp_app_url') }}</label>
                            <input type="text" name="whatsapp_app_url" value="{{ old('whatsapp_app_url', settings('whatsapp_app_url')) }}" placeholder="{{ ___('menus.enter_whatsapp_app_url') }}" class="form-control input-style-1" @if(!hasPermission('sms_setting_update')) disabled @endif>
                            @error('whatsapp_app_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('menus.whatsapp_phone_number_id') }}</label>
                            <input type="text" name="whatsapp_phone_number_id" value="{{ old('whatsapp_phone_number_id',settings('whatsapp_phone_number_id')) }}" placeholder="{{ ___('menus.enter_whatsapp_phone_number_id') }}" class="form-control input-style-1"  @if(!hasPermission('sms_setting_update')) disabled @endif>
                            @error('whatsapp_phone_number_id') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('menus.whatsapp_bearer_token') }}</label>
                            <input type="text" name="whatsapp_bearer_token" value="{{ old('whatsapp_bearer_token',settings('whatsapp_bearer_token')) }}" placeholder="{{ ___('menus.enter_whatsapp_bearer_token') }}" class="form-control input-style-1"  @if(!hasPermission('sms_setting_update')) disabled @endif>
                            @error('whatsapp_bearer_token') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label class="label-style-1" class=" label-style-1" for="whatsapp_api_status">{{ ___('label.status') }}</label>
                            <select name="whatsapp_api_status" id="whatsapp_api_status" class="form-control input-style-1 input-style-1 select2" @disabled(!hasPermission('sms_setting_update'))>

                                @foreach(config('site.status.default') as $key => $status)
                                <option value="{{ $key }}" @selected(old('whatsapp_api_status',@settings('whatsapp_api_status'))==$key)>{{ ___('label.'.$status) }}</option>
                                @endforeach

                            </select>
                            @error('alpha_api_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        @if(hasPermission('sms_setting_update'))
                        <div class="form-group col-md-12 j-create-btns">
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn  pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


@endsection
