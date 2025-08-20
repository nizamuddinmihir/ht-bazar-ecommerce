"use strict";

const type = document.querySelector(`[name='type']`); // Remove null values

$(document).ready(function () {
    $(type).on("change", handleChangeFilters);
});

// Function to handle changes and reload the page with updated parameters
function handleChangeFilters() {
    const currentUrl = new URL(window.location.href);

    currentUrl.searchParams.set(type.name, type.value);

    window.location.href = currentUrl.toString();
}
