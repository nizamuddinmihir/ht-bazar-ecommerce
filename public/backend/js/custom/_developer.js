"use strict";

document.addEventListener("DOMContentLoaded", () => {
    ajaxCsrf();
    sessionAlert();

    initSelect2();
    initFlatpickr();
    initSummernote();

    dynamicallyApplyHW();

    // re init select2 on modal show
    $("#dynamic-modal").on("shown.bs.modal", () => {
        initSelect2();
        initFlatpickr();
        initSummernote();
        $(".ot_fileUploader input[type=file]").change(fileUploadEffect);
    });

    // updated version of file upload  for ot_fileUploader only
    $(".ot_fileUploader input[type=file]").change(fileUploadEffect);

    // for any other image upload effect
    const inputs = document.querySelectorAll(".image-upload");
    inputs.forEach((i) => i.addEventListener("change", imageUploadEffect));

    let deleteButtons = document.querySelectorAll(".delete-parent");
    deleteButtons.forEach((btn) => {
        btn.addEventListener("click", () => {
            const parent = btn.closest(btn.dataset.parent);
            if (parent) parent.remove();
        });
    });

    $('[title]').tooltip(); // Initialize Bootstrap tooltips
});

function ajaxCsrf() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta.getAttribute("content");
    $.ajaxSetup({ headers: { "X-CSRF-TOKEN": csrfToken } });
}

function sessionAlert() {
    const elements = document.querySelectorAll(".session-alert");
    elements.forEach((element) => {
        const message = element.dataset.message;
        const icon = element.dataset.icon;
        swalAlert(message, icon);
        element.remove();
    });
}

function swalAlert(message = "message", icon = "error") {
    try {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
        });

        if (Toast) {
            Toast.fire({ icon: icon, title: message });
        }
    } catch (error) {
        console.error("Error:", error);
    }
}

function initSelect2() {
    if (typeof $.fn.select2 === "undefined") return;

    $(document).on("select2:open", (e) => {
        const element = e.target;
        const text = element.dataset.searchPlaceholder || "Type to search...";
        $(".select2-search__field").attr("placeholder", text);
    });

    $(".select2").each(function () {
        if (!$(this).is("select")) return;
        if ($(this).hasClass("select2-hidden-accessible")) return;
        const preview = this.dataset.placeholder || $(this).attr("placeholder");
        const optionCount = $(this).find("option").length;
        $(this).select2({
            allowClear: this.dataset.clear ?? true,
            tags: this.dataset.tag || false,
            placeholder: preview || "Select an option",
            minimumResultsForSearch: optionCount <= 5 ? Infinity : 0,
        });
    });

    $(".search-select2").each(function () {
        if ($(this).hasClass("select2-hidden-accessible")) return;
        const preview = this.dataset.placeholder || $(this).attr("placeholder");
        $(this).select2({
            allowClear: this.dataset.clear ?? true,
            tags: this.dataset.tag || false,
            placeholder: preview || "Select an option",
            ajax: {
                url: $(this).data("url"),
                type: "get",
                dataType: "json",
                delay: 250,
                data: (search) => {
                    let params = $(this).data("params");

                    let fields = $(this).data("fields") || "";
                    fields = fields.split(",").map(name => name.trim()).filter(Boolean); 

                    // Now pair each name with its matched field
                    fields = fields
                        .map(name => [name, document.querySelector(`[name*='${name}']`)]) // find the matching fields
                        .filter(([, field]) => field && field.value) // keep only if field exists and has value
                        .map(([key, field]) => [key, field.value]);  // key is original search term

                    fields = Object.fromEntries(fields);

                    return { search: search.term, select2: true, ...params, ...fields };
                },
                processResults: function (response) {
                    if (!response.status) swalAlert(response.message);
                    return { results: response.data };
                },
                cache: true,
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
            },
        });
    });

    function formatOption(option) {
        if (!option.id) return option.text;
        let text = option.text;
        return $('<span><i class="' + option.id + '"></i> ' + text + "</span>");
    }

    $(".icon-select2").each(function () {
        if ($(this).hasClass("select2-hidden-accessible")) return;
        const preview = this.dataset.placeholder || $(this).attr("placeholder");
        $(this).select2({
            allowClear: true,
            placeholder: preview || "Select an option",
            templateResult: formatOption,
            templateSelection: formatOption,
        });
    });
}

