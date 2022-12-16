<?php

namespace Mappers;

/**
 * Mapper de la clase Permiso
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Destino extends \Cruda\BDMapper implements \Cruda\MapperInterface {

    function __construct() {
        $this->nombreTabla = "destino";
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
     * @param \Modelo\Destino $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, " 
                . "'" . $this->bdconexion->escape_string($Objeto->getLegajo()) . "', "
                . "'" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "', "
                . "'" . $this->bdconexion->escape_string($Objeto->getObservaciones()) . "', "
                . (int)($Objeto->getTipo()) . ", "
                . (int)($Objeto->getDistrito()) . ")";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    /**
     * 
     * @param \Modelo\Destino $Objeto
     * @return bool 
     */

    public function update($Objeto) {
        $this->query = "UPDATE {$this->nombreTabla} "
            . "SET legajo = '{$this->bdconexion->escape_string($Objeto->getLegajo())}' , "
            . "descripcion = '{$this->bdconexion->escape_string($Objeto->getDescripcion())}', "
            . "observaciones = '{$this->bdconexion->escape_string($Objeto->getObservaciones())}', "
            . "tipo = " . (int)($Objeto->getTipo()). ", " 
            . "fk_distrito = " . (int)($Objeto->getDistrito())
            . " WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }

}