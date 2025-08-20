"use strict";

async function agreementConfirm(event) {
    event.preventDefault();

    
    const element = event.currentTarget;

    const additionalDetails = element.dataset.additionalDetails ?? "<p>No details available.</p>";


    const action = await Swal.fire({
        title: element.dataset.title ?? element.textContent,
        html: `${additionalDetails}
            <p>${element.dataset.text ?? "Send Request For Mail"}</p>
            
        `,


        confirmButtonText: element.dataset.confirmButtonText ?? "Send Request",
        confirmButtonColor: "#24a0ed",
        icon: "warning",

        // imageUrl: 'https://cdn-icons-png.flaticon.com/512/7285/7285521.png',      
        imageHeight: 80, 
        imageWidth: 80,       
        imageClass:'img-responsive rounded-circle',        
        showCancelButton: true,
        cancelButtonText: element.dataset.cancelButtonText ?? "Cancel",
    });

    if (action.isConfirmed) {
        $.ajax({
            url: element.getAttribute("href") || element.dataset.url,
            type: "get",
            dataType: "json", 
        })
            .done(function (response) {
                const icon = response.status ? "success" : "error";
                const message = response.message || "Something went wrong.";

                swalAlert(message, icon);

                if (element.dataset.reload) {
                    setTimeout(() => location.reload(), 3000);
                }
            })
            .fail(function (error) {
                console.error("Error:", error);
                Swal.fire("Error", "Failed. Please try again later.", "error");
            });
    }
}
