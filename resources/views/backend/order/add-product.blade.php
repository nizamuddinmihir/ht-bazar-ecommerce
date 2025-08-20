<div class="item shadow-sm border mb-3 p-2 rounded position-relative">
    <button type="button" class="action-badge badge-danger btn position-absolute end" onclick="deleteElement(event)" data-target=".item"><i class="fa fa-trash"></i></button>

    <div class="row">
        <div class="col-sm-6 col-md-4 form-group">
            <label class="label-style-1" for="product">{{ ___('label.product') }} <span class="text-danger">*</span> </label>
            <select name="products[]" class="form-control input-style-1 select2 change-product">
                <option></option>
                @foreach ($products as $product)
                <option value="{{ $product->id }}" @if(old('product_id')==$product->id) selected @endif>{{ $product->name }} </option>
                @endforeach
            </select>
            <small class="text-danger d-none mt-2" data-error-for="products.0"></small>
        </div>

        <div class="col-sm-6 col-md-4 form-group">
            <label class="label-style-1" for="product_variant">{{ ___('label.product_variant') }} <span class="text-danger">*</span> </label>
            <select name="product_variants[]" class="form-control input-style-1 select2 change-product-variant">
                <option></option>
            </select>
            <small class="text-danger d-none mt-2" data-error-for="product_variants.0"></small>
        </div>

        <div class="col-sm-3 col-md-2 form-group">
            <label class="label-style-1" for="quantity">{{ ___('label.quantity') }} <span class="text-danger">*</span> </label>
            <input type="number" name="quantity[]" placeholder="{{ ___('placeholder.enter_quantity') }}" class="form-control input-style-1" value="{{ old('quantity', 1) }}">
            <small class="text-danger d-none mt-2" data-error-for="quantity.0"></small>
        </div>

        <div class="col-sm-3 col-md-2 form-group">
            <label class="label-style-1" for="price">{{ ___('label.price') }} </label>
            <input type="number" step="any" name="price[]" class="form-control input-style-1" value="0" readonly>
            <small class="text-danger d-none mt-2" data-error-for="price.0"></small>
        </div>

        <div class="col-sm-6 col-md-4 form-group">
            <label class="label-style-1" for="stocks">{{ ___('label.stocks') }} </label>
            <select name="stocks[]" class="form-control input-style-1 select2 change-stock">
                <option></option>
            </select>
            <small class="text-danger d-none mt-2" data-error-for="stocks.0"></small>
        </div>

        <div class="col-sm-6 col-md-4 form-group">
            <label class="label-style-1" for="start_date">{{ ___('label.start_date') }} </label>
            <input type="date" name="start_date[]" class="form-control input-style-1 flatpickr-start-date" value="{{ today() }}" placeholder="{{ ___('placeholder.start_date') }}">
            <small class="text-danger d-none mt-2" data-error-for="start_date.0"></small>
        </div>

        <x-form.input-custom-end-date name="end_date[]" follow="start_date[]" parent=".row" col="col-sm-6 col-md-4" error-for="end_date.0" />
 
    </div>
</div>
