<?php

namespace Mappers;

/**
 * Mapper de la clase MovimientoSalida
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class MovimientoSalida extends \Cruda\BDMapper implements \Cruda\MapperInterface {

var $nombreTablaMovimiento;
var $nombreViewSalida;

    function __construct() {
        $this->nombreTabla = "movimiento_salida";
        $this->nombreTablaMovimiento = "movimiento";
        //$this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        //$this->nombreTablaMovimientoSalida = "movimiento_salida";
        //$this->nombreTablaDistritoArticulo = "distrito_articulo";
        $this->nombreViewSalida = "vw_movimiento_salida";
        $this->nombreAtributoId = "id";

        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null) {
        return parent::findAll($filtrosBusqueda);
    }

    public function findById($id) {
        return parent::findById($id);
    }

    public function delete($idObjeto) {
       return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\MovimientoSalida $Objeto
     * @return Int 
     */
    public function insert($Objeto) {
        
        $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '" 
                . $this->bdconexion->escape_string($Objeto->getMovimiento()) 
                . $this->bdconexion->escape_string($Objeto->getDestino()) . "')";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    public function update($Objeto) {
        ;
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
            . "FROM {$this->nombreTablaMovimiento} Mov, {$this->nombreTabla} Sal "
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



}

