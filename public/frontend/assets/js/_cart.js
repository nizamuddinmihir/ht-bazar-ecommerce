// $(document).ready(function () {
//     // Update quantity and cart subtotal
//     $(document).on('click', '.cart-update .minus, .cart-update .plus', function () {
//         const isPlus = $(this).hasClass('plus');
//         const cartId = $(this).data('id');
//         const inputField = $(`.quantity-input[data-id="${cartId}"]`);
//         const itemPriceField = $(`.item-total-price[data-id="${cartId}"]`);
//         const itemQuantityField = $(`.item-quantity[data-id="${cartId}"]`);
//         let currentQuantity = parseInt(inputField.val());

//         // Update quantity based on button type
//         if (isPlus) {
//             currentQuantity += 1;
//         } else {
//             currentQuantity = Math.max(1, currentQuantity - 1); // Prevent quantity < 1
//         }

//         // Update input and display fields
//         inputField.val(currentQuantity);
//         itemQuantityField.text(currentQuantity);

//         // Make AJAX call to update cart
//         $.ajax({
//             url: '/cart/update', // Your route for updating the cart
//             type: 'POST',
//             data: {
//                 cart_id: cartId,
//                 quantity: currentQuantity,
//                 _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
//             },
//             success: function (response) {
//                 console.log(response);
//                 if (response.status) {
//                     // Update individual item price and subtotal
//                     itemPriceField.text(response.data.item_price + " ৳");
//                     $('.total-price').text(response.data.subtotal + " ৳");
//                     $('.cart-total-price').text(response.data.total_price + " ৳");
//                     $('.cart-total-quantity').text(response.data.total_quantity );
//                 } else {

//                     alert('Failed to update the cart. Please try again.');
//                 }
//             },
//             error: function () {
//                 alert('An error occurred while updating the cart. Please try again.');
//             }
//         });
//     });

//     // Remove item from cart
//     $(document).on('click', '.remove-item', function () {
//         const cartId = $(this).data('id');

//         $.ajax({
//             url: '/cart/delete', // Your route for removing an item
//             type: 'POST',
//             data: {
//                 cart_id: cartId,
//                 _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
//             },
//             success: function (response) {
//                 if (response.status) {
//                     // Remove item from DOM and update subtotal
//                     $(`.view-cart-item-container:has(.remove-item[data-id="${cartId}"])`).remove();
//                     $('.total-price').text(response.data.subtotal + " ৳");
//                     $('.cart-total-price').text(response.data.total_price + " ৳");
//                     $('.cart-total-quantity').text(response.data.total_quantity );
//                 } else {
//                     alert('Failed to remove the item. Please try again.');
//                 }
//             },
//             error: function () {
//                 alert('An error occurred while removing the item. Please try again.');
//             }
//         });
//     });
// });




$(document).ready(function () {
    // CSRF setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Add to Cart (form submit)
    $(document).on('submit', '.add-to-cart-form', function (e) {
        e.preventDefault();

        const form = $(this);
        const button = form.find('button');
        const productId = form.data('id');
        const quantity = form.find('input[name="quantity"]').val();

        $.ajax({
            type: 'POST',
            url: '/cart/store/' + productId,
            data: { quantity },
            beforeSend: () => {
                button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');
            },
            success: (res) => {
                if (res.status) {
                    toastr.success(res.message);
                    refreshCart();
                } else {
                    toastr.warning(res.message);
                }
            },
            error: () => {
                toastr.error('Something went wrong.');
            },
            complete: () => {
                button.prop('disabled', false).html('<i class="bi bi-bag me-2"></i> Add to Cart');
            }
        });
    });

    // Quantity Increment/Decrement
    $(document).on('click', '.plus, .minus', function () {
        const btn = $(this);
        const cartId = btn.data('id');
        const input = $(`.quantity-input[data-id="${cartId}"]`);
        let quantity = parseInt(input.val());

        if (btn.hasClass('plus')) quantity++;
        if (btn.hasClass('minus') && quantity > 1) quantity--;

        updateQuantity(cartId, quantity);
    });

    // Manual Quantity Change
    $(document).on('change', '.quantity-input', function () {
        const cartId = $(this).data('id');
        const quantity = parseInt($(this).val());
        if (quantity > 0) updateQuantity(cartId, quantity);
    });

    // Remove Item from Cart
    $(document).on('click', '.remove-item', function () {
        const cartId = $(this).data('id');

        $.ajax({
            type: 'POST',
            url: '/cart/delete',
            data: { cart_id: cartId },
            success: (res) => {
                if (res.status) {
                    toastr.success(res.message);
                    refreshCart();
                } else {
                    toastr.warning(res.message);
                }
            },
            error: () => toastr.error("Failed to remove item.")
        });
    });

    // Refresh Cart View
    function refreshCart() {
        $.ajax({
            type: 'GET',
            url: '/cart/items',
            success: (res) => {
                if (res.status) {
                    $('#viewCart .offcanvas-body').html(res.view);
                    $('.total-price').text(res.total_price);
                }
            }
        });
    }

    // Update quantity helper
    function updateQuantity(cartId, quantity) {
        $.ajax({
            type: 'POST',
            url: '/cart/update',
            data: { cart_id: cartId, quantity: quantity },
            success: (res) => {
                if (res.status) {
                    toastr.success(res.message);
                    refreshCart();
                } else {
                    toastr.warning(res.message);
                }
            },
            error: () => toastr.error("Quantity update failed.")
        });
    }
});