function initFlatpickr() {
    if (typeof $.fn.flatpickr === "undefined") return;

    $('.flatpickr, input[type="date"]').flatpickr({
        altInput: true,
        altFormat: "F j, Y",
        dateFormat: "Y-m-d",
    });

    $(".flatpickr-range").flatpickr({
        mode: "range",
        altInput: true,
        altFormat: "F j, Y",
        dateFormat: "Y-m-d",
    });

    $('input[type="time"]').flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i:S",
        altInput: true,
        altFormat: "H:i K",
    });

    $('input[type="datetime-local"]').flatpickr({
        enableTime: true,
        altInput: true,
        altFormat: "F j, Y h:i:S K",
        dateFormat: "Y-m-d H:i:S",
    });

    $('input[type="datetime"]').flatpickr({
        enableTime: true,
        altInput: true,
        altFormat: "F j, Y h:i K",
        dateFormat: "Y-m-d H:i:S",
    });
}

function initSummernote() {
    if (typeof $.fn.summernote === "undefined") return;

    const lineHeights = [
        "0.2",
        "0.3",
        "0.4",
        "0.5",
        "0.6",
        "0.8",
        "1.0",
        "1.2",
        "1.4",
        "1.5",
        "2.0",
        "3.0",
    ];

    // First Summernote initialization
    $(".summernote").summernote({
        inheritPlaceholder: true,
        height: "auto",
        minHeight: 250,
        lineHeights: lineHeights,
        toolbar: [
            ["style", ["style", "bold", "italic", "underline", "clear", "superscript", "subscript"]],
            ["font", ["fontname", "fontsize", "forecolor", "backcolor"]],
            ["para", ["ul", "ol", "paragraph", "height", "blockquote"]],
            ["table", ["table"]],
            ["insert", ["link", "picture", "video", "hr"]],
            ["view", ["fullscreen", "codeview", "help"]],
        ],
        // Enable all plugins/features
        callbacks: {
            onInit: function () {
                console.log('Summernote is initialized');
            },
            onChange: function (contents, $editable) {
                console.log('Content has changed:', contents);
            }
        },
    });

    // Second Summernote initialization
    $(".summernote-2").summernote({
        inheritPlaceholder: true,
        height: "auto",
        minHeight: 250,
        lineHeights: lineHeights,
        toolbar: [
            ["style", ["style", "bold", "italic", "underline", "clear", "superscript", "subscript"]],
            ["font", ["fontname", "fontsize", "forecolor", "backcolor"]],
            ["para", ["ul", "ol", "paragraph", "height", "blockquote"]],
            ["table", ["table"]],
            ["insert", ["link", "picture", "video", "hr"]],
            ["view", ["fullscreen", "codeview", "help"]],
        ],
        // Enable all plugins/features
        callbacks: {
            onInit: function () {
                console.log('Summernote is initialized');
            },
            onChange: function (contents, $editable) {
                console.log('Content has changed:', contents);
            }
        },
    });
    // Second Summernote initialization
    $(".summernote-3").summernote({
        inheritPlaceholder: true,
        height: "auto",
        minHeight: 250,
        lineHeights: lineHeights,
        toolbar: [
            ["style", ["style", "bold", "italic", "underline", "clear", "superscript", "subscript"]],
            ["font", ["fontname", "fontsize", "forecolor", "backcolor"]],
            ["para", ["ul", "ol", "paragraph", "height", "blockquote"]],
            ["table", ["table"]],
            ["insert", ["link", "picture", "video", "hr"]],
            ["view", ["fullscreen", "codeview", "help"]],
        ],
        // Enable all plugins/features
        callbacks: {
            onInit: function () {
                console.log('Summernote is initialized');
            },
            onChange: function (contents, $editable) {
                console.log('Content has changed:', contents);
            }
        },
    });
}


// ot_fileUploader
function fileUploadEffect(event) {
    const element = event.currentTarget;
    let file = element.files[0];

    if (!file) return;

    const uploader = element.closest(".ot_fileUploader");
    uploader.querySelector(".placeholder").value = file.name;

    if (!file.type.startsWith("image/")) return;

    let img = uploader.querySelector("img");

    if (!img) {
        img = document.createElement("img");
        uploader.insertBefore(img, uploader.firstChild);
    }

    let reader = new FileReader();
    reader.onload = (e) => (img.src = e.target.result);
    reader.readAsDataURL(file);
}

