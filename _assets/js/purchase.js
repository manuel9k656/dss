$(document).ready(function () {
});
var detailRows = [];



  //Ordenes nuevas
$('#orders_new_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#orders_new_table thead th').last()[0]) {
        var name = $('#orders_new_table thead').find('th:eq(' + index + ')').html();
        $("div#orders_new_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = orders_new_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
var add = $('table#orders_new_table').attr('data-add');

//introducimos la tabla dentro de una variable
var orders_new_table = $('#orders_new_table').DataTable({
    // colReorder: true,para reordenar columnas
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nueva orden',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if (add == 1) {
                    window.location.href = '/dss/purchase/addPurchaseOrder'
                }else{
                    no_privileges();
                }
            }
        },
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-arrows-alt-v"></i> Extender',
            action:function (e, dt, node, config) {
                $('.details-control').trigger('click');
            }
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                orders_new_table.clear().draw();
                orders_new_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/orders_new_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.error('No se ha cargado la información');
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'folio'},
        {'data': null,
                "className":'details-control',
                defaultContent: '',
                orderable:false,},
        {'data': 'requester'},
        {'data': 'department_name'},
        {'data': 'priority'},
        {'data': 'due_date'},
        {'data': 'date_added'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('td', row).eq(6).addClass('text-center');
        $('td', row).eq(5).addClass('text-center');
    },

    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});

//abrir pestañAS
$('#orders_new_table tbody').on('click', 'tr .details-control', function () {
    var tr = $(this).closest('tr');
    var row = orders_new_table.row( tr );
    var idx = $.inArray( tr.attr('id'), detailRows );

    if ( row.child.isShown() ) {
        tr.removeClass( 'details table-primary' ).addClass('table-light');
        row.child.hide();
        tr.removeClass('shown');
        // Remove from the 'open' array
        detailRows.splice( idx, 1 );
    }
    else {
       tr.addClass('details table-primary').removeClass('table-light');
        row.child( format_new( row.data()['id'] ) ).show();
        tr.addClass('shown');
        // Add to the 'open' array
        if ( idx === -1 ) {
            detailRows.push( tr.attr('id') );
        }
    }
} );

function format_new ( id ) {
    var div = $('<div/>')
        .addClass( 'loading' )
        .text( 'Loading...' );
    $.ajax( {
        url: '/dss/purchase/get_purchase_item_new',
        method: 'post',
        data: {
            id: id
        },
        success: function ( json ) {
            div.html(json)
        }
    } );

    return div;
}
orders_new_table.on( 'draw', function () {
    $.each( detailRows, function ( i, id ) {
        $('#'+id+' td.details-control').trigger( 'click' );
    } );
} );

////final abrir pestañAs



    //rechazo gerencia
    // $(document).on('click', '.negate_ger', function(){
    //     var id = $(this).data('id');
    //     var element = $(this);
    //     $.ajax({
    //         method:"POST",
    //         url:"/dss/purchase/negate_ger",
    //         data:{
    //             id:id
    //         }
    //     })
    //     .done(function (data) {
    //         if (data == 1 ) {
    //             alertify.error('Se rechazo.');
    //             element.parents('tr#' + id).find('.waittd').removeClass('bg-warning').removeClass('bg-success').addClass('bg-danger').text('Rechazado');
    //         } else {
    //             alertify.error('No se Aprobo.');
    //         }
    //     });
    // });


    //aprobacion de gerencia

    // $(document).on('click', '.validate_ger', function(){
    //     var id = $(this).data('id');
    //     var element = $(this);
    //     $.ajax({
    //         method:"POST",
    //         url:"/dss/purchase/aprovee_g",
    //         data:{
    //             id:id
    //         }
    //     })
    //     .done(function (data) {
    //         if (data == 1 ) {
    //             alertify.success('Se Aprobo.');
    //             element.parents('tr#' + id).find('.waittd').removeClass('bg-warning').removeClass('bg-danger').addClass('bg-success').text('Aprobada');
    //         } else {
    //             alertify.error('No se Aprobo.');
    //         }
    //     });
    // });


//agregar  linea en nueva orden
var counter = 1;
function reset_sequence(){
    $("#quotitation_item").html('');
    counter = 1;
}


