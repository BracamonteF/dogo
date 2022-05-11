<?php

/* Carga el CSV en un Array */
var_dump($_POST);
$csvAsArray = array_map(function($v){return str_getcsv($v, $_POST['delimitador'] != 'tab' ? $_POST['delimitador'] : "\t");}, file($_FILES['csvfile']['tmp_name']));
var_dump($csvAsArray);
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