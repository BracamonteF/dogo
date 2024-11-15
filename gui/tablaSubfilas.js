
/*function dt_print(e, dt, button, config, has_child_rows) {

    var data = dt.buttons.exportData(config.exportOptions);
    var addRow = function (d, tag, child_row) {
        var str = '<tr>';

        for (var i = 0, ien = d.length; i < ien; i++) {
            if (has_child_rows && !child_row && i === 0) continue;
            str += '<' + tag + '>' + d[i] + '</' + tag + '>';
        }

        return str + '</tr>';
    };

    var addSubTable = function (subtable, colspan) {

        var str = '<tr class="innertable-row">' +
            '<td class="innertable-row" colspan="' + colspan + '">';
        // If there is no subtable, there must be other child row content, display that
        if (subtable.length == 0) {
            str += '<div style="text-align: left">'
            str += $(dt.row(row_idx).child()).children().children().html();
            return str + '<div></td></tr>';
        }

        str += '<table class="dataTable no-footer">'
        str += '<tbody style="background-color: red">'; //CUERPO TABLA ARTICULOS---------

        // Add body rows
        subtable.find('tbody').children('tr').each(function (index, tr) {
            var lines = $('td', tr).map(function (index, td) {
                return $(td).text();
            });
            str += addRow(lines, 'td', true);
        });
        //alert(str);
        return str + '</tbody></table></td></tr>';
    };

    // Construct a table for printing
    var html = '<table class="' + dt.table().node().className + '">';

    if (config.header) {

        html += '<thead style="background-color: green"><b>' + addRow(data.header, 'th') + '</b></thead>'; //ENCABEZADO PRINCIPAL--------
    }

    html += '<tbody>'; //CUERPO TABLA MOVIMIENTO----------

    for (var i = 0, ien = data.body.length; i < ien; i++) {

        html += addRow(data.body[i], 'td');
        if (has_child_rows) {
            $("td.dt-control").click();

            if (dt.row(row_idx).child() && dt.row(row_idx).child.isShown()) {
                var row_idx = data.body[i][0];
                html += addSubTable($(dt.row(row_idx).child()).find('table:visible'), data.body[0].length-1);
                $("td.dt-control").click();
            } else {
                $(".paginate_button.next").click();
                $("td.dt-control").click();
                var row_idx = data.body[i][0];
                html += addSubTable($(dt.row(row_idx).child()).find('table:visible'), data.body[0].length-1);
                $("td.dt-control").click();
            }
        }
    }
    html += '</tbody>';


    if (config.footer && data.footer) {
        html += '<tfoot>' + addRow(data.footer, 'th') + '</tfoot>';
    }

    html += '</table>';


    // Open a new window for the printable table
    var win = window.open();

    var title = "Entradas efectuadas desde "+ document.getElementsByName("fecha_desde")[0].value +" hata "+ document.getElementsByName("fecha_hasta")[0].value;

    if (typeof title === 'function') {
        title = title();
    }

    if (title.indexOf('*') !== -1) {
        title = title.replace('*', $('title').text());
    }

    win.document.close();

    // Inject the title and also a copy of the style and link tags from this
    // document so the table can retain its base styling. Note that we have
    // to use string manipulation as IE won't allow elements to be created
    // in the host document and then appended to the new window.
    var head = '<title>' + title + '</title>';
    $('style, link').each(function () {
        //head += _styleToAbs( this );
    });

    try {
        win.document.head.innerHTML = head; // Work around for Edge
    } catch (e) {
        $(win.document.head).html(head); // Old IE
    }


    // Inject the table and other surrounding information
    win.document.body.innerHTML =
        '<h3>' + title + '</h3>' +
        '<div>' +
        (typeof config.message === 'function' ?
            config.message(dt, button, config) :
            config.message
        ) +
        '</div>' +
        html;


    $(win.document.body).addClass('dt-print-view');

    $('img', win.document.body).each(function (i, img) {
        img.setAttribute('src', _relToAbs(img.getAttribute('src')));
    });

    if (config.customize) {
        config.customize(win);
    }

    setTimeout(function () {

        if (config.autoPrint) {
            $(".paginate_button.previous").click();
            win.print();
            win.close();
        }
    }, 250);
}*/

