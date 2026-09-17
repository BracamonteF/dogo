<?php

namespace Mappers;

/**
 * Mapper de la clase DestinoMovil
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class DestinoMovil extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $view;
    var $nombreTablaDestino;

    function __construct()
    {
        $this->nombreTabla = "destino_movil";
        $this->view = "vw_movil_descripcion_completa";
        $this->nombreAtributoId = "id";
        $this->nombreTablaDestino = "destino";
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
     * @param \Modelo\DestinoMovil $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {
        try {
            $this->bdconexion->begin_transaction();

            // Inserta Destino
            $this->query = "INSERT INTO {$this->nombreTablaDestino} "
                . "VALUES (NULL, "
                . \Modelo\Destino::SUBTIPO_DESTINO_MOVIL . ", "
                . "'" . $this->bdconexion->escape_string($Objeto->getLegajo()) . "', "
                . "'" . NULL . "', "
                . "'" . NULL . "', "
                . $_SESSION['distrito'] . ")";

            $this->ejecutarQuery();

            $destinoID = $this->bdconexion->insert_id;

            // Inserta Movil
            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, "
                . $destinoID . ", '"
                . $this->bdconexion->escape_string($Objeto->getDominio()) . "', '"
                . $this->bdconexion->escape_string($Objeto->getHabilitado()). "')";

            $this->ejecutarQuery();

            $movilID = $this->bdconexion->insert_id;

            $this->bdconexion->commit();

            return $movilID;
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
    }
    /**
     * 
     * @param \Modelo\DestinoMovil $Objeto
     * 
     */
    public function update($Objeto)
    {
        try {
            $this->bdconexion->begin_transaction();
            // Actualiza Movil
            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "dominio = '" . $this->bdconexion->escape_string($Objeto->getDominio()) . "', "
                . "habilitado = '" . $this->bdconexion->escape_string($Objeto->getHabilitado()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

            $this->ejecutarQuery();

            // Actualiza Destino
            $this->query = "UPDATE {$this->nombreTablaDestino} SET "
                . "legajo = '" . $this->bdconexion->escape_string($Objeto->getLegajo()) . "' "
                . "WHERE id = " . $Objeto->getDestino();

            $this->ejecutarQuery();

            $this->bdconexion->commit();
        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }
        return true;
    }

    public function findDescripcionCompletaMoviles($filtrosBusqueda)
    {

        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }
        
        if ($_SESSION['distrito'] != 8) {
            $condicionWhere /* .= " AND distrito LIKE '%{$_SESSION['distrito']}%' "*/;
        }
        $this->query = "SELECT * " .
            " FROM {$this->view} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    function verificarDominioRepetido($dominio)
    {

        $this->query = "SELECT  * "
            . "FROM {$this->nombreTabla} Movil "
            . "WHERE Movil.dominio = '{$dominio}' ";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return (bool) $this->resultset->num_rows;
    }
}
