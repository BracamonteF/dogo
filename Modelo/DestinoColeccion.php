<?php 
namespace Modelo;
class DestinoColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Destino::class);
    }
    
    /**
    * @return Destino[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}