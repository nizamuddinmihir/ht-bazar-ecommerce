


<div class="form-group col-md-6">
    <label class="label-style-1">{{ ___('label.image_one') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="image_one">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="image_one" id="image_one" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['image_one']) }}" alt="logo" height="50" style="object-fit: contain">
    </div>
</div>

<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.image_one_link') }}</label>
        <input type="text" placeholder="{{ ___('placeholder.enter_image_one_link') }}" class="form-control input-style-1" name="image_one_link" value="{{ old('image_one_link', $section['image_one_link']) }}">
        <input type="hidden" class="form-control input-style-1" name="name[]" value="image_one_link">
        @error('image_one_link') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>


<div class="form-group col-md-6">
    <label class="label-style-1">{{ ___('label.image_two') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="image_two">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="image_two" id="image_two" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['image_two']) }}" alt="logo" height="50" style="object-fit: contain">
    </div>
</div>
<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.image_two_link') }}</label>
        <input type="text" placeholder="{{ ___('placeholder.enter_image_two_link') }}" class="form-control input-style-1" name="image_two_link" value="{{ old('image_two_link', $section['image_two_link']) }}">
        <input type="hidden" class="form-control input-style-1" name="name[]" value="image_two_link">
        @error('image_two_link') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>



<div class="form-group col-md-6">
    <label class="label-style-1">{{ ___('label.image_three') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach File" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="image_three">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="image_three" id="image_three" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['image_three']) }}" alt="logo" height="50" style="object-fit: contain">
    </div>
</div>
<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.image_three_link') }}</label>
        <input type="text" placeholder="{{ ___('placeholder.enter_image_three_link') }}" class="form-control input-style-1" name="image_three_link" value="{{ old('image_three_link', $section['image_three_link']) }}">
        <input type="hidden" class="form-control input-style-1" name="name[]" value="image_three_link">
        @error('image_three_link') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>


