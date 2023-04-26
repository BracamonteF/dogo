<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST['id'])) {
    $MapperModelo = new \Mappers\Modelo();

    try {

        $ArrayFindAllModelo = $MapperModelo->findByIdMarca($_POST['id']);
     

        $Modelos = Array();


        $j = 0;
        foreach ($ArrayFindAllModelo as $Modelo) {
            $Modelos['data'][$j]["fk_articulo"] = $Modelo['fk_marca'];
            $Modelos['data'][$j]["id"] = $Modelo['id'];
            $Modelos['data'][$j]["descripcion"] = $Modelo['descripcion'];
        
            $j = $j + 1;
        }
    
    echo json_encode($Modelos);

    } catch (\Exception $th) {

        echo "Excepcion";
    }
}