// image upload effect
function imageUploadEffect(event) {
    const element = event.currentTarget;
    const file = element.files[0];
    const img = document.querySelector(element.dataset.target);

    if (!file || !img) return;

    const reader = new FileReader();
    reader.onload = (e) => (img.src = e.target.result);
    reader.readAsDataURL(file);
}

function deleteElement(event) {
    console.log(event);
    const element = event.currentTarget;
    const parentElement = element.closest(element.dataset.target);
    if (parentElement) parentElement.remove();
}

function searchOn(searchText = "", target = ".items") {
    searchText = searchText.toLowerCase();
    const listItems = document.querySelectorAll(target);
    listItems.forEach((item) => {
        const itemText = item.textContent.toLowerCase();
        if (itemText.indexOf(searchText) === -1) {
            item.style.display = "none";
        } else {
            item.style.display = "";
        }
    });
}

function dynamicallyApplyHW() {
    document.querySelectorAll('[class*="{"]').forEach((element) => {
        const classList = Array.from(element.classList);

        classList.forEach((cls) => {
            const match = cls.match(/(w|h)-\{(.+?)\}/);
            if (match) {
                const [_, property, value] = match; // Extract property (w/h) and value
                const styleProperty = property === "w" ? "width" : "height";
                element.style[styleProperty] = value; // Apply style to the element
            }
        });
    });
}

// Invoice of Admin Order Print
document.getElementById("invoice")?.addEventListener("click", function () {
    var element = document.getElementById("invoice-content");
    var order_code = document.getElementById("order_code").value;
    html2pdf()
        .from(element)
        .set({
            margin: 10,
            filename: "invoice-" + order_code + ".pdf",
            html2canvas: { scale: 4 },
            jsPDF: { unit: "mm", format: "a4", orientation: "portrait" },
        })
        .save();
});

$(document).ready(function () {
    let selectedStatus;

    // Show modal when status is changed
    $(".order-status").on("change", function () {
        selectedStatus = $(this).val(); // Capture the selected status

        // Show the modal
        $("#order-status-update-modal").modal("show");

        // Show or hide the note input based on status
        if (selectedStatus === "cancelled" || selectedStatus === "refunded") {
            $("#note-container").show();
        } else {
            $("#note-container").hide();
        }
    });

    // Handle confirm button click
    $("#confirm-button").on("click", function () {
        // Set the note value in the hidden input if visible
        if ($("#note-container").is(":visible")) {
            const note = $("#status-note-modal").val();
            $("#status-note").val(note);
        }

        // Set the selected status back to the form
        $(".order-status").val(selectedStatus);

        // Submit the form
        $("#order-status-update").submit();

        // Hide the modal
        $("#order-status-update-modal").modal("hide");
    });

    // Handle cancel button click
    $("#cancel-button").on("click", function () {
        // Reset the select dropdown to its previous value
        $(".order-status").val($(".order-status option:selected").val());
    });
});

function markAsRead(notificationId) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
    });

    $.ajax({
        url: `/notifications/${notificationId}/read`,
        type: "POST",
        data: { notificationId: notificationId },
        success: function (data) { },
        error: function (xhr, status, error) {
            console.error("Error:", error);
        },
    });
}

let offset = 10; // Start offset for notifications

$(document).ready(function () {
    $("#load-more-notifications").on("click", function (e) {
        e.stopPropagation(); // Prevent the dropdown from closing
        fetchMoreNotifications(); // Your existing logic to load more notifications
    });
});

function fetchMoreNotifications() {
    const $loadMoreButton = $("#load-more-notifications");
    const $notificationList = $("#notification-list");

    $.ajax({
        url: `/notifications/more?offset=${offset}`,
        method: "GET",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
        },
        success: function (notifications) {
            console.log(notifications);
            if (notifications.length > 0) {
                $notificationList.append(notifications);

                offset += 10; // Update offset
            } else {
                $loadMoreButton
                    .text("No more notifications")
                    .prop("disabled", true);
            }
        },
        error: function (error) {
            console.error("Error fetching notifications:", error);
        },
    });
}
