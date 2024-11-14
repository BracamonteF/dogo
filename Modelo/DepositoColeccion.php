<?php 
namespace Modelo;
class DepositoColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Deposito::class);
    }
    
    /**
    * @return Deposito[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}