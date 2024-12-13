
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

function listar() {
    
    var entradaTbl = document.getElementById("tablaEntradaRangoAutorizacionIngreso");
    entradaTbl.hidden = false;
    $("#tablaEntradaRangoAutorizacionIngreso").show();

    $('#csvtabletablaEntradaRangoAutorizacionIngreso thead th').each(function () {
        let title = $(this).text();
        if (title != "" && title != "Opciones" && title != "Index") {

            $(this).html(title + ' <input type="text" class="col-search-input" placeholder="Buscar" />');

        }
    });

    var table = $('#csvtabletablaEntradaRangoAutorizacionIngreso').DataTable({
        //"pageLength": 10,
        //"aaSorting": [],
        processing: true,
        serverSide: true,
        destroy: true,
        columnDefs: [{
            //orderable: false
            orderable: false,
        }],
        ajax: {
            type: 'POST',
            url: 'Informe.EntradaRangoAutorizacionIngreso.php',
            data: {numeroInicial: document.getElementsByName("numero_desde")[0].value, numeroFinal: document.getElementsByName("numero_hasta")[0].value, distrito:document.getElementsByName("distrito")[0].value},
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
            data: '2' //fecha_movimiento
        },
        {
            data: '3' //autorizacion_ingreso
        },
        {
            data: '4' //razon_social
        },
        {
            data: '5' //tipo_comprobante
        },
        {
            data: '6' //derivado_total_comprobante
        },
        {
            data: '7', //derivado_total_comprobante
        },
        ],
       
       dom: 'ftip',
        /* buttons: [
            //            'copy', 'csv', 'excel', 'pdf', 'print',
           {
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
            },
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

        ],*/
        "language": {
           "url": "../Cruda/Spanish.json"
            //"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        }
    });

    //Busqueda por columnas
    table.columns().every(function () {
        var table = this;

        $('input', this.header()).on('keyup change', function () {

            if (table.search() !== this.value) {
                table.search(this.value).draw();
            }
        });
    });

    $('.dataTables_length').addClass('bs-select');

    // Add event listener for opening and closing details
    $('#csvtabletablaEntradaRangoAutorizacionIngreso tbody').on('click', 'td.dt-control', function () {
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
};
