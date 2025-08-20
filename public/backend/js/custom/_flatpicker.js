"use strict";




// const datePairs = [];


const _initFlatpickrDependent = () => {
    let startDateValue = null;

    flatpickr(".flatpickr-start-date", {
        altInput: true,
        altFormat: "F j, Y",
        dateFormat: "Y-m-d",
        // onChange: function (selectedDates) {
        //     // startDateValue = selectedDates[0];
        // }
    });

    flatpickr(".flatpickr-end-date", {
        altInput: true,
        altFormat: "F j, Y",
        dateFormat: "Y-m-d",
        onReady: handleEndDateReady,
        onOpen: handleEndDateReady,
    });
}

const handleEndDateReady = (selectedDates, dateStr, instance) => {
    // Avoid injecting multiple times
    if (!instance.calendarContainer.querySelector(".flatpickr-custom-buttons")) {
        const buttonContainer = getButtonContainer(instance);
        instance.calendarContainer.appendChild(buttonContainer);
    }
}

// proposed buttons
const buttonsProperty = [
    { label: '1 Month', months: 1 },
    { label: '3 Months', months: 3 },
    { label: '6 Months', months: 6 },
    { label: '1 Year', months: 12 }
];

// Create buttons container
const getButtonContainer = (instance) => {
    const container = document.createElement("div");
    container.className = "flatpickr-custom-buttons";
    container.style.justifyContent = "space-around";
    container.style.margin = "5px";
    container.style.display = "flex";

    buttonsProperty.forEach(prop => {
        const btn = getButton(prop, instance);
        container.appendChild(btn);
    });

    return container;
}

// Create button
const getButton = (prop, instance) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.innerText = prop.label;   // btn.textContent = prop.label;
    btn.className = "custom-btn-outline py-1 px-2";

    btn.addEventListener('click', function (e) {
        // const btn = e.target;

        // Find the closest parent wrapper that contains both fields
        const wrapper = instance._input.closest('.row');
        const startDateStr = wrapper?.querySelector('.flatpickr-start-date').value;
        // const startDateStr = document.querySelector('.flatpickr-start-date').value;

        if (!startDateStr) return swalAlert("Please select a start date first.");

        const newDate = new Date(startDateStr);
        newDate.setMonth(newDate.getMonth() + prop.months);

        instance.setDate(newDate, true); // true to trigger onChange
        instance.close(); // optional: close picker after selection
    });

    return btn;
}


_initFlatpickrDependent();