function add_purchase_item(){
    $.ajax({
    method: "POST",
    url: "/dss/purchase/add_purchase_item",
    data:{
        counter:counter
    }
    })
    .done(function( data ) {
    $("div#purchase_item").append(data);
    });
    $( "div#total_items" ).removeClass("d-none");
    counter++;

}

//fin


  //agrega a la tabla un input en la cabecera para filtrar
$('#orders_pending_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#orders_pending_table thead th').last()[0]) {
        var name = $('#orders_pending_table thead').find('th:eq(' + index + ')').html();
        $("div#orders_pending_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = orders_pending_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});

//introducimos la tabla dentro de una variable
var orders_pending_table = $('#orders_pending_table').DataTable({
    // colReorder: true,para reordenar columnas
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-arrows-alt-v"></i> Extender',
            action:function (e, dt, node, config) {
                $('.details-control').trigger('click');
            }
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                orders_pending_table.clear().draw();
                orders_pending_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/orders_pending_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.error('No se ha cargado la información');
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'folio'},
        {'data': null,
                "className":'details-control',
                defaultContent: '',
                orderable:false,},
        {'data': 'requester'},
        {'data': 'department_name'},
        {'data': 'priority'},
        {'data': 'status'},
        {'data': 'due_date'},
        {'data': 'date_added'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('td', row).eq(6).addClass('text-center');
        $('td', row).eq(5).addClass('text-center');
        if ( data['pass'] == true) {
            if (data['due_date'] <= data['today']) {
                $('td', row).eq(6).addClass('bg-danger');
            }
        }
       
        if (data['status'] == 'Espera de revisión' ||  data['status'] == 'Espera de revisión Gerencia' || data['status'] == 'Espera de revisión Presidencia' ) {
            $('td', row).eq(5).addClass('bg-warning');
        }
        if (data['status'] == 'Aprobado'  ) {
            $('td', row).eq(5).addClass('bg-success');
        }
        if (data['status'] == 'Rechazado'  ) {
            $('td', row).eq(5).addClass('bg-danger');
        }

    },

    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});
//abrir pestañAS
$('#orders_pending_table tbody').on('click', 'tr .details-control', function () {
    var tr = $(this).closest('tr');
    var row = orders_pending_table.row( tr );
    var idx = $.inArray( tr.attr('id'), detailRows );

    if ( row.child.isShown() ) {
        tr.removeClass( 'details table-primary' ).addClass('table-light');
        row.child.hide();
        tr.removeClass('shown');
        // Remove from the 'open' array
        detailRows.splice( idx, 1 );
    }
    else {
       tr.addClass('details table-primary').removeClass('table-light');
        row.child( format_approve( row.data()['id'] ) ).show();
        tr.addClass('shown');
        // Add to the 'open' array
        if ( idx === -1 ) {
            detailRows.push( tr.attr('id') );
        }
    }
} );

function format_approve ( id ) {
    var div = $('<div/>')
        .addClass( 'loading' )
        .text( 'Loading...' );
    $.ajax( {
        url: '/dss/purchase/get_purchase_item_approve',
        method: 'post',
        data: {
            id: id
        },
        success: function ( json ) {
            div.html(json)
        }
    } );

    return div;
}
orders_pending_table.on( 'draw', function () {
    $.each( detailRows, function ( i, id ) {
        $('#'+id+' td.details-control').trigger( 'click' );
    } );
} );





function approve_r1_item(id){
    alertify.confirm('Aprovar Item', 'Desea Aprobar elemento',
    function(){ 
       $.ajax({
           method: "POST",
           url: "/dss/purchase/approve_r1_item",
           data: { id: id }
        }).
        done(function( data ) { 
            if (data == 1 ) {
                        alertify.success('Se Aprobo.');
                        location.reload();
                        } else {
                        alertify.error('No se Aprobo.');
                        }
         });
     },
    function(){ alertify.error('Cancel')});
}


function refuse_r1_item(id){
    alertify.confirm('Rechazar Item', 'Desea Rechazar elemento',
    function(){ 
       $.ajax({
           method: "POST",
           url: "/dss/purchase/refuse_r1_item",
           data: { id: id }
        }).
        done(function( data ) { 
            if (data == 1 ) {
                        alertify.success('Se rezazo.');
                        location.reload();
                        } else {
                        alertify.error('No se rezhazo.');
                        }
         });
     },
    function(){ alertify.error('Cancel')});
}




function approve_g_item(id){
    alertify.confirm('Aprovar Item', 'Desea Aprobar elemento',
    function(){ 
       $.ajax({
           method: "POST",
           url: "/dss/purchase/approve_g_item",
           data: { id: id }
        }).
        done(function( data ) { 
            if (data == 1 ) {
                        alertify.success('Se Aprobo.');
                        location.reload();
                        } else {
                        alertify.error('No se Aprobo.');
                        }
         });
     },
    function(){ alertify.error('Cancel')});
}


function refuse_g_item(id){
    alertify.confirm('Rechazar Item', 'Desea Rechazar elemento',
    function(){ 
       $.ajax({
           method: "POST",
           url: "/dss/purchase/refuse_g_item",
           data: { id: id }
        }).
        done(function( data ) { 
            if (data == 1 ) {
                        alertify.success('Se rezazo.');
                        location.reload();
                        } else {
                        alertify.error('No se rezhazo.');
                        }
         });
     },
    function(){ alertify.error('Cancel')});
}


$('#uploadQuotationModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/uploadQuotationModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#uploadQuotationModalContent").html(data);
        });
});

