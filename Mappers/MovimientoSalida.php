<?php

namespace Mappers;

use FFI\Exception;

/**
 * Mapper de la clase MovimientoSalida
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class MovimientoSalida extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $nombreTablaMovimientoArticulo;
    // var $nombreTablaAutorizacionIngreso;
    var $nombreTablaDepositoArticulo;
    var $nombreViewSalida;
    var $nombreTablaMovimiento;
    var $nombreTablaMovimientoBien;

    function __construct()
    {
        $this->nombreTabla = "movimiento_salida";
        $this->nombreTablaMovimiento = "movimiento";
        $this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        // $this->nombreTablaAutorizacionIngreso = "autorizacion_ingreso";
        $this->nombreTablaMovimientoBien = "movimiento_bien";
        $this->nombreTablaDepositoArticulo = "deposito_articulo";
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

    public function findMovimientoById($id)
    {
        $this->query = "SELECT * FROM " . $this->nombreTablaMovimiento . " WHERE " . $this->nombreAtributoId . "=" . $id;
        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_assoc();
    }

    public function findMvimientoSalidaById($id)
    {
        $this->query = "SELECT * "
            . " FROM {$this->nombreTabla} "
            . " WHERE fk_movimiento  = '{$id}' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC)[0];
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
            $ultimoMovimientoBienes = "";
            $idDistrito = "";

            if ($Objeto->getFkTipoComprobante() == 5) {

                //INSERT tabla movimiento_bien (contador)
                $this->query = "INSERT INTO {$this->nombreTablaMovimientoBien} "
                    . "VALUES ( '"
                    . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . "', "
                    . "{$_SESSION['distrito']}, "
                    . 1 . ") "
                    . "ON DUPLICATE KEY UPDATE "
                    . "numero = numero + 1";

                $this->ejecutarQuery();

                //Retorna ultimo movimiento de bienes de año y distrito indicado
                $this->query = "SELECT CONCAT(numero,'_', anio) AS numero, fk_distrito "
                    . "FROM {$this->nombreTablaMovimientoBien} Mb "
                    . "WHERE Mb.anio = " . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4)
                    . " AND Mb.fk_distrito = {$_SESSION['distrito']} ";

                $this->resultset = $this->bdconexion->query($this->query);
                $movimietonBienes = $this->resultset->fetch_all(MYSQLI_ASSOC)[0];
                $ultimoMovimientoBienes = $movimietonBienes["numero"];
                $idDistrito = $movimietonBienes["fk_distrito"];
            }

            
            //INSERT tabla movimiento (supertipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimiento} "
                . "VALUES (NULL, '"
                . $this->bdconexion->escape_string($Objeto->getTipo()) . "', "
                . $_SESSION['distrito'] . ", "
                . (int)($Objeto->getFk_deposito()) . ", ";
            if ($Objeto->getFkTipoComprobante() == 5) {
                $movimientoBien = "";

                if ($Objeto->getNumero_Comprobante() == "") {

                    switch ($idDistrito) {
                        case 1:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/RG', ";
                            break;
                        case 2:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/CF', ";
                            break;
                        case 3:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/PB', ";
                        case 4:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/GG', ";
                            break;
                        case 5:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/PM', ";
                            break;
                        case 6:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/LH', ";
                            break;
                        case 7:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/PD', ";
                            break;
                        case 8:
                            $movimientoBien = " '" . $ultimoMovimientoBienes . "/SC', ";
                            break;
                    }

                    $this->query .= $movimientoBien;
                }
            } else {
                $this->query .= " '" . ($Objeto->getNumero_Comprobante()) . "', ";
            }
           

            $this->query .= (int)($Objeto->getFkTipoComprobante()) . ", "
                . (float)($Objeto->getTotal_comprobante()) . ", '"
                . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFechaMovimiento()) . "', "
                . "CURDATE(), " //Fecha real de carga
                . "'ACTIVO');"; //estado

            $this->ejecutarQuery();
            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento salida
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFkSolicitante()) . ", "
                . (int)($Objeto->getDestino()) . ", '"
                . $Objeto->getTipo_comprobante_asociado() . "', "
                . (int)($Objeto->getNumero_comprobante_asociado()) . ", ";
                if ($Objeto->getFkTipoComprobante() == 5 && $Objeto->getTransito() == 'SI') {
                    $this->query .= " '" . $Objeto->getTransito() . "', ";
                    $this->query .= $Objeto->getTransportista() . ", '";
                }else{
                    $this->query .= "NULL, NULL, '";
                }
                $this->query .= \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_Comprobante_Asociado()) . "')";
 
            $this->ejecutarQuery();

            foreach ($Objeto->getArticulos_movimiento() as $articulo_movimiento) {

                //VERIFICAR FECHA ULTIMO INGRESO ELEMENTOS
                $this->query = "SELECT MAX(fecha_movimiento) AS fecha  FROM movimiento "
                    . "INNER JOIN movimiento_salida ON movimiento_salida.fk_movimiento = movimiento.id "
                    . "INNER JOIN movimiento_articulo ON movimiento_salida.fk_movimiento = movimiento_articulo.fk_movimiento "
                    . "WHERE movimiento_articulo.fk_articulo = {$articulo_movimiento->getFk_articulo()}";

                $this->resultset = $this->bdconexion->query($this->query);
                $fechaUltimaSalida = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]['fecha'];

                $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
                $DepositoArticulo = new \Modelo\DepositoArticulo($MapperDepositoArticulo->findArticuloDeposito((int)($Objeto->getFk_deposito()) , $articulo_movimiento->getFk_articulo()));

                $precio_definitivo = ($Objeto->getFechaMovimiento() >= $fechaUltimaSalida) ? $articulo_movimiento->getPrecio_unitario() : $DepositoArticulo->getDerivado_precio();
                echo $Objeto->getFechaMovimiento() . "   ---   ";
                echo $fechaUltimaSalida . "   ---   ";
                echo $precio_definitivo;

                //INSERT tabla movimiento_articulo
                $this->query = "INSERT INTO {$this->nombreTablaMovimientoArticulo} "
                    . "VALUES (NULL, "
                    . $idMovimientoCreado . ", "
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (float)($articulo_movimiento->getCantidad()) . ", "
                    . (int)($articulo_movimiento->getEstado()) . ", "
                    . (float)($articulo_movimiento->getPrecio_unitario()) . ", '"
                    . $this->bdconexion->escape_string($articulo_movimiento->getDescripcion()) . "')";
                $this->ejecutarQuery();

                //INSERT tabla deposito_articulo
                $this->query = "INSERT INTO {$this->nombreTablaDepositoArticulo} "
                    . "VALUES ("
                    . (int)($Objeto->getFk_deposito())  . ", "
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (float)($articulo_movimiento->getCantidad()) . ", "
                    . (float)($articulo_movimiento->getPrecio_unitario()) . ", "
                    . (float)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ", '"
                    . $articulo_movimiento->getZona() . "', "
                    . (int)$articulo_movimiento->getEstanteria() . ", '"
                    . $articulo_movimiento->getEstante() . "', "
                    . (int)$articulo_movimiento->getPosicion() . ") "
                    . "ON DUPLICATE KEY UPDATE "
                    . "derivado_stock = derivado_stock - {$articulo_movimiento->getCantidad()}, "
                    . "derivado_precio = {$articulo_movimiento->getPrecio_unitario()}, "
                    . "derivado_saldo = derivado_stock * derivado_precio ";

                $this->ejecutarQuery();
            }
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
            echo $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);

        if ($Objeto->getFkTipoComprobante() == 5) {
            return $movimientoBien;
        } else {
            return $idMovimientoCreado;
        }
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
            $this->query = "UPDATE {$this->nombreTablaMovimiento} SET ";
            if ($Objeto->getFkTipoComprobante() != "5") {
                $this->query .= "numero_comprobante = '" . $Objeto->getNumero_comprobante() . "', ";
            }
            $this->query .= "fk_tipo_comprobante = " . (int)($Objeto->getFkTipoComprobante()) . ", "
                . "derivado_total_comprobante = " . (float)($Objeto->getTotal_comprobante()) . ", "
                . "fecha_movimiento = '" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFechaMovimiento()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //UPDATE tabla movimiento_salida (subtipo)

            $MapperMovimientoSalida = new \Mappers\MovimientoSalida();
            $IdMovimientoSalida = $MapperMovimientoSalida->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "fk_solicitante = " . (int)($Objeto->getFkSolicitante()) . ", "
                . "fk_destino = " . (int)($Objeto->getDestino()) . ", "
                . "Tipo_comprobante_asociado = '" . $Objeto->getTipo_comprobante_asociado() . "', "
                . "Numero_comprobante_asociado = " . (int)($Objeto->getNumero_comprobante_asociado()) . ", "
                . "transito = '" . $Objeto->getTransito() . "', "
                . "transportista = '" . $Objeto->getTransportista() . "', "
                . "Fecha_comprobante_asociado = '" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_comprobante_asociado()) . "' "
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

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloNuevo->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //VERIFICAR STOCK 
                        $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDepositoArticulo} AS DA "
                            . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['fk_articulo'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockArticulo = (int) $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["stock"];

                        $diferencia = $articuloExistente['cantidad'] - $articuloNuevo->getCantidad();

                        if ($stockArticulo + $diferencia >= 0) { //HAY STOCK PARA DECREMENTAR

                            //HACER UPDATE DEL ARTICULO (NO HAY STOCK NEGATIVO)
                            $this->query = "UPDATE {$this->nombreTablaMovimientoArticulo} SET "
                                . "cantidad = " . (float)($articuloNuevo->getCantidad()) . ", "
                                . "estado = " . (int)($articuloNuevo->getEstado()) . ", "
                                . "precio_unitario = " . (float)($articuloNuevo->getPrecio_unitario()) . " "
                                . "WHERE fk_movimiento = {$Objeto->getId()} AND fk_articulo = {$articuloNuevo->getFk_articulo()}";

                            $this->ejecutarQuery();

                            //HACER UPDATE DISTRITO_ARTICULO (Decrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDepositoArticulo} SET "
                                . "derivado_stock = " . (float)($stockArticulo + $diferencia) . ", "
                                . "derivado_saldo = derivado_precio * " . ($stockArticulo + $diferencia) . " "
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
                        . (float)($articuloNuevo->getCantidad()) . ", "
                        . (int)($articuloNuevo->getEstado()) . ", "
                        . (float)($articuloNuevo->getPrecio_unitario()) . ", '"
                        . $this->bdconexion->escape_string($articuloNuevo->getDescripcion()) . "')";

                    $this->ejecutarQuery();

                    //INSERT tabla distrito_articulo
                    $this->query = "INSERT INTO {$this->nombreTablaDepositoArticulo} "
                        . "VALUES ("
                        . (int)($_SESSION['distrito']) . ", "
                        . (int)($articuloNuevo->getFk_articulo()) . ", "
                        . (float)($articuloNuevo->getCantidad()) . ", "
                        . (float)($articuloNuevo->getPrecio_unitario()) . ", "
                        . (float)($articuloNuevo->getCantidad() * $articuloNuevo->getPrecio_unitario()) . ", '"
                        . $articuloNuevo->getZona() . "', "
                        . (int)$articuloNuevo->getEstanteria() . ", '"
                        . $articuloNuevo->getEstante() . "', "
                        . (int)$articuloNuevo->getPosicion() . ") "
                        . "ON DUPLICATE KEY UPDATE "
                        . "derivado_stock = derivado_stock - {$articuloNuevo->getCantidad()}, "
                        . "derivado_saldo = derivado_stock * derivado_precio";

                    $this->ejecutarQuery();
                }
            }

            //RECORRIDO PARA VERIFICAR ELIMINADOS
            foreach ($articulosExistentes as $articuloExistente) {
                $borrado = true;
                foreach ($Objeto->getArticulos_movimiento() as $articuloNuevo) {
                    if ($articuloNuevo->getFk_articulo() == $articuloExistente['fk_articulo']) {
                        $borrado = false;
                    }
                }
                if ($borrado) {

                    try {
                        //RECUPERA STOCK ACTUAL PARA SUMAR AL STOCK DEL ARTICULO A ELIMINAR
                        $this->query = "SELECT * FROM distrito_articulo "
                            . "WHERE distrito_articulo.fk_articulo = " . $articuloExistente['fk_articulo'] . " AND distrito_articulo.fk_distrito = " . $_SESSION['distrito'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockExistente = $this->resultset->fetch_assoc();

                        //DELET tabla movimiento_articulo 
                        $this->query = "DELETE FROM movimiento_articulo "
                            . "WHERE fk_movimiento = {$articuloExistente['fk_movimiento']} AND fk_articulo = {$articuloExistente['fk_articulo']}";

                        $this->ejecutarQuery();

                        //UPDATE tabla distrito_articulo (modifica stock)
                        $this->query = "UPDATE distrito_articulo SET "
                            . "derivado_stock = " . $stockExistente['derivado_stock'] + $articuloExistente['cantidad'] . " "
                            . "WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloExistente['fk_articulo']}";

                        $this->ejecutarQuery();
                    } catch (\Exception $ex) {
                        $eliminado = "error BD";
                        $this->bdconexion->rollback();
                        throw $ex;
                    }
                }
            }
        } catch (\Exception $ex) {
            $editado = false;
            $this->bdconexion->rollback();
        } finally {
            $this->bdconexion->commit();
            $this->bdconexion->autocommit(true);
            return $editado;
        }
    }

    /**
     * 
     * @param \Modelo\MovimientoSalida $Objeto
     * @return Int 
     */

    public function delete($Objeto)
    {
        $this->bdconexion->autocommit(false);

        try {

            $eliminado = 'eliminado';

            foreach ($Objeto->getArticulos_movimiento() as $articuloEiminar) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A ELIMINAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} AS MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloEiminar->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //RECUPERA STOCK ACTUAL PARA SUMAR AL STOCK DEL ARTICULO A ELIMINAR
                        $this->query = "SELECT * FROM distrito_articulo "
                            . "WHERE distrito_articulo.fk_articulo = " . $articuloEiminar->getFk_articulo() . " AND distrito_articulo.fk_distrito = " . $_SESSION['distrito'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockExistente = $this->resultset->fetch_assoc()['derivado_stock'];

                        //DELET tabla movimiento_articulo 
                        $this->query = "DELETE FROM movimiento_articulo "
                            . "WHERE fk_movimiento = {$articuloEiminar->getFk_movimiento()} AND fk_articulo = {$articuloEiminar->getFk_articulo()}";

                        $this->ejecutarQuery();

                        //UPDATE tabla distrito_articulo (modifica stock)
                        $this->query = "UPDATE distrito_articulo SET "
                            . "derivado_stock = " . $stockExistente + $articuloEiminar->getCantidad() . " "
                            . "WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloEiminar->getFk_articulo()}";

                        $this->ejecutarQuery();
                    }
                }
            }

            //DELETE tabla movimiento (supertipo)
            $this->query = "DELETE FROM {$this->nombreTablaMovimiento} WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //DELETE tabla movimiento_salida (subtipo)

            $MapperMovimientoSalida = new \Mappers\MovimientoSalida();
            $IdMovimientoSalida = $MapperMovimientoSalida->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "DELETE FROM {$this->nombreTabla} WHERE {$this->nombreAtributoId} = {$IdMovimientoSalida}";

            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            $eliminado = "error BD";
            $this->bdconexion->rollback();
            throw $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $eliminado;
    }


    // VERRRRR
    public function findAllTransito($distrito)
    {
        $this->query = "SELECT * FROM " . $this->nombreViewSalida . " WHERE destino = " . $distrito . " AND transito = 'SI'";
        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findSalidaPeriodo($fechaDesde, $fechaHasta)
    {
        $this->query = "SELECT id, fecha_movimiento, "
            . " destino, nombre_destino, numero_comprobante, CONCAT('$ ', derivado_total_comprobante) AS derivado_total_comprobante, tipo_comprobante "
            . " FROM {$this->nombreViewSalida} "
            . " WHERE fecha_movimiento >= '{$fechaDesde}' "
            . " AND fecha_movimiento <= '{$fechaHasta}' "
            . " AND distrito = '{$_SESSION['distrito']}' ";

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
            $Salida["fecha_movimiento"] = substr($Salida["fecha_movimiento"], 0, 10);
            $Salidas["data"][$i] = $Salida;
            ++$i;
        }


        return $Salidas;
    }

    public function salidasByDestinatario($fechaActual = null, $fechaInicial = null, $fechaFinal = null, $distrito = null, $destinos = null)
    {

        $destinosBD = array();
        $destinosAInformar = array();

        if (isset($destinos) && !empty($destinos)) {

            $destinosAInformar = $destinos;
        } else {

            $MapperDestinos = new \Mappers\Destino();

            $destinosTodos = $MapperDestinos->findAll();

            foreach ($destinosTodos as $destinoTodo) {

                $destinosBD[] =  $destinoTodo["id"];
            }

            $destinosAInformar = $destinosBD;
        }

        if ($distrito != 9) {

            if ($fechaInicial > $fechaActual) {
                //MENSAJE FECHA INICIAL NO PUEDE SER MAYOR A LA FECHA ACTUAL o FECHA FINAL
            } else {
                $MapperVistaMovimientoSalida = new \Mappers\VistaMovimientoSalida();
                $salidasDestinos = $MapperVistaMovimientoSalida->jsonSalidas($destinosAInformar,  $distrito, $fechaInicial, $fechaFinal);
            }
        }

        return $salidasDestinos;
    }

    function verificarComprobante($numero_comprobante, $anio, $fk_tipo_comprobante)
    {
        $distrito = $_SESSION['distrito']; // ← sacar del string para evitar el bug de comillas
    
        $this->query = "SELECT Mov.*, Sal.* "
            . "FROM {$this->nombreTabla} Sal, {$this->nombreTablaMovimiento} Mov "
            . "WHERE Mov.id = Sal.fk_movimiento "
            . "AND Mov.numero_comprobante = {$numero_comprobante} "
            . "AND YEAR(Mov.fecha_movimiento) = {$anio} "
            . "AND Mov.fk_distrito = {$distrito} "
            . "AND Mov.fk_tipo_comprobante = {$fk_tipo_comprobante} ";
    
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
    
        return (bool) $this->resultset->num_rows;
    }
    /**
     * 
     * @param \Modelo\Salida $Objeto
     * @return bool 
     */

    public function anular($Objeto)
    {
        $this->bdconexion->autocommit(false);
        try {
            foreach ($Objeto->getArticulos_movimiento() as $articuloEiminar) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A ELIMINAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} AS MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloEiminar->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //RECUPERA STOCK ACTUAL PARA SUMAR AL STOCK DEL ARTICULO A ELIMINAR
                        $this->query = "SELECT * FROM distrito_articulo "
                            . "WHERE distrito_articulo.fk_articulo = " . $articuloEiminar->getFk_articulo() . " AND distrito_articulo.fk_distrito = " . $_SESSION['distrito'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockExistente = $this->resultset->fetch_assoc()['derivado_stock'];

                        //UPDATE tabla distrito_articulo (modifica stock)
                        $this->query = "UPDATE distrito_articulo SET "
                            . "derivado_stock = " . $stockExistente + $articuloEiminar->getCantidad() . " "
                            . "WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloEiminar->getFk_articulo()}";

                        $this->ejecutarQuery();
                    }
                }
            }
            $this->query = "UPDATE {$this->nombreTablaMovimiento} "
                . "SET estado = 'ANULADO' WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return true;
    }
}
