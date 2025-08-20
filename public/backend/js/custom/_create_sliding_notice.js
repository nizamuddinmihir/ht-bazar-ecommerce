$(document).ready(function() {


  // 1 second later 
  setTimeout(function() {
    $('.type:checked').trigger("change");
  }, 0);
    

  $(".type").on("change", function() {


    // console.log("change");

    // get checked value 
    var type =  $('.type:checked').val();


    if(type == "frontend") {
      $("._customer_panel_container").addClass("d-none");

    } else {
      $("._customer_panel_container").removeClass("d-none");
    }

  });

});
