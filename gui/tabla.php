<script>
/* Formatting function for row details - modify as you need */
function format(d) {
    // `d` is the original data object for the row
    return (
        '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
        '<tr>' +
        '<td>Descripcion:</td>' +
        '<td>' +
        d.detalle[0].descripcion +
        '</td>' +
        '</tr>' +
        '<tr>' +
        '<td>Cantidad:</td>' +
        '<td>' +
        d.detalle[0].cantidad +
        '</td>' +
        '</tr>' +
        '<tr>' +
        '<td>Extra info:</td>' +
        '<td>And any further details here (images etc)...</td>' +
        '</tr>' +
        '</table>'
    );
}

$(document).ready(function () {
    var table = $('#csvtable').DataTable({
        ajax: '../docs/data.json',
        columns: [
            {
                className: 'dt-control',
                orderable: false,
                data: null,
                defaultContent: '',
            },
            { data: 'fecha_movimiento' },
            { data: 'razon_social' },
            { data: 'tipo_comprobante' },
            { data: 'derivado_total_comprobante' },
        ],
        order: [[1, 'asc']],
    });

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
</script>