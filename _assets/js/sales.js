
$(document).ready(function () { 
    
    var addQuote = $('table#quotes_table').attr('data-addQuote');
    var addQuote_filtered = $('table#quotes_table_filtered').attr('data-addQuote');
  
    ///////////////////table quote filtered   //////////////////
    (function () {
        var $filterRow = $('<tr>');
        var $ths = $('#quotes_table_filtered thead th');
        $ths.each(function (index) {
            var name = $(this).html();
            $("div#quotes_table_filtered_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $filterRow.append($(this)[0] !== $ths.last()[0]
                ? '<th><input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" /></th>'
                : '<th></th>');
        });
        $('#quotes_table_filtered thead').append($filterRow);
    })();
    from = $('table#quotes_table_filtered').attr('data-from');
    until = $('table#quotes_table_filtered').attr('data-until');
    var quotes_table_filtered = $('#quotes_table_filtered').DataTable({
        colReorder: true,
        orderCellsTop: true,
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
                    quotes_table_filtered.clear().draw();
                    quotes_table_filtered.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/quotes_table_filtered',
            data:{
                status:'1', "from" : from, "until": until
            },
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        columns: [
            {'data': 'id'},
            {'data': 'staff_user'},
            {'data': 'customer'},
            {'data': 'requisitioner'},
            {'data': 'part_name'},
            {'data': 'tooling'},
            {'data': 'value'},
            {'data': 'status_name'},
            {'data': 'date_created'},
            {'data': 'date_validity'},
            {'data': 'comments'},
            {'data': 'internal_note'},
            {'data': 'date_authorization'},
            {'data': 'actions'}
        ],
        rowId: 'id',
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(4).addClass('text-right');
            $('td', row).eq(7).addClass('text-center');
            if (data['status'] == "2") {
                $('td', row).eq(7).addClass('bg-success');
            }
            if (data['status'] == "3") {
                $('td', row).eq(7).addClass('bg-danger');
            }
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;

            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            total = api
                .column( 6 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pageTotal = api
                .column( 6, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                total = total.toFixed(0);
                pageTotal = pageTotal.toFixed(0);
            // Update footer
            $( api.column( 6 ).footer() ).html(
                '$'+pageTotal +' ( $'+ total +' total)'
            );
        },
        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

    $('#quotes_table_filtered thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (quotes_table_filtered.column(i).search() !== this.value) {
                quotes_table_filtered.column(i).search(this.value).draw();
            }
        });
    });

    //////////////////table quote processing //////////////////
    (function () {
        var $filterRow = $('<tr>');
        var $ths = $('#quotes_table thead th');
        $ths.each(function (index) {
            var name = $(this).html();
            $("div#quotes_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $filterRow.append($(this)[0] !== $ths.last()[0]
                ? '<th><input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" /></th>'
                : '<th></th>');
        });
        $('#quotes_table thead').append($filterRow);
    })();
    var quotes_table = $('#quotes_table').DataTable({
        colReorder: true,
        orderCellsTop: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar cotización',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                     if (addQuote == "1" ) {
                            window.location.href = '/dss/sales/add_quote'
                        }else{
                            alert('error');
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
                    quotes_table.clear().draw();
                    quotes_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/quotes_table',
            data:{
                status:'1'
            },
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        columns: [
            {'data': 'id'},
            {'data': 'staff_user'},
            {'data': 'customer'},
            {'data': 'requisitioner'},
            {'data': 'part_name'},
            {'data': 'tooling'},
            {'data': 'value'},
            {'data': 'status_name'},
            {'data': 'date_created'},
            {'data': 'date_validity'},
            {'data': 'comments'},
            {'data': 'internal_note'},
            {'data': 'date_authorization'},
            {'data': 'actions'}
        ],
        rowId: 'id',
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(4).addClass('text-right');
            $('td', row).eq(7).addClass('text-center');
            if (data['status'] == "2") {
                $('td', row).eq(7).addClass('bg-success');
            }
            if (data['status'] == "3") {
                $('td', row).eq(7).addClass('bg-danger');
            }
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;

            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            total = api
                .column( 6 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pageTotal = api
                .column( 6, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                total = total.toFixed(0);
                pageTotal = pageTotal.toFixed(0);
            // Update footer
            $( api.column( 6 ).footer() ).html(
                '$'+pageTotal +' ( $'+ total +' total)'
            );
        },
        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

    $('#quotes_table thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (quotes_table.column(i).search() !== this.value) {
                quotes_table.column(i).search(this.value).draw();
            }
        });
    });
    //////////////////table quote ganadas //////////////////
    (function () {
        var $filterRow = $('<tr>');
        var $ths = $('#quotes_win_table thead th');
        $ths.each(function (index) {
            var name = $(this).html();
            $("div#quotes_win_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $filterRow.append($(this)[0] !== $ths.last()[0]
                ? '<th><input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" /></th>'
                : '<th></th>');
        });
        $('#quotes_win_table thead').append($filterRow);
    })();
    var quotes_win_table = $('#quotes_win_table').DataTable({
        colReorder: true,
        orderCellsTop: true,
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
                    quotes_win_table.clear().draw();
                    quotes_win_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/quotes_table',
            data:{
                status:'2'
            },
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        columns: [
            {'data': 'id'},
            {'data': 'staff_user'},
            {'data': 'customer'},
            {'data': 'requisitioner'},
            {'data': 'part_name'},
            {'data': 'tooling'},
            {'data': 'value'},
            {'data': 'status_name'},
            {'data': 'date_created'},
            {'data': 'date_validity'},
            {'data': 'comments'},
            {'data': 'date_authorization'},
            {'data': 'actions'}
        ],
        rowId: 'id',
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(4).addClass('text-right');
            $('td', row).eq(7).addClass('text-center');
            if (data['status'] == "2") {
                $('td', row).eq(7).addClass('bg-success');
            }
            if (data['status'] == "3") {
                $('td', row).eq(7).addClass('bg-danger');
            }
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;

            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            total = api
                .column( 6 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pageTotal = api
                .column( 6, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                total = total.toFixed(0);
                pageTotal = pageTotal.toFixed(0);
            // Update footer
            $( api.column( 6 ).footer() ).html(
                '$'+pageTotal +' ( $'+ total +' total)'
            );
        },
        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

    $('#quotes_win_table thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (quotes_win_table.column(i).search() !== this.value) {
                quotes_win_table.column(i).search(this.value).draw();
            }
        });
    });

    //////////////////table quote perdidas //////////////////
    (function () {
        var $filterRow = $('<tr>');
        var $ths = $('#quotes_lost_table thead th');
        $ths.each(function (index) {
            var name = $(this).html();
            $("div#quotes_lost_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $filterRow.append($(this)[0] !== $ths.last()[0]
                ? '<th><input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" /></th>'
                : '<th></th>');
        });
        $('#quotes_lost_table thead').append($filterRow);
    })();
    var quotes_lost_table = $('#quotes_lost_table').DataTable({
        colReorder: true,
        orderCellsTop: true,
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
                    quotes_lost_table.clear().draw();
                    quotes_lost_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/quotes_table',
            data:{
                status:'3'
            },
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        columns: [
            {'data': 'id'},
            {'data': 'staff_user'},
            {'data': 'customer'},
            {'data': 'requisitioner'},
            {'data': 'part_name'},
            {'data': 'tooling'},
            {'data': 'value'},
            {'data': 'status_name'},
            {'data': 'date_created'},
            {'data': 'date_validity'},
            {'data': 'comments'},
            {'data': 'date_authorization'},
            {'data': 'actions'}
        ],
        rowId: 'id',
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(4).addClass('text-right');
            $('td', row).eq(7).addClass('text-center');
            if (data['status'] == "2") {
                $('td', row).eq(7).addClass('bg-success');
            }
            if (data['status'] == "3") {
                $('td', row).eq(7).addClass('bg-danger');
            }
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;

            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            total = api
                .column( 6 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pageTotal = api
                .column( 6, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                total = total.toFixed(0);
                pageTotal = pageTotal.toFixed(0);
            // Update footer
            $( api.column( 6 ).footer() ).html(
                '$'+pageTotal +' ( $'+ total +' total)'
            );
        },
        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

    $('#quotes_lost_table thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (quotes_lost_table.column(i).search() !== this.value) {
                quotes_lost_table.column(i).search(this.value).draw();
            }
        });
    });

