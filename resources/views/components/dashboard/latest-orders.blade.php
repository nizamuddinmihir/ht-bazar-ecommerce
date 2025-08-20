<div class="card d-none d-md-block">
    <div class="card-header">
        <h4 class="card-title">Latest Orders</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-responsive-sm">
                <thead class="bg">
                    <tr>
                        <th>{{ ___('label.order_no') }}</th>
                        <th>{{ ___('label.customer_name') }}</th>
                        <th>{{ ___('label.product_name') }}</th>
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
                        <td> {{ @$order->customer->name}} </td>
                        <td>
                            @foreach($order->products ?? [] as $product)
                                <b>{{ $loop->iteration }}:</b> 
                                {{ Str::limit($product->name ?? 'N/A', 40) }} 
                                <b>(x {{ $product->pivot->quantity ?? 0 }})</b><br>
                            @endforeach
                        </td>

                        <td> {{ priceFormat($order->total_price) }}</td>
                        <td> {{ dateTimeFormat($order->ordered_at) }}</td>
                        {{-- <td> {{ priceFormat($order->total_discount) }}</td> --}}
                        <td> {!! $order->status_badge !!}</td>
                        <td>
                            <div class="d-inline-flex gap-3 align-items-center">
                                @if (hasPermission('order_view_read'))
                                <a href="{{ route('order.view', ['id' => $order->id]) }}" class="action-badge badge-danger" title="{{ ___('label.view') }}"> <i class="fa fa-eye"></i> </a>
                                @endif

                                @if (hasPermission('order_delete'))
                                <a class="action-badge badge-success" href="{{ route('order.delete', $order->id) }}" title="{{ ___('label.delete') }}" onclick="tryDelete(event)" data-remove-id="row_{{ $order->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa-regular fa-trash-can"></i> </a>
                                @endif
                            </div>


                            {{-- <div class="d-flex" data-toggle="dropdown">
                                <a class="p-2" href="javascript:void()"> <i class="fa fa-ellipsis-v"></i> </a>
                            </div>

                            <div class="dropdown-menu">
                                <a href="{{ route('order.view', ['id' => $order->id]) }}" class="dropdown-item"> <i class="fa fa-eye"></i> {{ ___('label.view') }}</a>
        </div> --}}
        </td>
        </tr>
        @empty
        <x-no-data-found :colspan="8" />
        @endforelse
        </tbody>
        </table>
    </div>
</div>
</div>


<div class="d-md-none">
    @forelse($orders as $order)
    <div class="card replace-card p-0 mb-3">
        <div class="card-header mb-0 p-sm-3 flex-row align-items">
            <h6 class="mb-0">#{{ $order->order_code }}</h6>
            <div class="dropdown">
                <button class="p-0 dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><i class="icon-options-vertical"></i></button>

                <ul class="dropdown-menu">
                    @if (!$order->customer->role_id)
                    <li> <a href="{{ route('order.guest.link.generate', ['id' => $order->id]) }}" class="dropdown-item modalBtn" data-toggle="modal" data-target="#dynamic-modal"> <i class="fa-solid fa-link"></i> {{ ___('label.link_generate') }}</a></li>
                    @endif

                    @if (hasPermission('order_view_read'))
                    <li> <a href="{{ route('order.view', ['id' => $order->id]) }}" class="dropdown-item"> <i class="fa fa-eye"></i> {{ ___('label.view') }}</a></li>
                    @endif

                    @if (hasPermission('order_review_request'))
                    <li> <a href="{{ route('order.review.request', $order->id) }}" class="dropdown-item" onclick="reviewRequest(event)" data-title="{{ ___('label.review_request') }}" data-text="{{ ___('alert.send_request_for_mail') }}" data-confirm-button-text="{{ ___('label.send_request') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fas fa-paper-plane"></i> {{ ___('label.review_request') }} </a></li>
                    @endif

                    @if (hasPermission('order_update'))
                    <li> <a href="{{ route('order.footprint', $order->id) }}" class="dropdown-item"><i class="fa fa-eye" aria-hidden="true"></i> {{ ___('label.footprint') }}</a></li>
                    @endif

                    @if (hasPermission('order_update'))
                    <li> <a href="{{ route('order.edit', $order->id) }}" class="dropdown-item"><i class="fa fa-edit" aria-hidden="true"></i> {{ ___('label.edit') }}</a> </li>
                    @endif

                    @if (hasPermission('order_delete'))
                    <li> <a href="{{ route('order.delete', $order->id) }}" class="dropdown-item" onclick="tryDelete(event)" data-remove-id="row_{{ $order->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa fa-trash"></i> {{ ___('label.delete') }} </a> </li>
                    @endif

                </ul>
            </div>
        </div>
        <div class="card-body bg-white p-sm-3">
            <div class="top-container mb-2 mb-sm-4">
                <div class="author">
                    <div class="auth-thumb"><img loading="lazy" src="{{ getImage($order->customer->image) }}" alt=""></div>
                    <div class="auth-name">
                        <h6 class="mb-1 mb-sm-2">{{ @$order->customer->name}}</h6>
                        <p class="mb-0">{{ @$order->customer->email}}</p>
                    </div>
                </div>

                {!! $order->status_badge !!}
            </div>

            <div class="mb-2">
                <ul>
                    @foreach($order->orderProducts ?? [] as $orderProduct)
                    <li class="d-flex flex-wrap align-items-center fs-14 lh-1 justify-content-between mb-1" title="{{ @$orderProduct->product->name . ' - ' . @$orderProduct->productVariant->variant_names}}">
                        {{ str(@$orderProduct->product->name)->limit(38)}}
                        <small> {{ str(@$orderProduct->productVariant->variant_names)->limit(20) }}</small>
                        <a href="{{ url("stock-manage?product_id=".$orderProduct->product->id) }}" class="ml-1 badge rounded-pill py-1 lh-1 bullet-badge-success"> <i class="fa fa-eye"></i> {{ ___('label.stock') }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="bottom-container lh-1 d-flex gap-1 justify-content-between align-items-center mb-1">
                <h6 class="mb-0">Price</h6>
                <p class="mb-0">{{ priceFormat($order->total_price) }}</p>
            </div>

            <div class="bottom-container lh-1 d-flex gap-1 justify-content-between align-items-center">
                <h6 class="mb-0">{{ ___("label.ordered_at") }}</h6>
                <p class="mb-0">{{ dateTimeFormat($order->ordered_at) }}</p>
            </div>

        </div>
    </div>
    @empty
    <x-no-data-found message="{{ ___('alert.No order found') }}" />
    @endforelse


    <a href="{{ route('order.create') }}" class="add-btn"><i class="icon-plus"></i></a>
</div>