$('#uploadImageModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/uploadImageModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#uploadImageModalContent").html(data);
        });
});


$('#EditItemModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/EditItemModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditItemModalContent").html(data);
        });
});


$('#view_quotationModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/view_quotationModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#view_quotationModalContent").html(data);
        });
});

$('#view_pictureModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/view_pictureModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#view_pictureModalContent").html(data);
        });
});



///////tabla ordenes cerradas

  //agrega a la tabla un input en la cabecera para filtrar
  $('#orders_close_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#orders_close_table thead th').last()[0]) {
        var name = $('#orders_close_table thead').find('th:eq(' + index + ')').html();
        $("div#orders_close_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = orders_close_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
//introducimos la tabla dentro de una variable
var orders_close_table = $('#orders_close_table').DataTable({
    // colReorder: true,para reordenar columnas
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-arrows-alt-v"></i> Extender',
            action:function (e, dt, node, config) {
                $('.details-control').trigger('click');
            }
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                orders_close_table.clear().draw();
                orders_close_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/orders_close_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.error('No se ha cargado la información');
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'folio'},
        {'data': null,
                "className":'details-control',
                defaultContent: '',
                orderable:false,},
        {'data': 'requester'},
        {'data': 'department_name'},
        {'data': 'priority'},
        {'data': 'status'},
        {'data': 'due_date'},
        {'data': 'date_added'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('td', row).eq(6).addClass('text-center');
        $('td', row).eq(5).addClass('text-center');
        if ( data['pass'] == true) {
            if (data['due_date'] <= data['today']) {
                $('td', row).eq(6).addClass('bg-danger');
            }
        }
       
        if (data['status'] == 'Espera de revisión' ||  data['status'] == 'Espera de revisión Gerencia' || data['status'] == 'Espera de revisión Presidencia' ) {
            $('td', row).eq(5).addClass('bg-warning');
        }
        if (data['status'] == 'Aprobado'  ) {
            $('td', row).eq(5).addClass('bg-success');
        }
        if (data['status'] == 'Rechazado'  ) {
            $('td', row).eq(5).addClass('bg-danger');
        }

    },

    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});
$('#orders_close_table tbody').on('click', 'tr .details-control', function () {
    var tr = $(this).closest('tr');
    var row = orders_close_table.row( tr );
    var idx = $.inArray( tr.attr('id'), detailRows );

    if ( row.child.isShown() ) {
        tr.removeClass( 'details table-primary' ).addClass('table-light');
        row.child.hide();
        tr.removeClass('shown');
        // Remove from the 'open' array
        detailRows.splice( idx, 1 );
    }
    else {
       tr.addClass('details table-primary').removeClass('table-light');
        row.child( format( row.data()['id'] ) ).show();
        tr.addClass('shown');
        // Add to the 'open' array
        if ( idx === -1 ) {
            detailRows.push( tr.attr('id') );
        }
    }
} );

//////final de la tabla


function next_approve(id){
    alertify.confirm('Pasar a revisión', 'Terminar de editar elemento',
    function(){
       $.ajax({
           method: "POST",
           url: "/dss/purchase/next_approve",
           data: { id: id }
        }).
        done(function( data ) {
            if (data == 1 ) {
                alertify.success('ok');
                location.reload();
            }else{
                alertify.error('No se Realizo');
            }
         });
     },
    function(){ alertify.error('Cancel')});
}


/////////////tabla proveedores
 // Setup - add a text input to each footer cell
 $('#active_providers_table thead th').each(function (index, value) {
    var name = $('#active_providers_table thead').find('th:eq(' + index + ')').html();
    $("div#active_providers_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#active_providers_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = active_providers_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
// var add = $('table#active_providers_table').attr('data-add');
var active_providers_table = $('#active_providers_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [{
            text: '<i class="fas fa-plus"></i> Agregar nuevo proveedo',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if ($('table#active_providers_table').attr('data-add') == 1){
                    console.log('entro');
                    $('#addProviderModal').modal('show');
                } else {
                    no_privileges();
                }
            }
        },
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                active_providers_table.clear().draw();
                active_providers_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/active_providers_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'name'},
        {'data': 'phone'},
        {'data': 'phone_2'},
        {'data': 'contact'},
        {'data': 'contact_2'},
        {'data': 'email'},
        {'data': 'email_2'},
        {'data': 'razon_social'},
        {'data': 'address'},
        {'data': 'zip_code'},
        {'data': 'city'},
        {'data': 'state'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});


$('#addProviderModal').on('show.bs.modal', function (e) {
    $.ajax({
    method: "POST",
    url: "/dss/purchase/addProviderModal"
    })
    .done(function( data ) {
    $("div#addProviderModalContent").html(data);
    });
});


$('#editProviderModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
            method: "POST",
            url: "/dss/purchase/editProviderModal",
            data: {
                id: id
            }
        })
        .done(function (data) {
            $("div#editProviderModalContent").html(data);
        });
});






