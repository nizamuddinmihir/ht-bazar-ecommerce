
<div class="form-group col-md-12">
    <label class="label-style-1">{{ ___('label.verified_by_image') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach Verified by Image" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="verified_by_image">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="verified_by_image" id="verified_by_image" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['verified_by_image']) }}" alt="logo" height="50" style="object-fit: contain">
    </div>
</div>




<div class="form-group col-md-12">
    <label class="label-style-1">{{ ___('label.licenses_image') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach Licenses Image" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="licenses_image">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="licenses_image" id="licenses_image" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['licenses_image']) }}" alt="logo" height="50" style="object-fit: contain">
    </div>
</div>
