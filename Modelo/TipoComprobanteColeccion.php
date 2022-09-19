<?php 
namespace Modelo;
class TipoComprobanteColeccion extends \Uargflow\ColeccionGenerica {
    
    public function __construct($array) {
        parent::__construct($array, TipoComprobante::class);
    }
    
    /**
    * @return TipoComprobante[]
    */
    public function getColeccion() {
    	return parent::getColeccion();
    }
    
}