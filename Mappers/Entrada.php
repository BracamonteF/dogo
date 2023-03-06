<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Entrada
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Entrada extends \Cruda\BDMapper implements \Cruda\MapperInterface
{
    var $nombreTablaMovimientoArticulo;
    var $nombreTablaMovimientoEntrada;
    var $nombreTablaAutorizacionIngreso;
    var $nombreTablaDistritoArticulo;
    var $nombreViewEntrada;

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
                . "WHERE Ai.anio = " . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . " ";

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
                    . "VALUES ("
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

    public function deleteArticulo($idMovimiento, $idArticulo, $distrito, $stock)
    {
        $this->bdconexion->autocommit(false);
        $eliminado = "";

        try {
            //VERIFICA que e stock sea suficiente para no generar negativo al decrementar
            $this->query = "SELECT * FROM distrito_articulo "
                . "WHERE distrito_articulo.fk_articulo = " . $idArticulo . " AND distrito_articulo.fk_distrito = " . $distrito . " AND distrito_articulo.derivado_stock >= " . $stock;

            $this->resultset = $this->bdconexion->query($this->query);
            $stockExistente = $this->resultset->fetch_assoc();

            if ($stockExistente) {
                //DELET tabla movimiento_articulo 
                $this->query = "DELETE FROM movimiento_articulo "
                    . "WHERE fk_movimiento = {$idMovimiento} AND fk_articulo = {$idArticulo}";

                $this->ejecutarQuery();

                //UPDATE tabla distrito_articulo (modifica stock)
                $this->query = "UPDATE distrito_articulo SET "
                    . "derivado_stock = " . $stockExistente['derivado_stock'] - $stock . " "
                    . "WHERE fk_distrito = {$distrito} AND fk_articulo = {$idArticulo}";

                $this->ejecutarQuery();

                $eliminado = "eliminado";
            } else {
                $eliminado = "sin stock";
            }
        } catch (\Exception $ex) {
            $eliminado = "error BD";
            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $eliminado;
    }

    /**
     * 
     * @param \Modelo\Entrada $Objeto
     * @param string $IdMovimientoEntrada
     * @return Int 
     */
    public function update($Objeto)
    {

        $this->bdconexion->autocommit(false);

        try {
            $editado = true;
/*
            //UPDATE tabla movimiento (supertipo)
            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "numero_comprobante = " . (int)($Objeto->getNumero_comprobante()) . ", "
                . "fk_tipo_comprobante = " . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . "fecha_movimiento = '" . "'" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //UPDATE tabla movimiento_entrada (subtipo)

            $MapperMovimientoEntrada = new \Mappers\MovimientoEntrada();

            $IdMovimientoEntrada = $MapperMovimientoEntrada->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "UPDATE {$this->nombreTablaMovimientoEntrada} SET "
                . "fk_proveedor = " . (int)($Objeto->getfk_proveedor()) . ", "
                . "numero_orden_compra = " . (int)($Objeto->getNumero_orden_compra()) . ", "
                . "anio_orden_compra = " . (int)($Objeto->getAnio_orden_compra()) . ", "
                . "derivado_total_comprobante = '" . (float)($Objeto->getTotal_comprobante()) . " "
                . "WHERE {$this->nombreAtributoId} = {$IdMovimientoEntrada}";

            $this->ejecutarQuery();*/


            foreach ($Objeto->getArticulos_movimiento() as $articuloNuevo) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A EDITAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                //FLAG QUE DEFINE SI EL ARTICULO DEL MOVIMIENTO EDITADO ES NUEVO O EXISTENTE
                $nuevo = true;
               
                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloNuevo['fk_articulo'] == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        if ($articuloNuevo['cantidad'] < $articuloExistente['cantidad']) {

                            //VERIFICAR STOCK 
                            $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDistritoArticulo} DA "
                                . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['id'];

                            $this->resultset = $this->bdconexion->query($this->query);
                            $stockArticulo = $this->resultset->fetch_all(MYSQLI_ASSOC);

                            if ($stockArticulo >= $articuloNuevo['cantidad']) {
                                //HACER UPDATE DEL ARTICULO (NO HAY STOCK NEGATIVO)
                                $this->query = "UPDATE {$this->nombreTablaMovimientoArticulo} SET "

                                    . "fk_unidad_medida = " . (int)($Objeto->getFk_area_solicita()) . ", "
                                    . "descripcion = '" . (int)($Objeto->getfk_distrito_recepcion()) . ", "
                                    . "numerado = " . (int)($Objeto->getfk_proveedor()) . ", "
                                    . "fecha_alta = " . (int)($Objeto->getNumero_orden_compra()) . ", "
                                    . "resumen = " . (int)($Objeto->getAnio_orden_compra()) . ", "
                                    . "ubicacion = '" . (float)($Objeto->getTotal_comprobante()) . " "
                                    . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";
                            } else {
                                //ENVIAR MENSAJE DE STOCK INSUFICIENTE (HAY STOCK NEGATIVO)
                            }
                        } else if ($articuloNuevo['cantidad'] > $articuloExistente['cantidad']) {

                            //COLOCAR TRANSACCION______________________>>>>> CON TRY CATCH

                            //HACER UPDATE DE MOVIMIENTO_ARTICULO 
                            $this->query = "UPDATE {$this->nombreTablaMovimientoArticulo} SET "

                                . "fk_unidad_medida = " . (int)($Objeto->getFk_area_solicita()) . ", "
                                . "descripcion = '" . (int)($Objeto->getfk_distrito_recepcion()) . ", "
                                . "numerado = " . (int)($Objeto->getfk_proveedor()) . ", "
                                . "fecha_alta = " . (int)($Objeto->getNumero_orden_compra()) . ", "
                                . "resumen = " . (int)($Objeto->getAnio_orden_compra()) . ", "
                                . "ubicacion = '" . (float)($Objeto->getTotal_comprobante()) . " "
                                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

                            //HACER UPDATE DISTRITO_ARTICULO (Incrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDistritoArticulo} SET "

                                . "fk_unidad_medida = " . (int)($Objeto->getFk_area_solicita()) . ", "
                                . "descripcion = '" . (int)($Objeto->getfk_distrito_recepcion()) . ", "
                                . "numerado = " . (int)($Objeto->getfk_proveedor()) . ", "
                                . "fecha_alta = " . (int)($Objeto->getNumero_orden_compra()) . ", "
                                . "resumen = " . (int)($Objeto->getAnio_orden_compra()) . ", "
                                . "ubicacion = '" . (float)($Objeto->getTotal_comprobante()) . " "
                                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";
                        }

                        $nuevo = false;
                    }
                }

                if ($nuevo) {
                    //COLOCAR TRANSACCION______________________>>>>> CON TRY CATCH

                    //HACER INSERT DE MOVIMIENTO_ARTICULO 
                    $this->query = "INSERT INTO {$this->nombreTablaMovimientoArticulo} "
                        . "VALUES (NULL, "
                        . (int)($Objeto->getId()) . ", "
                        . (int)($articulo_movimiento->getFk_articulo()) . ", "
                        . (int)($articulo_movimiento->getCantidad()) . ", "
                        . (int)($articulo_movimiento->getEstado()) . ", "
                        . (float)($articulo_movimiento->getPrecio_unitario()) . ", '"
                        . $this->bdconexion->escape_string($articulo_movimiento->getDescripcion()) . "')";

                    $this->ejecutarQuery();

                    //HACER INSERT DE DISTRITO_ARTICULO UPDATE SI YA EXISTE
                    $this->query = "INSERT INTO {$this->nombreTablaDistritoArticulo} "
                        . "VALUES ("
                        . (int)($Objeto->getFk_distrito()) . ", "
                        . (int)($articulo_movimiento->getFk_articulo()) . ", "
                        . (int)($articulo_movimiento->getCantidad()) . ", "
                        . (int)($articulo_movimiento->getPrecio_unitario()) . ", "
                        . (int)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ") ";

                    $this->ejecutarQuery();
                }
            }
        } catch (\Exception $ex) {
            $editado = false;
            $this->bdconexion->rollback();
            throw $ex;
        } finally {
            $this->bdconexion->commit();
            $this->bdconexion->autocommit(true);
            return $editado;
        }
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
