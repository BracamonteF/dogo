$(document).ready(function () {
    $('#csvtable').DataTable({
        "pageLength": 15,
        "aaSorting": [],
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
            }/*,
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
            "url": "../Cruda/Spanish.json"
            //"url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        }
    });
    $('.dataTables_length').addClass('bs-select');
});