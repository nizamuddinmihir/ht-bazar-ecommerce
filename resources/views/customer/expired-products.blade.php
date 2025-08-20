@extends('frontend.master')

@section('title', ___("menus.Dashboard") . ' | ' . settings('name'))

@section('maincontent')

<section class="user-dashboard mt-20 pb-80">
    <div class="container">

        {{-- Customer Sliding Notice --}}

        <x-frontend.top-bar.customer-panal-sliding-notice />

        {{-- End Customer Sliding Notice --}}

        <div class="row">
            <div class="col-12 d-lg-none mb-20">
                <button class="btn btn-primary dashboard-tools" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample">
                    <i class="ti-angle-double-right"></i>
                </button>
            </div>

            <div class="col-lg-3">
                @include('customer.sidebar')
            </div>

            <div class="col-lg-9">
                <div class="dashboard-right-container">
                    <div class="dashboard-right-table-top rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4>Products</h4>
                        </div>

                        <div class="row g-4">
                            @forelse($product_deliveries ?? [] as $product_delivery)
                            <div class="col-md-6 col-lg-4">
                                <div class="d-block c-pointer active-product">
                                    <div class="pr-details-container d-flex flex-column gap-3 rounded-3 overflow-hidden">
                                        <div class="product-thumb rounded-3 overflow-hidden">
                                            {{-- <img loading="lazy" src="{{ asset('frontend/assets/img/hero-right1.webp') }}" alt="image" class="img-fluid"> --}}
                                            <img loading="lazy" src="{{ getImage(@$product_delivery->productStock->product->image, 'image_one') }}" alt="product" class="rounded">
                                        </div>

                                        <div class="product-info">
                                            <div class="delivery-info">

                                                <strong>{{___('label.product')}}:</strong>	<span>{{@$product_delivery->productStock->product->name}}</span><br>

                                                <strong>{{___('label.order_no')}}:</strong> 	<span>#{{@$product_delivery->orderProduct->order->order_code }}</span><br>
                                                <strong>{{___('label.order_date')}}:</strong> 	<span>{{dateFormat(@$product_delivery->orderProduct->order->date) }}</span><br>

                                                <strong>{{___('label.Validity end Date')}}:</strong> <span>{{dateFormat($product_delivery->end_date) }}</span><br>


                                                <strong>{{___('label.status')}}:</strong>
                                                @if($product_delivery->is_active)
                                                <span class="badge bg-success"> Active</span>
                                                @else
						<span class="badge bg-danger"> Expired</span>
                                                @endif

                                            </div>

                                            {{-- end delivery info --}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @empty
                            <x-no-data-found message="Once your product get expired you can see the details in here" />
                            @endforelse

                        </div>

                        @if (count(@$product_deliveries ?? [] ))
                        <x-paginate-show :items="$product_deliveries" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#customer_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_customer_id").attr("value", id);
        });
    });

</script>

<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>

@endpush
