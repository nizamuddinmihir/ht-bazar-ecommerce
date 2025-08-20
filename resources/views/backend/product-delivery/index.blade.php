@extends('backend.partials.master')

@section('title', ___('menus.product_delivery') )

@section('maincontent')
<div class="container-fluid dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('order.index') }}" class="breadcrumb-link">{{ ___('menus.product_delivery') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.list') }}</a></li>
        </ol>
    </nav>

    <div class="card">

        @isset($data['stock'])
        <div class="mb-3">
           

           
            <strong>{{___('label.account_type')}}:</strong> <span>{!!$data['stock']->product->my_product_type!!}</span><br>
          
                <strong>{{___('label.product_name')}}:</strong> <span>{{$data['stock']->product->name}}</span><br>
            
            @if ($data['stock']->created_date) 
                <strong>{{___('label.created_date')}}:</strong> <span>{{$data['stock']->created_date}}</span><br>
            @endif

            @if ($data['stock']->email) 
                <strong>{{___('label.email')}}:</strong> <span>{{$data['stock']->email}}</span><br>
            @endif
            @if ($data['stock']->password) 
                <strong>{{___('label.password')}}:</strong> <span>{{$data['stock']->password}}</span><br>
            @endif

            @if ($data['stock']->account_type) 
                <strong>{{___('label.account_type')}}:</strong> <span>{{$data['stock']->account_type}}</span><br>
            @endif
            @if ($data['stock']->key) 
                <strong>{{___('label.key')}}:</strong> <span>{{$data['stock']->key}}</span><br>
            @endif

            @if ($data['stock']->account_email_password) 
                <strong>{{___('label.account_email_password')}}:</strong> <span>{{$data['stock']->account_email_password}}</span><br>
            @endif
    

            @if ($data['stock']->family_head_email) 
                <strong>{{___('label.family_head_email')}}:</strong> <span>{{$data['stock']->family_head_email}}</span><br>
            @endif
            @if ($data['stock']->family_head_password) 
                <strong>{{___('label.family_head_password')}}:</strong> <span>{{$data['stock']->family_head_password}}</span><br>
            @endif
           
        </div>
        <hr>
        @endisset
        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.product_delivery') }}</h4>

            @if (hasPermission('product_delivery_create'))
                @if(isset($data['stock']))
                    @if($data['remain_assign_count'] > 0)
                        <a href="{{ route('product.delivery.create', ['stock_id' => \Request()->stock_id]) }}" class="j-td-btn"> <img loading="lazy" src="{{ asset('backend') }}/icons/icon//plus-white.png" class="jj" alt="no image"> <span>{{ ___('menus.add') }}</span> </a>
                    @endif
                @else 
        
                <a href="{{ route('product.delivery.create', ['stock_id' => \Request()->stock_id]) }}" class="j-td-btn"> <img loading="lazy" src="{{ asset('backend') }}/icons/icon//plus-white.png" class="jj" alt="no image"> <span>{{ ___('menus.add') }}</span> </a>

                @endif
            @endif
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-sm">
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.stock') }}</th>
                            <th>{{ ___('label.order') }}</th>
                            <th>{{ ___('label.customer_info') }}</th>
                            <th>{{ ___('label.start_date') }}</th>
                            <th>{{ ___('label.end_date') }}</th>
                            <th>{{ ___('label.Status') }}</th>
                            <th>{{ ___('label.action') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data['deliveries'] ?? [] as $delivery)
                        <tr id="row_{{ $delivery->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td> {{ @$delivery->productStock->product->name . ' - ' . @$delivery->productStock->productVariant->variant_names  }}</td>
                            <td> {{ @$delivery->orderProduct->product->name . ' - ' . @$delivery->orderProduct->order->order_code }} </td>
                            <td> 
                                {{ @$delivery->orderProduct->order->customer->name }} <br> 
                                {{ $delivery->customer_email }} <br> 
                                {{ @$delivery->orderProduct->order->customer->phone }} 
                            </td>
                            <td> {{ dateFormat($delivery->start_date) }} </td>
                            <td> {{ dateFormat($delivery->end_date) }} </td>
                            <td> 
                                {!! $delivery->status_button !!}

                            </td>

                            <td>
                                <div class="d-flex" data-toggle="dropdown">
                                    <a class="p-2" href="javascript:void()"> <i class="fa fa-ellipsis-v"></i> </a>
                                </div>

                                <div class="dropdown-menu">

                                    @if (hasPermission('order_update'))
                                    <a href="{{ route('product.delivery.edit', ['id' => $delivery->id, 'stock_id' => \Request()->stock_id]) }}" class="dropdown-item"><i class="fa fa-edit" aria-hidden="true"></i> {{ ___('label.edit') }}</a>
                                    @endif

                                    @if (hasPermission('order_delete'))
                                    <a class="dropdown-item" href="{{ route('product.delivery.delete', $delivery->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $delivery->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa fa-trash"></i> {{ ___('label.delete') }} </a>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <x-no-data-found :colspan="8" />
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (count(@$deliveries ?? [] ))
            <x-paginate-show :items="$deliveries" />
            @endif

        </div>
    </div>
</div>

@endsection()


@push('scripts')
<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush
