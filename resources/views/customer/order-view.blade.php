<div class="m-1">

    <div class="form-input-header">
        <h4 class="title-site pb-3 mb-3"> {{ ___('menus.Order details') }} </h4>
    </div>

    <div>
        <div class="table-responsive">
            <table class="table table-responsive-sm">
                <thead class="bg">
                    <tr>
                        <th>{{ ___('label.id') }}</th>
                        <td>{{___("label.product")}}</td>
                        <td>{{___("label.variant")}}</td>
                        <td>{{___("label.quantity")}}</td>
                        <td>{{___("label.price")}}</td>
                        <td>{{___("label.status")}}</td>
                    </tr>
                </thead>

                <tbody>

                    @forelse($order->orderProducts ?? [] as $orderProduct)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ @$orderProduct->product->name }}</td>
                            <td>{{ @$orderProduct->productVariant->variant_names }}</td>
                            <td>{{ $orderProduct->quantity }}</td>
                            <td>{{ $orderProduct->price }}</td>
                            <td>{!! $orderProduct->statusBadge !!}</td>
                        </tr>

                        @empty

                        <x-no-data-found :colspan="6" />

                    @endforelse
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
