var $ = jQuery;

$(document).ready(function(){
    $('#openNav').on('click', function() {
    $('#myNav').css("width", "100%");
    $('.menu-overlay-content').css("opacity", "100%");
  });
  
  $('#closeNav').on('click', function() {
    $('#myNav').css("width", "0%");
    $('.menu-overlay-content').css("opacity", "0%");
  });
});

var PagePreload;

$(document).ready(function(){
  PagePreload = setTimeout(showPage, 2000);
})

function showPage() {
  document.getElementById("loader").style.display = "none";
  document.getElementById("main-wrapper").style.display = "inherit";
}

$(document).on("click", '[data-toggle="lightbox"]', function(event) {
  event.preventDefault();
  $(this).ekkoLightbox();
});