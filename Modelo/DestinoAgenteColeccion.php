<?php 
namespace Modelo;
class DestinoAgenteColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, DestinoAgente::class);
    }
    
    /**
    * @return DestinoAgente[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}