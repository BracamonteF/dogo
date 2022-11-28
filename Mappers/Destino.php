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

    const DESTINO = 1; 
    const DISTRITO = 2; 
    const AREA = 3; 
    const OBRA = 4; 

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
                . (int)($Objeto->getTipo()) . ")";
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