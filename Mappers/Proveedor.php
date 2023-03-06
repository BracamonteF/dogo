<?php

namespace Mappers;

/**
 * Mapper de la clase Proveedor
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Proveedor extends \Cruda\BDMapper implements \Cruda\MapperInterface {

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
               
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, " 
                . $this->bdconexion->escape_string($Objeto->getCuitCuil()) . ", "
                . "'{$this->bdconexion->escape_string($Objeto->getRazonSocial())}', "
                . (int)($Objeto->getCategoria()) . ", " 
                . (int)($Objeto->getExento()) . ", "
                . (int)($Objeto->getConvenio()) . ", "
                . (int)($Objeto->getIva()) . ", "
                . "'{$this->bdconexion->escape_string($Objeto->getIibb())}', "
                . "'{$this->bdconexion->escape_string($Objeto->getCbu())}', "
                . "'{$this->bdconexion->escape_string($Objeto->getBeneficiario())}'); ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

     /**
     * @param \modelo\Proveedor $Objeto
     */
    public function update($Objeto) {

        $this->query = "UPDATE {$this->nombreTabla} "
            . "SET cuit_cuil = {$this->bdconexion->escape_string($Objeto->getCuitCuil())} , "
            . "razon_social = '{$this->bdconexion->escape_string($Objeto->getRazonSocial())}', "
            . "categoria = " . (int)($Objeto->getCategoria()) . ", "
            . "exento = " . (int)($Objeto->getExento()) . ", "
            . "convenio = " . (int)($Objeto->getConvenio()) . ", "
            . "iva = " . (int)($Objeto->getIva()) . ", "
            . "iibb = '{$this->bdconexion->escape_string($Objeto->getIibb())}', "
            . "cbu = '{$this->bdconexion->escape_string($Objeto->getCbu())}' , "
            . "beneficiario = '{$this->bdconexion->escape_string($Objeto->getBeneficiario())}' "
            . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }

    public function findByDistrito() {

        $this->query = "SELECT proveedor.* FROM proveedor, distrito_proveedor WHERE distrito_proveedor.fk_proveedor = proveedor.id AND distrito_proveedor.fk_distrito = ". $_SESSION['distrito'];

        $this->resultset = $this->bdconexion->query($this->query);
        if(!$this->resultset){
            throw New \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

}

