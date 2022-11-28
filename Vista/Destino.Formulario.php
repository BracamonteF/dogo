<?php

$MapperDestino = new \Mappers\Destino;
$ArrayFindAllDestino =  $MapperDestino->findAll();
$ColeccionDestino = new \Modelo\DestinoColeccion($ArrayFindAllDestino);

?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">

<div class="form-row">
    <div class="form-group">

        <label for="legajo">Legajo</label>
        <input type="text" name="legajo" class="form-control" id="legajo" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getLegajo()) : null; ?>" required>

    </div>
</div>

<div class="form-row">
    <div class="form-group">

        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>

    </div>
</div>

<div class="form-row">
    <div class="form-group">

        <label for="observaciones">Observaciones</label>
        <input type="text" name="observaciones" class="form-control" id="observaciones" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getObservaciones()) : null; ?>" required>

    </div>
</div>

<input type="hidden" name="tipo" value=<?php echo \Mappers\Destino::DISTRITO ?>>

<div class="form-row">
    <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
    <a href="Distrito.Agregar.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
</div>

