

<div class="form-group col-md-12">
    <label class="label-style-1">{{ ___('label.product_details_image') }}<span class="fillable"></span></label>

    <div class="ot_fileUploader left-side mb-3">
        <input class="form-control input-style-1 placeholder" type="text" placeholder="Attach Product Details Image" readonly>
        <button class="primary-btn-small-input" type="button">
            <label class="j-td-btn" for="product_details_image">{{ ___('label.browse') }}</label>
            <input type="file" class="d-none form-control" name="product_details_image" id="product_details_image" accept="image/jpeg, image/jpg, image/png, image/webp">
        </button>
    </div>

    <div class="col-6 text-center p-1">
        <img loading="lazy" src="{{ settingImage($section['product_details_image']) }}" alt="logo" height="80" style="object-fit: contain">
    </div>
</div>