// Setup - add a text input to each footer cell
$('#inactive_providers_table thead th').each(function (index, value) {
    var name = $('#inactive_providers_table thead').find('th:eq(' + index + ')').html();
    $("div#inactive_providers_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#inactive_providers_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = inactive_providers_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
// var add = $('table#inactive_providers_table').attr('data-add');
var inactive_providers_table = $('#inactive_providers_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                inactive_providers_table.clear().draw();
                inactive_providers_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/inactive_providers_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'name'},
        {'data': 'phone'},
        {'data': 'phone_2'},
        {'data': 'contact'},
        {'data': 'contact_2'},
        {'data': 'email'},
        {'data': 'email_2'},
        {'data': 'razon_social'},
        {'data': 'address'},
        {'data': 'zip_code'},
        {'data': 'city'},
        {'data': 'state'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});


function disableProvider(id){
    alertify.confirm('Deshabilitar proveedor', '<p class="text-center my-2 py-2"><i class="text-warning fa-3x ball fas fa-exclamation-triangle"></i></p><p class="text-center">¿Está seguro que desa deshabilitar este proveedor?</p>',
        function(){
            $.ajax({
                method: "POST",
                url: "/dss/purchase/disableProvider",
                data: {
                    id: id
                }
            })
            .done(function (data) {
                if (data == 1) {
                    $('tr#'+id).addClass('table-danger').fadeOut();
                    alertify.success('Proveedor deshabilitado');
                } else {
                    alertify.error('No fue posible deshabilitar este proveedor.');
                }
            });
        },
        function(){
            alertify.error('Operación cancelada')
        }
    );
}



function enableProvider(id){
    alertify.confirm('Reactivar proveedor', '<p class="text-center my-2 py-2"><i class="text-warning fa-3x ball fas fa-exclamation-triangle"></i></p><p class="text-center">¿Está seguro que desa reactivar este proveedor?</p>',
        function(){
            $.ajax({
                method: "POST",
                url: "/dss/purchase/enableProvider",
                data: {
                    id: id
                }
            })
            .done(function (data) {
                if (data == 1) {
                    $('tr#'+id).addClass('table-success').fadeOut();
                    alertify.success('Proveedor reactivado');
                } else {
                    alertify.error('No fue posible reactivar este proveedor.');
                }
            });
        },
        function(){
            alertify.error('Operación cancelada')
        }
    );
}





// Setup - add a text input to each footer cell
$('#items_table thead th').each(function (index, value) {
    var name = $('#items_table thead').find('th:eq(' + index + ')').html();
    $("div#items_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#items_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = items_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
var items_table = $('#items_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nuevo Item',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if ($('table#items_table').attr('data-add') == 1){
                    $('#AddItemModal').modal('show');
                } else {
                    no_privileges();
                }
            }
        },
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                items_table.clear().draw();
                items_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/items_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'np'},
        {'data': 'description'},
        {'data': 'marca'},
        {'data': 'udm'},
        {'data': 'min'},
        {'data': 'max'},
        {'data': 'type'},
        {'data': 'provider_name_1'},
        {'data': 'provider_name_2'},
        {'data': 'cost'},
        {'data': 'devilery_time'},
        {'data': 'comments'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
        $('td', row).eq(11).addClass('text-center');
        $('td', row).eq(10).addClass('text-right');
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});

$('#items_inactive_table thead th').each(function (index, value) {
    var name = $('#items_inactive_table thead').find('th:eq(' + index + ')').html();
    $("div#items_inactive_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#items_inactive_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = items_inactive_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
var items_inactive_table = $('#items_inactive_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                items_inactive_table.clear().draw();
                items_inactive_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/items_inactive_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'np'},
        {'data': 'description'},
        {'data': 'marca'},
        {'data': 'udm'},
        {'data': 'min'},
        {'data': 'max'},
        {'data': 'type'},
        {'data': 'provider_name_1'},
        {'data': 'provider_name_2'},
        {'data': 'cost'},
        {'data': 'devilery_time'},
        {'data': 'comments'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
        $('td', row).eq(11).addClass('text-center');
        $('td', row).eq(10).addClass('text-right');
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});




$('#itemEditModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/itemEditModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#itemEditModalContent").html(data);
        });
});
$('#HistoryPriceModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/HistoryPriceModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#HistoryPriceModalContent").html(data);
        });
});

