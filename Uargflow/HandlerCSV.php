<?php

namespace Uargflow;
class HandlerCSV {
    
    static $delimitador;
    static $rutaArchivo;
    static $contenidoCsv;

    static function parsearArchivo() {
        
        // Identifica el delimitador del CSV.
        self::$delimitador = $_POST['delimitador'] == 'tab' ? "\t" : $_POST['delimitador'];
        
        // Identifica el CSV.
        self::$rutaArchivo = $_FILES['csvfile']['tmp_name'];
        
        // Mapea las filas del CSV en un array.
        self::$contenidoCsv = array_map(function($v) { return str_getcsv($v, self::$delimitador); }, file(self::$rutaArchivo));
        
        // Elimina la fila 0 (encabezados).
        unset(self::$contenidoCsv[0]);
        return self::$contenidoCsv;
        
//        return array_map(function($v) { return str_getcsv($v, $_POST['delimitador'] != 'tab' ? $_POST['delimitador'] : "\t"); }, file($_FILES['csvfile']['tmp_name']));        
    }

}
