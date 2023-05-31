<?php

\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);
include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\Proveedor();
$ObjetoCreado = new \Modelo\Proveedor($Mapper->findById($_GET['id']));
$MapperDistritoProveedor = new \Mappers\DistritoProveedor();
$ObjetoDistritoProveedor = new \Modelo\DistritoProveedor($MapperDistritoProveedor->findByProveedor($ObjetoCreado->getId()));
?>
<html lang="es">
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Proveedores</title>
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>

        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-pencil"> </i> Editar Proveedor
                </h5>
                </div>
                <div class="card-body">
                    <form action="Proveedor.Editar.Procesar.php" method="post">
                            <?php include_once 'Proveedor.Formulario.php'; ?>
                    </form>
                </div>
            </div>   
        </div>
        <?php include_once '../gui/footer.php'; ?>
    </body>
</html>