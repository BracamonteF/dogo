<?php 
namespace Modelo;
class DistritoArticuloColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, DistritoArticulo::class);
    }
    
    /**
    * @return DistritoArticulo[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}