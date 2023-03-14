<?php

namespace Mappers;

/**
 * Mapper de la clase MovimientoSalida
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class MovimientoSalida extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $nombreTablaMovimientoArticulo;
    var $nombreTablaMovimientoSalida;
    var $nombreTablaAutorizacionIngreso;
    var $nombreTablaDistritoArticulo;

    function __construct()
    {
        $this->nombreTabla = "movimiento";
        $this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        $this->nombreTablaMovimientoSalida = "movimiento_salida";
        $this->nombreTablaAutorizacionIngreso = "autorizacion_ingreso";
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

    public function delete($idObjeto)
    {
        return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\MovimientoSalida $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->bdconexion->autocommit(false);

        try {
            //INSERT tabla movimiento (supertipo)
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . (int)($Objeto->getNumeroComprobante()) . ", "
                . (int)($Objeto->getTipoComprobante()) . ", "
                . "'" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFechaMovimiento()) . "', "
                . "CURDATE())"; //Fecha real de carga

            $this->ejecutarQuery();

            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento salida
            $this->query = "INSERT INTO {$this->nombreTablaMovimientoSalida} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . $this->bdconexion->escape_string($Objeto->getDestino()) . ")";

            $this->ejecutarQuery();

            foreach ($Objeto->getArticulos_movimiento() as $articulo_movimiento) {

                //INSERT tabla movimiento_articulo
                $this->query = "INSERT INTO {$this->nombreTablaMovimientoArticulo} "
                    . "VALUES (NULL, "
                    . $idMovimientoCreado . ", "
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (int)($articulo_movimiento->getCantidad()) . ", "
                    . (int)($articulo_movimiento->getEstado()) . ", "
                    . (float)($articulo_movimiento->getPrecio_unitario()) . ", '"
                    . $this->bdconexion->escape_string($articulo_movimiento->getDescripcion()) . "')";

                $this->ejecutarQuery();


                //INSERT tabla distrito_articulo
                $this->query = "INSERT INTO {$this->nombreTablaDistritoArticulo} "
                    . "VALUES ("
                    . $_SESSION['distrito'] . ", "
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (int)($articulo_movimiento->getCantidad()) . ", "
                    . (int)($articulo_movimiento->getPrecio_unitario()) . ", "
                    . (int)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ") "
                    . "ON DUPLICATE KEY UPDATE "
                    . "derivado_stock = derivado_stock + {$articulo_movimiento->getCantidad()}, "
                    . "derivado_precio = {$articulo_movimiento->getPrecio_unitario()}, "
                    . "derivado_saldo = derivado_stock * derivado_precio";

                $this->ejecutarQuery();
            }
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $this->bdconexion->insert_id;
    }

    public function update($Objeto)
    {;
    }
}