$('#AddItemModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/purchase/AddItemModal",
        })
        .done(function (data) {
            $("div#AddItemModalContent").html(data);
        });
});








// Setup - add a text input to each footer cell
$('#inventory_table thead th').each(function (index, value) {
    var name = $('#inventory_table thead').find('th:eq(' + index + ')').html();
    $("div#inventory_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#inventory_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = inventory_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
var inventory_table = $('#inventory_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nuevo Item',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if ($('table#inventory_table').attr('data-add') == 1){
                    $('#AddInventoryModal').modal('show');
                } else {
                    no_privileges();
                }
            }
        },
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                inventory_table.clear().draw();
                inventory_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/inventory_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'item_name'},
        {'data': 'description'},
        {'data': 'qty'},
        {'data': 'min'},
        {'data': 'max'},
        {'data': 'type'},
        {'data': 'item_udm'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
        if (data.qty < data.min) {
            $('td', row).eq(3).addClass('bg-danger');
        }
        if (data.qty == data.min) {
            $('td', row).eq(3).addClass('bg-warning');
        }
        if (data.qty > data.max) {
            $('td', row).eq(3).addClass('bg-danger');
        }
        $('td', row).eq(2).addClass('text-center');
        $('td', row).eq(3).addClass('text-center');
        $('td', row).eq(4).addClass('text-center');
        $('td', row).eq(5).addClass('text-center');
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});

$('#AddInventoryModal').on('show.bs.modal', function (e) {
    $.ajax({
        method: "POST",
        url: "/dss/purchase/AddInventoryModal",
    })
    .done(function (data) {
        $("div#AddInventoryModalContent").html(data);
    });
});





$('#DeliverConsumableModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/DeliverConsumableModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#DeliverConsumableModalContent").html(data);
        });
});

