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

    public function jsonSalidas($destinosAInformar, $distrito)
    {
        $salidasDestino = array();
        $MapperArticulos = new \Mappers\ArticuloMovimiento();
        $MapperDestinos = new \Mappers\Destino();

        $ArrayFindAllDestinos = $MapperDestinos->findAllDescripcionCompleta();

        $destinos = array();
        $Movimientos = array();

        foreach ($ArrayFindAllDestinos as $Destino) {
            if ($Destino["tipo"] == "AGENTE") {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / LEGAJO: " . $Destino["legajo"] . " - NOMBRE: " . $Destino["nombre"], "distrito" => $Destino["distrito"]);
            } else if ($Destino["tipo"] == "MOVIL") {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / LEGAJO: " . $Destino["legajo"] . " - DOMINIO: " . $Destino["dominio"], "distrito" => $Destino["distrito"]);
            } else {
                $destinos[] =  array("id" => $Destino["id"], "label" => $Destino["tipo"] . " / " . $Destino["descripcion"], "distrito" => $Destino["distrito"]);
            }
        }

        $i = 0;
        foreach ($destinosAInformar as $destinoAInformar) {

            $this->query = "SELECT * FROM " . $this->nombreTabla . ' WHERE destino = ' . $destinoAInformar . ' AND distrito = ' . $distrito;

            $this->resultset = $this->bdconexion->query($this->query);

            if (!$this->resultset) {
                throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
            }
            $salidasDestino = $this->resultset->fetch_all(MYSQLI_ASSOC);

            if (isset($salidasDestino) && !empty($salidasDestino)) {
                $j = 0;
                foreach ($destinos as $destino) {
                    if ($salidasDestino[$j]["destino"] == $destino["id"] && $destino["distrito"] == $distrito) {
                        $Salida["destino"] = $destino["label"];
                        $DestinoBuscado = $destino["id"];
                    }
                }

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

                        $k = 0;
                        foreach ($ArticulosMovimiento as $ArticuloSalida) {
                            $Movimientos["movimiento"][$j]["articulos"][$k]["descripcion"] = $ArticuloSalida["descripcion"];
                            $Movimientos["movimiento"][$j]["articulos"][$k]["cantidad"] = $ArticuloSalida["cantidad"];
                            $Movimientos["movimiento"][$j]["articulos"][$k]["precio_unitario"] = $ArticuloSalida["precio_unitario"];

                            $k++;
                        }
                        $j++;
                    }
                }
                $Salidas[] = $Salida + $Movimientos;
                $i++;
            }
        }


        //$Salidas[];
        $Entradas = array();
        /* $EntradasPeriodo = $this->findEntradaPeriodo($fechaDesde, $fechaHasta);
        $MapperArticulos = new \Mappers\ArticuloMovimiento();

        $i = 0;
        foreach ($EntradasPeriodo as $Entrada) {

            $ArticulosByMovimiento = $MapperArticulos->findByIdMovimiento($Entrada["id"]);

            $j = 0;
            foreach ($ArticulosByMovimiento as $Articulo) {

                $Entrada["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
                $Entrada["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
                $Entrada["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];

                ++$j;
            }

            $Entradas["data"][$i] = $Entrada;
            ++$i;
        }*/


        return $Salidas;
    }

    public function findById($id)
    {
        return parent::findById($id);
    }
}
