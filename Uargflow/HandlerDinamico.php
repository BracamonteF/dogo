<?php

namespace Uargflow;
class HandlerDinamico {
    private $delimitador;
    private $rutaArchivo;
    private $contenidoCsv;

    function parsearArchivo() {
        
        // Identifica el delimitador del CSV.
        $this->delimitador = $_POST['delimitador'] == 'tab' ? "\t" : $_POST['delimitador'];
        
        // Identifica el CSV.
        $this->rutaArchivo = $_FILES['csvfile']['tmp_name'];
        
        // Mapea las filas del CSV en un array.
        $this->contenidoCsv = array_map(function($v) { return str_getcsv($v, $this->delimitador); }, file($this->rutaArchivo));
        
        // Elimina la fila 0 (encabezados).
        unset($this->contenidoCsv[0]);
        return $this->contenidoCsv;
        
//        return array_map(function($v) { return str_getcsv($v, $_POST['delimitador'] != 'tab' ? $_POST['delimitador'] : "\t"); }, file($_FILES['csvfile']['tmp_name']));        
    }
    
}