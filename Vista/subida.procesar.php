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