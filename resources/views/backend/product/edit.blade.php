@extends('backend.partials.master')
@section('title')
{{ ___('menus.product') }} {{ ___('label.edit') }}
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
                            <li class="breadcrumb-item"><a href="{{ route('product.index') }}" class="breadcrumb-link active">{{ ___('menus.product') }}</a></li>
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
                        <h4 class="title-site">{{ ___('label.edit') }} {{ ___('label.Product') }} </h4>
                    </div>
                    <form action="{{ route('product.update', $product->id) }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ url()->previous() }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.name') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_name') }}" class="form-control input-style-1" name="name" value="{{ old('name', $product->name) }}">
                                <small class="text-danger d-none mt-2" data-error-for="name"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.Permalink') }} <span class="text-danger"></span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_permalink') }}" class="form-control input-style-1" name="permalink" value="{{ old('permalink', $product->permalink ) }}">
                                <small class="text-danger d-none mt-2" data-error-for="permalink"></small>
                            </div>

                            <div class="col-md-6">
                                <label>{{ ___('label.image') }}<span class="fillable"></span> <span class="text-danger"></span></label>
                                <div class="ot_fileUploader left-side mb-3">
                                    <img loading="lazy" src="{{ getImage( $product->image) }}" alt="">
                                    <input class="form-control input-style-1 placeholder" type="text" placeholder="{{ ___('label.image') }}" readonly>
                                    <button class="primary-btn-small-input" type="button">
                                        <label class="j-td-btn" for="image">{{ ___('label.Browse') }}</label>
                                        <input type="file" class="d-none form-control" name="image" id="image" accept="image/*">
                                    </button>
                                </div>
                                <small class="text-danger d-none mt-2" data-error-for="image"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class=" label-style-1" for="name">{{ ___('label.category') }}</label> <span class="text-danger">*</span>
                                <select name="category" class="form-control input-style-1 select2 category">
                                    <option></option>
                                    @foreach ($category as $catregory)
                                    <option value="{{ $catregory->id }}" @if (old('category', @$product->category_id) == $catregory->id) selected @endif>{{ $catregory->title }}
                                    </option>
                                    @endforeach
                                </select>
                                <small class="text-danger d-none mt-2" data-error-for="category"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class=" label-style-1" for="sub_category_id">{{ ___('label.subcategory') }}</label>
                                <select name="sub_category" class="form-control input-style-1 select2 sub-category">
                                    <option></option>
                                    @foreach ($subCategories as $subCategory)
                                    <option value="{{ $subCategory->id }}" @if ( @$product->sub_category_id == $subCategory->id) selected @endif>{{ $subCategory->title }} </option>
                                    @endforeach
                                </select>
                                <small class="text-danger d-none mt-2" data-error-for="sub_category"></small>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.quantity') }} <span class="text-danger"></span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_quantity') }}" class="form-control input-style-1" name="quantity" value="{{ $product->quantity }}">
                                <small class="text-danger d-none mt-2" data-error-for="quantity"></small>
                            </div>
                        </div>


                        <div class="form-row">

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.position') }}</label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position', $product->position) }}">
                                <small class="text-danger d-none mt-2" data-error-for="position"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.selling_price '). settings('currency_symbol') }}</label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_selling_price') }}" class="form-control input-style-1" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}">
                                <small class="text-danger d-none mt-2" data-error-for="selling_price"></small>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.discount_price ') .settings('currency_symbol') }}</label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_discount_price') }}" class="form-control input-style-1" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}">
                                <small class="text-danger d-none mt-2" data-error-for="discount_price"></small>
                            </div>

                            <div class="form-group col-md-6">
                                <label class=" label-style-1" for="status">{{ ___('label.status') }}</label>
                                <select name="status" id="status" class="form-control input-style-1 select2">
                                    <option value="1" {{$product->status == 1 ? 'selected':''}}>{{ ___('label.published') }}</option>
                                    <option value="0" {{$product->status == 0 ? 'selected':''}}> {{ ___('label.draft') }}</option>
                                </select>
                                <small class="text-danger mt-1" data-error-for="status"></small>
                            </div>
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-12 ">
                                <label>{{ ___('label.short_description') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="short_description" placeholder="{{ ___('placeholder.enter_short_description') }}">{{$product->short_description}}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="short_description"></small>

                            </div>
                            <div class="form-group col-md-12 ">
                                <label>{{ ___('label.Description') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="description" placeholder="{{ ___('placeholder.enter_description') }}">{{ $product->description }}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="description"></small>
                            </div>

                            <div class="form-group col-md-12 ">
                                <label>{{ ___('label.additional_information') }}</label>
                                <textarea class="form-control input-style-1 summernote" name="additional_information" placeholder="{{ ___('placeholder.enter_additional_information') }}">{{ $product->additional_information }}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="additional_information"></small>
                            </div>
                            <div class="form-group col-md-12 d-none">
                                <label>{{ ___('label.agreement_message') }} </label>
                                <textarea class="form-control input-style-1" name="agreement_message" placeholder="{{ ___('placeholder.enter_agreement_message') }}">{{ $product->agreement_message }}</textarea>
                                <small class="text-danger d-none mt-2" data-error-for="agreement_message"></small>
                            </div>

                        </div>

                        


                        {{-- SEO Details --}}
                        <div class="form-input-header mt-4">
                            <h4 class="title-site">{{ ___('label.seo_details') }} </h4>
                        </div>
                        <div class="form-row">

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.meta_title') }}</label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_meta_title') }}" class="form-control input-style-1" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" maxlength="60">
                                <small class="text-danger d-none mt-2" data-error-for="meta_title"></small>
                            </div>

                            <div class="form-group col-md-6 d-none">
                                <label>{{ ___('label.meta_tags') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_meta_tags') }}" class="form-control input-style-1" name="meta_tags" value="{{ old('meta_tags', $product->meta_tags) }}">
                                <small class="text-danger d-none mt-2" data-error-for="meta_tags"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.keywords') }}</label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" class="form-control input-style-1" name="seo_keywords" value="{{ old('seo_keywords', $product->seo_keywords) }}">
                                <small class="text-danger d-none mt-2" data-error-for="seo_keywords"></small>
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.meta_description') }}</label>
                                <textarea class="form-control input-style-1" name="meta_description" placeholder="{{ ___('placeholder.enter_meta_description') }}" maxlength="160">{{$product->meta_description}}</textarea>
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

<link rel="stylesheet" href="{{ asset('backend/vendor/summernote/summernote-lite.min.css')}}" />

@endPushOnce


@pushOnce('scripts')

<script src="{{ asset('backend/vendor/summernote/summernote-lite.min.js')}}"></script>
<script src="{{ asset('backend/js/custom/_create_product.js')}}"></script>

@endPushOnce