function format(d) {
    var hijos = '<table style="width: 100%;">';
    hijos = hijos + '<thead>';
    hijos = hijos + '<th style="width: 600; border: none; background: #FFF;">Articulo</th>';
    hijos = hijos + '<th style="width: 80;border: none; background: #FFF;">Cantidad</th>';
    hijos = hijos + '<th style="width: 100;border: none; background: #FFF;">Precio Unitario</th>';
    hijos = hijos + '</tr>';
    hijos = hijos + '</thead>';
    hijos = hijos + '<tbody>';

    var longitudDetalles = d.detalle.length;
    for (var i = 0; i < longitudDetalles; i++) {
        hijos = hijos + '<tr>';
        hijos = hijos + '<td style="width: 600; border: none; background: #FFF;">';
        hijos = hijos + d.detalle[i].descripcion;
        hijos = hijos + '</td>';
        hijos = hijos + '<td style="width: 80;border: none; background: #FFF;">';
        hijos = hijos + d.detalle[i].cantidad;
        hijos = hijos + '</td>';
        hijos = hijos + '<td style="width: 100;border: none; background: #FFF; text-align: justified;">';
        hijos = hijos + '$ ' + d.detalle[i].precio_unitario;
        hijos = hijos + '</td>';
        hijos = hijos + '</tr>';
    }

    hijos = hijos + '</tbody>';
    hijos = hijos + '</table>';

    return (hijos);
}

$(document).ready(function () {
/*$('#csvtable thead th').each(function() {

        let title = $('#csvtable thead th').eq($(this).index()).text();

        $(this).html('<input id="input' + $(this).index() + '" type="text" class="form-control" placeholder="filter by ' + title + '" />')
            .css('padding-left', '4px');
        $(this).on('keyup change', function() {
            table.column($(this).index()).search($('#input' + $(this).index()).val()).draw();
        });
    });*/
    
    $('#csvtable thead th').each(function () {
        let title = $(this).text();
        if (title != "" && title != "Opciones" && title != "Index") {

            $(this).html(title + ' <input type="text" class="form-control" placeholder="Buscar" />').css('padding-left', '4px');
    
        }
    });

    var table = $('#csvtable').DataTable({
        //"pageLength": 10,
        //"aaSorting": [],
        processing: true,
        serverSide: true,
        searchDelay: 400,
        columnDefs: [{
            //orderable: false
            orderable: false,
            targets: columnasSinSort
        }],
        ajax: {
            type: 'POST',
            url: 'Movimiento.AjaxSSDatosSubfilas.php',
            data: {fechaDesde: document.getElementsByName("fecha_desde")[0].value, fechaHasta: document.getElementsByName("fecha_hasta")[0].value, distrito:document.getElementsByName("distrito")[0].value},
            dataSrc: function (data) {
                return data.data;
            }
        },
        columns: [{
            /*
             * column exists for purpose of printing/exporting
             * only required when using child rows
             */
            title: 'index',
            visible: false,
            render: function (row, type, full, meta) {
                return meta.row;
            }
        },
        {
            className: 'dt-control',
            orderable: false,
            data: null,
            defaultContent: '',
        },
        {
            data: '2', //fecha_movimiento
            orderable: false
        },
        {
            data: '3', //deposito
            orderable: false 
        },       
        {
            data: '4', //autorizacion_ingreso
            orderable: false
        },
        {
            data: '5', //razon_social
            orderable: false
        },
        {
            data: '6', //oreden_compra
            orderable: false
        },
        {
            data: '7', //tipo_comprobante
            orderable: false
        },
        {
            data: '8', //derivado_total_comprobante
            orderable: false
        },
        {
            data: '0' //id
        },
        
        {
            data: '9', 
            visible: false  
        },   
        ],
        
        
       dom: 'ftip',
        buttons: [
            //            'copy', 'csv', 'excel', 'pdf', 'print',
           /* {
                extend: 'excel',
                text: 'Exportar a Excel (Alt+X)',
                exportOptions: {
                    columns: ".exporta"
                },
                key: {
                    key: 'x',
                    altKey: true
                },
            },
            {
                extend: 'print',
                action: function (e, dt, button, config) {

                    dt_print(e, dt, button, config, true)
                },
                // true here means table has child rows 
                text: 'Imprimir (Alt+P)',
                exportOptions: {
                    columns: ".exporta"
                },
                key: {
                    key: 'p',
                    altKey: true
                }
            },*/
            {
                extend: 'pdf',
                text: 'Exportar a PDF',
                exportOptions: {
                    columns: ".exporta"
                }
            }
            /*,
                        {
                            extend: 'copy',
                            text: 'Copiar en Portapeles (Alt+C)',
                            key: {
                                key: 'c',
                                altKey: true
                            }
                        }
*/
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        }
    });

    //Busqueda por columnas
    var input_filter_timeout;
    $('#csvtable thead input').on('keyup change', function() {
      that = this  
      clearTimeout(input_filter_timeout);
      input_filter_timeout = setTimeout(function() {
        table
          .column($(that).parent().index() + ':visible')
          .search(that.value)
          .draw();
        
      }, 300);
    });

    /*//Busqueda por columnas
    table.columns().every(function () {
        var table = this;

        $('input', this.header()).on('keyup change', function () {

            if (table.search() !== this.value) {
                
                table.search(this.value).draw();
            }
        });
    });*/

    $('.dataTables_length').addClass('bs-select');

    // Add event listener for opening and closing details
    $('#csvtable tbody').on('click', 'td.dt-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);

        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
            row.child(format(row.data())).show();
            tr.addClass('shown');
        }
    });
});
