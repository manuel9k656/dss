$(document).ready(function () {
    console.log('ready');




// Setup - add a text input to each footer cell
$('#timeout_table thead').prepend($('#timeout_table thead tr').clone().addClass('filter'));
$('#timeout_table thead tr.filter th').each(function (index) {
    col = $('#timeout_table thead th').length/2;
    if (index < col - 1) {
        var title = $(this).text(); // Obtiene el nombre de la columna
        $(this).html('<input type="text" class="form-control form-control-sm" placeholder=" ' + title + '" />');
    }
});
$('#timeout_table thead tr.filter th input').on('keyup change', function () {
var index = $(this).parent().index(); // Obtiene el índice de la columna
var table = $('#timeout_table').DataTable(); // Obtiene la instancia de DataTable
table
    .column(index)
    .search(this.value) // Busca el valor del input
    .draw(); // Redibuja la tabla
});

    var add_timeout = $('table#timeout_table').attr('data-add_timeout');
    console.log(add_timeout);
    console.log('timeout');
    //introducimos la tabla dentro de una variable
    var timeout_table = $('#timeout_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'asc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Registro',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (add_timeout == 1) {
                        addRegisterModal();
                    }else {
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
                    timeout_table.clear().draw();
                    timeout_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/timeout/timeout_table',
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
            { 'data': 'id' },
            { 'data': 'machinery_description' },
            { 'data': 'date' },
            { 'data': 'start' },
            { 'data': 'finish' },
            { 'data': 'time_out' },
            { 'data': 'responsable' },
            { 'data': 'description' },
            { 'data': 'date_added' },
            { 'data': 'register' },
            { 'data': 'actions' },
        ],
        createdRow: function (row, data, dataIndex) {
        },

        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });
    /////////////////
    
// Setup - add a text input to each footer cell
var from    = $('table#reporter_time').attr('data-from');
var until    = $('table#reporter_time').attr('data-until');
var machinery_id    = $('table#reporter_time').attr('data-machinery_id');

$('#reporter_time thead').prepend($('#reporter_time thead tr').clone().addClass('filter'));
$('#reporter_time thead tr.filter th').each(function (index) {
    col = $('#reporter_time thead th').length/2;
    if (index < col - 1) {
        var title = $(this).text(); // Obtiene el nombre de la columna
        $(this).html('<input type="text" class="form-control form-control-sm" placeholder=" ' + title + '" />');
    }
});
$('#reporter_time thead tr.filter th input').on('keyup change', function () {
var index = $(this).parent().index(); // Obtiene el índice de la columna
var table = $('#reporter_time').DataTable(); // Obtiene la instancia de DataTable
table
    .column(index)
    .search(this.value) // Busca el valor del input
    .draw(); // Redibuja la tabla
});

    var timeout = $('table#reporter_time').attr('data-timeout');
    //introducimos la tabla dentro de una variable
    var reporter_time = $('#reporter_time').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'asc']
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
                    reporter_time.clear().draw();
                    reporter_time.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/timeout/reporter_time',
            data : {
                 "from" : from,
                 "until" : until,
                 "machinery_id" : machinery_id,
             },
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
            { 'data': 'id' },
            { 'data': 'machinery_description' },
            { 'data': 'date' },
            { 'data': 'start' },
            { 'data': 'finish' },
            { 'data': 'time_out' },
            { 'data': 'responsable' },
            { 'data': 'description' },
            { 'data': 'date_added' },
            { 'data': 'register' },
            { 'data': 'actions' },
        ],
        createdRow: function (row, data, dataIndex) {
        },

        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

});


function addRegisterModal(){
    $('#addRegisterModal').modal('show');
    fetch('/dss/timeout/addRegisterModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
    })
    .then(response => response.text())
    .then(content => $('#addRegisterModal').find('#addRegisterModalContent').html(content))
    .catch(error => console.error(error));
}

function EditRegisterModal(id){
    $('#EditRegisterModal').modal('show');
    fetch('/dss/timeout/EditRegisterModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#EditRegisterModal').find('#EditRegisterModalContent').html(content))
    .catch(error => console.error(error));
}

function DeleteRegister(id) {
    console.log(id);
    alertify.confirm('Eliminar registro', '<p class="text-center my-2 py-2"><i class="text-warning fa-3x ball fas fa-exclamation-triangle"></i></p><p class="text-center">¿Está seguro que desa deshabilitar este proveedor?</p>',
        function(){
            $.ajax({
                method: "POST",
                url: "/dss/timeout/DeleteRegister",
                data: {
                    id: id,
                    active:0
                }
            })
            .done(function (data) {
                if (data == 0) {
                    alertify.success('Registro Eliminado');
                    var timeout_table = $('#timeout_table').DataTable();
                    timeout_table.clear().draw();
                    timeout_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                } else {
                    alertify.error('No fue posible eliminar registro');
                }
            });
        },
        function(){
            alertify.error('Operación cancelada')
        }
    );

}