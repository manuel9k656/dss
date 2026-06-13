$(document).ready(function(){
});


    //tabla de mantenimientos correctivos
    //agrega a la tabla un input en la cabecera para filtrar
    $('#maintenance_corrective_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#maintenance_corrective_table thead th').last()[0]) {
            var name = $('#maintenance_corrective_table thead').find('th:eq(' + index + ')').html();
            $("div#maintenance_corrective_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = maintenance_corrective_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });


    var add = $('table#maintenance_corrective_table').attr('data-add');
    //introducimos la tabla dentro de una variable
    var maintenance_corrective_table = $('#maintenance_corrective_table').DataTable({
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
                text: '<i class="fas fa-file-excel"></i> Excel',
                footer:true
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
                    maintenance_corrective_table.clear().draw();
                    maintenance_corrective_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/maintenance/maintenance_corrective_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'requester'},
            {'data': 'maintenance_type'},
            {'data': 'machinery_description'},
            {'data': 'description'},
            {'data': 'status_name'},
            {'data': 'responsable'},
            {'data': 'corrective_actions'},
            {'data': 'date_added'},
            {'data': 'date_assignment'},
            {'data': 'date_attention'},
            {'data': 'time_out'},
            {'data': 'date_rejection'},
            {'data': 'date_finish'},
            {'data': 'coments'},
            {'data': 'options'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {

            //status de responsable
            if (data.responsable == 'Sin asignar' ) {
                $('td', row).eq(6).addClass('bg-warning text-center');
            }
            // condiciones de status
            if (data['status_name'] == "Finalizada" ) {
                $('td', row).eq(5).addClass('bg-success text-center');
            }
            if (data.status_name == "Atendida" ) {
                $('td', row).eq(5).addClass('bg-orange text-center');
            }
            if (data.status_name == "Asignada" ) {
                $('td', row).eq(5).addClass('bg-warning text-center');
            }

            if (data['status_name'] == "nueva orden" ) {
                $('td', row).eq(5).addClass('text-center');
            }
            if (data['status_name'] == "Rechazada" ) {
                $('td', row).eq(5).addClass('bg-danger text-center');
            }
            if (data['maintenance_type'] == "Correctivo" || data['maintenance_type'] == "Riesgo potencial") {
                $('td', row).eq(2).addClass('bg-danger text-center');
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
    setInterval( function () {
        maintenance_corrective_table.ajax.reload( null, false );
         // user paging is not reset on reload
        //alert_new();
    }, 60000 );




    function alert_new(){
        $.ajax({    //ajax para el usuario
            method: "POST",
            url: "/dss/maintenance/user_now"
        })
        .done(function (data) {
            var deppartament = data;
            if (deppartament == 1) {

                $.ajax({   //segundo ajax para las ordenes nuevas
                    method: "POST",
                    url: "/dss/maintenance/new_alert"
                })
                .done(function (data) {
                    if (data == 1) {
                        $('#alertModal').modal('show')
                    }
                    else{
                        console.log('no tenemos hay orden');
                    }
                });

            } else {

            }
        });

    }

    function dimiss_alert(id){
        alertify.confirm('Desactivar alarma', `¿Está seguro que desea desactivar alarma? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/maintenance/dimiss_alert",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 1) {
                    alertify.success('La alarma ha sido desactivada.');
                    maintenance_corrective_table.ajax.reload( null, false );
                } else {
                    alertify.error('No se desactivo la alarma.');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        });
    }



    //tabla de ordenes finalizadas
    //agrega a la tabla un input en la cabecera para filtrar
    $('#maintenance_finish thead th').each(function (index, value) {
        if ($(this)[0] != $('#maintenance_finish thead th').last()[0]) {
            var name = $('#maintenance_finish thead').find('th:eq(' + index + ')').html();
            $("div#maintenance_finish_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = maintenance_finish.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    //introducimos la tabla dentro de una variable
    var maintenance_finish = $('#maintenance_finish').DataTable({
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
                    maintenance_finish.clear().draw();
                    maintenance_finish.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/Maintenance/maintenance_finish',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'requester'},
            {'data': 'maintenance_type'},
            {'data': 'machinery_description'},
            {'data': 'description'},
            {'data': 'status_name'},
            {'data': 'responsable'},
            {'data': 'corrective_actions'},
            {'data': 'date_added'},
            {'data': 'date_assignment'},
            {'data': 'date_attention'},
            {'data': 'time_out'},
            {'data': 'date_rejection'},
            {'data': 'date_finish'},
            {'data': 'coments'},
            {'data': 'options'}
        ],
        //condiciones de la tabla
        createdRow: function (row, data, dataIndex) {

            //status de responsable
            if (data.responsable == 'Sin asignar' ) {
                $('td', row).eq(6).addClass('bg-warning text-center');
            }
            // condiciones de status
            if (data['status_name'] == "Finalizada" ) {
                $('td', row).eq(5).addClass('bg-success text-center');
            }
            if (data.status_name == "Atendida" ) {
                $('td', row).eq(5).addClass('bg-orange text-center');
            }
            if (data.status_name == "Asignada" ) {
                $('td', row).eq(5).addClass('bg-warning text-center');
            }

            if (data['status_name'] == "nueva orden" ) {
                $('td', row).eq(5).addClass('text-center');
            }
            if (data['status_name'] == "Rechazada" ) {
                $('td', row).eq(5).addClass('bg-danger text-center');
            }
            if (data['maintenance_type'] == "Correctivo" || data['maintenance_type'] == "Riesgo potencial") {
                $('td', row).eq(2).addClass('bg-danger text-center');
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


    $('#addNewOrdermodal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/addNewOrdermodal"
        })
        .done(function (data) {
            $("div#addNewOrdermodalContent").html(data);
        });
    });

    function addResponsableModal(id) {
        $('#addResponsableModal').modal();
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/addResponsableModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#addResponsableModalContent").html(data);
        });
    }

    //agrega a la tabla un input en la cabecera para filtrar
    $('#machinery_table thead th').each(function (index, value) {
        if ($(this)[0] != $('#machinery_table thead th').last()[0]) {
            var name = $('#machinery_table thead').find('th:eq(' + index + ')').html();
            $("div#machinery_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = machinery_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    
    var machinery = $('table#machinery_table').attr('data-machinery');
    //introducimos la tabla dentro de una variable
    var machinery_table = $('#machinery_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'asc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar maquinaria',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (machinery == 1) {
                        $('#addMachineryModal').modal('show');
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
                    machinery_table.clear().draw();
                    machinery_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/Maintenance/machinery_table',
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
            {'data': 'machinery_description'},
            {'data': 'brand'},
            {'data': 'type'},
            {'data': 'model'},
            {'data': 'serial_number'},
            {'data': 'voltage'},
            {'data': 'stream'},
            {'data': 'air_consumption'},
            {'data': 'lubricant'},
            {'data': 'power'},
            {'data': 'torque'},
            {'data': 'comments'},
            {'data': 'commissioning_date'},
            {'data': 'status'},
            {'data': 'actions'},
        ],
        createdRow: function (row, data, dataIndex) {
            if (data.status == 1 ) {
                $('td', row).eq(14).addClass('bg-success text-center');
            }
            if (data.status == 1 ) {
                $('td', row).eq(14).html('Activo');
            }// Codigo aqui
            if (data.status == 2 ) {
                $('td', row).eq(14).addClass('bg-danger text-center');
            }
            if (data.status == 2 ) {
                $('td', row).eq(14).html('Falla');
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

    $('#addMachineryModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/addMachineryModal"
        })
        .done(function (data) {
            $("div#addMachineryModalContent").html(data);
        });
    });

    function delete_order(id) {
        alertify.confirm('Eliminar orden', `¿Está seguro que desea eliminar esta orden? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/maintenance/delete_order",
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

    function attendModal(id) {
        $('#attendModal').modal();
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/attendModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#attendModalContent").html(data);
        });
    }

    function processOrderModal(id) {
        $('#processOrderModal').modal();
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/processOrderModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#processOrderModalContent").html(data);
        });
    }

    function change_typeModal(id) {
        $('#change_typeModal').modal();
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/change_typeModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#change_typeModalContent").html(data);
        });
    }

    function refuseOrder(id){
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/refuse_order",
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
    function RepairReportModal(id){
        $('#repairStatusModal').modal();
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/RepairReportModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#repairStatusModalContent").html(data);
        });

    }

    $('#uploadImageModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
                method: "POST",
                url: "/dss/maintenance/uploadImageModal",
                data:{
                    id:id
                }
            })
            .done(function (data) {
                $("div#uploadImageModalContent").html(data);
            });
    });
    function CommentRep(id) {
        $('#CommentRepModal').modal('show');
        fetch('/dss/maintenance/CommentRepModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#CommentRepModal').find('#CommentRepModalContent').html(content))
        .catch(error => console.error(error));
    }
    function ShowImgRepBefore(id) {
        $('#ShowImgRepBeforeModal').modal('show');
        fetch('/dss/maintenance/ShowImgRepBeforeModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#ShowImgRepBeforeModal').find('#ShowImgRepBeforeModalContent').html(content))
        .catch(error => console.error(error));
    }
    function ShowImgRepOld(id) {
        $('#ShowImgRepOldModal').modal('show');
        fetch('/dss/maintenance/ShowImgRepOldModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#ShowImgRepOldModal').find('#ShowImgRepOldModalContent').html(content))
        .catch(error => console.error(error));
    }
    function ShowImgRepAfter(id) {
        $('#ShowImgRepAfterModal').modal('show');
        fetch('/dss/maintenance/ShowImgRepAfterModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#ShowImgRepAfterModal').find('#ShowImgRepAfterModalContent').html(content))
        .catch(error => console.error(error));
    }

    function PictureRepAfter(id) {
        $('#PictureRepAfterModal').modal('show');
        fetch('/dss/maintenance/PictureRepAfter', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#PictureRepAfterModal').find('#PictureRepAfterModalContent').html(content))
        .catch(error => console.error(error));
    }
    function PictureRepBefore(id) {
        $('#PictureRepBeforeModal').modal('show');
        fetch('/dss/maintenance/PictureRepBefore', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#PictureRepBeforeModal').find('#PictureRepBeforeModalContent').html(content))
        .catch(error => console.error(error));
    }
    function PictureRepold(id) {
        $('#PictureRepoldModal').modal('show');
        fetch('/dss/maintenance/PictureRepold', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#PictureRepoldModal').find('#PictureRepoldModalContent').html(content))
        .catch(error => console.error(error));
    }

    function AttendOrder(id) {
        $('#AttendOrderModal').modal('show');
        fetch('/dss/maintenance/AttendOrderModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#AttendOrderModal').find('#AttendOrderModalContent').html(content))
        .catch(error => console.error(error));
    }


    $('#updateImageModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
                method: "POST",
                url: "/dss/maintenance/updateImageModal",
                data:{
                    id:id
                }
            })
            .done(function (data) {
                $("div#updateImageModalContent").html(data);
            });
    });

    $('#EditMachineryModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/maintenance/EditMachineryModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditMachineryModalContent").html(data);
        });
    });

    //busqueda de maquinaria
    $("#seach_machinery").click(function () {
        let machinery_id = $("#machinery_id").val();
        $('div#card_table').removeClass('d-none');
        $("#search_machinery_table").dataTable().fnDestroy();


        //introducimos la tabla dentro de una variable
        var search_machinery_table = $('#search_machinery_table').DataTable({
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
                        search_machinery_table.clear().draw();
                        search_machinery_table.ajax.reload();
                        $('div#loader').addClass('d-none');
                    }
                }
            ],
            ajax: {
                method: 'POST',
                url: '/dss/Maintenance/search_machinery_table',
                data:{
                    machinery_id : machinery_id
                },
                dataType : 'json',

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
                {'data': 'type'},
                {'data': 'description'},
                {'data': 'status'},
                {'data': 'responsable_id'},
                {'data': 'corrective_actions'},
            ],
            createdRow: function (row, data, dataIndex) {
                // Codigo aqui
                if (data['status'] == "Finalizada" ) {
                    $('td', row).eq(3).addClass('bg-success text-center');
                }
                if (data.status == "Atendida" ) {
                    $('td', row).eq(3).addClass('bg-orange text-center');
                }
                if (data.status == "Asignada" ) {
                    $('td', row).eq(3).addClass('bg-warning text-center');
                }
    
                if (data['status'] == "nueva orden" ) {
                    $('td', row).eq(3).addClass('text-center');
                }
                if (data['status'] == "Rechazada" ) {
                    $('td', row).eq(3).addClass('bg-danger text-center');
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



    });

    $("#hide_search_machinery_table").click(function () {
        $('div#card_table').addClass('d-none');
    });


    //busqueda de maquinaria
    $("#seach_fail_time").click(function () {
        let from = $("#from").val();
        let until = $("#until").val();

        $('div#card_table_time').removeClass('d-none');
        $("#seach_fail_time_table").dataTable().fnDestroy();

        var seach_fail_time_table = $('#seach_fail_time_table').DataTable({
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
                        seach_fail_time_table.clear().draw();
                        seach_fail_time_table.ajax.reload();
                        $('div#loader').addClass('d-none');
                    }
                }
            ],
            ajax: {
                method: 'POST',
                url: '/dss/Maintenance/seach_fail_time_table',
                data:{
                    from : from,
                    until : until
                },
                dataType : 'json',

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
                {'data': 'type'},
                {'data': 'description'},
                {'data': 'status'},
                {'data': 'responsable_id'},
                {'data': 'corrective_actions'},
            ],
            createdRow: function (row, data, dataIndex) {
                // Codigo aqui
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

    $("#hide_seach_fail_time_table").click(function () {
        $('div#card_table_time').addClass('d-none');
    });

    $('#priorityModal').on('show.bs.modal', function (e) {
        fetch('/dss/maintenance/priorityModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
        })
        .then(response => response.text())
        .then(content => $('#priorityModal').find('#priorityModalContent').html(content))
        .catch(error => console.error(error));
    });

    function CloseOrderTecnical(id){
        alertify.confirm('Cerrar orden', `¿Está seguro que desea cerrar la orden? </br>`,
            function () {
                $.ajax({
                    method: "POST",
                    url: "/dss/maintenance/CloseOrderTecnical",
                    data: {
                        id : id,
                    }
                })
                .done(function (data) {
                    if (data == 1) {
                    window.location.reload();
                    } else {
                        alertify.error('No se desactivo la alarma.');
                    }
                });
            },
            function(){ alertify.error('Cancel')}
       );
    }

    
    function RefuseOrderTecnical(id){
        alertify.confirm('Cerrar orden', `¿Está seguro que desea cerrar la orden? </br>`,
            function () {
                $.ajax({
                    method: "POST",
                    url: "/dss/maintenance/RefuseOrderTecnical",
                    data: {
                        id : id,
                    }
                })
                .done(function (data) {
                    if (data == 1) {
                    window.location.reload();
                    } else {
                        alertify.error('No se desactivo la alarma.');
                    }
                });
            },
            function(){ alertify.error('Cancel')}
       );
    }


    $('#NewOrderModal').on('show.bs.modal', function (e) {
        fetch('/dss/maintenance/NewOrderModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
        })
        .then(response => response.text())
        .then(content => $('#NewOrderModal').find('#NewOrderModalContent').html(content))
        .catch(error => console.error(error));
    });