<?php

namespace Mappers;

/**
 * Mapper de la clase VistaEntradaSalidaMovimentoBien
 * @author Victor Valentin 
 */
class VistaMovimientoEntrada extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "vw_movimiento_entrada_nueva";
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

    public function movimientoPorRangoMovimientoBienes($movimientoInicial, $movimientoFinal, $tipoBien)
    {
        $this->query = "SELECT * FROM {$this->nombreTabla} "
            . " WHERE numero_comprobante >= {$movimientoInicial} "
            . " AND numero_comprobante <= {$movimientoFinal} "
            . " AND distrito = {$_SESSION['distrito']} "
            . " AND SUBSTRING(tipo_comprobante, 1, 4) = 'Movi' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        $MovimientoBienes = $this->resultset->fetch_all(MYSQLI_ASSOC);
        $MapperArticulos = new \Mappers\ArticuloMovimiento();
        $Movimientos = array();

        $i = 0;
        foreach ($MovimientoBienes as $Movimiento) {

            $ArticulosByMovimiento = $MapperArticulos->findArticuloEntradaByIdMovimientoAndTipoBien($Movimiento["id"], $tipoBien);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Movimiento["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Movimiento["detalle"][$j]["estado"] = $Articulo["estado"];
                $Movimiento["detalle"][$j]["unidad_medida"] = $Articulo["unidad_medida"];
                $Movimiento["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Movimiento["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];
                $Movimiento["detalle"][$j]["total_articulo"] = $Articulo["precio_unitario"] * $Articulo["cantidad"];

                ++$j;
            }
            $Movimiento["fecha_movimiento"] = substr($Movimiento["fecha_movimiento"], 0, 10);
            $Movimientos["data"][$i] = $Movimiento;
            ++$i;
        }

        return $Movimientos;
    }

    public function movimientoPorOrdenCompra($numeroOrden, $anoOrden)
    {
        $this->query = "SELECT * FROM {$this->nombreTabla} "
            . " WHERE SUBSTRING_INDEX(orden_compra, ' ',1) = '{$numeroOrden}' "
            . " AND SUBSTRING_INDEX(orden_compra, ' ',-1) = '({$anoOrden})' "
            . " AND distrito = {$_SESSION['distrito']} ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        $MovimientoBienes = $this->resultset->fetch_all(MYSQLI_ASSOC);
        $MapperArticulos = new \Mappers\ArticuloMovimiento();
        $Movimientos = array();

        $i = 0;
        foreach ($MovimientoBienes as $Movimiento) {

            $ArticulosByMovimiento = $MapperArticulos->findArticuloEntradaByIdMovimiento($Movimiento["id"]);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Movimiento["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Movimiento["detalle"][$j]["estado"] = $Articulo["estado"];
                $Movimiento["detalle"][$j]["unidad_medida"] = $Articulo["unidad_medida"];
                $Movimiento["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Movimiento["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];
                $Movimiento["detalle"][$j]["total_articulo"] = $Articulo["precio_unitario"] * $Articulo["cantidad"];

                ++$j;
            }
            $Movimiento["fecha_movimiento"] = substr($Movimiento["fecha_movimiento"], 0, 10);
            $Movimientos["data"][$i] = $Movimiento;
            ++$i;
        }
 
        return $Movimientos;
    }
}
