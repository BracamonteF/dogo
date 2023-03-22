<?php 
namespace Modelo;
class MovimientoSalidaColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, MovimientoSalida::class);
    }
    
    /**
    * @return MovimientoSalida[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}