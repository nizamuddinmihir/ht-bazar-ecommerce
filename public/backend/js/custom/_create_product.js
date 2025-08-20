//Extra Warning
$(document).ready(function () {
    $("input[name='extra_warning']").click(function () {
        if (parseInt($(this).val()) == 1) {
            $("#exwala").removeClass("d-none");
        } else {
            $("#exwala").addClass("d-none");
        }
    });

    ['class*="abc-"'];
});

// Attribute
$(document).ready(function () {
    $(document).on("change", "#attribute", function (e) {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
        });

        let selectedAttributes = $("#attribute").val();

        $.ajax({
            url: "/product/change-attribute", // Laravel route URL
            type: "POST",
            data: {
                attributes: selectedAttributes,
            },
            success: function (response) {
                // Inject the response into the target container
                $(".attribute-values-container").html(response);

                $(".select2").select2({
                    placeholder: "Select a Attribute",
                    allowClear: true,
                });

                $(".attribute_values").trigger("change");
            },
            error: function (xhr, status, error) {
                console.error(":", error);
            },
        });
    });
});

// Attribute value
$(document).ready(function () {
    $(document).on("change", ".attribute_values", function () {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
        });

        // Gather all selected values
        let formData = {};
        $('select[name^="attribute_values"]').each(function () {
            const attributeId = $(this).attr("name").match(/\d+/)[0]; // Extract the ID from the name
            const selectedValues = $(this).val(); // Get selected values
            formData[attributeId] = selectedValues || []; // Ensure empty array if none selected
        });

        // Gather all selected values
        let variant_ids = [];
        $('input[name^="variant_ids"]').each(function () {
            const selectedValues = $(this).val(); // Get selected values
            variant_ids.push(selectedValues); // Ensure empty array if none selected
        });

        let selectedAttributes = $("#attribute").val();

        $.ajax({
            url: "/product/change-attribute-values", // Laravel route URL
            type: "POST",
            data: {
                attribute_values: formData,
                variant_ids: variant_ids,
                attributes: selectedAttributes,
            },
            success: function (response) {
                // Inject the response into the target container
                // remove all rows which are not in existing variants & append new rows
                $("#variant-container tbody tr.main").each(function () {
                    let row = $(this);
                    let rowId = row.find("input[name='variant_ids[]']").val();
                    if (!response.existing_variants.includes(rowId)) {
                        row.next().remove();
                        row.remove();
                        
                    }
                });
                $("#variant-container tbody").append(response.view);

                $(".select2").select2({
                    placeholder: "Select a Attribute",
                    allowClear: true,
                });
            },
            error: function (xhr, status, error) {
                console.error(":", error);
            },
        });
    });
});

$(document).ready(function () {
    // Add new row on button click
    $(".add-asking").on("click", function () {
        let askingLabelCount = $("#asking-container tbody tr").length;
        let newRow = `
            <tr id="row">
                <td>
                    <input type="text" class="form-control input-style-1" name="asking_information[asking_label][]" placeholder="Enter Label"  >
                    <span class="text-danger d-none mt-2" data-error-for="asking_information.asking_label.${askingLabelCount}"></span>
                </td>
                <td> <input type="checkbox" name="asking_information[is_required][]" value="1"> </td>
                <td> <button type="button" class="action-badge badge-danger border-0 remove-row"> <i class="fa fa-trash"></i> </button> </td>
            </tr>
        `;
        $("#asking-container tbody").append(newRow);
    });

    // Remove row on trash button click
    $(document).on("click", ".remove-row", function () {
        $(this).closest("tr").next('tr').remove();
        $(this).closest("tr").remove();
    });
});

// Attribute
$(document).ready(function () {
    $(document).on("change", ".category", function (e) {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
        });

        let category = $(".category").val();

        $.ajax({
            url: "/product/change-category", // Laravel route URL
            type: "POST",
            data: {
                category: category,
            },
            success: function (response) {
                // Inject the response into the target container
                $(".sub-category").html(response);
            },
            error: function (xhr, status, error) {
                console.error(":", error);
            },
        });
    });
});



