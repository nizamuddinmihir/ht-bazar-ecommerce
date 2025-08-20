@extends('backend.partials.master')
@section('title')
{{ ___('menus.product') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('product.index') }}" class="breadcrumb-link">{{ ___('menus.product') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('product.index') }}" class="breadcrumb-link active">{{ ___('label.list') }}</a></li>
        </ol>
    </nav>

    <div class="card ">

        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.product') }}</h4>

            <div class="d-flex gap-3 align-items-center">
                <button class="custom-btn-outline" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter"><i class="fa-solid fa-filter"></i> Filter <i class="fa-solid fa-chevron-down"></i></button>
                @if (hasPermission('product_create'))
                <a href="{{ route('product.create') }}" class="j-td-btn"> <i class="icon-plus"></i> <span>{{ ___('menus.add') }}</span> </a>
                @endif
            </div>
            
        </div>

        <div class="card-body">
            <div id="collapseFilter" @class(['collapse mb-3', 'show' => request()->hasAny(['product_name','category'])])>
                <form action="{{route('product.index')}}" method="GET">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="label-style-1" for="product_name">{{ ___('label.product_name') }}</label>
                            <input type="text" id="product_name" name="product_name" placeholder=" {{ ___('label.product_name') }}" class="form-control input-style-1" value="{{ request('product_name',old('product_name')) }}" xoninput="searchOn(this.value, 'tr.items');">
                            @error('product_name') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>
                        <div class="form-group col-md-6 ">
                            <label class="label-style-1" for="category">{{ ___('label.category') }} <span class="text-danger">*</span> </label>
                            <select name="category" class="form-control input-style-1 select2 category">
                                <option></option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category',old('category'))==$category->id) >{{ $category->title }} </option>
                                @endforeach
                            </select>
                            @error('category') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md6">
                            <div class="d-flex gap-2">
                                <button type="submit" class="j-td-btn mr-2"><i class="fa fa-filter "></i> {{ ___('label.filter') }}</button>
                                <a href="{{route('product.index')}}" class="j-td-btn btn-red mr-2"><i class="fa fa-eraser"></i> {{ ___('label.clear') }}</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table ">
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.name') }}</th>
                            <th>{{ ___('label.image') }}</th>
                            <th>{{ ___('label.category') }}</th>
                            <th>{{ ___('label.price') }}</th>
                            <th>{{ ___('label.status') }}</th>
                            <th>{{ ___('label.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($products as $key => $product)
                        <tr id="row_{{ $product->id }}" class="items">
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td> {{ $product->name }} </td>
                            <td> <img loading="lazy" src="{{ asset('storage/'.$product->image) }}" alt="product" class="rounded" width="40" height="40"> </td>
                            <td> {{ $product->category?->title }} <br> {{ $product->subCategory?->title }}</td>
                            <td> 
                                {{ ___('label.selling_price:') }} <b>{{ $product->selling_price . settings('currency_symbol') }}</b><br>
                                 @isset($product->discount_price)
                                     {{___('label.discount_price: ')}} <b>{{ $product->discount_price . settings('currency_symbol') }}</b>
                                 @endisset
                            </td>
                            <td>{!! $product->myProductStatus !!}</td>
                            <td>
                                <div class="d-inline-flex gap-2 align-items-center">
                                    @if (hasPermission('product_update'))
                                    <a href="{{ route('product.edit', $product->id) }}" title="{{ ___('label.edit') }}" class="action-badge badge-success"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                    @endif

                                    @if (hasPermission('product_delete'))
                                    <a class="action-badge badge-danger" title="{{ ___('label.delete') }}" href="{{ route('product.delete', $product->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $product->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa fa-trash"></i></a>
                                    @endif

                                    {{-- <a href="{{ route('productblog.index', ['product_id' => $product->id]) }}" title="{{ ___('label.View Blog') }}" class="action-badge badge-success"><i class="fa fa-eye" aria-hidden="true"></i> </a>
                                    <a href="{{ route('productfaq.index', ['product_id' => $product->id]) }}" title="{{ ___('label.View Faqs') }}" class="action-badge badge-danger"><i class="icon-notebook" aria-hidden="true"></i> </a> --}}
                                    <a href="{{ route('product.details', ['permalink' => $product->permalink]) }}" title="{{ ___('label.preview') }}" target="_blank" class="action-badge badge-success"><i class="icon-cursor-move" aria-hidden="true"></i> </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <x-no-data-found :colspan="8" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if (count($products))
            <x-paginate-show :items="$products" />
            @endif
            <!-- pagination component -->
        </div>
    </div>



</div>

@endsection()

@push('scripts')
<script>
    $(document).ready(function() {
        $('#product_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_product_id").attr("value", id);
        });
    });

</script>

<script>
    $(document).ready(function() {
        $('.renew_notice').on('change', function() {
            const url = $(this).data('url');
            const data = {
                id: $(this).data('id')
                , renew_notice: $(this).is(':checked') ? 1 : 0
            }
            $.ajax({
                url: url
                , type: 'PUT'
                , data: data
                , success: function(response) {
                    if (typeof swalAlert !== "function") {
                        console.log(response.message);
                        return;
                    }

                    if (response.status == true) {
                        swalAlert(response.message, "success");
                    } else {
                        swalAlert(response.message, "error");
                    }
                }
            });
        });
    });

</script>

<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush
