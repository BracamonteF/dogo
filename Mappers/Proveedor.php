<?php

namespace Mappers;

/**
 * Mapper de la clase Proveedor
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Proveedor extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    protected $tablaDistritoProvedor;

    function __construct()
    {
        $this->nombreTabla = "proveedor";
        $this->tablaDistritoProvedor = "distrito_proveedor";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function findById($id)
    {
        return parent::findById($id);
    }

    public function delete($idObjeto)
    {
        $this->bdconexion->autocommit(false);
        $this->bdconexion->begin_transaction();

        $this->query = "DELETE FROM {$this->nombreTabla} "
            . "WHERE {$this->nombreAtributoId} = {$idObjeto}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }

        $this->query = "DELETE FROM {$this->tablaDistritoProvedor} "
            . "WHERE fk_proveedor = {$idObjeto}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);



        return true;
    }

    /**
     * @see CAST (int)((bool) Elmento) 
     * Valida los elementos checkbox como booleanos, y los convierte a 0 o 1.
     * 
     * @param \Modelo\Proveedor $Proveedor
     * @param \Modelo\DistritoProveedor $DistritoProveedor
     * @return Int 
     */
    public function insertCombo($Proveedor, $DistritoProveedor)
    {

        $this->bdconexion->autocommit(false);
        $this->bdconexion->begin_transaction();

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, "
            . $this->bdconexion->escape_string($Proveedor->getCuitCuil()) . ", "
            . "'{$this->bdconexion->escape_string($Proveedor->getRazonSocial())}', "
            . (int)($Proveedor->getCategoria()) . ", "
            . (int)($Proveedor->getExento()) . ", "
            . (int)($Proveedor->getConvenio()) . ", "
            . (int)($Proveedor->getIva()) . ", "
            . "'{$this->bdconexion->escape_string($Proveedor->getIibb())}', "
            . "'{$this->bdconexion->escape_string($Proveedor->getCbu())}', "
            . "'{$this->bdconexion->escape_string($Proveedor->getBeneficiario())}'); ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }

        $idProveedorCreado = $this->bdconexion->insert_id;

        $this->query = "INSERT INTO {$this->tablaDistritoProvedor} "
            . "VALUES (NULL, "
            . $idProveedorCreado . ", "
            . $_SESSION["distrito"] . ", "
            . "'{$this->bdconexion->escape_string($DistritoProveedor->getDomicilio())}', "
            . "'{$this->bdconexion->escape_string($DistritoProveedor->getLocalidad())}', "
            . (int)($DistritoProveedor->getTelefono()) . ", "
            . "'{$this->bdconexion->escape_string($DistritoProveedor->getEmail())}'); ";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);

        return $idProveedorCreado;
    }

    /**
     * @param \modelo\Proveedor $Proveedor
     * @param \modelo\DistritoProveedor $DistritoProveedor
     */
    public function updateCombo($Proveedor, $DistritoProveedor)
    {

        $this->bdconexion->autocommit(false);
        $this->bdconexion->begin_transaction();

        $this->query = "UPDATE {$this->nombreTabla} "
            . "SET cuit_cuil = " . (int)($Proveedor->getCuitCuil()) . ", "
            . "razon_social = '{$this->bdconexion->escape_string($Proveedor->getRazonSocial())}', "
            . "categoria = " . (int)($Proveedor->getCategoria()) . ", "
            . "exento = " . (int)($Proveedor->getExento()) . ", "
            . "convenio = " . (int)($Proveedor->getConvenio()) . ", "
            . "iva = " . (int)($Proveedor->getIva()) . ", "
            . "iibb = '{$this->bdconexion->escape_string($Proveedor->getIibb())}', "
            . "cbu = '{$this->bdconexion->escape_string($Proveedor->getCbu())}' , "
            . "beneficiario = '{$this->bdconexion->escape_string($Proveedor->getBeneficiario())}' "
            . "WHERE {$this->nombreAtributoId} = {$Proveedor->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }

        $this->query = "UPDATE {$this->tablaDistritoProvedor} "
            . "SET localidad = '{$this->bdconexion->escape_string($DistritoProveedor->getLocalidad())}' , "
            . "domicilio = '{$this->bdconexion->escape_string($DistritoProveedor->getDomicilio())}', "
            . "telefono = " . (int)($DistritoProveedor->getTelefono()) . ", "
            . "email = '{$this->bdconexion->escape_string($DistritoProveedor->getEmail())}' "
            . "WHERE {$this->nombreAtributoId} = {$Proveedor->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
            $this->bdconexion->rollback();
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);

        return true;
    }


    public function findByDistrito()
    {

        $this->query = "SELECT proveedor.* FROM proveedor, distrito_proveedor WHERE distrito_proveedor.fk_proveedor = proveedor.id AND distrito_proveedor.fk_distrito = " . $_SESSION['distrito'];

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }
}
