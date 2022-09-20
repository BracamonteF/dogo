<?php 
namespace Modelo;
class ProveedorColeccion extends \Uargflow\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, Proveedor::class);
    }
    
    /**
    * @return Proveedor[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}