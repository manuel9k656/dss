$(document).ready(function(){

    //tabla de inventario
    $('#Inventory_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#Inventory_table thead th').last()[0]) {
            var name = $('#Inventory_table thead').find('th:eq(' + index + ')').html();
            $("div#Inventory_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = Inventory_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    var Inventory = $('table#Inventory_table').attr('data-Inventory');
    //introducimos la tabla dentro de una variable
    var Inventory_table = $('#Inventory_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Dado/Lona',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (Inventory == 1) {
                        $('#addInventoryModal').modal('show');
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
                    Inventory_table.clear().draw();
                    Inventory_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/dices/Inventory_table',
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
            {'data': 'number_part'},
            {'data': 'type'},
            {'data': 'client'},
            {'data': 'location'},
            {'data': 'date_acquisition'},
            {'data': 'owner'},
            {'data': 'status'},
            {'data': 'comments'},
            {'data': 'number_part_dos'},
            {'data': 'number_part_id'},
            {'data': 'hits'},
            {'data': 'option'},
        ],
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(3).addClass('text-left');
           if (data['status'] == "Reparación") {
            $('td', row).eq(7).addClass('bg-danger');
           }
           if (data['status'] == "Validación") {
            $('td', row).eq(7).addClass('bg-warning');
           }
           if (parseFloat(data['hits'].replace(/,/g, '')) >= 1000000 && data['type'] == 'Dado' ) {
            $('td', row).eq(11).addClass('bg-danger');
           }
           if (parseFloat(data['hits'].replace(/,/g, '')) >= 600000 && data['type'] == 'Lona' ) {
            $('td', row).eq(11).addClass('bg-danger');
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

    //tabla obsoletos
        $('#obsolet_table thead th').each(function (index, value) {
            if ($(this)[0] != $('#obsolet_table thead th').last()[0]) {
                var name = $('#obsolet_table thead').find('th:eq(' + index + ')').html();
                $("div#obsolet_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
                $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
            }
        });
        //este bloque sirve para ocultar y mostar columnas
        $('a.toggle-vis').on('click', function (e) {
            e.preventDefault();
            var column = obsolet_table.column($(this).attr('data-column'));
            column.visible(!column.visible());
        });
        //introducimos la tabla dentro de una variable
        var obsolet_table = $('#obsolet_table').DataTable({
            colReorder: true,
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
                        obsolet_table.clear().draw();
                        obsolet_table.ajax.reload();
                        $('div#loader').addClass('d-none');
                    }
                }
            ],
            ajax: {
                method: 'POST',
                url: '/dss/dices/obsolet_table',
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
                {'data': 'number_part'},
                {'data': 'type'},
                {'data': 'client'},
                {'data': 'location'},
                {'data': 'date_acquisition'},
                {'data': 'owner'},
                {'data': 'status'},
                {'data': 'comments'},
                {'data': 'number_part_dos'},
                {'data': 'number_part_id'},
                {'data': 'option'},
            ],
            createdRow: function (row, data, dataIndex) {
                $('table#obsolet_table').addClass('text-center');

               if (data['status'] == "Reparación") {
                $('td', row).eq(7).addClass('bg-danger');
               }
               if (data['status'] == "Validación") {
                $('td', row).eq(7).addClass('bg-warning');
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

    //tabla de mantenimiento de dados y lonas 
    $('#maintenance_dices_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#maintenance_dices_table thead th').last()[0]) {
            var name = $('#maintenance_dices_table thead').find('th:eq(' + index + ')').html();
            $("div#maintenance_dices_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = maintenance_dices_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    
    var add = $('table#maintenance_dices_table').attr('data-add');
    //introducimos la tabla dentro de una variable
    var maintenance_dices_table = $('#maintenance_dices_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Orden de trabajo',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (add == 1) {
                        $('#NewWorkOrderModal').modal('show');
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
                    maintenance_dices_table.clear().draw();
                    maintenance_dices_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/dices/maintenance_dices_table',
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
            {'data': 'requester'},
            {'data': 'number_part'},
            {'data': 'type_dice'},
            {'data': 'fail_id'},
            {'data': 'description'},
            {'data': 'corrective_actions'},
            {'data': 'date_added'},
            {'data': 'time_out'},
            {'data': 'coments'},
            {'data': 'option'},
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#maintenance_dices_table').addClass('text-center');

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


    //tabla mantenimiento terminados de dados y lonas
    $('#finish_dices_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#finish_dices_table thead th').last()[0]) {
            var name = $('#finish_dices_table thead').find('th:eq(' + index + ')').html();
            $("div#finish_dices_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = finish_dices_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    
    var add = $('table#finish_dices_table').attr('data-add');
    //introducimos la tabla dentro de una variable
    var finish_dices_table = $('#finish_dices_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar Orden de trabajo',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (add == 1) {
                        $('#NewWorkOrderModal').modal('show');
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
                    finish_dices_table.clear().draw();
                    finish_dices_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/dices/finish_dices_table',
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
            {'data': 'requester'},
            {'data': 'number_part'},
            {'data': 'fail_id'},
            {'data': 'description'},
            {'data': 'corrective_actions'},
            {'data': 'date_added'},
            {'data': 'time_out'},
            {'data': 'date_finish'},
            {'data': 'coments'},
            {'data': 'option'},
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#finish_dices_table').addClass('text-center');
           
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




    $('#addInventoryModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/dices/addInventoryModal"
        })
        .done(function (data) {
            $("div#addInventoryModalContent").html(data);
        });
    });

    $('#EditDicesModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/dices/EditDicesModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditDicesModalContent").html(data);
        });
    });

    $('#EditStatusModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/dices/EditStatusModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditStatusModalContent").html(data);
        });
    });

    $('#arrivalTimeModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/dices/arrivalTimeModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#arrivalTimeModalContent").html(data);
        });
    });

    $('#NewWorkOrderModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/dices/NewWorkOrderModal"
        })
        .done(function (data) {
            $("div#NewWorkOrderModalContent").html(data);
        });
    });

    $('#RepairActionModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/dices/RepairActionModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#RepairActionModalContent").html(data);
        });
    });


});


