@php
$credentialLink = URL::signedRoute('orders.guest.verify', ['order' => $order->id]);
@endphp

<div id="copyContent" class="overflow-hidden">
    <ul>
        <li>Order Number: {{ $order->order_code }}</li>
        <li>Assign to: {{ $order->customer->email }}</li>
        <li>Credentials Link:
            <span id="cLinkSpan" class="d-none">{{ $credentialLink }}</span>
            <input type="text" class="form-control input-style-1" value="{{ $credentialLink }}" id="cLink">
        </li>
    </ul>

    @foreach ($order->orderProducts as $item)
    <ul>
        <li>Product name: {{ $item->product->name }} </li>
        <li>Validity upto: {{ dateFormat($item->productDelivery?->end_date) }} </li>
    </ul>
    @endforeach

    <p>Order Successfully Delivered, to view delivery please visit credentials link </p>
</div>

<div class="d-flex gap-3">
    <button class="custom-btn-outline" onclick="copyOrderDeliveryContent()">📋 Copy Info</button>
    <a href="{{ $credentialLink }}" class="j-td-btn">{{ ___('label.guest_view') }}</a>
    <a href="{{ route('order.index') }}" class="j-td-btn">{{ ___('label.orders') }}</a>
</div>


<script>
    function copyOrderDeliveryContent() {

        document.getElementById('cLinkSpan').classList.remove('d-none')

        const content = document.getElementById('copyContent').innerText;

        navigator.clipboard.writeText(content)
            .then(() => swalAlert("Copied to clipboard!", "success"))
            .catch(err => {
                swalAlert("Failed to copy!", "error");
                console.log('Failed to copy: ' + err);
            });

        document.getElementById('cLinkSpan').classList.add('d-none')

    }

    // function copyOrderDeliveryContent() {
    //     const content = [...document.querySelectorAll('#copyContent li, #copyContent p')].map(el => el.innerText.trim()).join('\n');

    //     const textarea = document.createElement('textarea');
    //     textarea.value = content;
    //     document.body.appendChild(textarea);
    //     textarea.select();

    //     console.log('Copying this content:\n', content); // Debug log

    //     try {
    //         document.execCommand('copy');
    //         swalAlert("Copied to clipboard!", "success");
    //     } catch (err) {
    //         swalAlert("Failed to copy!", "error");
    //         console.log('Failed to copy: ' + err);
    //     }

    //     document.body.removeChild(textarea);
    // } 

</script>
