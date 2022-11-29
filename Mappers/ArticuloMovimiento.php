<?php

namespace Mappers;

/**
 * Mapper de la clase ArtículoMovimiento
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class ArtículoMovimiento extends \Cruda\BDMapper implements \Cruda\MapperInterface {

    function __construct() {
        $this->nombreTabla = "movimiento_articulo";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null) {
        return parent::findAll($filtrosBusqueda);
    }

    public function findById($id) {
        return parent::findById($id);
    }

    public function delete($idObjeto) {
        return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\ArticuloMovimiento $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getFk_movimiento()) 
                . $this->bdconexion->escape_string($Objeto->getFk_articulo()) 
                . $this->bdconexion->escape_string($Objeto->getCantidad())
                . $this->bdconexion->escape_string($Objeto->getEstado()) 
                . $this->bdconexion->escape_string($Objeto->getPrecio_unitario()) 
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "')";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    public function update($Objeto) {
        ;
    }

}

