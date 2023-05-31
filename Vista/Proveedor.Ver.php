<?php

\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);
include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\Proveedor();
$Proveedor = new \Modelo\Proveedor($Mapper->findById($_GET['id']));
$MapperDistritoProveedor = new \Mappers\DistritoProveedor();
$DistritoProveedor = new \Modelo\DistritoProveedor($MapperDistritoProveedor->findByProveedor($_GET['id']));

?>
<div class="row">
    <div class="col-md-12 text-center">
        <span>Raz&oacute;n social: <?= $Proveedor->getRazonSocial(); ?></span>
    </div>
</div>
<br>
<div class="row">
    <span class="col-md-3 col-sm-6 text-right celda-dato-proveedor">CUIT/CUIL: </span>
    <span class="col-md-3 col-sm-6 celda-dato-proveedor"><?= $Proveedor->getCuitCuil(); ?></span>

    <span class="col-md-3 col-sm-6 text-right">Benefeciario: </span>
    <span class="col-md-3 col-sm-6 celda-dato-proveedor"><?= $Proveedor->getBeneficiario(); ?></span>
</div>

<div class="row">
    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Ingresos Brutos: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Proveedor->getIibb(); ?></span>

    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">CBU/Alias: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Proveedor->getCbu(); ?></span>
</div>
<div class="row">
    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Convenio: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Mapper->booleandToString($Proveedor->getConvenio()); ?></span>

    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Cetegoría: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Mapper->booleandToString($Proveedor->getCategoria()); ?></span>
</div>
<div class="row">
    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Exento: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Mapper->booleandToString($Proveedor->getExento()); ?></span>

    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">IVA: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $Mapper->booleandToString($Proveedor->getIva()); ?></span>
</div>

<div class="row">
    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Localidad: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $DistritoProveedor->getLocalidad(); ?></span>

    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Domicilio: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $DistritoProveedor->getDomicilio(); ?></span>
</div>
<div class="row">
    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">N&uacute;mero de tel&eacute;fono: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $DistritoProveedor->getTelefono(); ?></span>

    <span class="col-md-3 col-sm-6  text-right celda-dato-proveedor">Correo electr&oacute;nico: </span>
    <span class="col-md-3 col-sm-6  celda-dato-proveedor"><?= $DistritoProveedor->getEmail(); ?></span>
</div>