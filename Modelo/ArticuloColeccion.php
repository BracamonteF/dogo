<?php 
namespace Modelo;
class ArticuloColeccion extends \Uargflow\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Articulo::class);
    }
    
    /**
    * @return Articulo[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}