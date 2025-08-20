

<div class="form-group col-md-6">
    <label class="label-style-1">{{ ___('label.about_image') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach About Image" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="about_image">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="about_image" id="about_image" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['about_image']) }}" alt="logo" height="80" style="object-fit: contain">
    </div>
</div>

<div class="orm-group col-md-6">
    <label class="form-label">{{ ___('label.title') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title', $section['title']) }}">
    <input type="hidden" class="form-control input-style-1" name="name[]" value="title">
    @error('title') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="col-lg-12 mb-3">
    <label class="form-label">{{ ___('label.description') }} </label>
    <textarea name="description" class="form-control input-style-1 summernote" rows="10">{{ old('description', $section['description']) }}</textarea>
    <input type="hidden" class="form-control input-style-1" name="name[]" value="description">
    @error('description') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="orm-group col-md-6">
    <label class="form-label">{{ ___('label.trade_licence_number') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_trade_licence_number') }}" class="form-control input-style-1" name="trade_licence_number" value="{{ old('trade_licence_number', $section['trade_licence_number']) }}">
    <input type="hidden" class="form-control input-style-1" name="name[]" value="trade_licence_number">
    @error('trade_licence_number') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="orm-group col-md-6">
    <label class="form-label">{{ ___('label.dbid_number') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_dbid_number') }}" class="form-control input-style-1" name="dbid_number" value="{{ old('dbid_number', $section['dbid_number']) }}">
    <input type="hidden" class="form-control input-style-1" name="name[]" value="dbid_number">
    @error('dbid_number') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="orm-group col-md-6">
    <label class="form-label">{{ ___('label.uk_company_number') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_uk_company_number') }}" class="form-control input-style-1" name="uk_company_number" value="{{ old('uk_company_number', $section['uk_company_number']) }}">
    <input type="hidden" class="form-control input-style-1" name="name[]" value="uk_company_number">
    @error('uk_company_number') <p class="text-danger">{{ $message }}</p> @enderror
</div>
<div class="orm-group col-md-6"> </div>

<div class="col-lg-6 mb-3">
    <label class="form-label">{{ ___('label.bd_postal_address') }} </label>
    <textarea name="bd_postal_address" class="form-control input-style-1 summernote" rows="3">{{ old('bd_postal_address', $section['bd_postal_address']) }}</textarea>
    <input type="hidden" class="form-control input-style-1" name="name[]" value="bd_postal_address">
    @error('bd_postal_address') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="col-lg-6 mb-3">
    <label class="form-label">{{ ___('label.uk_postal_address') }} </label>
    <textarea name="uk_postal_address" class="form-control input-style-1 summernote" rows="3">{{ old('uk_postal_address', $section['uk_postal_address']) }}</textarea>
    <input type="hidden" class="form-control input-style-1" name="name[]" value="uk_postal_address">
    @error('uk_postal_address') <p class="text-danger">{{ $message }}</p> @enderror
</div>
