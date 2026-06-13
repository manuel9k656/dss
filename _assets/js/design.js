$(document).ready(function(){

    //tabla de inventario
    $('#design_activities_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#design_activities_table thead th').last()[0]) {
            var name = $('#design_activities_table thead').find('th:eq(' + index + ')').html();
            $("div#design_activities_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = design_activities_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    var activity = $('table#design_activities_table').attr('data-activity');
    //introducimos la tabla dentro de una variable
    var design_activities_table = $('#design_activities_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [0, 'asc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Actividad',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (activity == 1) {
                        $('#addActivityModal').modal('show');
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
                    design_activities_table.clear().draw();
                    design_activities_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/design/design_activities_table',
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
            {'data': 'id'},
            {'data': 'date_added'},
            {'data': 'date_commitment'},
            {'data': 'project'},
            {'data': 'estimated_time'},
            {'data': 'priority'},
            {'data': 'activity'},
            {'data': 'asigned'},
            {'data': 'requirementer'},
            {'data': 'comments'},
            {'data': 'option'},
        ],
        createdRow: function (row, data, dataIndex) {
            if (data['state'] == 2) {
                $(row).addClass('bg-danger');
            }
            if (data['state'] == 3) {
                $(row).addClass('bg-process');
            }
            if (data['state'] == 4) {
                $(row).addClass('bg-orange');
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
        },
        // footerCallback: function ( row, data, start, end, display ) {
        //     var api = this.api(), data;
 
        //     // Remove the formatting to get integer data for summation
        //     var intVal = function ( i ) {
        //         return typeof i === 'string' ?
        //             i.replace(/[\$,]/g, '')*1 :
        //             typeof i === 'number' ?
        //                 i : 0;
        //     };
 
        //     // Total over all pages
        //     total = api
        //         .column( 4 )
        //         .data()
        //         .reduce( function (a, b) {
        //             return intVal(a) + intVal(b);
        //         }, 0 );
 
        //     // Total over this page
        //     pageTotal = api
        //         .column( 4, { page: 'current'} )
        //         .data()
        //         .reduce( function (a, b) {
        //             return intVal(a) + intVal(b);
        //         }, 0 );
        //         total = total.toFixed(0);
        //         pageTotal = pageTotal.toFixed(0);
        //     // Update footer
        //     $( api.column( 4 ).footer() ).html(' '+pageTotal +' ( $'+ total +' total)');
        // },
    });


    $('#addActivityModal').on('show.bs.modal', function (e) {
        fetch('/dss/design/addActivityModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
        })
        .then(response => response.text())
        .then(content => $('#addActivityModal').find('#addActivityModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#StatusDesignModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/design/StatusDesignModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#StatusDesignModal').find('#StatusDesignModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#EditActivitiDesignModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/design/EditActivitiDesignModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#EditActivitiDesignModal').find('#EditActivitiDesignModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#EditPriorityDesignModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/design/EditPriorityDesignModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#EditPriorityDesignModal').find('#EditPriorityDesignModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#finishActivitiModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/design/finishActivitiModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#finishActivitiModal').find('#finishActivitiModalContent').html(content))
        .catch(error => console.error(error));
    });



    $('#design_activities_inactive_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#design_activities_inactive_table thead th').last()[0]) {
            var name = $('#design_activities_inactive_table thead').find('th:eq(' + index + ')').html();
            $("div#design_activities_inactive_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = design_activities_inactive_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    var activity = $('table#design_activities_inactive_table').attr('data-activity');
    //introducimos la tabla dentro de una variable
    var design_activities_inactive_table = $('#design_activities_inactive_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Actividad',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (activity == 1) {
                        $('#addActivityModal').modal('show');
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
                    design_activities_inactive_table.clear().draw();
                    design_activities_inactive_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/design/design_activities_inactive_table',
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
            {'data': 'id'},
            {'data': 'date_added'},
            {'data': 'date_commitment'},
            {'data': 'date_finish'},
            {'data': 'project'},
            {'data': 'estimated_time'},
            {'data': 'real_time'},
            {'data': 'priority'},
            {'data': 'activity'},
            {'data': 'asigned'},
            {'data': 'requirementer'},
            {'data': 'comments'},
            {'data': 'option'},
        ],
        createdRow: function (row, data, dataIndex) {
          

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



});


function formatTimeInput(input) {
    // Eliminar cualquier caracter que no sea un número o un dos puntos
    input.value = input.value.replace(/[^0-9:]/g, '');

    // Dividir el valor en partes: horas, minutos y segundos
    const parts = input.value.split(':');
    if (parts.length === 1 && parts[0].length > 2) {
        // Si hay más de 2 dígitos sin dos puntos, agregar dos puntos automáticamente
        parts[0] = parts[0].substring(0, 2) + ':' + parts[0].substring(2);
    } else if (parts.length === 2 && parts[1].length > 2) {
        // Si hay más de 2 dígitos en los minutos sin dos puntos, agregar dos puntos automáticamente
        parts[1] = parts[1].substring(0, 2) + ':' + parts[1].substring(2);
    } else if (parts.length === 3 && parts[2].length > 2) {
        // Si hay más de 2 dígitos en los segundos sin dos puntos, agregar dos puntos automáticamente
        parts[2] = parts[2].substring(0, 2);
    }
    // Unir las partes formateadas
    input.value = parts.join(':');
    // const timeRegex = /^([09]\d|2[0-3]):([0-5]\d):([0-5]\d)$/;
    // if (!timeRegex.test(input.value)) {
    //     input.setCustomValidity('El tiempo debe estar en formato HH:mm .');
    // } else {
    //     input.setCustomValidity('');
    // }
}