<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES); ?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-row">
    <input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
    <div class="form-group col-md-6">
        <label for="cuit_cuil">CUIT/CUIL</label>
        <input type="number" name="cuit_cuil" class="form-control" id="cuit_cuil" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getCuitCuil() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>

    </div>
    <div class="form-group col-md-6">
        <label for="razon_social">Raz&oacute;n Social</label>
        <input type="text" name="razon_social" class="form-control" id="razon_social" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getRazonSocial()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="iibb">Ingresos Brutos</label>
        <input type="text" name="iibb" class="form-control" id="iibb" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getIibb()) : null; ?>" required>
    </div>
    <div class="form-group col-md-6">
        <label for="cbu">CBU o Alias</label>
        <input type="text" name="cbu" class="form-control" id="cbu" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getCbu()) : null; ?>" required>
    </div>
</div>

<div class="form-group">
    <label for="beneficiario">Beneficiario</label>
    <input type="text" name="beneficiario" class="form-control" id="beneficiario" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getBeneficiario()) : null; ?>" required>
</div>

<div class="form-group">
    <div class="form-control" style="border: 0cm;">
        <input type="checkbox" name="categoria" id="categoria" <?php if (isset($ObjetoCreado)) echo $ObjetoCreado->getCategoria() ? "checked" : "" ?>>
        <label for="categoria">Categor&iacute;a</label>
    </div>
    <div class="form-control" style="border: 0cm; padding-top: 0cm;">
        <input type="checkbox" name="exento" id="exento" <?php if (isset($ObjetoCreado)) echo ($ObjetoCreado->getExento()) ? "checked" : "" ?>>
        <label for="exento">Exento</label>
    </div>
    <div class="form-control" style="border: 0cm;">
        <input type="checkbox" name="convenio" id="convenio" <?php if (isset($ObjetoCreado)) echo $ObjetoCreado->getConvenio() ? "checked" : "" ?>>
        <label for="convenio">Convenio</label>
    </div>
    <div class="form-control" style="border: 0cm; padding-top: 0cm;">
        <input type="checkbox" name="iva" id="iva" <?php if (isset($ObjetoCreado)) echo ($ObjetoCreado->getIva()) ? "checked" : "" ?>>
        <label for="iva">IVA</label>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="localidad">Localidad</label>
        <input type="text" name="localidad" class="form-control" id="localidad" aria-describedby="emailHelp" value="<?= isset($ObjetoDistritoProveedor) ? htmlspecialchars($ObjetoDistritoProveedor->getLocalidad()) : null; ?>" required>
    </div>
    <div class="form-group col-md-6">
        <label for="domicilio">Domicilio</label>
        <input type="text" name="domicilio" class="form-control" id="domicilio" aria-describedby="emailHelp" value="<?= isset($ObjetoDistritoProveedor) ? htmlspecialchars($ObjetoDistritoProveedor->getDomicilio()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="email">Correo electr&oacute;nico</label>
        <input type="text" name="email" class="form-control" id="email" aria-describedby="emailHelp" value="<?= isset($ObjetoDistritoProveedor) ? htmlspecialchars($ObjetoDistritoProveedor->getEmail()) : null; ?>" required>
    </div>
    <div class="form-group col-md-6">
        <label for="telefono">Tel&eacute;fono</label>
        <input type="number" name="telefono" class="form-control" id="telefono" aria-describedby="emailHelp" value="<?= isset($ObjetoDistritoProveedor) ? htmlspecialchars($ObjetoDistritoProveedor->getTelefono()) : null; ?>" required>
    </div>
</div>

<input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="Proveedor.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>