

$(document).ready(function () {
    $('#status').on('change', function () {
        let selectedValue = $(this).val();
 
        if (selectedValue == 2) {
            $('#suspended_reason').removeClass('d-none'); // Show the reason input
        } else {
            $('#suspended_reason').addClass('d-none'); // Hide the reason input
        }
    });
});

