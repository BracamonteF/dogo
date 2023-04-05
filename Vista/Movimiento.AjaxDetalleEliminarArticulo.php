<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['id'])) {

    $MapperEntrada = new \Mappers\MovimientoEntrada();

    $articuloEliminado = $MapperEntrada->deleteArticulo($_POST['movimiento'], $_POST['id'], $_POST['distrito'], $_POST['stock']);

    $eliminado['data']["id"] = $_POST['id'];
    $eliminado['data']["eliminado"] = $articuloEliminado;

    echo json_encode($eliminado);
};
