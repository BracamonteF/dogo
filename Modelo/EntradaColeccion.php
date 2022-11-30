<?php 
namespace Modelo;
class EntradaColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Entrada::class);
    }
    
    /**
    * @return Entrada[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}