<div class="modal fade" id="modalClave" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title" style="color: aliceblue;">Requiere autorización</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" id="modalForm" method="post">
                    <input type="hidden" name="eliminar" id="eliminar" class="form-control">
                    <input type="hidden" name="idSalida" id="idSalida" class="form-control">
                    <input type="hidden" name="tipoComprobante" id="tipoComprobante" class="form-control">
                    <div>
                        <label for="clave" class="form-label">Clave Administrador</label>
                        <input type="password" name="clave" id="clave" class="form-control" required onload="this.focus()">
                    </div>
                    <span id="invalido" style="color:brown; font-size:small;"></span>
                    </br>
                    <button type="submit" class="btn btn-primary" onclick="verificarClave()">Verificar Clave</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
</div>