@extends('backend.partials.master')

@section('title', ___('menus.orders'))

@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item">{{ ___('menus.orders') }}</li>
        </ol>
    </nav>

    <div class="card ">
        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.orders') }}</h4>
            <div class="d-flex gap-3">
                <button class="custom-btn-outline" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                    <i class="fa-solid fa-filter"></i> Filter <i class="fa-solid fa-chevron-down"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- Filter Section --}}
            <div id="collapseFilter" @class(['collapse mb-3', 'show'=> request()->hasAny(['search','product_name','date_range','status'])])>
                <form action="{{ url()->current() }}" method="GET">
                    <div class="row">
                        <x-form.input name="search" :value="request('search')" label="{{ ___('label.search by') }}" placeholder="{{ ___('placeholder.Enter any (customer name, email, phone, order code, tnxId)') }}" />
                        <x-form.input name="product_name" :value="request('product_name')" />

                        <div class="form-group col-sm-6 col-md-4 col-lg-3">
                            <label class="label-style-1" for="date_range">{{ ___('label.date_range') }}</label>
                            <input type="text" name="date_range" class="form-control input-style-1 flatpickr-range" value="{{ request('date_range') }}" placeholder="{{ ___('label.date_range') }}">
                        </div>

                        @php
                        $orderStatus = array_map(fn($name) => ___("label.{$name}"), array_column(\App\Enums\OrderStatus::cases(), 'name', 'value'));
                        @endphp

                        <x-form.select name="status" :value="request('status')" :data="$orderStatus" :selected="request('status')" />
                    </div>
                    <x-form.buttons :filter="true" cancelUrl="{{ url()->current() }}" />
                </form>
            </div>

            {{-- Orders Table --}}
            <div class="d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-responsive-sm">
                        <thead class="bg">
                            <tr>
                                <th>{{ ___('label.order_no') }}</th>
                                <th>{{ ___('label.customer_name') }}</th>
                                <th>{{ ___('label.products') }}</th>
                                <th>{{ ___('label.price') }}</th>
                                <th>{{ ___('label.date_and_time') }}</th>
                                <th>{{ ___('label.status') }}</th>
                                <th>{{ ___('label.action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                            <tr id="row_{{ $order->id }}">
                                <td> {{ $order->order_code }}</td>
                                <td> {{ $order->customer->name ?? 'Guest' }} </td>
                                <td>
                                    @foreach($order->products ?? [] as $product)
                                        <b>{{ $loop->iteration }}:</b> {{ $product->name ?? 'N/A' }} <b>(x {{ $product->pivot->quantity ?? 0 }})</b><br>
                                    @endforeach
                                </td>

                                <td> {{ priceFormat($order->total_price) }}</td>
                                <td> {{ dateTimeFormat($order->ordered_at) }}</td>
                                <td>{!! $order->statusBadge !!}</td>
                                <td>
                                    <div class="d-inline-flex gap-3 align-items-center">
                                        @if (hasPermission('order_view_read'))
                                        <a href="{{ route('order.view', ['id' => $order->id]) }}" class="action-badge badge-success" title="{{ ___('label.view') }}"> <i class="fa fa-eye"></i> </a>
                                        @endif

                                        @if (hasPermission('order_delete'))
                                        <a class="action-badge badge-danger" href="{{ route('order.delete', $order->id) }}" title="{{ ___('label.delete') }}" onclick="tryDelete(event)" data-remove-id="row_{{ $order->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa-regular fa-trash-can"></i> </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <x-no-data-found :colspan="10" />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (count($orders))
                <x-paginate-show :items="$orders" />
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush
