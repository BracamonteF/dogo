$('#modalForm').submit(function(event) {
    event.preventDefault();
    verificarClave();
});
function enviaID(id, eliminar) {
    $('#idElemento').val(id);
    $('#eliminar').val(eliminar);

    $('#modalClave').on('shown.bs.modal', function() {
        $('#clave').trigger('focus')
    })

}