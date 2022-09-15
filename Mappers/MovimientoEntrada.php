<?php

namespace Mappers;

/**
 * Mapper de la clase MovimientoEntrada
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class MovimientoEntrada extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "movimiento_entrada";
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
     * @param \Modelo\MovimientoEntrada $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getMovimiento()) 
                . $this->bdconexion->escape_string($Objeto->getAreaSolicita())
                . $this->bdconexion->escape_string($Objeto->getDistritoRecepcion())
                . $this->bdconexion->escape_string($Objeto->getProveedor())
                . $this->bdconexion->escape_string($Objeto->getAutorizacionIngreso())
                . $this->bdconexion->escape_string($Objeto->getNumeroOrdenCompra())
                . $this->bdconexion->escape_string($Objeto->getAnioOrdenCompra())
                . $this->bdconexion->escape_string($Objeto->getTotalComprobante()) . "')";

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

