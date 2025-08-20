"use strict";

document.addEventListener("DOMContentLoaded", function () {

    _handleCustomEndDate();  // Initialize all existing end date buttons

    const container = document.querySelector('#orderItemContainer');  // Container for dynamically added rows 

    if (container) {
        // Create a MutationObserver to watch for changes inside the container. It will listen for DOM elements being added
        const observer = new MutationObserver(mutations => {
            for (const mutation of mutations) {
                if (mutation.addedNodes.length > 0) {
                    _handleCustomEndDate(); // Re-bind only for newly added nodes, if new nodes have been added to the container
                }
            }
        });

        // Start observing the container for child node additions (e.g., new .item blocks)
        observer.observe(container, {
            childList: true,   // Listen for direct children being added or removed
            subtree: false     // Set to true, to observe changes deeper in the tree
        });
    }
});

// Initializes click events for preset end-date buttons (e.g., "1 Month", "1 Year")
function _handleCustomEndDate() {
    document.querySelectorAll('.end-date-btn:not([data-init])').forEach(button => {
        button.setAttribute('data-init', '1');  // Mark as initialized to avoid duplicate listeners
        button.addEventListener('click', handleEndDateButtonClick);  // Bind the click handler
    });
}

// Handles logic when a preset duration button is clicked
function handleEndDateButtonClick() {
    const daysToAdd = parseInt(this.dataset.value);  // Get the number of days from the button
    const wrapper = this.closest('.custom-end-date');  // The component wrapper
    const followName = wrapper?.dataset.follow;  // Name of the start date input to follow
    const parent = wrapper.closest(wrapper?.dataset.parent);  // Scoped parent (like .row or .item)
    const startDateInput = parent?.querySelector(`input[name^="${followName}"]`);  // Get the start date input
    const endDateInput = wrapper.querySelector(`input[name="${wrapper?.dataset.target}"]`);  // End date input

    const startDate = new Date(startDateInput?.value || new Date());  // Use provided start date or current date
    const endDate = new Date(startDate);
    endDate.setDate(endDate.getDate() + daysToAdd);  // Add selected number of days

    // Update value using Flatpickr if available; fallback to native input
    if (endDateInput._flatpickr) {
        endDateInput._flatpickr.setDate(endDate, true);
    } else {
        endDateInput.value = formatDateForInput(endDate);
    }
}

// Formats a Date object into a string suitable for <input type="date"> (YYYY-MM-DD)
function formatDateForInput(date) {
    return date.toISOString().split('T')[0];
}
