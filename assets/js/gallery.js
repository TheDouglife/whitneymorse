var folder = "gallery/company/";

$.ajax({
    url : "/gallery-list.php?folder=" + encodeURIComponent(new URL(folder, location.href).pathname),
    success: function (data) {
        $(data).find("a").attr("href", function (i, val) {
            if( val.match(/\.(jpe?g|png|gif)$/) ) { 
                $(".whitney-shows").append( "<div class='col-sm-4'><div class='card'><div class='card-img-caption'><p class='card-text bg-dark-50 text-white'>"+ folder + val +"</p><a href='"+ folder + val +"' data-toggle='lightbox' data-gallery='gallery'><img src='"+ folder + val +"' alt='"+ folder + val +"' class='img-fluid'></a></div></div></div>" );
            } 
        });
    }
});