//////////////////table quote anuladas //////////////////
    (function () {
        var $filterRow = $('<tr>');
        var $ths = $('#quotes_nulled_table thead th');
        $ths.each(function (index) {
            var name = $(this).html();
            $("div#quotes_nulled_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $filterRow.append($(this)[0] !== $ths.last()[0]
                ? '<th><input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" /></th>'
                : '<th></th>');
        });
        $('#quotes_nulled_table thead').append($filterRow);
    })();
    var quotes_nulled_table = $('#quotes_nulled_table').DataTable({
        colReorder: true,
        orderCellsTop: true,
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
                    quotes_nulled_table.clear().draw();
                    quotes_nulled_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/quotes_table',
            data:{
                status:'4'
            },
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        columns: [
            {'data': 'id'},
            {'data': 'staff_user'},
            {'data': 'customer'},
            {'data': 'requisitioner'},
            {'data': 'part_name'},
            {'data': 'tooling'},
            {'data': 'value'},
            {'data': 'status_name'},
            {'data': 'date_created'},
            {'data': 'date_validity'},
            {'data': 'comments'},
            {'data': 'date_authorization'},
            {'data': 'actions'}
        ],
        rowId: 'id',
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(4).addClass('text-right');
            $('td', row).eq(7).addClass('text-center');
            if (data['status'] == "2") {
                $('td', row).eq(7).addClass('bg-success');
            }
            if (data['status'] == "3") {
                $('td', row).eq(7).addClass('bg-danger');
            }
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;

            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            total = api
                .column( 6 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pageTotal = api
                .column( 6, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                total = total.toFixed(0);
                pageTotal = pageTotal.toFixed(0);
            // Update footer
            $( api.column( 6 ).footer() ).html(
                '$'+pageTotal +' ( $'+ total +' total)'
            );
        },
        initComplete: function () {
            $('div#loader').addClass('d-none');
        }
    });

    $('#quotes_nulled_table thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (quotes_nulled_table.column(i).search() !== this.value) {
                quotes_nulled_table.column(i).search(this.value).draw();
            }
        });
    });


