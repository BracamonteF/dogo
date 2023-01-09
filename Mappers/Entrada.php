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
        $this->nombreTabla = "movimiento";
        $this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        $this->nombreTablaMovimientoEntrada = "movimiento_entrada";
        $this->nombreTablaAutorizacionIngreso = "autorizacion_ingreso";
        $this->nombreTablaDistritoArticulo = "distrito_articulo";
        $this->nombreViewEntrada = "vw_movimiento_entrada";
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

    //Busca por ID desde la vista de la BD
    public function findEntradaById($id)
    {
        $this->query = "SELECT * "
            . " FROM {$this->nombreViewEntrada} "
            . " WHERE id = '{$id}' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC)[0];
    }

    public function findEntradaPeriodo($fechaDesde, $fechaHasta)
    {
        $this->query = "SELECT id, CAST(fecha_movimiento AS VARCHAR(10)) as fecha_movimiento, "
            . " numero_comprobante, derivado_total_comprobante, autorizacion_ingreso, razon_social, cuit_cuil, tipo_comprobante "
            . " FROM {$this->nombreViewEntrada} "
            . " WHERE fecha_movimiento >= '{$fechaDesde}' "
            . " AND fecha_movimiento <= '{$fechaHasta}' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function jsonEntradas($fechaDesde, $fechaHasta)
    {
        $Entradas = array();
        $EntradasPeriodo = $this->findEntradaPeriodo($fechaDesde, $fechaHasta);
        $MapperArtculos = new \Mappers\ArticuloMovimiento();

        $i = 0;
        foreach ($EntradasPeriodo as $Entrada) {

            $ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($Entrada["id"]);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Entrada["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Entrada["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Entrada["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];

                ++$j;
            }

            $Entradas["data"][$i] = $Entrada;
            ++$i;
        }

        return $Entradas;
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
            //INSERT tabla atorizacion_ingreso (contador)
            $this->query = "INSERT INTO {$this->nombreTablaAutorizacionIngreso} "
                . "VALUES ( "
                . "'" . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . "', "
                . 1 . ") "
                . "ON DUPLICATE KEY UPDATE "
                . "numero = numero + 1";

            $this->ejecutarQuery();

            //Retorna ultima autorizacion de ingreso de año indicado
            $this->query = "SELECT numero "
                . "FROM {$this->nombreTablaAutorizacionIngreso} Ai "
                . "WHERE Ai.anio = " . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4)." ";

            $this->resultset = $this->bdconexion->query($this->query);
            $ultimaAutorizacionIngreso = (int)$this->resultset->fetch_all(MYSQLI_ASSOC)[0]["numero"];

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
                . $ultimaAutorizacionIngreso . ", "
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
        return $ultimaAutorizacionIngreso;
    }

    function verificarComprobante($numero_comprobante, $fk_proveedor, $fk_tipo_comprobante)
    {

        $this->query = "SELECT Mov.*, Ent.* "
            . "FROM {$this->nombreTabla} Mov, {$this->nombreTablaMovimientoEntrada} Ent "
            . "WHERE Mov.id = Ent.fk_movimiento "
            . "AND Mov.numero_comprobante = {$numero_comprobante} "
            . "AND Ent.fk_proveedor = {$fk_proveedor} "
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
