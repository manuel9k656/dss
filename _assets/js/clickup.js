$(document).ready(function(){
    ////////////////////////tabla click up abiertas
    var follow_up = $('table#follow_up_table').attr('data-follow_up');
    //introducimos la tabla dentro de una variable
    var follow_up_table = $('#follow_up_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [4, 'asc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar numero de parte',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    if (follow_up == 1) {
                        window.location.href = '/dss/clickup/new_part'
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
                    follow_up_table.clear().draw();
                    follow_up_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/clickup/follow_up_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },
            beforeSend: function() {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'number_part_id',
        columns: [
            {'data': 'id', className:'dt-control select_id'},
            {'data': 'number_part'},
            {'data': 'date_added', className:'dt-control select_id '},
            {'data': 'client', className:'dt-control select_id'},
            {'data': 'date_promise', className:'dt-control select_id '},
            {'data': 'progress',className:'dt-control select_id'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#follow_up_table').addClass('text-center');


            if (data['item_date_promise'] < data['today']) {
                $('td', row).eq(4).addClass('bg-danger text-center');
            }
            if (data['changes'] != null) {
                $('td', row).eq(0).css("background-color","rgb(255,255,153)");
                //$(row).eq(1).css("background-color","rgb(255,255,153)");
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



    $('#follow_up_table tbody').on( 'click', 'td.dt-control', function () {
        //var part = $(this).find('td:eq(0)').text();
        var tr = $(this).closest('tr');
        var row = follow_up_table.row(tr);
        if(tr[0].classList.contains('odd') ||tr[0].classList.contains('even') ){
                var id = row.data();
                var id = id.id;
                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                    tr.removeClass('open_row');

                } else {
                    // Open this row
                    row.child(format(id)).show();
                    tr.addClass('shown');
                    tr.addClass('open_row');
                }
        }else{
            console.log('aqui no')
        }
    });

     //introducimos la tabla dentro de una variable
     var follow_up_deliver_table = $('#follow_up_deliver_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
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
                    follow_up_deliver_table.clear().draw();
                    follow_up_deliver_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            data: {
                type: 'deliver'
                },
            url: '/dss/clickup/follow_up_deliver_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },
            beforeSend: function() {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'number_part_id',
        columns: [
            {'data': 'id', className:'dt-control select_id'},
            {'data': 'number_part'},
            {'data': 'date_added', className:'dt-control select_id'},
            {'data': 'client', className:'dt-control select_id'},
            {'data': 'price', className:'dt-control select_id'},
            {'data': 'date_promise', className:'dt-control select_id'},
            {'data': 'get_last',className:'dt-control select_id'},
            {'data': 'progress',className:'dt-control select_id'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#follow_up_deliver_table').addClass('text-center');


            if (data['date_promise'] < data['get_last']) {
                $('td', row).eq(5).addClass('bg-danger text-center');
            }
            // if (data['definition_specifications'] == 1) {
            //     $('td', row).eq(4).addClass('bg-success').html('<i class="fas fa-check-circle"></i>');
            // }else{
            //     $('td', row).eq(4).html('<i class="fas fa-minus"></i>');

            // }
            // if (data['priority'] == 1) {
            //     $('td', row).eq(20).addClass('bg-success').html('<i class="fas fa-check-circle"></i>');
            // }else{
            //     $('td', row).eq(20).html('<i class="fas fa-minus"></i>');
            // }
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
    


    $('#follow_up_deliver_table tbody').on( 'click', 'td.dt-control', function () {
        //var part = $(this).find('td:eq(0)').text();
        var tr = $(this).closest('tr');
        var row = follow_up_deliver_table.row(tr);
       if(tr[0].classList.contains('odd') ||tr[0].classList.contains('even') ){
            var id = row.data();
            var id = id.id;
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
                tr.removeClass('open_row');

            } else {
                // Open this row
                row.child(format(id)).show();
                tr.addClass('shown');
                tr.addClass('open_row');
            }
       }else{
        console.log('aqui no')
       }
    });




    var task_pending_table = $('#task_pending_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [ 4, 'desc' ],[0, 'desc'],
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
                    task_pending_table.clear().draw();
                    task_pending_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/clickup/task_pending_table',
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
            {'data': 'description'},
            {'data': 'number_part'},
            {'data': 'department_name'},
            {'data': 'asignament_user'},
            {'data': 'data_start'},
            {'data': 'comment'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            if (data['status'] ==  1 ) {
                $(row).addClass('bg-success');
            }
            if (data['status'] ==  2 ) {
                $(row).css("background-color","rgb(255,255,153)");
            }
            if (data['data_start'] !=  null ) {
                $(row).css("background-color","#b9d1b0");
            }
            //$('table#task_pending_table').addClass('text-center');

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

    var canceled_order_table = $('#canceled_order_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        //dom: '<"top"Bf>',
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
                    canceled_order_table.clear().draw();
                    canceled_order_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/clickup/canceled_order_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },
            beforeSend: function() {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'number_part_id',
        columns: [
            {'data': 'id', className:'dt-control select_id'},
            {'data': 'number_part'},
            {'data': 'date_added', className:'dt-control select_id'},
            {'data': 'client', className:'dt-control select_id'},
            {'data': 'date_promise', className:'dt-control select_id'},
            {'data': 'date_canceled', className:'dt-control select_id'},
            {'data': 'progress',className:'dt-control select_id'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#canceled_order_table').addClass('text-center');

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


    $('#canceled_order_table tbody').on( 'click', 'td.dt-control', function () {
        //var part = $(this).find('td:eq(0)').text();
        var tr = $(this).closest('tr');
        var row = canceled_order_table.row(tr);
       if(tr[0].classList.contains('odd') ||tr[0].classList.contains('even') ){
            var id = row.data();
            var id = id.id;
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
                tr.removeClass('open_row');

            } else {
                // Open this row
                row.child(format(id)).show();
                tr.addClass('shown');
                tr.addClass('open_row');
            }
       }else{
        console.log('aqui no')
       }
    });

    var on_hold_order_table = $('#on_hold_order_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        //dom: '<"top"Bf>',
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
                    on_hold_order_table.clear().draw();
                    on_hold_order_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/clickup/on_hold_order_table',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },
            beforeSend: function() {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'number_part_id',
        columns: [
            {'data': 'id', className:'dt-control select_id'},
            {'data': 'number_part'},
            {'data': 'date_added', className:'dt-control select_id'},
            {'data': 'client', className:'dt-control select_id'},
            {'data': 'date_promise', className:'dt-control select_id'},
            {'data': 'date_canceled', className:'dt-control select_id'},
            {'data': 'progress',className:'dt-control select_id'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('table#on_hold_order_table').addClass('text-center');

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


    $('#on_hold_order_table tbody').on( 'click', 'td.dt-control', function () {
        //var part = $(this).find('td:eq(0)').text();
        var tr = $(this).closest('tr');
        var row = on_hold_order_table.row(tr);
       if(tr[0].classList.contains('odd') ||tr[0].classList.contains('even') ){
            var id = row.data();
            var id = id.id;
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
                tr.removeClass('open_row');

            } else {
                // Open this row
                row.child(format(id)).show();
                tr.addClass('shown');
                tr.addClass('open_row');
            }
       }else{
        console.log('aqui no')
       }
    });


         //introducimos la tabla dentro de una variable
        var task_finish_table = $('#task_finish_table').DataTable({
        ordering: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [ 5, 'asc' ],[0, 'desc'],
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
                    task_finish_table.clear().draw();
                    task_finish_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/clickup/task_finish_table',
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
            {'data': 'description'},
            {'data': 'number_part'},
            {'data': 'department_name'},
            {'data': 'asignament_user'},
            {'data': 'data_start'},
            {'data': 'date_pass'},
            {'data': 'user_pass_name'},
            {'data': 'comment'},
            {'data': 'options'}
        ],
        createdRow: function (row, data, dataIndex) {
            if (data['status'] ==  1 ) {
                $(row).addClass('bg-success');
            }
            if (data['status'] ==  2 ) {
                $(row).css("background-color","rgb(255,255,153)");
            }
            //$('table#task_pending_table').addClass('text-center');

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


    $('#AssigntasksModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/AssigntasksModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#AssigntasksModalContent").html(data);
        });
    });

    $('#EditPartModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/EditPartModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditPartModalContent").html(data);
        });
    });
    $('#UploadMasterModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/UploadMasterModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#UploadMasterModalContent").html(data);
        });
    });
    $('#UploadMasterActivityModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/clickup/UploadMasterActivityModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#UploadMasterActivityModal').find('#UploadMasterActivityModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#DeleteMasterModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        var option ={
            method:'POST',
            headers:{
                'Accept':'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials:'include',
            body:'id='+id
        }
        fetch('/dss/clickup/DeleteMasterModal',option)
        .then(function (response) {
            return response.text()
        })
        .then((content) => { document.getElementById("DeleteMasterModalContent").innerHTML = content; })
        .catch((error) => {
            console.log(error);
        });
    });


    $('#CancelPartModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/CancelPartModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#CancelPartModalContent").html(data);
        });
    });

    $('#reopenmodal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/reopenmodal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#reopenmodalContent").html(data);
        });
    });

    $('#OnHoldPartModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/OnHoldPartModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#OnHoldPartModalContent").html(data);
        });
    });

    $('#OpenPartModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/OpenPartModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#OpenPartModalContent").html(data);
        });
    });


    $('#PartDetailsModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/PartDetailsModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#PartDetailsModalContent").html(data);
        });
    });

    
    $('#CancelTaskModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/CancelTaskModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#CancelTaskModalContent").html(data);
        });
    });



    $('#CommentTaskModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/CommentTaskModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#CommentTaskModalContent").html(data);
        });
    });


    
    $('#JointNumberModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/clickup/JointNumberModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#JointNumberModalContent").html(data);
        });
    });


});



