<?php
include_once '../vendor/autoload.php';

// Alternativa estática para parsear el CSV.
$csvAsArray = \Uargflow\HandlerCSV::parsearArchivo();

// Alternativa Dinámica (instanciando objeto).
//$Handler = new Uargflow\HandlerDinamico();
//$csvAsArray = $Handler->parsearArchivo();

/*
 * 
 * El if y el header implementan el patrón de diseño PRG.
 * @see https://www.phptutorial.net/php-tutorial/php-prg/
 * @todo 11/05/2022 Ese redirect debería ser a un mensaje de confirmación, luego de que este script procese el archivo.
 * @internal NO se debe aplicar el uso de sesión para este caso, pues se procesan archivos grandes.
 * 
 */
    
//if ($_SERVER['REQUEST_METHOD'] === "POST") {
//    $csvAsArray = HandlerCSV::subirArchivo();
//    header("Location: {$_SERVER['REQUEST_URI']}", true, 303);
//}




die();

/**
 * Acá se está cargando todo el array.
 * Tareas / Algoritmo a implementar :
 * 
 * -- Eliminar todo lo que haya en la tabla Mesa mediante Mapper, ver todo de método deleteAll()
 * @see \Mappers\Mesa
 * 
 */

/**
 * 
 * -- Crear arrayDatos con el turno de POST
 * $arrayDatos["turno"] = $_POST['turno']

 *  * -- Iterar sobre el array csvAsArray[de 1 a X, ya que línea 0 es encabezado]
 * foreach / for ...
 *
 * -- Crear un Objeto Mesa para cada elemento
 * objeto = new Mesa($arrayDatos)
 * 
 * -- Mapear los campos elegidos con las columnas, mediante setters.
 * objeto->setCarrera(csvAsArray[x][$_POST["selectCarrera"]]). TIENE UN PATRÓN AUTOMATIZABLE.
 * - 1 set por campo
 * - el input del post
 * -- 
 * -- Realizar Insert con el Mapper.
 * 
 */

$MesaMappers = new \Mappers\Mesa; 
//$MesaMappers->deleteALL(); 
// atrapar la excepcion
try {
    $MesaMappers->deleteALL();  
} catch (Exception $ex) {
    throw $ex;
}


$arrayDatos["turno"] = $_POST['turno']; // preguntar ??????? - es el encabezado del csv ????

$total_de_elementos = count($csvAsArray);

for($i=1; $i<=$total_de_elementos; $i++){
   
    $MesaExamen = new \Modelo\Mesa($arrayDatos);
    $MesaExamen->setTurno($csvAsArray[$i][$_POST["selectTurno"]]);
    $MesaExamen->setCarrera($csvAsArray[$i][$_POST["selectCarrera"]]);
    $MesaExamen->setAsignatura($csvAsArray[$i][$_POST["selectAsignatura"]]);
    $MesaExamen->setDocente_presidente($csvAsArray[$i][$_POST["selectPresidente"]]);
    $MesaExamen->setDocente_vocal1($csvAsArray[$i][$_POST["selectVocal1"]]);
    $MesaExamen->setDocente_vocal2($csvAsArray[$i][$_POST["selectVocal2"]]);
    $MesaExamen->setDocente_suplente1($csvAsArray[$i][$_POST["selectSuplente1"]]);
    $MesaExamen->setDocente_suplente2($csvAsArray[$i][$_POST["selectSuplente2"]]);
    $MesaExamen->setDocente_suplente3($csvAsArray[$i][$_POST["selectSuplente3"]]);
    $MesaExamen->setLlamado1_fecha($csvAsArray[$i][$_POST["selectFecha1"]]);
    $MesaExamen->setLlamado1_hora($csvAsArray[$i][$_POST["selectHora1"]]);
    $MesaExamen->setLlamado2_fecha($csvAsArray[$i][$_POST["selectFecha2"]]);
    $MesaExamen->setLlamado2_hora($csvAsArray[$i][$_POST["selectHora2"]]);


    $MesaMappers->insert($MesaExamen); //
// tratar error
}
