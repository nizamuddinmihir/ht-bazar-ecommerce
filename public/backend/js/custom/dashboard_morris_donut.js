"use strict";

// load colorsObject from localStorage, or initialize as an empty object
let colorsObject = JSON.parse(localStorage.getItem("colorsObject")) || {};

$(document).ready(function () {
    const donuts = document.querySelectorAll(".morris-donut-charts");
    donuts.forEach(donutChart);

    const lineCharts = document.querySelectorAll(".morris-line-charts");
    lineCharts.forEach(lineChart);
});

function ucFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function getRandomColor() {
    let code = Math.floor(Math.random() * 16777215);
    code = code.toString(16).padStart(6, "0");
    return `#${code}`;
}

function donutChart(element) {
    const stat = element?.dataset?.stat;

    if (!stat) return;

    const rawData = JSON.parse(stat); // Parse the JSON data from the `data-stat` attribute

    // Transform the raw data into the format required by Morris Donut
    const data = Object.keys(rawData).map((key) => ({
        label: ucFirst(key),
        value: rawData[key],
    }));

    // Generate colors for each data point, reusing colors from colorsObject if available, otherwise generate a new color
    const colors = data.map((entry) => {
        const key = entry.label.toLowerCase();
        if (!colorsObject[key]) {
            colorsObject[key] = getRandomColor();
            localStorage.setItem("colorsObject", JSON.stringify(colorsObject));
        }
        return colorsObject[key];
    });

    new Morris.Donut({
        element: element,
        data: data,
        resize: true,
        colors: colors,
        formatter: (x) => `${x} ${element.dataset.type || ""}`,
    });

    // Update the text color of <li> items
    const listItems = element.closest(".d-flex")?.querySelectorAll("ul li");
    Array.from(listItems || []).forEach((li) => {
        li.style.color = colorsObject[li.textContent.trim().toLowerCase()];
    });
}

function lineChart(element) {
    const stat = element?.dataset?.stat;

    if (!stat) return;

    const data = JSON.parse(stat); // Parse the JSON data from the `data-stat` attribute

    // Transform the data into a format suitable for Morris.js
    const transformedData = [];
    const yKeys = new Set();

    for (const department in data) {
        const entry = { department };

        for (const title in data[department]) {
            entry[title] = data[department][title];
            yKeys.add(title);
        }

        transformedData.push(entry);
    }

    const colors = [...yKeys].map((key) => {
        if (!colorsObject[key]) {
            colorsObject[key] = getRandomColor();
            localStorage.setItem("colorsObject", JSON.stringify(colorsObject)); // Save the updated colorsObject
        }
        return colorsObject[key]; // Reuse the existing or newly generated color
    });

    let config = {
        element: element,
        data: transformedData,

        xkey: "department",
        ykeys: [...yKeys],
        labels: [...yKeys],

        parseTime: false, // Set to false to use string values for x-axis
        hideHover: "auto",
        fillOpacity: 0.5,
        resize: true,
        pointSize: 3,
        lineWidth: 1,
        lineColors: colors,
        pointFillColors: ["#0000FF"], // set color of dots as blue

        // pointStrokeColors: colors,
        // gridLineColor: "transparent",
        // xLabelAngle: 45,
        // grid: false,
    };

    new Morris.Area(config);
}
