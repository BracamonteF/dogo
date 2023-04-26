<?php 
namespace Modelo;
class ModeloColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Modelo::class);
    }
    
    /**
    * @return Modelo[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }   
}