///////////////////////tabla Muestras
var prototype = $('table#prototype_table').attr('data-prototype');
var priority = $('table#prototype_table').attr('data-priority');
//introducimos la tabla dentro de una variable
var prototype_table = $('#prototype_table').DataTable({
    ordering: true,
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 100,
    order: [
        [1, 'asc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar Nueva Muestra',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                if (prototype == 1) {
                    window.location.href = '/dss/prototype/new_prototype'
                }else {
                    no_privileges();
                }
            }
        },
        {
            text: '<i class="fas fa-sort-amount-down-alt"></i> Prioridad',
            className: 'btn-sm btn-outline-primary',
            action: function (e, dt, node, config) {
                if (priority == 1) {
                    $('#priorityModal').modal('show');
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
                prototype_table.clear().draw();
                prototype_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/prototype/prototype_table',
        data: {type: 'pending'},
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
        {'data': 'priority', className:'dt-control select_id'},
        {'data': 'number_part'},
        {'data': 'date_added', className:'dt-control select_id'},
        {'data': 'client', className:'dt-control select_id'},
        {'data': 'date_promise', className:'dt-control select_id'},
        {'data': 'progress',className:'dt-control select_id'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('table#prototype_table').addClass('text-center');


        if (data['item_date_promise'] < data['today']) {
            $('td', row).eq(5).addClass('bg-danger text-center');
        }
        if (data['changes'] != null) {
            $('td', row).eq(0).css("background-color","rgb(255,255,153)");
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
$('#prototype_table tbody').on( 'click', 'td.dt-control', function () {
    //var part = $(this).find('td:eq(0)').text();
    var tr = $(this).closest('tr');
    var row = prototype_table.row(tr);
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
            row.child(format_prototype(id)).show();
            tr.addClass('shown');
            tr.addClass('open_row');
        }
    }else{
    console.log('aqui no')
    }
});

function format_prototype(id) {
    var id = id;
    var div = $('<div />');
    $.ajax( {
        url: '/dss/prototype/get_list_new_prototype',
        method: 'post',
        data: {id: id},
        success: function ( json ) {
        div.html(json)
        }
    });
    return div;
}

var prototype_finish_table = $('#prototype_finish_table').DataTable({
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
                prototype_finish_table.clear().draw();
                prototype_finish_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        data: {
            type: 'deliver'
            },
        url: '/dss/prototype/prototype_finish_table',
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
        {'data': 'date_last',className:'dt-control select_id'},
        {'data': 'progress',className:'dt-control select_id'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('table#prototype_finish_table').addClass('text-center');


        if (data['date_promise'] < data['today']) {
            $('td', row).eq(4).addClass('bg-danger text-center');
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
$('#prototype_finish_table tbody').on( 'click', 'td.dt-control', function () {
    //var part = $(this).find('td:eq(0)').text();
    var tr = $(this).closest('tr');
    var row = prototype_finish_table.row(tr);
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
            row.child(format_prototype(id)).show();
            tr.addClass('shown');
            tr.addClass('open_row');
        }
    }else{
    console.log('aqui no')
    }
});



var prototype_cancel_table = $('#prototype_cancel_table').DataTable({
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
                prototype_cancel_table.clear().draw();
                prototype_cancel_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/prototype/prototype_cancel_table',
        data: {type: 'pending'},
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
        {'data': 'priority', className:'dt-control select_id'},
        {'data': 'number_part'},
        {'data': 'date_added', className:'dt-control select_id'},
        {'data': 'client', className:'dt-control select_id'},
        {'data': 'date_promise', className:'dt-control select_id'},
        {'data': 'progress',className:'dt-control select_id'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        $('table#prototype_cancel_table').addClass('text-center');


        if (data['item_date_promise'] < data['today']) {
            $('td', row).eq(5).addClass('bg-danger text-center');
        }
        if (data['changes'] != null) {
            $('td', row).eq(0).css("background-color","rgb(255,255,153)");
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
$('#prototype_cancel_table tbody').on( 'click', 'td.dt-control', function () {
    //var part = $(this).find('td:eq(0)').text();
    var tr = $(this).closest('tr');
    var row = prototype_cancel_table.row(tr);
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
            row.child(format_prototype(id)).show();
            tr.addClass('shown');
            tr.addClass('open_row');
        }
    }else{
    console.log('aqui no')
    }
});

function showMasterModal(id,manager){
    $('#showMasterModal').modal('show');
    fetch('/dss/prototype/showMasterModal', {
          method: 'POST',
          headers: {
              'Accept': 'application/json, text/javascript, */*',
              'Content-Type': 'application/x-www-form-urlencoded'
          },
          credentials: 'include',
          body: `id=${id}& manager=${manager}`
      })
      .then(response => response.text())
      .then(content => $('#showMasterModal').find('#showMasterModalContent').html(content))
      .catch(error => console.error(error));
}

$('#UploadMasterModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    var manager = $(e.relatedTarget).data('manager');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/UploadMasterModal",
        data:{
            id:id,
            manager:manager
        }
    })
    .done(function (data) {
        $("div#UploadMasterModalContent").html(data);
    });
});


$('#DeleteMasterModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    fetch('/dss/prototype/DeleteMasterModal', {
        method: 'POST',
        headers: {
            'Accept': 'application/json, text/javascript, */*',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        credentials: 'include',
        body: `id=${id}`
    })
    .then(response => response.text())
    .then(content => $('#DeleteMasterModal').find('#DeleteMasterModalContent').html(content))
    .catch(error => console.error(error));
});

function delete_master(id){
    $.ajax({
        method: "POST",
        url: "/dss/prototype/delete_master",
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

$('#CancelTaskModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/CancelTaskModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#CancelTaskModalContent").html(data);
    });
});

$('#EditPartModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/EditPartModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#EditPartModalContent").html(data);
    });
});

$('#PartDetailsModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/PartDetailsModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#PartDetailsModalContent").html(data);
    });
});

