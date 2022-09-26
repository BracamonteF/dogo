<?php

namespace Mappers;

use Uargflow\BDConexion;

/**
 * Mapper de la clase Artículo
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Articulo extends \Uargflow\BDMapper implements \Uargflow\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "articulo";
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

    /**
     * 
     * @param \Modelo\Articulo $Objeto
     * @return Int 
     */
    public function insert($Objeto, $codigoBarra = null)
    {
        $this->bdconexion->autocommit(false);

        try {

            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . (int)($Objeto->getFk_cuenta()) . ", "
                . (int)($Objeto->getFk_subcuenta()) . ", "
                . (int)($Objeto->getFk_unidadMedida()) . ", '"
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "', "
                . (int)($Objeto->getNumerado()) . ", "
                . "CURDATE(), "
                . (int)($Objeto->getResumen()) . ", '"
                . $this->bdconexion->escape_string($Objeto->getUbicacion()) . "')";

            $this->ejecutarQuery();

            $idArticuloCreado = $this->bdconexion->insert_id;

            /**
             * @todo [26/09/22] validar campo de formulario en blanco 
             */
            if ((bool)$codigoBarra == null) {
                $this->bdconexion->commit();
                return $idArticuloCreado;
            }

            $this->query = "INSERT INTO articulo_barras "
                . "VALUES (NULL, "
                . $idArticuloCreado . ", "
                . "'" . $this->bdconexion->escape_string($codigoBarra) . "')";

            $this->ejecutarQuery();
        } catch (\Exception $ex) {

            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $idArticuloCreado;
    }

    /**
     * 
     * @param \Modelo\Articulo $Objeto
     *
     */
    public function update($Objeto)
    {

        $this->query = "UPDATE {$this->nombreTabla} SET "
            . "fk_cuenta = " . (int)($Objeto->getFk_cuenta()) . ", "
            . "fk_subcuenta = " . (int)($Objeto->getFk_subcuenta()) . ", "
            . "fk_unidad_medida = " . (int)($Objeto->getFk_unidadMedida()) . ", '"
            . "descripcion = '" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "', "
            . "numerado = " . (int)($Objeto->getNumerado()) . ", "
            . "resumen = " . (int)($Objeto->getResumen()) . ", '"
            . "ubicacion = '" . $this->bdconexion->escape_string($Objeto->getUbicacion()) . "' "
            . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";


        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
        return true;
    }

    /**
     * @return array 
     */
    function findCuentaById($idCuenta)
    {
        $MapperCuenta = new \Mappers\Cuenta();
        return $MapperCuenta->findById($idCuenta);
    }

    /**
     * @return array 
     */
    function findSubcuentaById($idSubcuenta)
    {
        $MapperSubcuenta = new \Mappers\Subcuenta();
        return $MapperSubcuenta->findById($idSubcuenta);
    }

    /**
     * @return array 
     */
    function findUnidadMedidaById($idUnidadMedida)
    {
        $MapperUnidadMedida = new \Mappers\UnidadMedida();
        return $MapperUnidadMedida->findById($idUnidadMedida);
    }
}
