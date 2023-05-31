<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); ?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="row">
    <div class="col-md-8 col-sm-12">
    <div class="form-group">
    <label for="descripcion">Descripci&oacute;n</label>
    <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
</div>
    </div>

<div class="col-md-4 col-sm-12">
<div class="form-group">
    <label for="legajo">Legajo</label>
    <input type="text" name="legajo" class="form-control" id="legajo" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getLegajo()) : null; ?>">
</div>
</div>

</div>


<div class="form-group">
    <label for="observaciones">Observaciones</label>
    <textarea name="observaciones" class="form-control" id="observaciones" aria-describedby="emailHelp">
            <?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getObservaciones()) : null; ?>
        </textarea>
</div>

<input type="hidden" name="tipo" value="<?php echo \Modelo\Destino::SUBTIPO_DESTINO_DISTRITO ?>" />

<div class="form-row">
    <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
    <a href="Distrito.Agregar.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
</div>