//////////////////////////////tabla elementos de cotizaciones////////////////////////
    $('#item_quotes_table thead th').each(function (index, value) {
        var name = $('#item_quotes_table thead').find('th:eq(' + index + ')').html();
        $("div#item_quotes_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        if ($(this)[0] != $('#item_quotes_table thead th').last()[0]) {
            $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
        }
    });
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = item_quotes_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    var add = $('table#item_quotes_table').attr('data-add');
    var item_quotes_table = $('#item_quotes_table').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
            text: '<i class="fas fa-plus"></i> Agregar Elemento',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                    if (add == 1 ) {
                        $('#AddItemModal').modal('show');
                    }else{
                        alert('error');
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
                    item_quotes_table.clear().draw();
                    item_quotes_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/item_quotes_table',
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'id',
        columns: [
            { 'data': 'id'},
            { 'data': 'number_part'},
            { 'data': 'client'},
            { 'data': 'style'},
            { 'data': 'resistance'},
            { 'data': 'flute'},
            { 'data': 'dice'},
            { 'data': 'trap'},
            { 'data': 'price'},
            { 'data': 'description'},
            { 'data': 'special'},
            { 'data': 'comments'},
            { 'data': 'type_name'},
            { 'data': 'date_added'},
            { 'data': 'actions'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(8).addClass('text-right');
            if (data['type'] == "0") {
                $('td', row).eq(12).addClass('part');
            }
            if (data['type'] == "1") {
                $('td', row).eq(12).addClass('comodity');
            }
            if (data['type'] == "2") {
                $('td', row).eq(12).addClass('set');
            }
            if (data['type'] == "3") {
                $('td', row).eq(12).addClass('tooling');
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

    $('#item_quotes_table_inactive thead th').each(function (index, value) {
        var name = $('#item_quotes_table_inactive thead').find('th:eq(' + index + ')').html();
        $("div#item_quotes_table_inactive_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        if ($(this)[0] != $('#item_quotes_table_inactive thead th').last()[0]) {
            $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
        }
    });
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = item_quotes_table_inactive.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    var add = $('table#item_quotes_table_inactive').attr('data-add');
    var item_quotes_table_inactive = $('#item_quotes_table_inactive').DataTable({
        colReorder: true,
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
            text: '<i class="fas fa-plus"></i> Agregar Elemento',
            className: 'btn-sm btn-primary',
            action: function (e, dt, node, config) {
                    if (add == 1 ) {
                        $('#AddItemModal').modal('show');
                    }else{
                        alert('error');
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
                    item_quotes_table_inactive.clear().draw();
                    item_quotes_table_inactive.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/item_quotes_table_inactive',
            error: function () {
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
            beforeSend: function () {
                $('div#loader').removeClass('d-none');
            }
        },
        rowId: 'id',
        columns: [
            { 'data': 'id'},
            { 'data': 'number_part'},
            { 'data': 'style'},
            { 'data': 'resistance'},
            { 'data': 'flute'},
            { 'data': 'dice'},
            { 'data': 'trap'},
            { 'data': 'price'},
            { 'data': 'description'},
            { 'data': 'special'},
            { 'data': 'comments'},
            { 'data': 'type'},
            { 'data': 'date_added'},
            { 'data': 'actions'}
        ],
        createdRow: function (row, data, dataIndex) {
            $('td', row).eq(8).addClass('text-right');
            if (data['type'] == "Parte") {
                $('td', row).eq(11).addClass('part');
            }
            if (data['type'] == "Comodity") {
                $('td', row).eq(11).addClass('comodity');
            }
            if (data['type'] == "Set") {
                $('td', row).eq(11).addClass('set');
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

    //tabla de flautas espesor

    $('#flute_thickness thead th').each(function (index, value) {
        if ($(this)[0] != $('#flute_thickness thead th').last()[0]) {
            var name = $('#flute_thickness thead').find('th:eq(' + index + ')').html();
            $("div#flute_thickness_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
            $(this).html('<input class="form-control form-control-sm shadow " type="text" placeholder="' + name + '" />');
        }
    });
    //este bloque sirve para ocultar y mostar columnas
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = flute_thickness.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });

    //introducimos la tabla dentro de una variable
    var flute_thickness = $('#flute_thickness').DataTable({
        // colReorder: true,para reordenar columnas
        dom: '<"top"Bf>rt<"bottom"lip>',
        pageLength: 50,
        order: [
            [0, 'desc']
        ],
        buttons: [
            {
                text: '<i class="fas fa-plus"></i> Agregar nueva flauta',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                        $('#NewFluteModal').modal('show');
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
                    flute_thickness.clear().draw();
                    flute_thickness.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/flute_thickness',
            error: function() {
                $('div#loader').addClass('d-none');
                alertify.error('No se ha cargado la información');
            },

        },
        rowId: 'id',
        columns: [
            {'data': 'id'},
            {'data': 'flute'},
            {'data': 'thickness'},
            {'data': 'options'}
        ],
        //condiciones de la tabla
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

    $('#AddItemModal').on('show.bs.modal', function (e) {
        let id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/AddItemModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
        })
        .then(response => response.text())
        .then(content => $('#AddItemModal').find('#AddItemModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#NewFluteModal').on('show.bs.modal', function (e) {
        $.ajax({
            method: "POST",
            url: "/dss/sales/NewFluteModal"
        })
        .done(function (data) {
            $("div#NewFluteModalContent").html(data);
        });
    });


    $('#EditFluteModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        $.ajax({
            method: "POST",
            url: "/dss/sales/EditFluteModal",
            data:{
                id:id
            }
        })
        .done(function (data) {
            $("div#EditFluteModalContent").html(data);
        });
    });

    $('#QuoteDetailsModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/QuoteDetailsModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#QuoteDetailsModal').find('#QuoteDetailsModalContent').html(content))
        .catch(error => console.error(error));
    });


    $('#PrintPdfQuoteModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        var client_id = $(e.relatedTarget).data('client_id');
        fetch('/dss/sales/PrintPdfQuoteModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}&client_id=${client_id}`
        })
        .then(response => response.text())
        .then(content => $('#PrintPdfQuoteModal').find('#PrintPdfQuoteModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#ItemDetailsModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/ItemDetailsModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#ItemDetailsModal').find('#ItemDetailsModalContent').html(content))
        .catch(error => console.error(error));
    });

    $('#EditQuoteModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/EditQuoteModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#EditQuoteModal').find('#EditQuoteModalContent').html(content))
        .catch(error => console.error(error));
    });
    $('#EditItemQuoteModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/EditItemQuoteModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#EditItemQuoteModal').find('#EditItemQuoteModalContent').html(content))
        .catch(error => console.error(error));
    });


    $('#StatusModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/StatusModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#StatusModal').find('#StatusModalContent').html(content))
        .catch(error => console.error(error));
    });


    $('#StatusItemModal').on('show.bs.modal', function (e) {
        var id = $(e.relatedTarget).data('id');
        fetch('/dss/sales/StatusItemModal', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(content => $('#StatusItemModal').find('#StatusItemModalContent').html(content))
        .catch(error => console.error(error));
    });
    



});


