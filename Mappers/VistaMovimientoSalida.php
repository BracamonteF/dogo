<?php

namespace Mappers;

/**
 * Mapper de la clase VistaMovimientoSalida
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class VistaMovimientoSalida extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "vw_movimiento_salida";
        $this->nombreAtributoId = "id";

        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function jsonSalidas($destinosAInformar, $distrito, $fechaInicial = null, $fechaFinal = null)
    {
        // $salidasDestino = array();

        $MapperArticulos = new \Mappers\ArticuloMovimiento();
        $MapperDestinos = new \Mappers\Destino();
        $Salidas = array();
        //$Salida = array();
        $destinos = array();
        $ArrayFindAllDestinos = $MapperDestinos->findAllDescripcionCompleta();
        //$DestinoBuscado = "";
        //VERIFICACION PERIODO SELECCIONADO
        if (!isset($fechaInicial) || empty($fechaInicial)) {
            $fechaInicial = "2023-01-01 23:59:59";
        }
        if (!isset($fechaFinal) || empty($fechaFinal)) {

            $fechaFinal = date("Y-m-d");
        }


        foreach ($ArrayFindAllDestinos as $Destino) {
            if ($Destino["tipo"] == "AGENTE") {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / LEGAJO: " . $Destino["legajo"] . " - NOMBRE: " . $Destino["nombre"], "distrito" => $Destino["distrito"]);
            } else if ($Destino["tipo"] == "MOVIL") {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / LEGAJO: " . $Destino["legajo"] . " - DOMINIO: " . $Destino["dominio"], "distrito" => $Destino["distrito"]);
            } else {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / " . $Destino["descripcion"], "distrito" => $Destino["distrito"]);
            }
        }

        foreach ($destinosAInformar as $destinoAInformar) {
           

            $this->query = "SELECT * FROM " . $this->nombreTabla . ' WHERE destino = ' . $destinoAInformar . ' AND distrito = ' . $distrito . ' AND fecha_movimiento >= "' . $fechaInicial . '" AND fecha_movimiento <= "' . $fechaFinal . '" AND estado = "ACTIVO"';

            $this->resultset = $this->bdconexion->query($this->query);

            if (!$this->resultset) {
                throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
            }
            $salidasDestino = $this->resultset->fetch_all(MYSQLI_ASSOC);

            if (isset($salidasDestino) && !empty($salidasDestino)) {

                foreach ($destinos as $destino) {

                    if ($salidasDestino[0]["destino"] == $destino["id"] ) {

                        $Salida["destino"] = $destino["label"];
                        $DestinoBuscado = $destino["id"];
                    }
                }

                $j = 0;

                $Movimientos = array();
                foreach ($salidasDestino as $salidaDestino) {

                    $date = date_create($salidaDestino["fecha_movimiento"]);
                    $fecha = date_format($date, 'd-m-Y');

                    if ($DestinoBuscado == $salidaDestino["destino"]) {

                        $Movimientos["movimiento"][$j]["id"] = $salidaDestino["id"];
                        $Movimientos["movimiento"][$j]["fecha_movimiento"] = $fecha;
                        $Movimientos["movimiento"][$j]["numero_comprobante"] = $salidaDestino["numero_comprobante"];
                        $Movimientos["movimiento"][$j]["tipo_comprobante"] = $salidaDestino["tipo_comprobante"];
                        $Movimientos["movimiento"][$j]["total_comprobante"] = $salidaDestino["derivado_total_comprobante"];


                        $ArticulosMovimiento = $MapperArticulos->findByIdMovimiento($salidaDestino["id"]);

                        $i = 0;

                        foreach ($ArticulosMovimiento as $ArticuloSalida) {

                            $Movimientos["movimiento"][$j]["articulos"][$i]["descripcion"] = $ArticuloSalida["descripcion"];
                            $Movimientos["movimiento"][$j]["articulos"][$i]["cantidad"] = $ArticuloSalida["cantidad"];
                            $Movimientos["movimiento"][$j]["articulos"][$i]["precio_unitario"] = $ArticuloSalida["precio_unitario"];

                            $i++;
                        }
                        $j++;
                    }
                }
                $Salidas[] = $Salida + $Movimientos;
            }
        }

        return $Salidas;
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

            $ArticulosByMovimiento = $MapperArticulos->findArticuloSalidaByIdMovimientoAndTipoBien($Movimiento["id"], $tipoBien);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Movimiento["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Movimiento["detalle"][$j]["estado"] = $Articulo["estado"];
                $Movimiento["detalle"][$j]["unidad_medida"] = $Articulo["unidad_medida"];
                $Movimiento["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Movimiento["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];
                $Movimiento["detalle"][$j]["total_articulo"] = $Articulo["precio_unitario"]*$Articulo["cantidad"];

                ++$j;
            }
            $Movimiento["fecha_movimiento"] = substr($Movimiento["fecha_movimiento"], 0, 10);
            $Movimientos["data"][$i] = $Movimiento;
            ++$i;
        }

        return $Movimientos;
    }


    public function findById($id)
    {
        return parent::findById($id);
    }
}
