@extends('backend.settings.index')

@section('title', ___('menus.general_settings') )

@section('settingsContent')

<div class="card">
    <div class="card-body">

        <div class="form-input-header">
            <h4 class="title-site"> {{ ___('menus.general_settings') }}</h4>
        </div>

        <form action="{{route('settings.update')}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="name">{{ ___('label.name') }}</label>
                    <input id="name" type="text" name="name" placeholder="{{ ___('placeholder.enter_name') }}" class="form-control input-style-1" value="{{ old('name',settings('name')) }}">
                    @error('name') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4">
                    <label class=" label-style-1" for="date_format">{{ ___('label.date_format') }}</label>
                    <select id="date_format" class="form-control input-style-1 select2" name="date_format">
                        @foreach(config('site.date_format') as $format)
                        <option value="{{ $format }}" @selected(old('date_format')==$format)>{{ today()->format($format) }}</option>
                        @endforeach
                    </select>
                    @error('date_format') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4">
                    <label class=" label-style-1" for="time_format">{{ ___('label.time_format') }}</label>
                    <select id="time_format" class="form-control input-style-1 select2" name="time_format">
                        @foreach( config('site.time_format') as $format)
                        <option value="{{ $format }}" @selected(old('time_format')==$format)>{{ now()->format($format) }}</option>
                        @endforeach
                    </select>
                    @error('time_format') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="paginate_value">{{ ___('label.paginate_value') }}</label>
                    <input id="paginate_value" type="number" name="paginate_value" placeholder="{{ ___('placeholder.paginate_value') }}" class="form-control input-style-1" value="{{ old('paginate_value', settings('paginate_value')) }}">
                    @error('paginate_value') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="copyright">{{ ___('label.copyright') }}</label>
                    <input id="copyright" type="text" name="copyright" placeholder="{{ ___('placeholder.enter_copyright') }}" class="form-control input-style-1" value="{{ old('copyright', settings('copyright')) }}">
                    @error('copyright') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="footer_about">{{ ___('label.footer_about') }}</label>
                    <textarea id="footer_about" name="footer_about" placeholder="{{ ___('placeholder.enter_footer_about') }}" class="form-control input-style-1">{{ old('footer_about', settings('footer_about')) }}</textarea>
                    @error('footer_about') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4 d-none">
                    <label class="label-style-1" for="currency_code">{{ ___('label.currency') }}</label>
                    <select class="form-control input-style-1 select2" id="currency_code" name="currency_code" required>
                        <option></option>
                        @foreach ($currencies as $currency)
                        <option value="{{$currency->code }}" @selected(old('currency_code',settings('currency_code') )==$currency->code )>{{$currency->name . ' - ' . $currency->symbol }}</option>
                        @endforeach
                    </select>
                    @error('currency_code') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-md-4 d-none">
                    <label class="label-style-1" class=" label-style-1" for="default_language">{{ ___('label.default language') }}</label>
                    <select name="default_language" id="default_language" class="form-control select2">
                        <option></option>
                        @foreach($languages as $row)
                        <option value="{{ $row->code }}" @selected(old('default_language', settings('default_language'))==$row->code)>{{$row->name }}</option>
                        @endforeach

                    </select>
                    @error('default_language') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

            </div>

            <br>
            <div class="form-input-header mt-2">
                <h4 class=""> {{ ___('menus.manage logos') }}</h4>
                <hr>
            </div>

            <div class="row">

                <div class="form-group col-md-4">
                    <label class="label-style-1">{{ ___('label.light_logo') }}<span class="fillable"></span></label>

                    <div class="ot_fileUploader left-side mb-3">
                        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
                        <button class="primary-btn-small-input" type="button">
                            <label class="j-td-btn" for="light_logo">{{ ___('label.browse') }}</label>
                            <input type="file" class="d-none form-control" name="light_logo" id="light_logo" accept="image/jpeg, image/jpg, image/png, image/webp">
                        </button>
                    </div>

                    <div class="col-6 text-center p-1">
                        <img loading="lazy" src="{{ logo(settings('light_logo')) }}" alt="logo" height="50" style="object-fit: contain">
                    </div>
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1">{{ ___('label.dark_logo') }} <span class="fillable"></span></label>

                    <div class="ot_fileUploader left-side mb-3">
                        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
                        <button class="primary-btn-small-input" type="button">
                            <label class="j-td-btn" for="dark_logo">{{ ___('label.browse') }}</label>
                            <input type="file" class="d-none form-control" name="dark_logo" id="dark_logo" accept="image/jpeg, image/jpg, image/png, image/webp">
                        </button>
                    </div>

                    <div class="text-center bg-dark p-1">
                        <img loading="lazy" src="{{ logo(settings('dark_logo')) }}" alt="Logo" height="50" style="object-fit: contain">
                    </div>
                </div>


                <div class="form-group col-md-4">
                    <label class="label-style-1">{{ ___('label.favicon') }}<span class="fillable"></span></label>
                    <div class="ot_fileUploader left-side mb-3">
                        <input class="form-control input-style-1 placeholder" type="text" placeholder="Image" readonly>
                        <button class="primary-btn-small-input" type="button">
                            <label class="j-td-btn" for="fileBrouse2">{{ ___('label.Browse') }}</label>
                            <input type="file" class="d-none form-control" name="favicon" id="fileBrouse2" accept="image/jpg, image/jpeg, image/png">
                        </button>
                    </div>
                    <div class="text-center ">
                        <img loading="lazy" src="{{ favicon(settings('favicon')) }}" alt="favicon" class="rounded mt-3" width="50">
                    </div>
                </div>

            </div>

            <br>
            <div class="form-input-header mt-2">
                <h4 class=""> {{ ___('menus.support info') }}</h4>
                <hr>
            </div>

            <div class="form-row">

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="phone">{{ ___('label.phone') }} (Support)</label>
                    <input id="phone" type="text" name="phone" placeholder="{{ ___('placeholder.enter_phone') }}" class="form-control input-style-1" value="{{  old('phone',settings('phone'))   }}">
                    @error('phone') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>
                <div class="form-group col-md-4">
                    <label class="label-style-1" for="email">{{ ___('label.email') }}</label>
                    <input id="email" type="text" name="email" placeholder="{{ ___('placeholder.enter_email') }}" class="form-control input-style-1" value="{{ old('email', settings('email')) }}">
                    @error('email') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>
                {{-- <div class="form-group col-md-4">
                    <label class="label-style-1" for="working_hour_text">{{ ___('label.working_hour_text') }}</label>
                    <input id="working_hour_text" type="text" name="working_hour_text" placeholder="{{ ___('placeholder.enter_working_hour_text') }}" class="form-control input-style-1" value="{{ old('working_hour_text', settings('working_hour_text')) }}">
                    @error('working_hour_text') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div> --}}

                <div class="form-group col-md-12">
                    <label class="label-style-1" for="address">{{ ___('label.address') }}</label>
                    <textarea id="address" name="address" placeholder="{{ ___('placeholder.enter_address') }}" class="form-control input-style-1">{{ old('address', settings('address')) }}</textarea>
                    @error('address') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                {{-- <div class="form-group col-md-4">
                    <label class="label-style-1" for="messenger_id">{{ ___('label.youtube_video_id') }}</label>
                    <input id="youtube_video_id" type="text" name="youtube_video_id" placeholder="{{ ___('placeholder.youtube_video_id') }}" class="form-control input-style-1" value="{{ old('youtube_video_id', settings('youtube_video_id')) }}">
                    @error('youtube_video_id') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div> --}}

                {{-- <div class="form-group col-md-4">
                    <label class="label-style-1" for="messenger_id">{{ ___('label.facebook_messenger_id') }}</label>
                    <input id="facebook_messenger_id" type="text" name="facebook_messenger_id" placeholder="{{ ___('placeholder.facebook_messenger_id') }}" class="form-control input-style-1" value="{{ old('facebook_messenger_id', settings('facebook_messenger_id')) }}">
                    @error('messenger_id') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div> --}}

                {{-- <div class="form-group col-md-4">
                    <label class="label-style-1" for="date">{{ ___('label.support start time') }} <span class="text-danger">*</span> </label>
                    <input type="time" placeholder="{{ ___('placeholder.enter_time') }}" class="form-control input-style-1 " name="support_start_time" value="{{ settings('support_start_time') }}">
                    <small class="text-danger error-text d-none mt-2" data-error-for="date"></small>
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="date">{{ ___('label.support end time') }} <span class="text-danger">*</span> </label>
                    <input type="time" placeholder="{{ ___('placeholder.enter_time') }}" class="form-control input-style-1 " name="support_end_time" value="{{ settings('support_end_time') }}">
                    <small class="text-danger error-text d-none mt-2" data-error-for="date"></small>
                </div>

                <div class="form-group col-md-4">
                    <label class="label-style-1" for="service_start_time">{{ ___('label.service_start_time') }} <span class="text-danger">*</span> </label>
                    <input type="time" placeholder="{{ ___('placeholder.enter_time') }}" class="form-control input-style-1 " name="service_start_time" value="{{ settings('service_start_time') }}">
                    <small class="text-danger error-text d-none mt-2" data-error-for="service_start_time"></small>
                </div>
 
                <div class="form-group col-md-4">
                    <label class="label-style-1" for="service_end_time">{{ ___('label.service_end_time') }} <span class="text-danger">*</span> </label>
                    <input type="time" placeholder="{{ ___('placeholder.enter_time') }}" class="form-control input-style-1 " name="service_end_time" value="{{ settings('service_end_time') }}">
                    <small class="text-danger error-text d-none mt-2" data-error-for="service_end_time"></small>
                </div> --}}
            </div>

            <div class="form-group col-md-12 j-create-btns">
                @if(hasPermission('general_settings_update'))
                <div class="drp-btns">
                    <button type="submit" class="j-td-btn"><i class="fa-solid fa-floppy-disk"></i> {{ ___('label.save') }}</button>
                </div>
                @endif
            </div>

        </form>
    </div>
</div>

@endsection()
