$(document).ready(function(){
});

//agrega a la tabla un input en la cabecera para filtrar
$('#active_users_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#active_users_table thead th').last()[0]) {
        var name = $('#active_users_table thead').find('th:eq(' + index + ')').html();
        $("div#active_users_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = active_users_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});

//introducimos la tabla dentro de una variable
var active_users_table = $('#active_users_table').DataTable({
    // colReorder: true,para reordenar columnas
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nuevo usuario',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                $('#addNewUserModal').modal('show');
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
                active_users_table.clear().draw();
                active_users_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/administration/active_users_table',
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
        {'data': 'name'},
        {'data': 'last_name'},
        {'data': 'last_name2'},
        {'data': 'email'},
        {'data': 'department_id'},
        {'data': 'clock'},
        {'data': 'date_added'},
        {'data': 'options'}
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


$('#addNewUserModal').on('show.bs.modal', function (e) {
    $.ajax({
            method: "POST",
            url: "/dss/administration/addNewUserModal"
        })
        .done(function (data) {
            $("div#addNewUserModalContent").html(data);
        });
});

$('#editUserModal').on('show.bs.modal', function (e) {
    var id = $(e.relatedTarget).data('id');
    $.ajax({
            method: "POST",
            url: "/dss/administration/edit_user",
            data: {
                id: id
            }
        })
        .done(function (data) {
            $("div#editUserModalContent").html(data);
        });
});

$('#privileges_table thead th').each(function (index, value) {
    if ($(this)[0] != $('#privileges_table thead th').last()[0]) {
        var name = $('#privileges_table thead').find('th:eq(' + index + ')').html();
        $("div#privileges_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
    }
});
//este bloque sirve para ocultar y mostar columnas
$('a.toggle-vis').on('click', function (e) {
    e.preventDefault();
    var column = privileges_table.column($(this).attr('data-column'));
    column.visible(!column.visible());
});

//introducimos la tabla dentro de una variable
var privileges_table = $('#privileges_table').DataTable({
    // colReorder: true,para reordenar columnas
    dom: '<"top"Bf>rt<"bottom"lip>',
    pageLength: 50,
    order: [
        [0, 'desc']
    ],
    buttons: [
        {
            text: '<i class="fas fa-plus"></i> Agregar nuevo permiso',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                $('#addPrivilegeModal').modal('show');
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
                privileges_table.clear().draw();
                privileges_table.ajax.reload();
                $('div#loader').addClass('d-none');
            }
        }
    ],
    ajax: {
        method: 'POST',
        url: '/dss/administration/privileges_table',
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
        {'data': 'description'},
        {'data': 'department_name'},
        {'data': 'status'},
        {'data': 'date_added'},
        {'data': 'options'}
    ],
    createdRow: function (row, data, dataIndex) {
        if(data['status'] == 1){
            $('td', row).eq(3).html('Activo');
        }else{
            $('td', row).eq(3).html('Inactivo');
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


    // Setup - add a text input to each footer cell
    $('#users_permission_table thead th').each( function (index,value) {
        var name = $('#users_permission_table thead').find('th:eq('+index+')').html();
        $("div#users_permission_table_tools").append('<a class="toggle-vis" data-column="'+index+'">'+name+'</a> / ');
        if($(this)[0] != $('#users_permission_table thead th').last()[0]) {
            $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="'+name+'" />');
        }
    });
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = users_permission_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    var users_permission_table =$('#users_permission_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 120,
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
            }
        ],
        initComplete: function () {
            this.api().columns().every( function () {
                var that = this;
                $( 'input', this.header() ).on( 'keyup change clear', function () {
                    if ( that.search() !== this.value ) {
                        that
                            .search( this.value )
                            .draw();
                    }
                });
            });
        }
    });


    $('#editPrivilegeModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
        method: "POST",
        url: "/dss/administration/editPrivilegeModal",
        data: { id: id }
        })
        .done(function( data ) {
        $("div#editPrivilegeModalContent").html(data);
        });
    });

    $('#restore_passwordModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/administration/restore_passwordModal",
            data: { id: id }
        })
        .done(function (data) {
            $("div#restore_passwordModalContent").html(data);
        });
    });