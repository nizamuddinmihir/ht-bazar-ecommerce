        <div class="pr-details-container d-flex flex-sm-nowrap flex-wrap gap-3 rounded-3">

            <div class="product-thumb flex-shrink-0">
                {{-- <img loading="lazy" src="{{ asset('frontend/assets/img/hero-right1.webp') }}" alt="image" class="img-fluid"> --}}
                <img loading="lazy" src="{{ getImage(@$product_delivery->productStock->product->image, 'image_one') }}" alt="product" class="rounded img-fluid">
            </div>

            <div class="product-info">
                {{-- delivery info --}}

                <div class="delivery-info mb-3">

                    <strong>{{___('label.product')}}:</strong>
                    <span>{{@$product_delivery->productStock->product->name}}</span><br>

                    <strong>{{___('label.order_no')}}:</strong> <span>#{{@$product_delivery->orderProduct->order->order_code }}</span><br>
                    <strong>{{___('label.order_date')}}:</strong> <span>{{dateFormat(@$product_delivery->orderProduct->order->date) }}</span><br>

                    <strong>{{___('label.Validity end Date')}}:</strong> <span>{{dateFormat($product_delivery->end_date) }}</span><br>


                    <strong>{{___('label.status')}}:</strong>
                    <span class="badge bg-success"> {!!$product_delivery->status_button!!}</span>
                </div>
                {{-- button show middle  --}}



                {{-- end delivery info --}}

                <div class="stock-info">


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
                    <div class="input-group mb-2">
                        <input type="text" id="copyContent" class="form-control" value="{{@$product_delivery->productStock->download_link}}" readonly>
                        <span class="input-group-text c-pointer" onclick="copyOrderDeliveryContent()"><i class="fa-regular fa-copy"></i></span>
                    </div>
                    @endif
                    @if ($product_delivery->productStock->instruction)
                    <strong>{{___('label.instruction')}}:</strong>
                    <p>{!! $product_delivery->productStock->instruction !!}</p>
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

                    @if ($product_delivery->customer_email)
                    <strong>{{___('label.email')}}:</strong>
                    <span>{{@$product_delivery->customer_email}}</span><br>
                    @endif

                    @if ($product_delivery->productStock->invitation_link)
                    <strong>{{___('label.invitation_link')}}:</strong>
                    <span>{{@$product_delivery->productStock->invitation_link}}</span><br>
                    @endif

                    @if ($product_delivery->productStock->note)
                    <strong>{{___('label.note')}}:</strong>
                    <span>{!! $product_delivery->productStock->note !!}</span><br>
                    @endif

                    @endif
                </div>

                @if($product_delivery->attachment)
                <div>
                    <a class="btn btn-info" data-bs-toggle="collapse" href="#collapseAttachment"> Delivery Proof </a>

                    <div class="collapse pt-3" id="collapseAttachment">
                        <img loading="lazy" src="{{ getImage(@$product_delivery->attachment, 'original') }}" alt="attachment" class="w-100">
                    </div>
                </div>
                @endif

            </div>
        </div>




        <script>
            function copyOrderDeliveryContent() {
                const content = document.getElementById('copyContent').value;

                navigator.clipboard.writeText(content)
                    .then(() => swalAlert("Copied to clipboard!", "success"))
                    .catch(err => {
                        swalAlert("Failed to copy!", "error");
                        console.log('Failed to copy: ' + err);
                    });
            }

        </script>
