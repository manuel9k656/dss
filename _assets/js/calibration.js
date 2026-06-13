$('#device_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#device_table thead th').last()[0]) {
        var name = $('#device_table thead').find('th:eq(' + index + ')').html();
        $("div#device_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = device_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});

var has_permission = $('table#device_table').attr('data-device');
//introducimos la tabla dentro de una variable
var device_table = $('#device_table').DataTable({
    colReorder: true,
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'asc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar Dispositivo',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if (has_permission == 1) { window.location.href = '/dss/calibration/new_device' } else { alertify.error('No tiene privilegios para realizar esta operación.'); }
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
                device_table.clear().draw();
                device_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/calibration/device_table',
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
        {'data': 'number_control'},
        {'data': 'type'},
        {'data': 'description'},
        {'data': 'brand'},
        {'data': 'model'},
        {'data': 'serial_number'},
        {'data': 'UDM'},
        {'data': 'assigned'},
        {'data': 'location'},
        {'data': 'comment'},
        {'data': 'calibration_frequency'},
        {'data': 'date_calibration'},
        {'data': 'date_next_calibration'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        if (data.remaining_days <= data.days_alert  && data.remaining_days != null) {
            $('td', row).eq(12).addClass('bg-warning text-center');
        }
        if (data.remaining_days <= 0  && data.remaining_days != null) {
            $('td', row).eq(12).addClass('bg-danger text-center');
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




$('#device_inactive_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#device_inactive_table thead th').last()[0]) {
        var name = $('#device_inactive_table thead').find('th:eq(' + index + ')').html();
        $("div#device_inactive_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = device_inactive_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});

var has_permission = $('table#device_inactive_table').attr('data-device');
//introducimos la tabla dentro de una variable
var device_inactive_table = $('#device_inactive_table').DataTable({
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
                device_inactive_table.clear().draw();
                device_inactive_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/calibration/device_inactive_table',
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
        {'data': 'number_control'},
        {'data': 'type'},
        {'data': 'description'},
        {'data': 'brand'},
        {'data': 'model'},
        {'data': 'serial_number'},
        {'data': 'UDM'},
        {'data': 'assigned'},
        {'data': 'location'},
        {'data': 'comment'},
        {'data': 'comment_desac'},
        {'data': 'calibration_frequency'},
        {'data': 'date_calibration'},
        {'data': 'date_next_calibration'},
        {'data': 'actions'}
    ],
    createdRow: function (row, data, dataIndex) {
        if (data.remaining_days <= data.days_alert  && data.remaining_days != null) {
            $('td', row).eq(13).addClass('bg-warning text-center');        }
        if (data.remaining_days <= 0  && data.remaining_days != null) {
            $('td', row).eq(13).addClass('bg-danger text-center');
        }
        if (data.status == 2 ) {
            $(row).addClass('warning-soft');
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

$('#EditParamsModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/EditParamsModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#EditParamsModal').find('#EditParamsModalContent').html(content))
    .catch(error => console.error(error));
});


$('#MakeCalibrationModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/MakeCalibrationModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#MakeCalibrationModal').find('#MakeCalibrationModalContent').html(content))
    .catch(error => console.error(error));
});


$('#EditDeviceModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/EditDeviceModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#EditDeviceModal').find('#EditDeviceModalContent').html(content))
    .catch(error => console.error(error));
});

$('#uploadImageModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/uploadImageModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#uploadImageModal').find('#uploadImageModalContent').html(content))
    .catch(error => console.error(error));
});

$('#ShowImageModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/ShowImageModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#ShowImageModal').find('#ShowImageModalContent').html(content))
    .catch(error => console.error(error));
});
$('#ResultsModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/ResultsModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#ResultsModal').find('#ResultsModalContent').html(content))
    .catch(error => console.error(error));
});

$('#InactiveDeviceModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/InactiveDeviceModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#InactiveDeviceModal').find('#InactiveDeviceModalContent').html(content))
    .catch(error => console.error(error));
});

$('#UnsuscribeDeviceModal').on('show.bs.modal', function (e) {
    let id = $(e.relatedTarget).data('id');
    fetch('/dss/calibration/UnsuscribeDeviceModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#UnsuscribeDeviceModal').find('#UnsuscribeDeviceModalContent').html(content))
    .catch(error => console.error(error));
});

function get_results(id){
    fetch('/dss/calibration/get_results', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.json())
    .then(content => {
        //var form = document.querySelector('#result_'+id);

        // Iterar sobre los datos del arreglo
        content.forEach(dato => {
          // Crear un elemento de input
        //   var input = document.createElement('input');
            if(dato.status_param === 1){
                var status = 'class="text-success form-control" value="Aprobado" readonly ';
            }else{

                var status = 'class="text-danger form-control" value="Rechazado" readonly ';
            }
          var input =
                    '<li class="list-group-item " style="padding: 0px;"  >'+
                    '<div class="alert alert-dismissible fade show" style="padding-right: 0px; margin-bottom: 0px; padding-top: 0px;padding-bottom: 0px;" role="alert">'+
                            '<div class="form-row col" style="padding: 10px;">'+
                                '<div class="col-2">'+
                                    '<input type="text" class="form-control"  value=" '+dato.value +' " readonly>'+
                                '</div>'+
                                '<div class="col-3">'+
                                    '<input type="text" class="form-control"    value=" '+dato.udm +' " readonly>'+
                                '</div>'+
                                '<div class="col-2">'+
                                    '<input type="text" class="form-control"   value=" '+dato.value_calibration +' " readonly>'+
                                '</div>'+
                                '<div class="col-2">'+
                                    '<input type="text" class="form-control"   value=" '+dato.tolerance +' " readonly>'+
                                '</div>'+
                                '<div class="col-3">'+
                                    '<input type="text"  '+ status +' " >'+
                                '</div>'+
                            '</div>'+
                        '</div>'+
                    '</li>';
          // Establecer los atributos del input
        //   input.type = 'text';
        //   input.name = `dato-${dato.id}`;
        //   input.value = dato.value;
    
          // Agregar el input al formulario
          $('#ResultsModal').find('#result_'+id).append(input)
        });
    });
    
    // .then(content => $('#ResultsModal').find('#result_'+id).html(a))
}


function active_device(id){
    alertify.confirm('Activar Dispositivo', `¿Está seguro que desea activar dispositivo? </br>`,
    function () {
        $.ajax({
            method: "POST",
            url: "/dss/calibration/active_device",
            data: {
                id : id,
            }
        })
        .done(function (data) {
            if (data == 1) {
                alertify.success('se ha activado dispositivo.');
                device_table.ajax.reload( null, false );
                device_inactive_table.ajax.reload( null, false );
                $('div#loader').addClass('d-none');
            } else {
                alertify.error('No se desactivo la alarma.');
            }
        });
    },
    function () {
        console.log('Operación cancelada');
    });
}