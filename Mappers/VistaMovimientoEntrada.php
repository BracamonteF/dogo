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
            . " AND SUBSTRING(tipo_comprobante, 1, 4) = 'Movi' "
            . " AND estado = 'ACTIVO'";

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
            . " AND distrito = {$_SESSION['distrito']} "
            . " AND estado = 'ACTIVO' ";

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

    public function entradasPorRangoAutorizacionIngreso($numeroInicial, $numeroFinal)
    {
        $this->query = "SELECT id, fecha_movimiento, "
            . " numero_comprobante, CONCAT('$ ',derivado_total_comprobante) AS derivado_total_comprobante, orden_compra, autorizacion_ingreso, razon_social, tipo_comprobante "
            . " FROM {$this->nombreTabla} "
            . " WHERE autorizacion_ingreso >= '{$numeroInicial}' "
            . " AND autorizacion_ingreso <= '{$numeroFinal}' "
            . " AND distrito = '{$_SESSION['distrito']}' "
            . " AND estado = 'ACTIVO' "
            . " GROUP BY id "
            . " ORDER BY id ASC ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        $EntradasAutorizacionIngreso = $this->resultset->fetch_all(MYSQLI_ASSOC);

        $MapperArticulos = new \Mappers\ArticuloMovimiento();
        $ArticulosMovimientos = $MapperArticulos->findByRangoAutorizaciónIngreso($numeroInicial, $numeroFinal);
        $cantidadArticlosTotal = count($ArticulosMovimientos->fetch_all(MYSQLI_ASSOC));
        mysqli_data_seek($ArticulosMovimientos, 0);

        $Entradas = array();
        $i = 0;
        $contador = 1;


        foreach ($EntradasAutorizacionIngreso as $EntradaAutorizacionIngreso) {

            $Articulo = mysqli_fetch_row($ArticulosMovimientos); 
            
            $id = $Articulo[1];
            while ($id <= $EntradaAutorizacionIngreso['id'] && $i < $cantidadArticlosTotal) {

                $EntradaAutorizacionIngreso["articulos"][$i]["descripcion"] = $Articulo[3];
                $EntradaAutorizacionIngreso["articulos"][$i]["estado"] = $Articulo[2];
                $EntradaAutorizacionIngreso["articulos"][$i]["unidad_medida"] = $Articulo[9];
                $EntradaAutorizacionIngreso["articulos"][$i]["cantidad"] = $Articulo[5];
                $EntradaAutorizacionIngreso["articulos"][$i]["precio_unitario"] = $Articulo[6];
                $EntradaAutorizacionIngreso["articulos"][$i]["total_articulo"] = $Articulo[6] * $Articulo[5];

                $Articulo = mysqli_fetch_row($ArticulosMovimientos); 
                
                if($Articulo == null){
                    $i = $cantidadArticlosTotal;
                }else{
                    $id = $Articulo[1];
                }

                $contador++; 
                $i++; 
            }
            
            mysqli_data_seek($ArticulosMovimientos, $contador - 1); 

            $Entradas[] = $EntradaAutorizacionIngreso;
        }

        return $Entradas;
    }
}
