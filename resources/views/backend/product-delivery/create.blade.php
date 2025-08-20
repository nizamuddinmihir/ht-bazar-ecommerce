@extends('backend.partials.master')

@section('title', ___('menus.product_delivery'))


@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('stock.manage.index', ['product_id' => \Request()->product_id]) }}" class="breadcrumb-link active">{{ ___('menus.stock_manage') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link">{{ ___('menus.product_delivery') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">
                    @if(\Request()->id)
                    {{ ___('label.renew') }}
                    @else
                    {{ ___('label.create') }}
                    @endif
                </a></li>
        </ol>
    </nav>


    <div class="card">
        <div class="card-body">
            <div class="form-input-header">
                @if(\Request()->id)
                <h4 class="title-site">{{ ___('menus.renew_product_delivery') }} </h4>
                @else
                <h4 class="title-site">{{ ___('menus.create_product_delivery') }} </h4>

                @endif
            </div>

            <form action="{{ route('product.delivery.store', ['id' => \Request()->id]) }}" method="post" onsubmit="submitForm(event)" data-redirect-url="{{ route('stock.manage.index', ['product_id' => \Request()->product_id]) }}">
                @csrf
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label for="stock_id">{{ ___('label.stock_product') }} <span class="text-danger">*</span> </label>
                        <select name="stock_id" id="stock_id" class="form-control input-style-1 select2" data-placeholder="{{ ___('placeholder.Select stock product') }}">
                            <option></option>
                            @foreach ($stocks as $item)
                            <option value="{{ $item->id }}" @selected($item->id == request('stock_id'))>{{ @$item->product->name . ' - ' . @$item->productVariant->variant_names  }} - {!! @$item->product->my_product_type !!} </option>
                            @endforeach
                        </select>

                        <small class="text-danger error-text d-none mt-2" data-error-for="stock_id"></small>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="order_product_id">{{ ___('label.order_product') }} <span class="text-danger">*</span> </label>
                        <select name="order_product_id" id="order_product_id" class="form-control input-style-1 select2" data-placeholder="{{ ___('placeholder.Select order product') }}">
                            <option></option>
                            @foreach ($orderProducts ?? [] as $item)
                            <option value="{{ $item->id }}">{{ @$item->product->name . ' - ' . @$item->productVariant->variant_names . ' - ' . @$item->order->order_code }} </option>
                            @endforeach
                        </select>

                        <small class="text-danger error-text d-none mt-2" data-error-for="order_product_id"></small>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="customer_email">{{ ___('label.customer_email') }} <span class="text-danger">*</span> </label>
                        <input type="email" name="customer_email" id="customer_email" class="form-control input-style-1" placeholder="{{ ___('placeholder.customer_email') }}">
                        <small class="text-danger error-text d-none mt-2" data-error-for="customer_email"></small>
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="start_date">{{ ___('label.start_date') }} <span class="text-danger">*</span> </label>
                        <input type="date" name="start_date" id="start_date" class="form-control input-style-1" value="{{ today() }}" placeholder="{{ ___('placeholder.start_date') }}">
                        <small class="text-danger error-text d-none mt-2" data-error-for="start_date"></small>
                    </div>

                    <x-form.input-custom-end-date name="end_date" follow="start_date" parent=".row" col="col-md-6" />

                    <x-form.input-file col="col-md-6" name="delivery_attachment" />

                    <x-form.input col="col-md-6" name="purchase_price" type="number" />

                </div>

                @include('backend.partials.form-buttons', ['cancelRoute' => route('stock.manage.index', ['product_id' => \Request()->product_id]) ])

            </form>
        </div>
    </div>

</div>
@endsection



@push('scripts')

<script src="{{ asset('backend/js/custom/product_delivery.js') }}"></script>
<script src="{{ asset('backend/js/custom/_custom_end_date.js')}}"></script>

@endpush
