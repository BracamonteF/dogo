<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Entrada
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Entrada extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTablaMovimiento = "movimiento";
        $this->nombreTablaMovimientoArticulo = "movmiento_articulo";
        $this->nombreTablaMovimientoEntrada = "movmiento_entrada";
        $this->nombreTablaDistritoArticulo = "distrito_articulo";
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
     * @param \Modelo\Entrada $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {
        $this->bdconexion->autocommit(false);

        try {
            //INSERT tabla movimiento (supertipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimiento} "
                . "VALUES (NULL, "
                . (int)($Objeto->getNumero_comprobante()) . ", "
                . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . (int)($Objeto->getFecha_movimiento()) . ", "
                . "CURDATE())"; //Fecha real de carga

            $this->ejecutarQuery();

            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento_articulo
            $this->query = "INSERT INTO {$this->nombreTablaMovimientoArticulo} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFk_articulo()) . ", "
                . (int)($Objeto->getCantidad()) . ", "
                . (int)($Objeto->getEstado()) . ", "
                . (float)($Objeto->getPrecio_unitario()) . ", "
                . "'" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "')";

            $this->ejecutarQuery();

            //INSERT tabla movimiento_entrada (subtipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimientoEntrada} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFk_area_solicita()) . ", "
                . (int)($Objeto->getfk_distrito_recepcion()) . ", "
                . (int)($Objeto->getfk_proveedor()) . ", "
                . (int)($Objeto->getNumero_orden_compra()) . ", "
                . (int)($Objeto->getAnio_orden_compra()) . ", "
                . "NULL)"; //Atributo derivado derivado_total_comprobante

            $this->ejecutarQuery();

            //INSERT tabla distrito_articulo
            $this->query = "INSERT INTO {$this->nombreTablaDistritoArticulo} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFk_distrito()) . ", "
                . (int)($Objeto->getFk_articulo()) . ", "
                . "NULL, " //Atributo derivado derivado_stock 
                . "NULL, " //Atributo derivado derivado_precio
                . "NULL)"; //Atributo derivado derivado_saldo

            $this->ejecutarQuery();
        } catch (\Exception $ex) {

            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $idMovimientoCreado;
    }

    function verificarComprobante($numero_comprobante, $fk_proveedor, $fk_tipo_comprobante)
    {

        $this->query = "SELECT * FROM {$this->nombreTablaMovimiento} "
            . "WHERE numero_comprobante = {$numero_comprobante} ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return (bool) $this->resultset->num_rows;
    }

    /**
     * @return array 
     */
    function findNomencladorById($idNomenclador)
    {
        $MapperNomenclador = new \Mappers\Nomenclador();
        return $MapperNomenclador->findById($idNomenclador);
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
