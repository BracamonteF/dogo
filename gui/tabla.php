<script>
    function format(d) {
        var hijos = '<table style="width: 100%;">';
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
            hijos = hijos + d.detalle[i].precio_unitario;
            hijos = hijos + '</td>';
            hijos = hijos + '</tr>';
        }
        hijos = hijos + '</table>';

        return (hijos);
    }

    $(document).ready(function() {
        var table = $('#csvtable').DataTable({
            "pageLength": 15,
            "aaSorting": [],
            ajax: '../docs/datos.json',
            columns: [{
                    className: 'dt-control',
                    orderable: false,
                    data: null,
                    defaultContent: '',
                },
                {   data: 'fecha_movimiento'   },
                {   data: 'razon_social'   },
                {   data: 'tipo_comprobante'   },
                {   data: 'derivado_total_comprobante'   },
                {   data: null,
                    defaultContent: '<td><a name="" id="" class="btn btn-outline-warning" href="#" role="button"><i class="oi oi-pencil"> </i> Editar</a></td>'  },
            ],
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
            //orderable: false
            orderable: false,
            targets: columnasSinSort
            }],
            dom: 'Bfrtip',
            buttons: [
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
                            }*/

            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
            }
        });
        $('.dataTables_length').addClass('bs-select');


        // Add event listener for opening and closing details
        $('#csvtable tbody').on('click', 'td.dt-control', function() {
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
</script>