$(document).ready(function(){
    $("#notification").on("click", function(){
        $.ajax({
            url:"ReadNotification.php",
        });
    })
});


