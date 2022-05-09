<?php

namespace Mappers;

/**
 * Mapper de la clase Permiso
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Permiso extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "PERMISO";
        $this->nombreAtributoId = "idpermiso";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null) {
        parent::findAll($filtrosBusqueda);
    }

    public function findById($id) {
        parent::findById($id);
    }

    public function delete($idObjeto) {
        parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\Permiso $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getNombre()) . "')";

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
