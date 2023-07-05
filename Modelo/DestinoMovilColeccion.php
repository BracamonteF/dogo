<?php 
namespace Modelo;
class DestinoMovilColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, DestinoMovil::class);
    }
    
    /**
    * @return DestinoMovil[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}