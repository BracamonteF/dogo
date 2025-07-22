<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase MovimientoEntrada
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class MovimientoEntrada extends \Cruda\BDMapper implements \Cruda\MapperInterface
{
    var $nombreTablaMovimientoArticulo;
    var $nombreTablaMovimiento;
    var $nombreTablaAutorizacionIngreso;
    var $nombreTablaDepositoArticulo;
    var $nombreViewEntrada;
    var $nombreViewEntradaSalidaMovimientoBienes;
    var $nombreTablaSalida;

    function __construct()
    {
        $this->nombreTabla = "movimiento_entrada";
        $this->nombreTablaSalida = "movimiento_salida";
        $this->nombreTablaMovimientoArticulo = "movimiento_articulo";
        $this->nombreTablaMovimiento = "movimiento";
        $this->nombreTablaAutorizacionIngreso = "autorizacion_ingreso";
        $this->nombreTablaDepositoArticulo = "deposito_articulo";
        $this->nombreViewEntrada = "vw_movimiento_entrada_nueva";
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
        $this->query = "SELECT * "
            . " FROM {$this->nombreTablaMovimiento} "
            . " WHERE id = '{$id}' ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC)[0];
    }

    public function findMvimientoEntradaById($id)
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
        $this->query = "SELECT id, fecha_movimiento, "
            . " numero_comprobante, CONCAT('$ ',derivado_total_comprobante) AS derivado_total_comprobante, autorizacion_ingreso, CONCAT('(',cuit_cuil, ') - ', razon_social) AS razon_social, cuit_cuil, CONCAT(tipo_comprobante,' - (', numero_comprobante ,')') AS tipo_comprobante "
            . " FROM {$this->nombreViewEntrada} "
            . " WHERE fecha_movimiento >= '{$fechaDesde}' "
            . " AND fecha_movimiento <= '{$fechaHasta}' "
            . " AND distrito = '{$_SESSION['distrito']}' ";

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
            $Entrada["fecha_movimiento"] = substr($Entrada["fecha_movimiento"], 0, 10);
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
                . $_SESSION["distrito"] . ", "
                . 1 . ") "
                . "ON DUPLICATE KEY UPDATE "
                . "numero = numero + 1 ";


            $this->ejecutarQuery();

            //Retorna ultima autorizacion de ingreso de año indicado
            $this->query = "SELECT numero "
                . "FROM {$this->nombreTablaAutorizacionIngreso} Ai "
                . "WHERE Ai.anio = " . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . " AND Ai.fk_distrito = " . $_SESSION["distrito"];

            $this->resultset = $this->bdconexion->query($this->query);
            $ultimaAutorizacionIngreso = (int)$this->resultset->fetch_all(MYSQLI_ASSOC)[0]["numero"];

            //INSERT tabla movimiento (supertipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimiento} "
                . "VALUES (NULL, '"
                . $this->bdconexion->escape_string($Objeto->getTipo()) . "', "
                . $_SESSION["distrito"] . ", "
                . (int)($Objeto->getFk_deposito()) . ", "
                . (int)($Objeto->getNumero_comprobante()) . ", "
                . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . (float)($Objeto->getTotal_comprobante()) . ", '" //Atributo derivado derivado_total_comprobante
                . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()) . "', "
                . "CURDATE(), " //Fecha real de carga
                . "'ACTIVO');"; //estado
            $this->ejecutarQuery();

            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento_entrada (subtipo)
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . (int)($Objeto->getFk_area_solicita()) . ", "
                . (int)($Objeto->getfk_proveedor()) . ", "
                . $ultimaAutorizacionIngreso . ", "
                . (int)($Objeto->getNumero_orden_compra()) . ", "
                . (int)($Objeto->getAnio_orden_compra()) . ")";

            $this->ejecutarQuery();
           
            foreach ($Objeto->getArticulos_movimiento() as $articulo_movimiento) {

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
                    . (int)($Objeto->getFk_deposito()) . ", " 
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (int)($articulo_movimiento->getCantidad()) . ", "
                    . (int)($articulo_movimiento->getPrecio_unitario()) . ", "
                    . (int)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ", '"
                    . $articulo_movimiento->getZona() . "', "
                    . $articulo_movimiento->getEstanteria() . ", '"
                    . $articulo_movimiento->getEstante() . "', "
                    . $articulo_movimiento->getPosicion() . " ) "
                    . "ON DUPLICATE KEY UPDATE "
                    . "derivado_stock = derivado_stock + {$articulo_movimiento->getCantidad()}, "
                    . "derivado_precio = {$articulo_movimiento->getPrecio_unitario()}, "
                    . "derivado_saldo = derivado_stock * derivado_precio, "
                    . "zona = '{$articulo_movimiento->getZona()}', "
                    . "estanteria = {$articulo_movimiento->getEstanteria()}, "
                    . "estante = '{$articulo_movimiento->getEstante()}', "
                    . "posicion = {$articulo_movimiento->getPosicion()} ";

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

    /**
     * 
     * @param \Modelo\Entrada $Objeto
     * @return Int 
     */
    public function insertTransito($Objeto)
    {
        $this->bdconexion->autocommit(false);

        try {
            //INSERT tabla atorizacion_ingreso (contador)
            $this->query = "INSERT INTO {$this->nombreTablaAutorizacionIngreso} "
                . "VALUES ( "
                . "'" . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . "', "
                . $_SESSION["distrito"] . ", "
                . 1 . ") "
                . "ON DUPLICATE KEY UPDATE "
                . "numero = numero + 1 ";


            $this->ejecutarQuery();

            //Retorna ultima autorizacion de ingreso de año indicado
            $this->query = "SELECT numero "
                . "FROM {$this->nombreTablaAutorizacionIngreso} Ai "
                . "WHERE Ai.anio = " . substr(\Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()), 0, 4) . " AND Ai.fk_distrito = " . $_SESSION["distrito"];

            $this->resultset = $this->bdconexion->query($this->query);
            $ultimaAutorizacionIngreso = (int)$this->resultset->fetch_all(MYSQLI_ASSOC)[0]["numero"];

            //INSERT tabla movimiento (supertipo)
            $this->query = "INSERT INTO {$this->nombreTablaMovimiento} "
                . "VALUES (NULL, '"
                . $this->bdconexion->escape_string($Objeto->getTipo()) . "', "
                . $_SESSION["distrito"] . ", "
                . (int)($Objeto->getFk_deposito()) . ", "
                . (int)($Objeto->getNumero_comprobante()) . ", "
                . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . (float)($Objeto->getTotal_comprobante()) . ", '" //Atributo derivado derivado_total_comprobante
                . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()) . "', "
                . "CURDATE(), " //Fecha real de carga
                . "'ACTIVO');"; //estado
            $this->ejecutarQuery();

            $idMovimientoCreado = $this->bdconexion->insert_id;

            //INSERT tabla movimiento_entrada (subtipo)
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . $idMovimientoCreado . ", "
                . "NULL, "
                . "NULL, "
                . $ultimaAutorizacionIngreso . ", "
                . "NULL, "
                . "NULL)";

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

                //INSERT tabla deposito_articulo
                $this->query = "INSERT INTO {$this->nombreTablaDepositoArticulo} "
                    . "VALUES ("
                    . (int)($Objeto->getFk_deposito()) . ", " 
                    . (int)($articulo_movimiento->getFk_articulo()) . ", "
                    . (int)($articulo_movimiento->getCantidad()) . ", "
                    . (int)($articulo_movimiento->getPrecio_unitario()) . ", "
                    . (int)($articulo_movimiento->getCantidad() * $articulo_movimiento->getPrecio_unitario()) . ", '"
                    . $articulo_movimiento->getZona() . "', "
                    . $articulo_movimiento->getEstanteria() . ", '"
                    . $articulo_movimiento->getEstante() . "', "
                    . $articulo_movimiento->getPosicion() . " ) "
                    . "ON DUPLICATE KEY UPDATE "
                    . "derivado_stock = derivado_stock + {$articulo_movimiento->getCantidad()}, "
                    . "derivado_precio = {$articulo_movimiento->getPrecio_unitario()}, "
                    . "derivado_saldo = derivado_stock * derivado_precio, "
                    . "zona = '{$articulo_movimiento->getZona()}', "
                    . "estanteria = {$articulo_movimiento->getEstanteria()}, "
                    . "estante = '{$articulo_movimiento->getEstante()}', "
                    . "posicion = {$articulo_movimiento->getPosicion()} ";

                $this->ejecutarQuery();
            }
             
              //Modifica el estado "EN TRANSITO" movimiento_salida (subtipo)
            $this->query = "UPDATE {$this->nombreTablaSalida} SET "
                . "transito = 'NO'"
                . "WHERE fk_movimiento = {$Objeto->getId()}";

            $this->ejecutarQuery();


        } catch (\Exception $ex) {

            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $ultimaAutorizacionIngreso;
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

            //UPDATE tabla movimiento (supertipo)
            $this->query = "UPDATE {$this->nombreTablaMovimiento} SET "
                . "numero_comprobante = " . (int)($Objeto->getNumero_comprobante()) . ", "
                . "fk_tipo_comprobante = " . (int)($Objeto->getFk_tipo_comprobante()) . ", "
                . "derivado_total_comprobante = " . (float)($Objeto->getTotal_comprobante()) . ", "
                . "fecha_movimiento = '" . \Cruda\DateHandler::convertDmyTOymd($Objeto->getFecha_movimiento()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //UPDATE tabla movimiento_entrada (subtipo)

            $MapperMovimientoEntrada = new \Mappers\MovimientoEntrada();

            $IdMovimientoEntrada = $MapperMovimientoEntrada->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "fk_proveedor = " . (int)($Objeto->getfk_proveedor()) . ", "
                . "numero_orden_compra = " . (int)($Objeto->getNumero_orden_compra()) . ", "
                . "anio_orden_compra = " . (int)($Objeto->getAnio_orden_compra()) . " "
                . "WHERE {$this->nombreAtributoId} = {$IdMovimientoEntrada}";

            $this->ejecutarQuery();

            //RECORRIDO PARA VERIFICAR INSERTADOS y EDITADOS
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
                    . "INNER JOIN movimiento_entrada ON movimiento_entrada.fk_movimiento = movimiento.id "
                    . "INNER JOIN movimiento_articulo ON movimiento_entrada.fk_movimiento = movimiento_articulo.fk_movimiento "
                    . "WHERE movimiento.fk_distrito = {$_SESSION['distrito']} AND movimiento_articulo.fk_articulo = {$articuloNuevo->getFk_articulo()}";

                $this->resultset = $this->bdconexion->query($this->query);
                $fechaUltimaEntrada = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]['fecha'];

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($Objeto->getFecha_movimiento() < $fechaUltimaEntrada) {
                        $precio_supremo = $articuloExistente['precio_unitario'];
                    } else {
                        $precio_supremo = $articuloNuevo->getPrecio_unitario();
                    }

                    if ($articuloNuevo->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //VERIFICAR STOCK 
                        $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDepositoArticulo} AS DA "
                            . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['fk_articulo'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockArticulo = (int) $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["stock"];

                        $diferencia = $articuloExistente['cantidad'] - $articuloNuevo->getCantidad();

                        if ($stockArticulo - $diferencia >= 0) { //HAY STOCK PARA DECREMENTAR

                            //HACER UPDATE DEL ARTICULO (NO HAY STOCK NEGATIVO)
                            $this->query = "UPDATE {$this->nombreTablaMovimientoArticulo} SET "
                                . "cantidad = " . (int)($articuloNuevo->getCantidad()) . ", "
                                . "estado = " . (int)($articuloNuevo->getEstado()) . ", "
                                . "precio_unitario = " . (float)($articuloNuevo->getPrecio_unitario()) . " "
                                . "WHERE fk_movimiento = {$Objeto->getId()} AND fk_articulo = {$articuloNuevo->getFk_articulo()}";

                            $this->ejecutarQuery();

                            //HACER UPDATE DISTRITO_ARTICULO (Decrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDepositoArticulo} SET "
                                . "derivado_stock = " . (int)($stockArticulo - $diferencia) . ", "
                                . "derivado_precio = " . (float)($precio_supremo) . ", "
                                . "derivado_saldo = " . (float)($precio_supremo * ($stockArticulo - $diferencia)) . ", "
                                . "zona = '" . $articuloNuevo->getZona() . "', "
                                . "estanteria = " . $articuloNuevo->getEstanteria() . ", "
                                . "estante = '" . $articuloNuevo->getEstante() . "', "
                                . "posicion = " . $articuloNuevo->getPosicion() . " "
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
                    $this->query = "INSERT INTO {$this->nombreTablaDepositoArticulo} "
                        . "VALUES ("
                        . $_SESSION['distrito'] . ", "
                        . (int)($articuloNuevo->getFk_articulo()) . ", "
                        . (int)($articuloNuevo->getCantidad()) . ", "
                        . (int)($articuloNuevo->getPrecio_unitario()) . ", "
                        . (int)($articuloNuevo->getCantidad() * $articuloNuevo->getPrecio_unitario()) . ", '"
                        . $articuloNuevo->getZona() . "', "
                        . $articuloNuevo->getEstanteria() . ", '"
                        . $articuloNuevo->getEstante() . "', "
                        . $articuloNuevo->getPosicion() . " ) "
                        . "ON DUPLICATE KEY UPDATE "
                        . "derivado_stock = derivado_stock + {$articuloNuevo->getCantidad()}, "
                        . "derivado_precio = {$precio_supremo}, "
                        . "derivado_saldo = derivado_stock * {$precio_supremo}";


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
                        //VERIFICA que el stock sea suficiente para no generar negativo al decrementar
                        $this->query = "SELECT * FROM distrito_articulo "
                            . "WHERE distrito_articulo.fk_articulo = " . $articuloExistente['fk_articulo'] . " AND distrito_articulo.fk_distrito = " . $_SESSION['distrito'] . " AND distrito_articulo.derivado_stock >= " . $articuloExistente['cantidad'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockExistente = $this->resultset->fetch_assoc();

                        if ($stockExistente) {
                            //DELET tabla movimiento_articulo 
                            $this->query = "DELETE FROM movimiento_articulo "
                                . "WHERE fk_movimiento = {$articuloExistente['fk_movimiento']} AND fk_articulo = {$articuloExistente['fk_articulo']}";

                            $this->ejecutarQuery();

                            //UPDATE tabla distrito_articulo (modifica stock)
                            $this->query = "UPDATE distrito_articulo SET "
                                . "derivado_stock = " . $stockExistente['derivado_stock'] - $articuloExistente['cantidad'] . " "
                                . "WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloExistente['fk_articulo']}";

                            $this->ejecutarQuery();
                        }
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
            throw var_dump($ex);
        } finally {
            $this->bdconexion->commit();
            $this->bdconexion->autocommit(true);
            return $editado;
        }
    }



    /**
     * 
     * @param \Modelo\Entrada $Objeto
     * @param string $IdMovimientoEntrada
     * @return Int 
     */
    public function delete($Objeto)
    {

        $this->bdconexion->autocommit(false);

        try {
            $eliminado = 'eliminado';


            //RECORRIDO PARA VERIFICAR INSERTADOS y EDITADOS
            foreach ($Objeto->getArticulos_movimiento() as $articuloEliminado) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A EDITAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} AS MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloEliminado->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //VERIFICAR STOCK 
                        $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDepositoArticulo} AS DA "
                            . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['fk_articulo'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockArticulo = (int) $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["stock"];

                        if ($stockArticulo - $articuloEliminado->getCantidad() >= 0) { //HAY STOCK PARA DECREMENTAR

                            //ELIMINAR EL ARTICULO (NO HAY STOCK NEGATIVO)
                            $this->query = "DELETE FROM {$this->nombreTablaMovimientoArticulo} WHERE fk_movimiento = {$Objeto->getId()} AND fk_articulo = {$articuloEliminado->getFk_articulo()}";

                            $this->ejecutarQuery();

                            //HACER UPDATE DISTRITO_ARTICULO (Decrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDepositoArticulo} SET "
                                . "derivado_stock = " . (int)($stockArticulo - $articuloEliminado->getCantidad())
                                . " WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloEliminado->getFk_articulo()}";

                            $this->ejecutarQuery();
                        } else {
                            return "stock " . $articuloEliminado->getDescripcion();
                        }
                    }
                }
            }

            //DELETE tabla movimiento (supertipo)
            $this->query = "DELETE FROM {$this->nombreTablaMovimiento} WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            //DELETE tabla movimiento_entrada (subtipo)

            $MapperMovimientoEntrada = new \Mappers\MovimientoEntrada();

            $IdMovimientoEntrada = $MapperMovimientoEntrada->findAll(" WHERE fk_movimiento = " . $Objeto->getId())[0]['id'];

            $this->query = "DELETE FROM {$this->nombreTabla} WHERE {$this->nombreAtributoId} = {$IdMovimientoEntrada}";

            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            $eliminado = "error BD";
            $this->bdconexion->rollback();
            throw var_dump($ex);
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $eliminado;
    }

    function verificarComprobante($numero_comprobante, $fk_proveedor, $fk_tipo_comprobante, $anio)
    {

        $this->query = "SELECT Mov.*, Ent.* "
            . "FROM {$this->nombreTablaMovimiento} Mov, {$this->nombreTabla} Ent "
            . "WHERE Mov.id = Ent.fk_movimiento "
            . "AND Mov.numero_comprobante = {$numero_comprobante} "
            . "AND Ent.fk_proveedor = {$fk_proveedor} "
            . "AND YEAR(Mov.fecha_movimiento) = {$anio} "
            . "AND Mov.fk_tipo_comprobante = {$fk_tipo_comprobante} ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return (bool) $this->resultset->num_rows;
    }

    function verificarComprobanteTransito($numero_comprobante,$fk_tipo_comprobante, $anio)
    {

        $this->query = "SELECT Mov.*, Ent.* "
            . "FROM {$this->nombreTablaMovimiento} Mov, {$this->nombreTabla} Ent "
            . "WHERE Mov.id = Ent.fk_movimiento "
            . "AND Mov.numero_comprobante = {$numero_comprobante} "
            . "AND YEAR(Mov.fecha_movimiento) = {$anio} "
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
     * @param \Modelo\Entrada $Objeto
     * @return bool 
     */

    public function anular($Objeto)
    {
        $this->bdconexion->autocommit(false);
        try {
            //RECORRIDO PARA VERIFICAR INSERTADOS y EDITADOS
            foreach ($Objeto->getArticulos_movimiento() as $articuloEliminado) {

                //RECUPERA LOS ARTICULOS EXISTENTES DEL MOVIMIENTO A EDITAR
                $this->query = "SELECT * "
                    . "FROM {$this->nombreTablaMovimientoArticulo} AS MA "
                    . "WHERE MA.fk_movimiento = " . $Objeto->getId();

                $this->resultset = $this->bdconexion->query($this->query);
                $articulosExistentes = $this->resultset->fetch_all(MYSQLI_ASSOC);

                foreach ($articulosExistentes as $articuloExistente) {

                    if ($articuloEliminado->getFk_articulo() == $articuloExistente['fk_articulo']) { //COMPARAR ID ARTICULO e ID MOVIMIENTO

                        //VERIFICAR STOCK 
                        $this->query = "SELECT derivado_stock AS stock FROM {$this->nombreTablaDepositoArticulo} AS DA "
                            . "WHERE DA.fk_distrito = " . $_SESSION['distrito'] . " AND DA.fk_articulo = " . $articuloExistente['fk_articulo'];

                        $this->resultset = $this->bdconexion->query($this->query);
                        $stockArticulo = (int) $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["stock"];

                        if ($stockArticulo - $articuloEliminado->getCantidad() >= 0) { //HAY STOCK PARA DECREMENTAR

                            //HACER UPDATE DISTRITO_ARTICULO (Decrementar stock disponible)
                            $this->query = "UPDATE {$this->nombreTablaDepositoArticulo} SET "
                                . "derivado_stock = " . (int)($stockArticulo - $articuloEliminado->getCantidad())
                                . " WHERE fk_distrito = {$_SESSION['distrito']} AND fk_articulo = {$articuloEliminado->getFk_articulo()}";

                            $this->ejecutarQuery();
                        } else {
                            return "stock " . $articuloEliminado->getDescripcion();
                        }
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

    /* function verificarAutorizacionIngreso($anio)
    {
        //Transacción que permite guardar el siguiente númeo de autorización de ingreso
        $this->bdconexion->autocommit(false);

        try {
            //Inserta una nueva autorizacion de ingreso si es la primera del año
            //Si no, actualiza el contador en + 1
            //Reserva la numeracion para evitar la escritura concurrente en está tabla
            $this->query = "INSERT INTO {$this->nombreTablaAutorizacionIngreso} "
                . "VALUES ( "
                . $this->bdconexion->escape_string($anio) . ", "
                . 1 . ") "
                . "ON DUPLICATE KEY UPDATE "
                . "numero = numero + 1" ;

            $this->ejecutarQuery();

            //Retorna ultima autorizacion de ingreso de año indicado
            $this->query = "SELECT numero "
                . "FROM {$this->nombreTablaAutorizacionIngreso} Ai "
                . "WHERE Ai.anio = {$anio}";

            $this->resultset = $this->bdconexion->query($this->query);
            $ultimaAutorizacionIngreso = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["numero"];

        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $ultimaAutorizacionIngreso;
    }*/
}
