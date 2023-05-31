<?php


include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE);
$Mapper = new \Mappers\TipoComprobante();
$ObjetoCreado = new \Modelo\TipoComprobante($Mapper->findById($_GET['id']));
?>
<html lang="es">
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Tipos de Comprobante</title>
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>

        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-pencil"> </i> Editar Tipo de Comprobante
                </h5>
                </div>
                <div class="card-body">
                    <form action="TipoComprobante.Editar.Procesar.php" method="post">
                            <?php include_once 'TipoComprobante.Formulario.php'; ?>
                    </form>
                </div>
            </div>   
        </div>
        <?php include_once '../gui/footer.php'; ?>
    </body>
</html>