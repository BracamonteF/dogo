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
                . $Objeto->getNumero_Comprobante() . ", "
                . (int)(0) . ", "
                . "'" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFechaMovimiento()) . "', "
                . "CURDATE())"; //Fecha real de carga

            $this->ejecutarQuery();
            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento salida
            $this->query = "INSERT INTO {$this->nombreTablaMovimientoSalida} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFkSolicitante()) . ", "
                . (int)($Objeto->getDestino()) . ", "
                . (int)($Objeto->getTotal_comprobante()) . ")";

            $this->ejecutarQuery();
            foreach ($Objeto->getArticulos_movimiento() as $articulo_movimiento) {
                
                //VERIFICAR FECHA ULTIMO INGRESO ELEMENTOS
                $this->query = "SELECT MAX(fecha_movimiento) AS fecha  FROM movimiento "
                    . "INNER JOIN movimiento_salida ON movimiento_salida.fk_movimiento = movimiento.id "
                    . "INNER JOIN movimiento_articulo ON movimiento_salida.fk_movimiento = movimiento_articulo.fk_movimiento "
                    . "WHERE movimiento_articulo.fk_articulo = {$articulo_movimiento->getFk_articulo()}";

                $this->resultset = $this->bdconexion->query($this->query);
                $fechaUltimaSalida = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]['fecha'];
                
                $MapperDistritoArticulo = new \Mappers\DistritoArticulo();
                $DistritoArticulo = new \Modelo\DistritoArticulo($MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $articulo_movimiento->getFk_articulo()));

                $precio_definitivo = ($Objeto->getFechaMovimiento() >= $fechaUltimaSalida) ? $articulo_movimiento->getPrecio_unitario() : $DistritoArticulo->getDerivado_precio();
                echo $Objeto->getFechaMovimiento() . "   ---   ";
                echo $fechaUltimaSalida . "   ---   ";
                echo $precio_definitivo;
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
                    . (int)($precio_definitivo) . ", "
                    . (int)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ") "
                    . "ON DUPLICATE KEY UPDATE "
                    . "derivado_stock = derivado_stock - {$articulo_movimiento->getCantidad()}, "
                    . "derivado_precio = {$precio_definitivo}, "
                    . "derivado_saldo = derivado_stock * derivado_precio";

                $this->ejecutarQuery();
            }
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
            echo $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $this->bdconexion->insert_id;
    }

        /**
     * 
     * @param \Modelo\MovimientoSalida $Objeto
     * @return Int 
     */

    public function update($Objeto)
    {
        $this->bdconexion->autocommit(false);

        try {
            $editado = true;
                    
            //UPDATE tabla movimiento (supertipo)
            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "numero_comprobante = " . (int)($Objeto->getNumero_comprobante()) . ", "
                . "fk_tipo_comprobante = " . (int)(0) . ", "
                . "fecha_movimiento = '" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFechaMovimiento()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //UPDATE tabla movimiento_salida (subtipo)

            $MapperMovimientoSalida = new \Mappers\MovimientoEntrada();
            $IdMovimientoSalida = $MapperMovimientoSalida->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "UPDATE {$this->nombreTablaMovimientoSalida} SET "
                . "fk_solicitante = " . (int)($Objeto->getFkSolicitante()) . ", "
                . "fk_destino = " . (int)($Objeto->getDestino()) . ", "
                . "derivado_total_comprobante = " . (float)($Objeto->getTotal_comprobante()) . " "
                . "WHERE {$this->nombreAtributoId} = {$IdMovimientoSalida}";

            $this->ejecutarQuery();

            foreach ($Objeto->getArticulos_movimiento() as $articuloNuevo) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A EDITAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} AS MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                //FLAG QUE DEFINE SI EL ARTICULO DEL MOVIMIENTO EDITADO ES NUEVO O EXISTENTE
                $nuevo = true;

                $precio_supremo = 0;

                //VERIFICAR FECHA ULTIMO INGRESO ELEMENTOS
                $this->query = "SELECT MAX(fecha_movimiento) AS fecha  FROM movimiento "
                . "INNER JOIN movimiento_salida ON movimiento_salida.fk_movimiento = movimiento.id "
                . "INNER JOIN movimiento_articulo ON movimiento_salida.fk_movimiento = movimiento_articulo.fk_movimiento "
                . "WHERE movimiento_articulo.fk_articulo = {$articuloNuevo->getFk_articulo()}";

                    $this->resultset = $this->bdconexion->query($this->query);
                    $fechaUltimaEntrada = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]['fecha'];

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($Objeto->getFechaMovimiento() < $fechaUltimaEntrada) {
                        $precio_supremo = $articuloExistente['precio_unitario'];
                    } else {
                        $precio_supremo = $articuloNuevo->getPrecio_unitario();
                    }

                    if ($articuloNuevo->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //VERIFICAR STOCK 
                        $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDistritoArticulo} AS DA "
                            . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['fk_articulo'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockArticulo = (int) $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["stock"];

                        $diferencia = $articuloExistente['cantidad'] - $articuloNuevo->getCantidad();

                        if ($stockArticulo + $diferencia >= 0) { //HAY STOCK PARA DECREMENTAR

                            //HACER UPDATE DEL ARTICULO (NO HAY STOCK NEGATIVO)
                            $this->query = "UPDATE {$this->nombreTablaMovimientoArticulo} SET "
                                . "cantidad = " . (int)($articuloNuevo->getCantidad()) . ", "
                                . "estado = " . (int)($articuloNuevo->getEstado()) . ", "
                                . "precio_unitario = " . (float)($articuloNuevo->getPrecio_unitario()) . " "
                                . "WHERE fk_movimiento = {$Objeto->getId()} AND fk_articulo = {$articuloNuevo->getFk_articulo()}";

                            $this->ejecutarQuery();

                            //HACER UPDATE DISTRITO_ARTICULO (Decrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDistritoArticulo} SET "
                                . "derivado_stock = " . (int)($stockArticulo + $diferencia) . ", "
                                . "derivado_precio = " . (float)($precio_supremo) . ", "
                                . "derivado_saldo = " . (float)($precio_supremo * ($stockArticulo + $diferencia)) . " "
                                . "WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloNuevo->getFk_articulo()}";

                            $this->ejecutarQuery();
                        } else {

                            //ALMACENAR EL NOMBRE Y CODIGO DE LOS ARTICULOS QUE NO TIENEN STOCK INSERTANDO EN UN ARRAY LUEGO
                            //ENVIAR MENSAJE DE STOCK INSUFICIENTE (HAY STOCK NEGATIVO) ENVIANDO ARRAY DE ARTICULOS PARA MOSTRAR EN MENSAJE
                            
                        }
                        $nuevo = false;
                    }
                }
                if ($nuevo) {

                    //HACER INSERT DE MOVIMIENTO_ARTICULO 
                    $this->query = "INSERT INTO {$this->nombreTablaMovimientoArticulo} "
                        . "VALUES (NULL, "
                        . (int)($Objeto->getId()) . ", "
                        . (int)($articuloNuevo->getFk_articulo()) . ", "
                        . (int)($articuloNuevo->getCantidad()) . ", "
                        . (int)($articuloNuevo->getEstado()) . ", "
                        . (float)($articuloNuevo->getPrecio_unitario()) . ", '"
                        . $this->bdconexion->escape_string($articuloNuevo->getDescripcion()) . "')";

                    $this->ejecutarQuery();

                    //INSERT tabla distrito_articulo
                    $this->query = "INSERT INTO {$this->nombreTablaDistritoArticulo} "
                        . "VALUES ("
                        . (int)($_POST['distrito']) . ", "
                        . (int)($articuloNuevo->getFk_articulo()) . ", "
                        . (int)($articuloNuevo->getCantidad()) . ", "
                        . (int)($articuloNuevo->getPrecio_unitario()) . ", "
                        . (int)($articuloNuevo->getCantidad() * $articuloNuevo->getPrecio_unitario()) . ") "
                        . "ON DUPLICATE KEY UPDATE "
                        . "derivado_stock = derivado_stock + {$articuloNuevo->getCantidad()}, "
                        . "derivado_precio = {$precio_supremo}, "
                        . "derivado_saldo = derivado_stock * {$precio_supremo}";
                        
                    $this->ejecutarQuery();
                }
            }
        } catch (\Exception $ex) {
            $editado = false;
            $this->bdconexion->rollback();
            throw var_dump($ex);
        } finally {
            $this->bdconexion->commit();
            $this->bdconexion->autocommit(true);
            return $editado;
        }
    }


    public function findSalidaPeriodo($fechaDesde, $fechaHasta)
    {
        $this->query = "SELECT id, CAST(fecha_movimiento AS VARCHAR(10)) as fecha_movimiento, "
            . " numero_comprobante, derivado_total_comprobante, tipo_comprobante "
            . " FROM {$this->nombreTablaMovimientoSalida} "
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

    public function salidasByDestinatario($fechaActual = null, $fechaInicial = null, $fechaFinal = null, $distrito = null, $destinos = null){
        /* CONDICIONALES DE ACUERDO A LOS DATOS POR LOS QUE SE FILTRA EL INFORME */
        if ((isset($fechaInicial) && !empty($fechaInicial)) && (isset($fechaFinal) && !empty($fechaFinal))) { // Se completaron ambas fechas pero no distrito.
            if ($fechaInicial > $fechaActual) {
                 //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----
            } else if ($fechaInicial >= $fechaFinal || $fechaFinal > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, $fechaFinal);
            }
        } else if (isset($fechaInicial) && !empty($fechaInicial)) { // Solo se completó la fecha inicial.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial);
            }
        } else if (isset($fechaFinal) && !empty($fechaFinal)) { // Sólo se completó la fecha final.
            if ($fechaInicial >= $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, $fechaFinal);
            }
        } else if ((isset($fechaInicial) && !empty($fechaInicial)) && (isset($fechaFinal) && !empty($fechaFinal)) && (isset($distrito) && !empty($distrito))) { // Se completaron ambas fechas y distrito.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else if ($fechaInicial >= $fechaFinal || $fechaFinal > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, $fechaFinal, $distrito);
            }
        } else if (isset($fechaInicial) && !empty($fechaInicial) && (isset($distrito) && !empty($distrito))) { // Solo se completó la fecha inicial y distrito.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, null, $distrito);
            }
        } else if (isset($fechaFinal) && !empty($fechaFinal) && (isset($distrito) && !empty($distrito))) { // Sólo se completó la fecha final y distrito.
            if ($fechaInicial >= $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, $fechaFinal, $distrito);
            }
        } else { // No se completó ninguna de las dos fechas ni distrito.
            //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
        }
    }

    function verificarComprobante($numero_comprobante, $fk_tipo_comprobante)
    {

        $this->query = "SELECT Mov.*, Sal.* "
            . "FROM {$this->nombreTablaMovimientoSalida} Sal, {$this->nombreTabla} Mov "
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
