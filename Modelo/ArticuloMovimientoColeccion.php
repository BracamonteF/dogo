<?php 
namespace Modelo;
class ArticuloMovimientoColeccion extends \Cruda\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, ArticuloMovimiento::class);
    }
    
    /**
    * @return ArticuloMovimiento[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }   
}