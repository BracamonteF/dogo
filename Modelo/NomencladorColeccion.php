<?php 
namespace Modelo;
class NomencladorColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Nomenclador::class);
    }
    
    /**
    * @return Nomenclador[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}