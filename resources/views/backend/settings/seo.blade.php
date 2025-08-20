
@extends('backend.settings.index')
 
@section('title', ___('menus.seo_settings'))

@section('settingsContent')

<div class="card">
    <div class="card-body">
        <div class="row flex-wrap align-items-center">
            <div class=" col-lg-6 mb-2">
                <h4 class="title-site"> {{ ___('menus.seo_settings') }} </h4>
            </div>
            <div class=" col-lg-3 mb-2 form-input-header d-flex flex-wrap justify-content-start">
                <a href="{{route('generate.robots')}}" class="mb-lg-2">
                    <button type="submit" class="j-td-btn mr-2"><i class="fa fa-save m-r-10"></i> {{ ___('label.generate_robots') }}</button>
                </a>

                <a href="{{route('view.robots')}}" target="_blank">
                    <button type="submit" class="j-td-btn "><i class="fa fa-link m-r-10"></i>{{ ___('label.go_to_robots') }}</button>
                </a>
            </div>
            <div class="  col-lg-3 mb-2 form-input-header d-flex flex-wrap justify-content-start">
                <a href="{{route('generate.sitemap')}}" class="mb-lg-2">
                    <button type="submit" class="j-td-btn mr-2"><i class="fa fa-save m-r-10"></i> {{ ___('label.generate_sitemap') }}</button>
                </a>

                <a href="{{route('view.sitemap')}}" target="_blank">
                    <button type="submit" class="j-td-btn "><i class="fa fa-link m-r-10"></i>{{ ___('label.go_to_sitemap') }}</button>
                </a>
            </div>
        </div>




        <form action="{{route('settings.update')}}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="form-group col-lg-6 ">
                    <label class="label-style-1" for="seo_title">{{ ___('label.seo_title') }}</label> <span class="text-danger">*</span>
                    <input type="text" name="seo_title" id="seo_title" class="form-control input-style-1" value="{{ old('seo_title', settings('seo_title')) }}" placeholder="{{ ___('placeholder.enter_seo_title') }}" @disabled(!hasPermission('seo_setting_update')) />
                    @error('seo_title') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="seo_keywords">{{ ___('label.seo_keywords') }}</label> <span class="text-danger">*</span>
                    <input type="text" name="seo_keywords" id="seo_keywords" class="form-control input-style-1" value="{{ old('seo_keywords', settings('seo_keywords')) }}" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" @disabled(!hasPermission('seo_setting_update')) />
                    @error('seo_keywords') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="seo_meta_diescription">{{ ___('label.seo_meta_description') }}</label> <span class="text-danger">*</span>
                    <textarea name="seo_meta_description" id="seo_meta_description" class="form-control input-style-1" placeholder="{{ ___('placeholder.enter_seo_meta_description') }}" @disabled(!hasPermission('seo_setting_update'))>{{ old('seo_meta_description', settings('seo_meta_description')) }}</textarea>
                    @error('seo_meta_description') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="row">

                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="author_name">{{ ___('label.author_name') }}</label>
                    <input id="author_name" type="text" name="author_name" placeholder="{{ ___('placeholder.enter_author_name') }}" class="form-control input-style-1" value="{{ old('author_name',settings('author_name')) }}">
                    @error('author_name') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>


                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="og_title">{{ ___('label.og_title') }}</label>
                    <input id="og_title" type="text" name="og_title" placeholder="{{ ___('placeholder.enter_og_title') }}" class="form-control input-style-1" value="{{ old('og_title',settings('og_title')) }}">
                    @error('og_title') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="og_diescription">{{ ___('label.og_description') }}</label> <span class="text-danger">*</span>
                    <textarea name="og_description" id="og_description" class="form-control input-style-1" placeholder="{{ ___('placeholder.enter_og_description') }}" @disabled(!hasPermission('seo_setting_update'))>{{ old('og_description', settings('og_description')) }}</textarea>
                    @error('og_description') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>

                <div class="form-group col-lg-6">
                    <label class="label-style-1">{{ ___('label.og_image') }}(Width: 1200px X Height: 630px)<span class="fillable"></span></label>

                    <div class="ot_fileUploader left-side mb-3">
                        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
                        <button class="primary-btn-small-input" type="button">
                            <label class="j-td-btn" for="og_image">{{ ___('label.browse') }}</label>
                            <input type="file" class="d-none form-control" name="og_image" id="og_image" accept="image/jpeg, image/jpg, image/png, image/webp">
                        </button>
                    </div>


                    <div class="col-6 text-center p-1">
                        <img loading="lazy" src="{{ settingImage(settings('og_image')) }}" alt="logo" height="150" width="300" style="object-fit: contain">
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="form-group col-lg-6">
                    <label class="label-style-1" for="google_analytics_id">{{ ___('label.google_analytics_id') }}</label>
                    <input id="google_analytics_id" type="text" name="google_analytics_id" placeholder="{{ ___('placeholder.enter_google_analytics_id') }}" class="form-control input-style-1" value="{{ old('google_analytics_id',settings('google_analytics_id')) }}">
                    @error('google_analytics_id') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                </div>


            </div>
            @if(hasPermission('seo_setting_update'))

                <div class="drp-btns">
                    <button type="submit" class="j-td-btn"><i class="fa-solid fa-floppy-disk"></i> {{ ___('label.save') }}</button>
                </div>

            @endif

        </form>
    </div>
</div>
@endsection()


@pushOnce('styles')

<link rel="stylesheet" href="{{ asset('backend/vendor/summernote/summernote-lite.min.css')}}" />

@endPushOnce


@pushOnce('scripts')

<script src="{{ asset('backend/vendor/summernote/summernote-lite.min.js')}}"></script>

<script src="{{ asset('backend/js/custom/settings/mail-settings.js')}}"></script>

@endPushOnce
