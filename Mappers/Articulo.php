<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Artículo
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Articulo extends \Cruda\BDMapper implements \Cruda\MapperInterface
{
    var $view;
    var $viewTransito;
    var $nombreTablaDistritoArtuclo;

    function __construct()
    {
        $this->nombreTabla = "articulo";
        $this->view = "vw_articulo_descripcion_completa";
        $this->viewTransito = "vw_movimiento_articulo_salida";
        $this->nombreTablaDistritoArtuclo = "distrito_articulo";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function findBusqueda($filtrosBusqueda, $depostioCombustible = null)
    {
        if ($depostioCombustible) {

            $this->query = "SELECT * " .
                " FROM {$this->view} WHERE id = 1 OR id = 108"; // BUSQUEDA SOBRE VALORES ABSOLUTOS EN FUTURO MODIFICAR POR SI SE AGREGA OTRO TIPO DE COMBUSTIBLE EJ: NAFTA INFINIA
        } else {
            $filtroSplit = explode(" ", $filtrosBusqueda);
            $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
            for ($x = 1; $x < sizeof($filtroSplit); $x++) {
                $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
            }

            $this->query = "SELECT * " .
                " FROM {$this->view} " . $condicionWhere;
        }

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findArticulosTransito($idMovimiento)
    {
        $this->query = "SELECT * FROM {$this->viewTransito} WHERE fk_movimiento = " . $idMovimiento;

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }


    public function findById($id)
    {
        return parent::findById($id);
    }

    public function getPrecios($id, $fecha = null)
    {

        if ($fecha != null && $fecha != "") {
            $this->query = "SELECT fecha_movimiento, precio_unitario FROM movimiento JOIN movimiento_articulo ON movimiento.id = movimiento_articulo.fk_movimiento" .
                " JOIN movimiento_entrada ON movimiento.id = movimiento_entrada.fk_movimiento " .
                " WHERE movimiento_articulo.fk_articulo = {$id} AND movimiento.fecha_movimiento <= '{$fecha}' AND movimiento.fk_distrito = " . $_SESSION['distrito'] .
                " ORDER BY fecha_movimiento DESC , precio_unitario DESC LIMIT 5";
        } else {

            $this->query = "SELECT fecha_movimiento, precio_unitario FROM movimiento JOIN movimiento_articulo ON movimiento.id = movimiento_articulo.fk_movimiento" .
                " JOIN movimiento_entrada ON movimiento.id = movimiento_entrada.fk_movimiento " .
                " WHERE movimiento_articulo.fk_articulo = {$id} AND movimiento.fk_distrito = " . $_SESSION['distrito'] .
                " ORDER BY fecha_movimiento DESC , precio_unitario DESC LIMIT 5";
        }


        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * 
     * @param \Modelo\Articulo $Objeto
     * @return Int 
     */
    public function insert($Objeto, $modelo = 1, $marca = 1)
    {
        $this->bdconexion->autocommit(false);

        try {
            $this->query = "SELECT id " .
                " FROM modelo_marca WHERE fk_modelo = '" . $modelo . "' AND fk_marca = '" . $marca . "'";

            $this->resultset = $this->bdconexion->query($this->query);
            $fk_modelo_marca = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]['id'];

            $this->query = "INSERT INTO {$this->nombreTabla} (
                fk_nomenclador,
                codigo,
                fk_unidad_medida,
                fk_marca_modelo,
                descripcion, 
                numerado,
                fecha_alta,
                resumen,
                ubicacion,
                patrimoneable
            ) VALUES (
                " . (int)$Objeto->getFk_nomenclador() . ",
                NULL,
                " . (int)$Objeto->getFk_unidadMedida() . ",
                " . (int)$fk_modelo_marca . ",
                '" . strtoupper($this->bdconexion->escape_string($Objeto->getDescripcion())) . "',
                '" . ($Objeto->getNumerado() ? 'S' : 'N') . "',
                CURRENT_DATE(),
                '" . ($Objeto->getResumen() ? 'S' : 'N') . "',
                '" . $this->bdconexion->escape_string($Objeto->getUbicacion()) . "',
                'NO'
            )";

            $this->ejecutarQuery();
            $idArticuloCreado = $this->bdconexion->insert_id;

            /**
             * @todo [26/09/22] validar campo de formulario en blanco
             * @todo [15/02/23] tratar códigos de barra, código comentado porque impedía la inserción
             */

            /*
            if ((bool)$codigoBarra == null) {
                $this->bdconexion->commit();
                return $idArticuloCreado;
            }

            $this->query = "INSERT INTO articulo_barras "
                . "VALUES (NULL, "
                . $idArticuloCreado . ", "
                . "'" . $this->bdconexion->escape_string($codigoBarra) . "')";
            */
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $idArticuloCreado;
    }

    /**
     * 
     * @param \Modelo\Articulo $Objeto
     *
     */
    public function update($Objeto)
    {
        $this->query = "UPDATE {$this->nombreTabla} SET "
            . "fk_nomenclador = " . (int)($Objeto->getFk_nomenclador()) . ", "
            . "fk_unidad_medida = " . (int)($Objeto->getFk_unidadMedida()) . ", "
            . "descripcion = '" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "', "
            . "numerado = " . (int)($Objeto->getNumerado()) . ", "
            . "fecha_alta = " . "CURRENT_DATE(), "
            . "resumen = " . (int)($Objeto->getResumen()) . ", "
            . "ubicacion = '" . $this->bdconexion->escape_string($Objeto->getUbicacion()) . "' "
            . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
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

    public function findByDistrito()
    {

        $this->query = "SELECT articulo.* FROM articulo, distrito_articulo WHERE distrito_articulo.fk_articulo = articulo.id AND distrito_articulo.fk_distrito = " . $_SESSION['distrito'];

        //$this->query = "SELECT * FROM " . $this->nombreTabla . " WHERE distrito = " . $_SESSION['distrito'];

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findDescripcionCompleta($id)
    {

        $this->query = "SELECT * " .
            " FROM {$this->view} WHERE id = " . $id;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }
}
