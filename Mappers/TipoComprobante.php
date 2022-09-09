<?php

namespace Mappers;

/**
 * Mapper de la clase TipoComprobante
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class TipoComprobante extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "tipo_comprobantes";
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
     * @param \Modelo\TipoComprobante $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) 
                . $this->bdconexion->escape_string($Objeto->getEsEntrada())
                . $this->bdconexion->escape_string($Objeto->getEsSalida()) . "')";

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

