@extends('backend.partials.master')
@section('title')
{{ ___('menus.product') }} {{ ___('label.create') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('product.index') }}" class="breadcrumb-link ">{{ ___('menus.product') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.create') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <div class="form-input-header">
                        <h4 class="title-site">{{ ___('label.create') }} {{ ___('label.Product') }} </h4>
                    </div>

                    <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ route('product.index') }}">
                        @csrf

                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.name') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_name') }}" class="form-control input-style-1" name="name" value="{{ old('name') }}">
                                <small class="text-danger d-none mt-2" data-error-for="name"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.Permalink') }} <span class="text-danger"></span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_permalink') }}" class="form-control input-style-1" name="permalink" value="{{ old('permalink') }}">
                                <small class="text-danger d-none mt-2" data-error-for="permalink"></small>
                            </div>

                            <div class="form-group col-md-12">
                                <label>{{ ___('label.product_images') }} <span class="text-danger">*</span></label>

                                <div class="image-uploader border rounded p-3" style="min-height:150px; cursor:pointer;">
                                    <input type="file" 
                                        name="image[]" 
                                        id="productImages" 
                                        class="d-none" 
                                        accept="image/*" 
                                        multiple>

                                    <div class="d-flex flex-wrap gap-3" id="imagePreviewContainer">
                                        <div class="text-muted d-flex flex-column align-items-center justify-content-center w-100" id="imagePlaceholder">
                                            <i class="bi bi-cloud-arrow-up fs-1"></i>
                                            <span>{{ ___('label.click_or_drag_to_upload') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-danger d-none mt-2" data-error-for="image"></small>
                            </div>



                            <div class="form-group col-md-6 ">
                                <label class="label-style-1" for="category">{{ ___('label.category') }} <span class="text-danger">*</span> </label>
                                <select name="category" class="form-control input-style-1 select2 category">
                                    <option></option>
                                    @foreach ($category as $catregory)
                                    <option value="{{ $catregory->id }}">{{ $catregory->title }} </option>
                                    @endforeach
                                </select>
                                <small class="text-danger d-none mt-2" data-error-for="category"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class="label-style-1" for="sub_category">{{ ___('label.subcategory') }} </label>
                                <select name="sub_category" class="form-control input-style-1 select2 sub-category">
                                    <option></option>
                                </select>
                                <small class="text-danger d-none mt-2" data-error-for="sub_category"></small>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.quantity') }} <span class="text-danger"></span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_quantity') }}" class="form-control input-style-1" name="quantity" value="{{ old('quantity', 200) }}">
                                <small class="text-danger d-none mt-2" data-error-for="quantity"></small>
                            </div>
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.position') }} </label>
                                <input type="number" class="form-control input-style-1" name="position" value="{{ old('position',0) }}" placeholder="{{ ___('placeholder.enter_position') }}">
                                <small class="text-danger d-none mt-2" data-error-for="position"></small>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="label-style-1" for="status">{{ ___('label.status') }}</label>
                                <select name="status" id="status" class="form-control input-style-1 select2">
                                    <option value="1"> {{ ___('label.published') }}</option>
                                    <option value="0"> {{ ___('label.draft') }}</option>
                                </select>
                                <small class="text-danger d-none mt-2" data-error-for="status"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.selling_price') }} </label>
                                <input type="number" class="form-control input-style-1" name="selling_price" value="{{ old('selling_price',0) }}" placeholder="{{ ___('placeholder.enter_selling_price') }}">
                                <small class="text-danger d-none mt-2" data-error-for="selling_price"></small>
                            </div>
                            
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.discount_price') }} </label>
                                <input type="number" class="form-control input-style-1" name="discount_price" value="{{ old('discount_price',0) }}" placeholder="{{ ___('placeholder.enter_discount_price') }}">
                                <small class="text-danger d-none mt-2" data-error-for="discount_price"></small>
                            </div>
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-12 ">
                                <label>{{ ___('label.description') }} </label>
                                <textarea class="form-control input-style-1 summernote-2" name="description" placeholder="{{ ___('placeholder.enter_description') }}"></textarea>
                                <small class="text-danger d-none mt-2" data-error-for="description"></small>
                            </div>
                        </div>

                        

                        

                        

                        {{-- SEO Details --}}
                        <div class="form-input-header mt-4">
                            <h4 class="title-site">{{ ___('label.seo_details') }} </h4>
                        </div>

                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ ___('label.meta_title') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_title') }}" class="form-control input-style-1" name="meta_title" value="{{ old('meta_title') }}" maxlength="60">
                                    <small class="text-danger d-none mt-2" data-error-for="meta_title"></small>
                                </div>
                                <div class="form-group d-none">
                                    <label>{{ ___('label.meta_tags') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_tags') }}" class="form-control input-style-1" name="meta_tags" value="{{ old('meta_tags') }}">
                                    <small class="text-danger d-none mt-2" data-error-for="meta_tags"></small>
                                </div>
                                <div class="form-group">
                                    <label>{{ ___('label.keywords') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" class="form-control input-style-1" name="seo_keywords" value="{{ old('keywords') }}">
                                    <small class="text-danger d-none mt-2" data-error-for="seo_keywords"></small>
                                </div>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.meta_description') }} </label>
                                <textarea class="form-control input-style-1" name="meta_description" rows="6" placeholder="{{ ___('placeholder.enter_meta_description') }}" maxlength="160"></textarea>
                                <small class="text-danger d-none mt-2" data-error-for="meta_description"></small> 
                            </div>
                        </div>

                        @include('backend.partials.form-buttons', ['cancelRoute' => route('product.index')])

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@pushOnce('styles')

<style>
    .image-thumb {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #ddd;
    position: relative;
}

.image-thumb.main {
    border-color: #0d6efd;
}

.remove-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 14px;
    cursor: pointer;
}

</style>

<link rel="stylesheet" href="{{ asset('backend/vendor/summernote/summernote-lite.min.css')}}" />

@endPushOnce

@pushOnce('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('productImages');
    const container = document.getElementById('imagePreviewContainer');
    const placeholder = document.getElementById('imagePlaceholder');

    input.addEventListener('change', function () {
        container.innerHTML = ''; // reset preview
        if (this.files.length > 0) {
            [...this.files].forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.classList.add('position-relative');

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = "image-thumb" + (index === 0 ? " main" : "");

                    // remove button
                    const removeBtn = document.createElement('button');
                    removeBtn.innerHTML = "&times;";
                    removeBtn.className = "remove-btn";
                    removeBtn.onclick = function (ev) {
                        ev.preventDefault();
                        div.remove();
                    };

                    div.appendChild(img);
                    div.appendChild(removeBtn);
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            container.appendChild(placeholder);
        }
    });

    // Click on container opens input
    container.addEventListener('click', function () {
        input.click();
    });
});

</script>

<script src="{{ asset('backend/vendor/summernote/summernote-lite.min.js')}}"></script>
<script src="{{ asset('backend/js/custom/_create_product.js')}}"></script>

@endPushOnce