$('#AssigntasksModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/AssigntasksModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#AssigntasksModalContent").html(data);
    });
});


function check_task(task){
    $('#CheckTaskModal').modal('show').on('shown.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/prototype/CheckTaskModal",
            data:{
                id:task
            }
        })
        .done(function (data) {
            $("div#CheckTaskModalContent").html(data);
        });
    });
}
$('#CommentTaskModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/CommentTaskModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#CommentTaskModalContent").html(data);
    });
});


$('#CancelPartModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
        method: "POST",
        url: "/dss/prototype/CancelPartModal",
        data:{
            id:id
        }
    })
    .done(function (data) {
        $("div#CancelPartModalContent").html(data);
    });
});
$('#priorityModal').on('show.bs.modal', function (e) {
    fetch('/dss/prototype/priorityModal', {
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




var prototype_history_table = $('#prototype_history_table').DataTable({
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
                prototype_history_table.clear().draw();
                prototype_history_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/prototype/prototype_history_table',
        data: {type: 'pending'},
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
        {'data': 'id'},
        {'data': 'number_part'},
        {'data': 'field'},
        {'data': 'old'},
        {'data': 'new'},
        {'data': 'staff_user'},
        {'data': 'date_added'}
    ],
    createdRow: function (row, data, dataIndex) {
    },
    initComplete: function () {
        function getRandomColor() {
            var r = Math.floor(Math.random() * 256);
            var g = Math.floor(Math.random() * 256);
            var b = Math.floor(Math.random() * 256);
            return "rgb(" + r + "," + g + "," + b + ", 0.3 )";
          }
          
          // Buscar filas con la misma fecha y asignarles el mismo color
          var dateColors = {};
          $('#prototype_history_table tbody tr').each(function() {
            var date = $(this).find('td:eq(6)').text();
            if (!dateColors[date]) {
              dateColors[date] = getRandomColor();
            }
            $(this).css('background-color', dateColors[date]);
          });
        //////////////////////////////////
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


function getRandomColor() {
    var r = Math.floor(Math.random() * 256);
    var g = Math.floor(Math.random() * 256);
    var b = Math.floor(Math.random() * 256);
    return "rgb(" + r + "," + g + "," + b + ")";
  }


  