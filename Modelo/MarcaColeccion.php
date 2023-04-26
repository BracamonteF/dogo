<?php 
namespace Modelo;
class MarcaColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Marca::class);
    }
    
    /**
    * @return Marca[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }   
}