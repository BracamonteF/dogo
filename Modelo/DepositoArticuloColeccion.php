<?php 
namespace Modelo;
class DepositoArticuloColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, DepositoArticulo::class);
    }
    
    /**
    * @return DepositoArticulo[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}