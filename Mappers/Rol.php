<?php

namespace Mappers;

/**
 * Mapper de la clase Permiso
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Rol extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {

        $this->nombreTabla = "ROL";
        $this->nombreAtributoId = "idpermiso";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null) {
        return parent::findAll($filtrosBusqueda);
    }

    public function findById($id) {
        return parent::findById($id);
    }

    /**
     * 
     * @param Int $idObjeto
     * 
     * Este método sobrescribe el método delete de la superclase, que solo elimina el registro en una tabla específica.
     * Ello es necesario debido a la referencia existente en la tabla ROL_PERMISO.
     * 
     * Algoritmo: 
     * 1. delete from ROL_PERMISO;
     * 2. delete from ROL;
     * 
     * Nota 1: Si la FK se implementa con DELETE en CASCADA, este código es innecesario.
     * Nota 2: Esta implementación se optimiza con una transaction sin auto_commit.
     * 
     */
    public function delete($idObjeto) {

        $this->query = "DELETE FROM ROL_PERMISO "
                . "WHERE WHERE idrol = {$idObjeto}";

        try {
            $this->ejecutarQuery();
            
            parent::delete($idObjeto);
            
        } catch (Exception $ex) {
            throw $ex;
        }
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

    public function findPermisos($idRol) {

        $this->query = "SELECT P.* "
                . "FROM ROL_PERMISO rp "
                . "JOIN PERMISO p ON (rp.idpermiso = p.idpermiso) "
                . "WHERE idrol = {$idRol}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->resultset->fetch_assoc();
    }

}
