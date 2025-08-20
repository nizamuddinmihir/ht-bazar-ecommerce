@extends('backend.partials.master')


@section('title')
{{ ___('menus.orders') }} {{ ___('label.create') }}
@endsection

@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('order.index') }}" class="breadcrumb-link">{{ ___('menus.orders') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.create') }}</a></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <div class="form-input-header">
                        <h4 class="title-site">{{ request('guest') ? ___('menus.create_guest_order') : ___('menus.create_order') }} </h4>
                    </div>

                    <form action="{{ route('order.store',['guest' => request('guest')]) }}" method="post" onsubmit="submitForm(event)" data-redirect-url="{{ route('order.index') }}">
                        @csrf

                        <div class="form-row">
                            @if (request('guest'))
                            <div class="form-group col-md-4">
                                <label class="label-style-1" for="email">{{ ___('label.email') }} <span class="text-danger">*</span> </label>
                                <input type="email" placeholder="{{ ___('placeholder.enter_email') }}" class="form-control input-style-1" name="email">
                                <small class="text-danger error-text d-none mt-2" data-error-for="email"></small>
                            </div>

                            @else
                            <div class="form-group col-md-4">
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <label class="label-style-1 mb-0" for="customer">{{ ___('label.customer') }} <span class="text-danger">*</span> </label>

                                    @if (hasPermission('customer_create'))
                                    <a href="{{ route('customer.create', ['role-slug' => \App\Enums\FixedRole::Customer->value]) }}" data-target="#dynamic-modal" data-toggle="modal" class="custom-btn-outline py-1 px-2 modalBtn"><i class="icon-plus"></i> {{ ___("label.Add") }}</a>
                                    @endif
                                </div>
                                <select name="customer" class="form-control input-style-1 search-select2" data-url="{{ route('user.search', ['role' => \App\Enums\FixedRole::Customer->value]) }}" data-placeholder="Select customer" data-search-placeholder="Search by name, email, or phone">
                                    <option></option>
                                </select>
                                <small class="text-danger error-text d-none mt-2" data-error-for="customer"></small>
                            </div>
                            @endif

                            <x-form.input col="col-md-4" name="whatsapp_number"  type="tel" label="{{ ___('label.whatsapp_number_with_country_code') }}" />

                            <x-form.input col="col-md-4" name="ordered_at" type="datetime" label="{{ ___('label.date_and_time') }}" value="{{ now() }}" />

                            @if (!request('guest'))
                            <div class="form-group col-md-4">
                                <label class="label-style-1" for="payment_method">{{ ___('label.payment_method') }}
                                    <span class="text-danger">*</span> </label>
                                <select name="payment_method" id="payment_method" class="form-control input-style-1 select2" placeholder="{{ ___('placeholder.payment_method') }}">
                                    <option></option>
                                    @foreach (App\Enums\PaymentMethod::cases() as $case)
                                    <option id="{{ $case->value }}" name="payment_method" value="{{ $case->value }}"> {{ ___("label.{$case->name}") }} </option>
                                    @endforeach
                                </select>
                                <small class="text-danger error-text d-none mt-2" data-error-for="payment_method"></small>
                            </div>

                            <div class="form-group col-md-4 pm-{{ App\Enums\PaymentMethod::BKASH_OFFLINE->value }}">
                                <label class="label-style-1" for="bkash_number">{{ ___('label.bkash_number') }} </label>
                                <input type="tel" name="bkash_number" class="form-control input-style-1 " placeholder="{{ ___('placeholder.bkash_number') }}">
                                <small class="text-danger error-text d-none mt-2" data-error-for="bkash_number"></small>
                            </div>

                            <div class="form-group col-md-4 pm-{{ App\Enums\PaymentMethod::ROCKET_OFFLINE->value }}">
                                <label class="label-style-1" for="rocket_number">{{ ___('label.rocket_number') }} </label>
                                <input type="tel" name="rocket_number" class="form-control input-style-1 " placeholder="{{ ___('placeholder.rocket_number') }}">
                                <small class="text-danger error-text d-none mt-2" data-error-for="rocket_number"></small>
                            </div>

                            <div class="form-group col-md-4">
                                <label class="label-style-1" for="transaction_id">{{ ___('label.transaction_id') }} </label>
                                <input type="text" name="transaction_id" class="form-control input-style-1 " placeholder="{{ ___('placeholder.transaction_id') }}">
                                <small class="text-danger error-text d-none mt-2" data-error-for="transaction_id"></small>
                            </div>
                            @endif

                            <div class="form-group col-md-4">
                                <label class="label-style-1" for="note">{{ ___('label.note') }} </label>
                                <textarea name="note" id="note" class="form-control input-style-1" placeholder="{{ ___('placeholder.note') }}"></textarea>
                                <small class="text-danger error-text d-none mt-2" data-error-for="note"></small>
                            </div>
                        </div>

                        <div class="form-row ">
                            <div class="form-group col-md-12 j-create-btns ">
                                <div class="drp-btns d-frex justify-content-end">
                                    <button type="button" class="j-td-btn" id="addProduct">{{ ___('label.add_new') }}</button>
                                </div>
                            </div>
                        </div>


                        <div id="orderItemContainer">
                            <div class="item shadow-sm border mb-3 p-2 rounded position-relative">
                                <button type="button" class="action-badge badge-danger btn position-absolute end" onclick="deleteElement(event)" data-target=".item"><i class="fa fa-trash"></i></button>

                                <div class="row">
                                    <div class="col-sm-6 col-md-4 form-group">
                                        <label class="label-style-1" for="product">{{ ___('label.product') }} <span class="text-danger">*</span> </label>
                                        <select name="products[]" class="form-control input-style-1 select2 change-product">
                                            <option value=""></option>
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
                                        <input type="date" name="start_date[]" class="form-control input-style-1" value="{{ today() }}" placeholder="{{ ___('placeholder.start_date') }}">
                                        <small class="text-danger d-none mt-2" data-error-for="start_date.0"></small>
                                    </div>

                                    <x-form.input-custom-end-date name="end_date[]" follow="start_date[]" parent=".row" col="col-sm-6 col-md-4" error-for="end_date.0" />

                                </div>
                            </div>
                        </div>


                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label class="label-style-1" for="discount">{{ ___('label.discount') }} </label>
                                <input type="number" step="any" name="discount" class="form-control input-style-1" placeholder="{{ ___('placeholder.Total discount on 1st product') }}">
                                <small class="text-danger error-text d-none mt-2" data-error-for="discount"></small>
                            </div>
                        </div>

                        <div class="drp-btns flex-wrap justify-content-center  justify-content-sm-start">
                            <button type="submit" class="j-td-btn"><i class="fa-solid fa-floppy-disk mb-1"></i> {{ ___('label.submit') }}</button>
                            <button type="submit" class="j-td-btn" name="delivered" value="1"><i class="fa-solid fa-floppy-disk mb-1"></i> {{ ___('label.submit_&_delivered') }}</button>
                            <a href="{{ route('order.index') }}" class="j-td-btn btn-red"><i class="fa-solid fa-xmark"></i> <span>{{ ___('label.cancel') }}</span> </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@pushOnce('scripts')

<script src="{{ asset('backend/js/custom/_create_order.js')}}"></script>
<script src="{{ asset('backend/js/custom/_custom_end_date.js')}}"></script>
{{-- <script src="{{ asset('backend/js/custom/_flatpicker.js')}}"></script> --}}

@endPushOnce
