<?php 
namespace Modelo;
class SalidaColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Salida::class);
    }
    
    /**
    * @return Salida[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}