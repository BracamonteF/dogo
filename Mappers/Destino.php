<?php

namespace Mappers;

/**
 * Mapper de la clase Permiso
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Destino extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $viewDistritos;
    var $viewAreas;
    var $viewExternos;
    var $viewDelegaciones;
    var $viewObras;

    function __construct()
    {
        $this->nombreTabla = "destino";
        $this->viewAreas = "vw_area_descripcion_completa";
        $this->viewExternos = "vw_externo_descripcion_completa";
        $this->viewDelegaciones = "vw_delegacion_descripcion_completa";
        $this->viewDistritos = "vw_distrito_descripcion_completa";
        $this->viewObras = "vw_obra_descripcion_completa";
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

    public function findIdDestinoByDistrito()
    {
        $this->query = "SELECT id FROM {$this->nombreTabla} ";
        if ($_SESSION['distrito'] != 8) {
            $this->query = $this->query . " WHERE fk_distrito = '{$_SESSION["distrito"]}' ";
        }

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }
    
    public function findbyTipo($tipo)
    {

        $this->query = "SELECT * FROM {$this->nombreTabla} WHERE tipo = {$tipo} ";

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }



    public function findDistritoById($id)
    {
        $this->query = "SELECT * " .
            " FROM distritos.distritos WHERE id = " . $id;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }
        var_dump($this->resultset->fetch_all(MYSQLI_ASSOC));
        die;
        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function delete($idObjeto)
    {
        return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\Destino $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, "
            . (int)($Objeto->getTipo()) . ", "
            . "'" . $this->bdconexion->escape_string($Objeto->getLegajo()) . "', "
            . "'" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "', "
            . "'" . $this->bdconexion->escape_string($Objeto->getObservaciones()) . "', "
            . $_SESSION['distrito'] . ")";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    /**
     * 
     * @param \Modelo\Destino $Objeto
     * @return bool 
     */

    public function update($Objeto)
    {
        $this->query = "UPDATE {$this->nombreTabla} "
            . "SET legajo = '{$this->bdconexion->escape_string($Objeto->getLegajo())}' , "
            . "descripcion = '{$this->bdconexion->escape_string($Objeto->getDescripcion())}', "
            . "observaciones = '{$this->bdconexion->escape_string($Objeto->getObservaciones())}', "
            . "tipo = " . (int)($Objeto->getTipo()) . ", "
            . "fk_distrito = " . (int)($Objeto->getDistrito())
            . " WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }

    public function findDescripcionCompletaObras($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        /*if ($_SESSION['distrito'] != 8) {
            $condicionWhere .= " AND distrito LIKE '%{$_SESSION['distrito']}%' ";
        }*/

        $this->query = "SELECT * " .
            " FROM {$this->viewObras} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findDescripcionCompletaAreas($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        /*if ($_SESSION['distrito'] != 8) {
            $condicionWhere .= " AND distrito LIKE '%{$_SESSION['distrito']}%' ";
        }*/

        $this->query = "SELECT * " .
            " FROM {$this->viewAreas} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findDescripcionCompletaDelegacion($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        /*if ($_SESSION['distrito'] != 8) {
            $condicionWhere .= " AND distrito LIKE '%{$_SESSION['distrito']}%' ";
        }*/

        $this->query = "SELECT * " .
            " FROM {$this->viewDelegaciones} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findDescripcionCompletaExterno($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        /*if ($_SESSION['distrito'] != 8) {
            $condicionWhere .= " AND distrito LIKE '%{$_SESSION['distrito']}%' ";
        }*/

        $this->query = "SELECT * " .
            " FROM {$this->viewExternos} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findDescripcionCompletaDistritos($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        $this->query = "SELECT * " .
            " FROM {$this->viewDistritos} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findAllDescripcionCompleta()
    {

        $this->query = "SELECT {$this->nombreTabla}.id AS id, {$this->nombreTabla}.tipo AS tipo, {$this->nombreTabla}.legajo AS legajo, {$this->nombreTabla}.descripcion AS descripcion, {$this->nombreTabla}.fk_distrito AS distrito, da.nombre AS nombre, dm.dominio AS dominio " .
            " FROM {$this->nombreTabla} LEFT JOIN destino_agente AS da ON {$this->nombreTabla}.id = da.fk_destino " .
            "LEFT JOIN destino_movil AS dm ON {$this->nombreTabla}.id = dm.fk_destino
            ORDER BY {$this->nombreTabla}.tipo";

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    function verificarLegajoRepetido($legajo)
    {

        $this->query = "SELECT  * "
            . "FROM {$this->nombreTabla} Destino "
            . "WHERE Destino.legajo = '{$legajo}' ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return (bool) $this->resultset->num_rows;
    }
}
