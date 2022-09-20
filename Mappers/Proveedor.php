<?php

namespace Mappers;

/**
 * Mapper de la clase Proveedor
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Proveedor extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "proveedor";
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
     * @see CAST (int)((bool) Elmento) 
     * Valida los elementos checkbox como booleanos, y los convierte a 0 o 1.
     * 
     * @param \Modelo\Proveedor $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        var_dump($Objeto);
        die;
               
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, " 
                . $this->bdconexion->escape_string($Objeto->getCuitCuil()) . ", "
                . "'{$this->bdconexion->escape_string($Objeto->getRazonSocial())}', "
                . (int)($Objeto->getCategoria()) . ", " 
                . (int)($Objeto->getExento()) . ", "
                . (int)($Objeto->getConvenio()) . ", "
                . (int)($Objeto->getIva()) . ", "
                . "'{$this->bdconexion->escape_string($Objeto->getIibb())}', "
                . $this->bdconexion->escape_string($Objeto->getCbu()) . ", "
                . "'{$this->bdconexion->escape_string($Objeto->getBeneficiario())}')";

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

