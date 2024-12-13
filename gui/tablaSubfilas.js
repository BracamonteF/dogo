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
            data: 2, //fecha_movimiento
            render: function(data, type, row, meta) {
                // Verifica que el dato no esté vacío
                if (data) {
                    var date = new Date(data);  // Convierte el string de la fecha en un objeto Date
                    var day = ("0" + date.getDate()).slice(-2);  // Día con dos dígitos
                    var month = ("0" + (date.getMonth() + 1)).slice(-2);  // Mes con dos dígitos
                    var year = date.getFullYear();  // Año

                    // Retorna la fecha en formato "dd/mm/yyyy"
                    return day + '/' + month + '/' + year;
                }
                return data;  // Si no hay fecha, devuelve el valor original
            }, 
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
            render: function(data, type, row, meta) {
                // Antepone el signo $
                return '$ ' + parseFloat(data).toFixed(2);  // Ajusta el número de decimales 
            },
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
            //"url": "//cdn.datatables.net/plug-ins/2.0.2/i18n/es-ES.json"
            "url": "../Cruda/Spanish.json"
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