$('#LendToolModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/LendToolModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#LendToolModalContent").html(data);
        });
});
$('#DeleteToolModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/purchase/DeleteToolModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#DeleteToolModalContent").html(data);
        });
});
function inactive_item(id){
    alertify.confirm('Desactivar Numero de Parte', `¿Está seguro que desea desactivar numero de parte? </br>`,
    function () {
        $.ajax({
            method: "POST",
            url: "/dss/purchase/inactive_item",
            data: {
                id : id,
            }
        })
        .done(function (data) {
            if (data == 1) {
                alertify.success('Numero de parte desactivado.');
                items_table.ajax.reload( null, false );
                items_inactive_table.ajax.reload( null, false );
                $('div#loader').addClass('d-none');
            } else {
                alertify.error('No se desactivo numero de parte.');
            }
        });
    },
    function () {
        console.log('Operación cancelada');
    });
}

function active_item(id){
    alertify.confirm('Activar Numero de Parte', `¿Está seguro que desea activar numero de parte? </br>`,
    function () {
        $.ajax({
            method: "POST",
            url: "/dss/purchase/active_item",
            data: {
                id : id,
            }
        })
        .done(function (data) {
            if (data == 1) {
                alertify.success('Numero de parte activado.');
                items_table.ajax.reload( null, false );
                items_inactive_table.ajax.reload( null, false );
                $('div#loader').addClass('d-none');
            } else {
                alertify.error('No se activo numero de parte.');
            }
        });
    },
    function () {
        console.log('Operación cancelada');
    });
}




$('#tool_table thead th').each(function (index, value) {
    var name = $('#tool_table thead').find('th:eq(' + index + ')').html();
    $("div#tool_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
    if ($(this)[0] != $('#tool_table thead th').last()[0]) {
        $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
    }
});
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = tool_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});
var tool_table = $('#tool_table').DataTable({
    colReorder: true,
    dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nuevo Item',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if ($('table#tool_table').attr('data-add') == 1){
                    $('#AddInventoryModal').modal('show');
                } else {
                    no_privileges();
                }
            }
        },
        {
            extend: 'excel',
            className: 'btn btn-sm btn-success',
            text: '<i class="fas fa-file-excel"></i> Excel'
        },
        {
            extend: 'pdf',
            className: 'btn btn-sm btn-info',
            text: '<i class="fas fa-file-pdf"></i> PDF'
        },
        {
            extend: 'print',
            className: 'btn btn-sm btn-secondary',
            text: '<i class="fas fa-print"></i> Print'
        },
        {
            extend: 'copy',
            className: 'btn btn-sm btn-warning',
            text: '<i class="fas fa-print"></i> Copiar'
        },
        {
            text: '<i class="fas fa-sync"></i>',
            className: 'btn-sm btn-success',
            action: function (e, dt, node, config) {
                tool_table.clear().draw();
                tool_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/purchase/tool_table',
        error: function() {
            $('div#loader').addClass('d-none');
            alertify.myAlert(
                `<div class="container text-center text-danger">
                    <p><i class="fa-3x fas fa-search ball"></i></p>
                    <h4 class="mt-2">¡Error!</h4>
                </div>
                <div class="text-dark">
                    <p class="text-center">No existen registros con los parametros dados. Intentelo nuevamente.</p>
                </div>`
            );
        },
        beforeSend: function() {
            $('div#loader').removeClass('d-none');
        }
    },
    rowId: 'id',
    columns: [
        {'data': 'id'},
        {'data': 'item_name'},
        {'data': 'description'},
        {'data': 'name_inventory'},
        {'data': 'status'},
        {'data': 'user_asigned'},
        {'data': 'item_udm'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        // Condiciones especiales aqui
        $('td', row).eq(2).addClass('text-center');
        $('td', row).eq(3).addClass('text-center');
        $('td', row).eq(4).addClass('text-center');
    },
    initComplete: function () {
        $('div#loader').addClass('d-none');
        this.api().columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change clear', function () {
                if (that.search() !== this.value) {
                    that
                        .search(this.value)
                        .draw();
                }
            });
        });
    }
});