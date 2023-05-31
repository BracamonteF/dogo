<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$MapperArticulo = new \Mappers\Articulo();

$articulo = $MapperArticulo->findDescripcionCompleta($_POST['id_articulo'])[0];

$descripcion[] = array("id" => $articulo["id"], "label" => $articulo["descripcioncompleta"]);

echo json_encode($descripcion[0]);
?>