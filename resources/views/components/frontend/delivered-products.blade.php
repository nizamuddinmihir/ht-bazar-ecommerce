@props(['deliveredProducts'])


<div class="dashboard-right-container">
    <div class="dashboard-right-table-top rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Product Deliveries</h4>
        </div>

        <div class="row g-4 mb-3">

            @forelse($deliveredProducts ?? [] as $product_delivery)

            <div class="col-md-6 col-lg-4">
                <div class="rounded-3 shadow">
                    <img loading="lazy" src="{{ getImage(@$product_delivery->productStock->product->image, 'image_one') }}" alt="product" class="rounded-3 w-100" >

                    <div class="product-info p-3">
                        {{-- delivery info --}}
                        <div class="delivery-info">
                            <p class="text-truncate"> <strong>{{___('label.product')}}:</strong> <span>{{@$product_delivery->productStock->product->name}}</span> </p>

                            <strong>{{___('label.order_no')}}:</strong> <span>#{{@$product_delivery->orderProduct->order->order_code }}</span><br>
                            <strong>{{___('label.order_date')}}:</strong> <span>{{dateFormat(@$product_delivery->orderProduct->order->date) }}</span><br>
                            <strong>{{___('label.Validity end Date')}}:</strong> <span>{{dateFormat($product_delivery->end_date) }}</span><br>
                            <strong>{{___('label.status')}}:</strong> <span class="badge bg-success"> {!!$product_delivery->status_button!!}</span><br>
                        </div>
                        {{-- button show middle  --}}

                        <div class="text-center">

                            {{-- @if($product_delivery->agreed_at == null)
                                        <a class="btn btn-primary view-order mt-3" href="{{ route('customer.product.delivery.agreement.update', $product_delivery->id) }}" onclick="agreementConfirm(event)" data-remove-id="row_{{ $product_delivery->id }}" data-title="{{ ___('label.Confirmation') }}" data-text="{{ ___('alert.are_agree_to_the_terms?') }}"
                            data-confirm-button-text="{{ ___('label.Confirm') }}"
                            data-cancel-button-text="{{ ___('label.cancel') }}"
                            data-additional-details="{{$product->agreement_message}}"
                            data-reload="true"
                            >
                            <i class="fa fa-eye"></i> {{ ___('label.agree to see') }}
                            </a>

                            @else --}}

                            @if ($product_delivery->end_date >= today()->format('Y-m-d'))
                            <a href="{{ URL::signedRoute('customer.product.delivery.view.details', $product_delivery->id) }}" data-bs-modal-size="modal-lg" class="btn btn-primary view-order mt-3 modalBtn" data-bs-toggle="modal" data-bs-target="#dynamic-modal" data-bs-title="{{ ___('label.product_details') }}"> <i class="fa fa-eye"></i> {{ ___('label.view_details') }} </a>
                            @endif

                            {{-- @endif --}}

                        </div>

                        {{-- end delivery info --}}

                        <div class="stock-info d-none">


                            @if(@$product_delivery->productStock->product->product_type == \App\Enums\ProductType::OneToOne)

                            {{-- @if ($product_delivery->productStock->created_date)
                                                                <strong>{{___('label.created_date')}}:</strong>
                            <span>{{$product_delivery->productStock->created_date}}</span><br>
                            @endif --}}

                            @if ($product_delivery->productStock->email)
                            <strong>{{___('label.email')}}:</strong>
                            <span>{{@$product_delivery->productStock->email}}</span><br>
                            @endif
                            @if ($product_delivery->productStock->password)
                            <strong>{{___('label.password')}}:</strong>
                            <span>{{@$product_delivery->productStock->password}}</span><br>
                            @endif

                            {{-- @if ($product_delivery->productStock->account_type)
                                                                <strong>{{___('label.account_type')}}:</strong>
                            <span>{{$product_delivery->productStock->account_type}}</span><br>
                            @endif --}}

                            @if ($product_delivery->productStock->key)
                            <strong>{{___('label.key')}}:</strong>
                            <span>{{@$product_delivery->productStock->key}}</span><br>
                            @endif


                            {{-- @if ($product_delivery->productStock->expiry_date)
                                                                <strong>{{___('label.expiry_date')}}:</strong>
                            <span>{{$product_delivery->productStock->expiry_date}}</span><br>
                            @endif --}}

                            @if ($product_delivery->productStock->download_link)
                            <strong>{{___('label.download_link')}}:</strong>
                            <span>{{@$product_delivery->productStock->download_link}}</span><br>
                            @endif
                            @if ($product_delivery->productStock->instruction)
                            <strong>{{___('label.instruction')}}:</strong>
                            <span>{!! $product_delivery->productStock->instruction !!}</span><br>
                            @endif



                            @elseif(@$product_delivery->productStock->product->product_type == \App\Enums\ProductType::SharedAccount)

                            @if ($product_delivery->productStock->email)
                            <strong>{{___('label.email')}}:</strong>
                            <span>{{@$product_delivery->productStock->email}}</span><br>
                            @endif

                            @if ($product_delivery->productStock->password)
                            <strong>{{___('label.password')}}:</strong>
                            <span>{{@$product_delivery->productStock->password}}</span><br>
                            @endif

                            @if ($product_delivery->productStock->login_link)
                            <strong>{{___('label.login_link')}}:</strong>
                            <span>{{@$product_delivery->productStock->login_link}}</span><br>
                            @endif

                            @if ($product_delivery->productStock->instruction)
                            <strong>{{___('label.instruction')}}:</strong>
                            <span>{!!$product_delivery->productStock->instruction!!}</span><br>
                            @endif

                            @elseif(@$product_delivery->productStock->product->product_type == \App\Enums\ProductType::FamilyBasedProduct)

                            @if ($product_delivery->orderProduct->order->customer->email)
                            <strong>{{___('label.email')}}:</strong>
                            <span>{{@$product_delivery->orderProduct->order->customer->email}}</span><br>
                            @endif

                            @if ($product_delivery->productStock->note)
                            <strong>{{___('label.instruction')}}:</strong>
                            <span>{!! $product_delivery->productStock->note !!}</span><br>
                            @endif

                            @endif
                        </div>

                    </div>
                </div>
            </div>

            @empty

            <x-no-data-found-delivery message="{{ ___('label.No delivered products available') }}" />

            @endforelse

        </div>

        @if (count(@$deliveredProducts ?? [] ))
        <x-paginate-show :items="$deliveredProducts" />
        @endif

    </div>
</div>


@include('backend.partials.dynamic_modal_frontend')



@push('scripts')
{{-- <script>
    $(document).ready(function() {
        $('#customer_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_customer_id").attr("value", id);
        });
    });

</script> --}}

{{-- <script src="{{ asset('backend/js/custom/agreement_ajax.js') }}"></script> --}}

<script src="{{ asset('backend/js/custom/dynamic_modal_frontend.js') }}"></script>

@endpush
