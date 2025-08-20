"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const stock = document.querySelector('[name="stock_id"]');

    $(stock).on("change", function () {
        const currentUrl = new URL(window.location.href); // Get the current URL

        currentUrl.searchParams.set("stock_id", this.value); // Update the stock_id query parameter
        window.location.href = currentUrl.toString(); // Redirect to the updated URL
    });
});


$(document).ready(function () {
    $('#order_product_id').on('change', function () {
        let orderProductId = $(this).val();
        if (orderProductId) {
            $.ajax({
                url: '/product-deliveries/get-customer-email', // Endpoint to fetch email
                type: 'GET',
                data: { order_product_id: orderProductId },
                success: function (response) {
                    if (response.success) {
                        $('#customer_email').val(response.email);
                        $('[name="purchase_price"]').val(response.purchase_price);
                    } else {
                        alert('Failed to fetch customer email.');
                    }
                },
                error: function () {
                    alert('An error occurred while fetching customer email.');
                }
            });
        } else {
            $('#customer_email').val(''); // Clear email if no option is selected
        }
    });
});

