<?php


include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\Modelo();
$ObjetoCreado = new \Modelo\Modelo($Mapper->findMarcaModeloById($_GET['id']));

?>
<html lang="es">

<head>

    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    
    <?php include_once '../lib/includeComboboxJQueryUI.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Modelos</title>
    
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-pencil"> </i> Editar Modelo
                </h5>
            </div>
            <div class="card-body">
                <form action="Modelo.Editar.Procesar.php" method="post">
                    <?php include_once 'Modelo.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>