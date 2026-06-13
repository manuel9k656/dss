// A $( document ).ready() block.
$( document ).ready(function() {

});

function show_image(id,machinery_description){
    $('#imageModal').modal();
    $.ajax({
            method: "POST",
            url: "/dss/maintenance/show_image",
            data: {
                id: id
            }
        })
        .done(function (data) {
            $("h5#imageModalLabel").html(machinery_description);
            $("div#imageModalContent").html(data);
        });
}

  function no_privileges(){
      alertify.error('No tiene privilegios para realizar esta operacion');
  }

  if (!alertify.myAlert) {
    //define a new myAlert base on alert
    alertify.dialog('myAlert', function factory() {
      return {
        build: function () {
          var errorHeader = '';
          this.setHeader(errorHeader);
        }
      };
    }, true, 'alert');
  }



  function shownumberpart(number_part_id){
    console.log(number_part_id);
    $("div#ShowNumberParModalContent").html('');
    $('#ShowNumberParModal').off().modal('show').on('shown.bs.modal', function (e) {

      $.ajax({
          method: "GET",
          url: "/dos/design/ConsultPartModal",
          data:{
            npi:number_part_id
          }
      })
      .done(function (data) {

          $("div#ShowNumberParModalContent").html(data);
      });
  });

  

  }

  $('#ShowNumberParModal').on('hide.bs.modal', function (event) {
    console.log('se cerro');

  })


