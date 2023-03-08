<?php

namespace Mappers;

/**
 * Mapper de la clase Contacto
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class DistritoProveedor extends \Cruda\BDMapper implements \Cruda\MapperInterface {

    function __construct() {
        $this->nombreTabla = "distrito_proveedor";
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
     * @param \Modelo\DistritoProveedor $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getProveedor()) 
                . $_SESSION["distrito"] 
                . $this->bdconexion->escape_string($Objeto->getDomicilio())
                . $this->bdconexion->escape_string($Objeto->getLocalidad()) 
                . $this->bdconexion->escape_string($Objeto->getTelefono()) 
                . $this->bdconexion->escape_string($Objeto->getEmail()) . "')";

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

    public function findByProveedor($id){   
        $this->query = "SELECT * FROM " .
        $this->nombreTabla .
        " WHERE fk_proveedor = " . $id;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_assoc();
    }
}

