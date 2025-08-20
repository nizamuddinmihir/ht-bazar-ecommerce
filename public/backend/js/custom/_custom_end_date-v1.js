"use strict";

document.addEventListener("DOMContentLoaded", function () {

    _handleCustomEndDate();  // Run _handleCustomEndDate() once immediately after the page loads. This initializes any existing `.end-date-btn` and `.end-day-amount` elements

    const container = document.querySelector('#orderItemContainer');     // Select the container where dynamic items (form rows) will be added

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


function _handleCustomEndDate() {
    document.querySelectorAll('.end-date-btn:not([data-init])').forEach(button => {
        button.setAttribute('data-init', '1');

        button.addEventListener('click', function () {
            const daysToAdd = parseInt(this.dataset.value);
            const wrapper = this.closest('.custom-end-date');
            const followName = wrapper?.dataset.follow;
            const parent = wrapper.closest(wrapper?.dataset.parent);
            const startDateInput = parent?.querySelector(`input[name^="${followName}"]`);
            const endDateInput = wrapper.querySelector(`input[name="${wrapper?.dataset.target}"]`);
            const displayInput = wrapper.querySelector('.end-day-amount');

            const startDate = new Date(startDateInput?.value || new Date());
            const endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + daysToAdd);

            endDateInput.value = formatDateForInput(endDate);
            displayInput.value = formatDate(endDate);
        });
    });

    document.querySelectorAll('.end-day-amount:not([data-init])').forEach(input => {
        input.setAttribute('data-init', '1');

        const wrapper = input.closest('.custom-end-date');
        const followName = wrapper?.dataset.follow;
        const parent = wrapper.closest(wrapper?.dataset.parent);
        const startDateInput = parent?.querySelector(`input[name^="${followName}"]`);
        const endDateInput = wrapper.querySelector(`input[name="${wrapper?.dataset.target}"]`);

        input.addEventListener('blur', function () {
            const dayCount = parseInt(this.value);

            if (isNaN(dayCount) || dayCount <= 0) {
                endDateInput.value = "";
                this.value = "";
                return;
            }

            const startDate = new Date(startDateInput?.value || new Date());
            const endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + dayCount);

            endDateInput.value = formatDateForInput(endDate);
            this.value = formatDate(endDate);
        });

        input.addEventListener('focus', function () {
            if (!startDateInput?.value || !endDateInput?.value) return;

            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);

            // Normalize to avoid timezone issues
            start.setHours(0, 0, 0, 0);
            end.setHours(0, 0, 0, 0);

            const diffTime = end - start;
            const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));

            this.value = diffDays;
        });
    });

    // For showing "June 2, 2025"
    function formatDate(date) {
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    // For setting <input type="date"> value
    function formatDateForInput(date) {
        return date.toISOString().split('T')[0];
    }
}

