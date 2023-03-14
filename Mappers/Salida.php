<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Salida
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Salida extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $nombreViewSalida;

    function __construct()
    {
        $this->nombreTabla = "movimiento";
        //$this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        //$this->nombreTablaMovimientoSalida = "movimiento_salida";
        //$this->nombreTablaDistritoArticulo = "distrito_articulo";
        $this->nombreViewSalida = "vw_movimiento_salida";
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
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . (int)($Objeto->getNumero_comprobante()) . ", "
                . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . "'" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()) . "', "
                . "CURDATE())"; //Fecha real de carga

            $this->ejecutarQuery();

            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento_entrada (subtipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimientoEntrada} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFk_area_solicita()) . ", "
                . (int)($Objeto->getfk_distrito_recepcion()) . ", "
                . (int)($Objeto->getfk_proveedor()) . ", "
                . (int)($Objeto->getNumero_orden_compra()) . ", "
                . (int)($Objeto->getAnio_orden_compra()) . ", "
                . (float)($Objeto->getTotal_comprobante()) . ")"; //Atributo derivado derivado_total_comprobante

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
                    . "VALUES (NULL, "
                    . (int)($Objeto->getFk_distrito()) . ", "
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
        return $idMovimientoCreado;
    }

    public function findSalidaPeriodo($fechaDesde, $fechaHasta)
    {
        $this->query = "SELECT id, CAST(fecha_movimiento AS VARCHAR(10)) as fecha_movimiento, "
            . " numero_comprobante, derivado_total_comprobante, tipo_comprobante "
            . " FROM {$this->nombreViewSalida} "
            . " WHERE fecha_movimiento >= '{$fechaDesde}' "
            . " AND fecha_movimiento <= '{$fechaHasta}' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function jsonSalidas($fechaDesde, $fechaHasta)
    {
        $Salidas = array();
        $SalidasPeriodo = $this->findSalidaPeriodo($fechaDesde, $fechaHasta);
        $MapperArtculos = new \Mappers\ArticuloMovimiento();

        $i = 0;
        foreach ($SalidasPeriodo as $Salida) {

            $ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($Salida["id"]);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Salida["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Salida["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Salida["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];

                ++$j;
            }

            $Salidas["data"][$i] = $Salida;
            ++$i;
        }

        return $Salidas;
    }


    function verificarComprobante($numero_comprobante, $fk_tipo_comprobante)
    {

        $this->query = "SELECT Mov.*, Sal.* "
            . "FROM {$this->nombreTabla} Mov, {$this->nombreTablaMovimientoSalida} Sal "
            . "WHERE Mov.id = Sal.fk_movimiento "
            . "AND Mov.numero_comprobante = {$numero_comprobante} "
            . "AND Mov.fk_tipo_comprobante = {$fk_tipo_comprobante} ";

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
