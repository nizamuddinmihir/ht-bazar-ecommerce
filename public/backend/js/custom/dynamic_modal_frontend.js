$(document).ready(function () {
    $(document).on("click", ".modalBtn", function (e) {
        e.preventDefault();

        // Access the data-bs attributes correctly
        const title = this.getAttribute('data-bs-title');
        const size = this.getAttribute('data-bs-modal-size');
        const url = this.getAttribute("href") || this.dataset.url;


        const sizeClasses = ["modal-sm", "modal-md", "modal-lg", "modal-xl"];
        $("#modalSize").removeClass(sizeClasses);
        if (size) $("#modalSize").addClass(size);




        if (title) {
            $(".modal-header").show();
            $(".modal-title").text(title);
        } else {
            $(".modal-header").hide();
        }

        $("#modal-main-content").html("");
        $("#modal-loader").show();

        var requestData = {};

        $.ajax({ url: url, type: "get", data: requestData, dataType: "html" })
            .done(function (data) {
                $("#modal-loader").hide();
                $("#modal-main-content").html(data);
            })
            .fail(function () {
                $("#modal-main-content").html("Something went wrong...");
                $("#modal-loader").hide();
            });
    });
});
