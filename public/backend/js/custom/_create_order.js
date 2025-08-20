// add new Product
$(document).ready(function () {

    $("#addProduct").on("click", function () {

        let rowIndex = $("#orderItemContainer").children().length;

        $.ajaxSetup({ headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"), }, });

        $.ajax({
            url: `/order/add-product?row_index=${rowIndex}`, // Laravel route URL
            type: "POST",
            success: function (response) {
                $("#orderItemContainer").append(response); // Inject the response into the target container
                initSelect2(); // Initialize Select2 for the new row 
                initFlatpickr();
                updateErrorAttributes();
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            },
        });

        function updateErrorAttributes() {
            $('#orderItemContainer .item').each(function (index) {
                $(this).find('small[data-error-for]').each(function () {
                    let key = $(this).attr('data-error-for');
                    if (key) {
                        let field = key.split('.')[0]; // get base name like 'products', 'quantity', etc.
                        $(this).attr('data-error-for', `${field}.${index}`);
                    }
                });
            });
        }

    });
});

$(document).on("change", ".change-product", function (event) {
    // Use the passed event object
    let row = event.target.closest(".row"); // Find the parent row
    let productId = $(event.target).val(); // Get the selected product ID

    if (!productId) return;

    $.ajax({
        url: `/order/change-product/${productId}`, // Adjust this URL as needed
        method: "GET",
        success: function (response) {
            console.log()
            $(row).find(".change-product-variant").html(response.view_variants);
            $(row).find(".change-stock").html(response.view_stocks);
        },
        error: function () {
            alert("Error fetching product price. Please try again.");
        },
    });
});

$(document).on("change", ".change-product-variant", function (event) {
    // Use the passed event object
    let row = event.target.closest(".row"); // Find the parent row
    let product_variant = $(event.target).val(); // Get the selected product ID

    if (!product_variant) return;

    $.ajax({
        url: `/order/change-product-variant/${product_variant}`, // Adjust this URL as needed
        method: "GET",
        success: function (response) {
            if (response.price) {
            } // Update the price field in the same row
            $(row).find('input[name="price[]"]').val(response.price);

            // Optionally calculate the total price if quantity is set
            let quantity = $(row).find('input[name="quantity[]"]').val();
            let totalPrice = quantity * response.price;
            $(row).find('input[name="total_price[]"]').val(totalPrice);
        },
        error: function () {
            alert("Error fetching product price. Please try again.");
        },
    });
});

$(document).on("input", 'input[name="quantity[]"]', function () {
    let row = $(this).closest(".row");
    let quantity = $(this).val();
    let price = $(row).find('input[name="price[]"]').val();

    if (price && quantity) {
        let totalPrice = quantity * price;
        $(row).find('input[name="total_price[]"]').val(totalPrice);
    }
});


//

const paymentMethod = document.querySelector("[name='payment_method']");

$(document).ready(function () {
    handlePaymentMethod();
    $(paymentMethod).on("change", handlePaymentMethod);
});

function handlePaymentMethod() {
    let elms = document.querySelectorAll('[class*="pm-"]');
    elms.forEach((ele) => ele.classList.add("d-none"));
    elms = document.querySelectorAll(`.pm-${paymentMethod?.value}`);
    elms.forEach((ele) => ele.classList.remove("d-none"));
}