function delete_order_dice(id){
    alertify.confirm('Eliminar Orden', '¿Está seguro que desea eliminar el elemento?', function(){
        $.ajax({
            method: "POST",
            url: "/dss/dices/delete_order_dice",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $('#maintenance_dices_table').DataTable().ajax.reload();
            $('#finish_dices_table').DataTable().ajax.reload();
            $('div#loader').addClass('d-none');
        });
        alertify.success('Ok') }
    , function(){ alertify.error('Cancel')});

}


function finish_order_dice(id){
    alertify.confirm('Cerrar orden', '¿Está seguro que desea Cerrar la orden de trabajo?', function(){
        $.ajax({
            method: "POST",
            url: "/dss/dices/finish_order_dice",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $('#maintenance_dices_table').DataTable().ajax.reload();
            $('#finish_dices_table').DataTable().ajax.reload();
            $('div#loader').addClass('d-none');
        });
        alertify.success('Ok') }
    , function(){ alertify.error('Cancel')});

}


function RepairReportdiceModal(id){
    $('#repairStatusdicesModal').modal();
    $.ajax({
        method: "POST",
        url: "/dss/dices/RepairReportdiceModal",
        data: { id: id }
    })
    .done(function (data) {
        $("div#repairStatusdicesModalContent").html(data);
    });
}

function delete_dice(id){
    alertify.confirm('Eliminar Elemento', `¿Está seguro que desea <span style = "color: red !important;" > Eliminar </span> elemento? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/dices/delete_dice",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                console.log(data);
                if (data == 1) {
                    alertify.success('se ha eliminado elemento.');
                    var Inventory_table = $('#Inventory_table').DataTable();
                    Inventory_table.clear().draw();
                    Inventory_table.ajax.reload();
                    
                    var obsolet_table = $('#obsolet_table').DataTable();
                    obsolet_table.clear().draw();
                    obsolet_table.ajax.reload();

                    $('div#loader').addClass('d-none');
                } else {
                    alertify.error('No se elimino elemento.');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        });
}


    $('#AddPartNumberModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/dices/AddPartNumberModal",
        })
        .done(function (data) {
            $("div#AddPartNumberModalContent").html(data);
        });
    });

    $('#NumberPartIdModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/dices/NumberPartIdModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#NumberPartIdModal').find('#NumberPartIdModalContent').html(content))
        .catch(error => console.error(error));
    });


