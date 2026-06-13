$(document).ready(function(){


    $('#order_trucks_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#order_trucks_table thead th').last()[0]) {
            var name = $('#order_trucks_table thead').find('th:eq(' + index + ')').html();
            $("div#order_trucks_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = order_trucks_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    var add = $('table#order_trucks_table').attr('data-add');
    //introducimos la tabla dentro de una variable
    var order_trucks_table = $('#order_trucks_table').DataTable({
        // colReorder: true,para reordenar columnas
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar orden de trabajo',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (add==1) {
                        $('#addNewOrdermodal').modal('show');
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
                    order_trucks_table.clear().draw();
                    order_trucks_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/truck/order_trucks_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'requester'},
            {'data': 'type'},
            {'data': 'truck_id'},
            {'data': 'description'},
            {'data': 'status'},
            {'data': 'responsable'},
            {'data': 'corrective_actions'},
            {'data': 'comments_rep'},
            {'data': 'date_added'},
            {'data': 'date_attention'},
            {'data': 'time_out'},
            {'data': 'date_rejection'},
            {'data': 'date_finish'},
            {'data': 'coments'},
            {'data': 'options'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {
            if (data['type'] == "Correctivo" ) {
                $('td', row).eq(2).addClass('bg-danger text-center');
            }
            if (data['status'] == "atendida" ) {
                $('td', row).eq(5).addClass('bg-orange text-center');
            }
            if (data['active_truck'] == 0 ) {
                $(row).addClass('table-warning');
            }
            //status de responsable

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

    //tabla ordenes Finalisadas

    $('#truck_finish_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#truck_finish_table thead th').last()[0]) {
            var name = $('#truck_finish_table thead').find('th:eq(' + index + ')').html();
            $("div#truck_finish_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = truck_finish_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    //introducimos la tabla dentro de una variable
    var truck_finish_table = $('#truck_finish_table').DataTable({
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
                text: '<i class="fas fa-sync"></i>',
                className: 'btn-sm btn-success',
                action: function (e, dt, node, config) {
                    truck_finish_table.clear().draw();
                    truck_finish_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/truck/truck_finish_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'requester'},
            {'data': 'type'},
            {'data': 'truck_id'},
            {'data': 'description'},
            {'data': 'status'},
            {'data': 'responsable'},
            {'data': 'repair_type_name'},
            {'data': 'repair_type_description'},
            {'data': 'corrective_actions'},
            {'data': 'comments_rep'},
            {'data': 'date_added'},
            {'data': 'date_attention'},
            {'data': 'time_out'},
            {'data': 'date_rejection'},
            {'data': 'date_finish'},
            {'data': 'coments'},
            {'data': 'options'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {
            if (data['type'] == "Correctivo" ) {
                $('td', row).eq(2).addClass('bg-danger text-center');
            }
            if (data['status'] == "atendida" ) {
                $('td', row).eq(5).addClass('bg-orange text-center');
            }
            if (data['status'] == "finalizada" ) {
                $('td', row).eq(5).addClass('bg-success text-center');
            }
            //status de responsable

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

    //tabla inventarios



    $('#truck_inv_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#truck_inv_table thead th').last()[0]) {
            var name = $('#truck_inv_table thead').find('th:eq(' + index + ')').html();
            $("div#truck_inv_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = truck_inv_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    var truck = $('table#truck_inv_table').attr('data-truck');
    //introducimos la tabla dentro de una variable
    var truck_inv_table = $('#truck_inv_table').DataTable({
        // colReorder: true,para reordenar columnas
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Montacargas/Camión',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (truck==1) {
                        $('#addTruckModal').modal('show');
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
                    truck_inv_table.clear().draw();
                    truck_inv_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/truck/truck_inv_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'description'},
            {'data': 'type'},
            {'data': 'model'},
            {'data': 'trademark'},
            {'data': 'serial_number'},
            {'data': 'responsable'},
            {'data': 'enrollment'},
            {'data': 'comments'},
            {'data': 'date_added'},
            {'data': 'actions'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {
            $('table#truck_inv_table').addClass('text-center');
            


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


    $('#truck_inactive_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#truck_inactive_table thead th').last()[0]) {
            var name = $('#truck_inactive_table thead').find('th:eq(' + index + ')').html();
            $("div#truck_inactive_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = truck_inactive_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    //introducimos la tabla dentro de una variable
    var truck_inactive_table = $('#truck_inactive_table').DataTable({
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
                text: '<i class="fas fa-sync"></i>',
                className: 'btn-sm btn-success',
                action: function (e, dt, node, config) {
                    truck_inactive_table.clear().draw();
                    truck_inactive_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/truck/truck_inactive_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'description'},
            {'data': 'type'},
            {'data': 'model'},
            {'data': 'trademark'},
            {'data': 'serial_number'},
            {'data': 'responsable'},
            {'data': 'enrollment'},
            {'data': 'comments'},
            {'data': 'date_added'},
            {'data': 'actions'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {
            $('table#truck_inactive_table').addClass('text-center');
            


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



    $('#addTruckModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/truck/addTruckModal"
        })
        .done(function (data) {
            $("div#addTruckModalContent").html(data);
        });
    });




    $('#EditTruckModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/truck/EditTruckModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditTruckModalContent").html(data);
        });
    });



   $('#addNewOrdermodal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/truck/addNewOrdermodal"
        })
        .done(function (data) {
            $("div#addNewOrdermodalContent").html(data);
        });
    });



    
    
    //final
});

function processTruckOrderModal(id) {
    $('#processTruckOrderModal').modal();
    $.ajax({
        method: "POST",
        url: "/dss/truck/processTruckOrderModal",
        data: { id: id }
    })
    .done(function (data) {
        $("div#processTruckOrderModalContent").html(data);
    });
}


function refuseTruckOrder(id){
    console.log('aqui');
    $.ajax({
        method: "POST",
        url: "/dss/truck/refuseTruckOrder",
        data: { id: id }
    })
    .done(function (data) {
        if (data == 1 ) {
            location.reload();
        } else {
            alertify.error('No se rechazo orden.');
        }
    });
}

function delete_truck(id){
    alertify.confirm('Eliminar orden', `¿Está seguro que desea eliminar esta orden? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/truck/delete_order",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 1) {
                    $('tr#'+id).addClass('table-danger').fadeOut();
                    alertify.success('La orden ha sido eliminada.');
                    location.reload();
                } else {
                    alertify.error('No se elimino orden.');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        });
}


function AtendTruckModal(id) {
    $('#AtendTruckModal').modal();
    $.ajax({
        method: "POST",
        url: "/dss/truck/AtendTruckModal",
        data: { id: id }
    })
    .done(function (data) {
        $("div#AtendTruckModalContent").html(data);
    });
}

function CommentRep(id) {
    $('#CommentRepModal').modal();
    $.ajax({
        method: "POST",
        url: "/dss/truck/CommentRepModal",
        data: { id: id }
    })
    .done(function (data) {
        $("div#CommentRepModalContent").html(data);
    });
}

function AssingTruckOrderModal(id) {
    $('#AssingTruckOrderModal').modal();
    $.ajax({
        method: "POST",
        url: "/dss/truck/AssingTruckOrderModal",
        data: { id: id }
    })
    .done(function (data) {
        $("div#AssingTruckOrderModalContent").html(data);
    });
}


function show_image_truck(id,truck_type){
    $('#imageTruckModal').modal();
    $.ajax({
            method: "POST",
            url: "/dss/truck/show_image_truck",
            data: {
                id: id
            }
        })
        .done(function (data) {
            $("h5#imageTruckModalLabel").html(truck_type);
            $("div#imageTruckModalContent").html(data);
        });
}


$('#uploadImageModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
            method: "POST",
            url: "/dss/truck/uploadImageModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#uploadImageModalContent").html(data);
        });
});


$('#updateImageModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
            method: "POST",
            url: "/dss/truck/updateImageModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#updateImageModalContent").html(data);
        });
});