function check_task(task){
    $('#CheckTaskModal').modal('show').on('shown.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/clickup/CheckTaskModal",
            data:{
                id:task
            }
        })
        .done(function (data) {
            $("div#CheckTaskModalContent").html(data);
        });
    });
}
function showMasterModal(id){
    $('#showMasterModal').modal('show');
    $.ajax({
        method: "POST",
        url: "/dss/clickup/showMasterModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#showMasterModalContent").html(data);
    });
}
function showActivityMasterModal(id){
    $('#showActivityMasterModal').modal('show');
    $.ajax({
        method: "POST",
        url: "/dss/clickup/showActivityMasterModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#showActivityMasterModalContent").html(data);
    });
}
function addPartSet() {
    $.ajax({
        method: "POST",
        url: "/dss/clickup/addPartSet"
    }).done(function (data) {
        $('#addPartSet').append(data);
    });
}
function addComoditySet() {
    $.ajax({
        method: "POST",
        url: "/dss/clickup/addComoditySet"
    }).done(function (data) {
        $('#addPartSet').append(data);
    });
}
function format(id) {
    var id = id;
    var div = $('<div />');
     $.ajax( {
         url: '/dss/clickup/get_list_new_part',
         method: 'post',
         data: {
         id: id
         },
         success: function ( json ) {
         div.html(json)
         }
     });
     return div;
}

function delete_master(id){
    $.ajax({
        method: "POST",
        url: "/dss/clickup/delete_master",
        data:{
            id:id
        }
    })
    .done(function (data) {
      if (data == 0) {
         window.location.reload();
      }else{
        console.log('Error');
      }
    });
}