"use strict";

async function submitForm(event) {
    event.preventDefault();

    const clickedButton = event.submitter; // Get the clicked button
    const form = event.target; // Accessing the form from the event
    const url = form.getAttribute("action"); // get action url
    const formData = new FormData(form); // access form data
    formData.append(clickedButton.name, clickedButton.value);

    // Collect custom form data
    let askingFormData = [];
    $("#asking-container tbody tr").each(function () {
        console.log("row");
        let askingLabel = $(this)
            .find('input[name="asking_information[asking_label][]"]')
            .val();
        let isRequired =
            $(this)
                .find('input[name="asking_information[is_required][]"]:checked')
                .val() || 0;

        askingFormData.push({
            asking_label: askingLabel,
            is_required: isRequired,
        });
    });

    // Remove the old asking_information field if it exists
    formData.delete("asking_information"); // Deletes the old value

    // Append the new asking_information data
    formData.append("asking_information_new", JSON.stringify(askingFormData));

    // this for if not select any one then pass null, for validation purpose
    document.querySelectorAll("select.attribute_values").forEach((select) => {
        let name = select.name; // Field name
        let selectedOptions = Array.from(select.selectedOptions).map(
            (option) => option.value
        );

        console.log(name, selectedOptions);

        if (selectedOptions.length === 0) {
            // If no options are selected, add null
            formData.set(name, "");
        }
    });

    // Remove the old asking_information field if it exists

    // Append the new asking_information data

    // console.log(formData);

    const errorBoxes = document.querySelectorAll("[data-error-for]"); // access all error boxes
    errorBoxes.forEach((elm) => elm.classList.add("d-none")); // hide all error boxes

    // const submitBtn = form.querySelector('button[type="submit"]'); // Target submit button
    const submitBtn = clickedButton; // Target submit button
    const buttonText = submitBtn.innerHTML; // Get default button text

    const iconElement = document.createElement("i"); // Create i tag for fa icon

    // iconElement.className = "fa fa-spinner fa-spin"; // Add fa icon class to i tag
    iconElement.className = "spinner-border spinner-border-sm  text-info"; // Add bootstrap icon class to i tag
    submitBtn.textContent = submitBtn.dataset.loadingText || "Processing" + " "; // Change the submit button text
    submitBtn.appendChild(iconElement); // Append the icon to the button
    submitBtn.disabled = true; // Disable the submit button

    try {
        const response = await fetch(url, {
            method: "POST",
            body: formData,
            headers: { Accept: "application/json" },
        });

        const data = await response.json();

        if (response.ok && data.status) {
            if (form.dataset.formReset != false) form.reset();

            if ($(".modal").length) $(".modal").modal("hide");

            if(data.popup){
                showModal(data.html, "modal-md");
                return;
            }

            const redirectTo = data.redirectTo || form.dataset.redirectUrl;

            if (redirectTo) {
                setTimeout( () => window.location.href = redirectTo, 2000);
            }
        }

        if (typeof swalAlert === "function" && data.message && !data.errors) {
            const icon = data.status ? "success" : "error";
            swalAlert(data.message, icon);
        }

        // console.log(data);

        if (data.errors) {
            Object.entries(data.errors).forEach(([key, value]) => {
                let errorElm = form.querySelector(`[data-error-for="${key}"]`);

                if (errorElm) {
                    errorElm.textContent = value;
                    errorElm.classList.remove("d-none");
                } else {
                    if (typeof swalAlert === "function") {
                        swalAlert(data.message, "error");
                    }
                }

                let element = form.querySelector(`[name="${key}"]`);
                if (element) {
                    element.addEventListener("change", function () {
                        errorElm ? errorElm.classList.add("d-none") : "";
                    });
                }
            });
            return;
        }
    } catch (error) {
        console.error("Error:", error);
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = buttonText;
    }
}

// /**
//  * HTML form example:
//  *
//  * <form onsubmit="submitForm(event)" data-form-reset="true" data-redirect-url="/success" id="myForm">
//  *     <div>
//  *         <label for="title">Title</label>
//  *         <input type="text" id="title" name="title">
//  *         <small class="text-danger d-none mt-2" data-error-for="title"></small>
//  *     </div>
//  *     <button type="submit" data-loading-text="Submitting...">Submit</button>
//  * </form>
//  *
//  */
