"use strict";


$('#order-metrics-section .metric-date').on('change', reloadOrderMetrics);

function reloadOrderMetrics() {
    const $section = $('#order-metrics-section');

    const startDate = $section.find('[name="start_date"]').val();
    const endDate = $section.find('[name="end_date"]').val();

    console.log(startDate, endDate);

    const url = new URL($section.data('url')); //  data-url="..." is set on the section
    url.searchParams.append('date_range[0]', startDate);
    url.searchParams.append('date_range[1]', endDate);


    $.get(url.toString(), (html) => {
        $section.html(html); // Replace the entire section with the new HTML

        initFlatpickr(); // Re-initialize things like flatpickr inside the new HTML

        $('#order-metrics-section .metric-date').on('change', reloadOrderMetrics); // Reattach the event handler to the new elements
    });

}
