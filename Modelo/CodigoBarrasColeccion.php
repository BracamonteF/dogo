<?php 
namespace Modelo;
class CodigoBarrasColeccion extends \Uargflow\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, CodigoBarras::class);
    }
    
    /**
    * @return CodigoBarras[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}