async function element_sons(id) {
    try {
        var response = await fetch('/dss/sales/SetSonDetail', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `id=${id}`
        });
        var content = await response.text();
        $('#element_sons_' + id).html(content);
    } catch (error) {
        console.error(error);
    }
}

function add_component_modal() {
    $.ajax({
        method: "POST",
        url: "/dss/sales/add_component_modal"
    }).done(function (data) {
        $('#add_component_modal').append(data);
    });
}

function delete_order(id){
    alertify.confirm('Eliminar Flauta', `¿Está seguro que desea eliminar esta Flauta? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/sales/delete_flute",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 1) {
                    alertify.success('La flauta ha sido eliminada.');
                    location.reload();
                } else {
                    alertify.error('No se elimino orden.');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        }
    );
}

function EnableElement(id){
    alertify.confirm('Activar Elemento', `¿Está seguro que desea activar este elemento? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/sales/EnableElement",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 0) {
                    var item_quotes_table = $('#item_quotes_table').DataTable();
                    item_quotes_table.clear().draw();
                    item_quotes_table.ajax.reload();
                    $('div#loader').addClass('d-none');

                    var item_quotes_table_inactive = $('#item_quotes_table_inactive').DataTable();
                    item_quotes_table_inactive.clear().draw();
                    item_quotes_table_inactive.ajax.reload();
                    $('div#loader').addClass('d-none');
                }else{
                    console.log('error');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        }
    );
}

