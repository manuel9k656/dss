$(document).ready(function(){


    $(".led").click(function(){ 
        var p = $(this).attr('id');  

        // $.ajax({method: "POST",	
        // url: "/dss/calendar/led", 
        // data: { p: p }})
        // .done(function( data ) 
        // { alert( data ); });


        $.get("http://192.168.100.58:80/",p);
    }); 

    
    
    
    
});
