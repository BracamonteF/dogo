<?php

namespace Mappers;

/**
 * Mapper de la clase Artículo
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Articulo extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "articulo";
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
     * @param \Modelo\Articulo $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getCuenta()) 
                . $this->bdconexion->escape_string($Objeto->getSubcuenta()) 
                . $this->bdconexion->escape_string($Objeto->getUnidadMedida())
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) 
                . $this->bdconexion->escape_string($Objeto->getNumerado()) 
                . $this->bdconexion->escape_string($Objeto->getFechaAlta()) 
                . $this->bdconexion->escape_string($Objeto->getResumen())
                . $this->bdconexion->escape_string($Objeto->getUbicacion()) . "')";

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