function delete_item(id){
    alertify.confirm('Eliminar Elemento', `¿Está seguro que desea Eliminar este elemento? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/sales/DeleteElement",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 0) {
                    var item_quotes_table = $('#item_quotes_table').DataTable();
                    item_quotes_table.clear().draw();
                    item_quotes_table.ajax.reload();
                    $('div#loader').addClass('d-none');

                    var item_quotes_table_inactive = $('#item_quotes_table_inactive').DataTable();
                    item_quotes_table_inactive.clear().draw();
                    item_quotes_table_inactive.ajax.reload();
                    $('div#loader').addClass('d-none');
                }else if(data == 2){
                    alertify.error('No se ha Eliminado la información, Elemento existente en Cotizacion',0);
                }
                else if(data == 3){
                    alertify.error('No se ha Eliminado la información, Elemento existente en Set',0);
                }
                else{
                    console.log('error');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        }
    );
}

function delete_quote(id){
    alertify.confirm('Eliminar Cozacion', `¿Está seguro que desea Eliminar esta cotizacion? </br>`,
        function () {
            $.ajax({
                method: "POST",
                url: "/dss/sales/DeleteQuote",
                data: {
                    id : id,
                }
            })
            .done(function (data) {
                if (data == 0) {
                    var quotes_table = $('#quotes_table').DataTable();
                    quotes_table.clear().draw();
                    quotes_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                    alertify.success('Cotizacion Eliminada.');

                }else if(data == 1){
                    alertify.error('No se ha Eliminado la información, Contacte a sistemas',0);
                }
                else{
                    console.log('error');
                }
            });
        },
        function () {
            console.log('Operación cancelada');
        }
    );
}

function mostrarOpcionesPDF(quoteId) {
    const baseURL = 'http://192.168.100.190/dss/_assets/classes/PDF.class.php?type=print_quote&id=';

    if (!document.getElementById('PrintTypeSelectModal')) {
        $('body').append(`
            <div class="modal fade" id="PrintTypeSelectModal" tabindex="-1" role="dialog" aria-labelledby="PrintTypeSelectModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="PrintTypeSelectModalLabel"><i class="fas fa-print mr-2"></i>Imprimir Cotización</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <label class="col-form-label-sm font-weight-bold" for="printTypeSelect">Selecciona una opción:</label>
                            <select id="printTypeSelect" class="form-control form-control-sm mt-1">
                                <option value="Daylight">Daylight</option>
                                <option value="Diproin">Diproin</option>
                                <option value="daylightInc">DaylightInc</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-sm btn-primary" id="confirmPrintTypeBtn"><i class="fas fa-print mr-1"></i>Imprimir</button>
                        </div>
                    </div>
                </div>
            </div>
        `);
    }

    $('#PrintTypeSelectModal').modal('show');

    $('#confirmPrintTypeBtn').off('click').on('click', function () {
        const clientType = $('#printTypeSelect').val();
        window.open(baseURL + quoteId + '&client_type=' + clientType, '_blank');
        $('#PrintTypeSelectModal').modal('hide');
    });
}



async function name_number_part(input) {
    try {
        var name_number_part = input.value;
        const response = await fetch('/dss/sales/name_number_part', {
            method: 'POST',
            headers: {
                'Accept': 'application/json, text/javascript, */*',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            credentials: 'include',
            body: `name_number_part=${name_number_part}`
        });
        var data = await response.json();
        var resultDiv = document.getElementById('result');
        resultDiv.innerHTML = ''; // Limpiar el contenido anterior

        var htmlString = '';
        htmlString += `<div><h3>Coincidencias:<h3></div> <hr>`;

        data.forEach(element => {
            htmlString += `<label><span class="highlight">ID:</span>${element.id} <span class="highlight">Number Part:</span> ${element.number_part} <span class="highlight">Type Name:</span> ${element.type_name}</label><p></p>`;

        });
        resultDiv.innerHTML = htmlString;
    } catch (error) {
        console.error(error);
    }
}





    // Setup - add a text input to each footer cell
    $('#new_clients_table thead th').each(function (index, value) {
        var name = $('#new_clients_table thead').find('th:eq(' + index + ')').html();
        $("div#new_clients_table_tools").append('<a class="toggle-vis" data-column="' + index + '">' + name + '</a> / ');
        if ($(this)[0] != $('#new_clients_table thead th').last()[0]) {
            $(this).html('<input class="form-control form-control-sm shadow" type="text" placeholder="' + name + '" />');
        }
    });
    $('a.toggle-vis').on('click', function (e) {
        e.preventDefault();
        var column = new_clients_table.column($(this).attr('data-column'));
        column.visible(!column.visible());
    });
    var new_clients_table = $('#new_clients_table').DataTable({
        colReorder: true,
        dom: '<"toolbar"><"top"Bf>rt<"bottom"lip>',
        pageLength: 100,
        order: [
            [0, 'desc']
        ],
        buttons: [{
                text: '<i class="fas fa-plus"></i> Agregar nuevo Cliente',
                className: 'btn-sm btn-primary',
                action: function (e, dt, node, config) {
                    $('#addCustomerModal').modal('show');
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
                    new_clients_table.clear().draw();
                    new_clients_table.ajax.reload();
                    $('div#loader').addClass('d-none');
                }
            }
        ],
        ajax: {
            method: 'POST',
            url: '/dss/sales/new_clients_table',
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
            {'data': 'address'},
            {'data': 'address2'},
            {'data': 'city'},
            {'data': 'state'},
            {'data': 'zip_code'},
            {'data': 'contact'},
            {'data': 'email'},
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

    $('#addCustomerModal').on('show.bs.modal', function (e) {
        $('b#customer_name').html(name);
        $.ajax({
                method: "POST",
                url: "/dss/sales/addCustomerModal"
            })
            .done(function (data) {
                $('div#append_form1').html(data);
            });
    });



    $('#editCustomerModal').on('show.bs.modal', function (e) {
        var client_id = $(e.relatedTarget).data('id');
        console.log(client_id);
        var name = $(e.relatedTarget).data('name');
        $('b#customer_name').html(name);
        $.ajax({
                method: "POST",
                url: "/dss/sales/editCustomerModal",
                data: {
                    client_id: client_id,
                }
            })
            .done(function (data) {
                $('div#append_form2').html(data);
            });
    });


    
$('#ShowCustomerModal').on('show.bs.modal', function (e) {
    var customer_id = $(e.relatedTarget).data('id');
    var name = $(e.relatedTarget).data('name');
    $('b#customer_name').html(name);
    $.ajax({
            method: "POST",
            url: "/dss/sales/ShowCustomerModal",
            data: {
                customer_id: customer_id,
            }
        })
        .done(function (data) {
            $('div#append_form3').html(data);
        });
});