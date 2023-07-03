<?php

namespace Mappers;

/**
 * Mapper de la clase DestinoAgente
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class DestinoAgente extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $view;
    var $nombreTablaDestino;

    function __construct()
    {
        $this->nombreTabla = "destino_agente";
        $this->view = "vw_agente_descripcion_completa";
        $this->nombreTablaDestino = "destino";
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

    function findByDistrito($fk_distrito)
    {
        $this->query = "SELECT Agt.*, Dest.* "
            . "FROM {$this->nombreTabla} Agt, {$this->nombreTablaDestino} Dest "
            . "WHERE Agt.fk_destino = Dest.id "
            . "AND Dest.fk_distrito = {$fk_distrito} ";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return (bool) $this->resultset->num_rows;
    }

    public function delete($idObjeto)
    {
        return parent::delete($idObjeto);
    }

    public function findBusqueda($filtrosBusqueda)
    {
        $filtroSplit = explode(" ", $filtrosBusqueda);
        $condicionWhere = " WHERE descripcioncompleta LIKE '%{$filtroSplit[0]}%' ";
        for ($x = 1; $x < sizeof($filtroSplit); $x++) {
            $condicionWhere .= " AND descripcioncompleta LIKE '%{$filtroSplit[$x]}%' ";
        }

        if ($_SESSION['distrito'] != 8) {
            $condicionWhere .= " AND distrito LIKE '%{$_SESSION['distrito']}%' ";
        }
        
        $this->query = "SELECT * " .
            " FROM {$this->view} " . $condicionWhere;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * 
     * @param \Modelo\DestinoAgente $Objeto
     * @return Int 
     */
    /*public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, '"
            . $this->bdconexion->escape_string($Objeto->getDestino())
            . $this->bdconexion->escape_string($Objeto->getNombre())
            . $this->bdconexion->escape_string($Objeto->getDocumento()) . "')";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }*/
    public function insert($Objeto)
{
    try {
        $this->bdconexion->begin_transaction();
        
        // Inserta Destino
        $this->query = "INSERT INTO {$this->nombreTablaDestino} "
            . "VALUES (NULL, "
            . \Modelo\Destino::SUBTIPO_DESTINO_AGENTE . ", "
            . "'" . $this->bdconexion->escape_string($Objeto->getLegajo()) . "', "
            . "'" . NULL . "', "
            . "'" . NULL . "', "
            . $_SESSION['distrito'] . ")";

        $this->ejecutarQuery();

        $destinoID = $this->bdconexion->insert_id;

        // Inserta agente
        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, "
            . $destinoID . ", '"
            . $this->bdconexion->escape_string($Objeto->getNombre()). "', '"
            . $this->bdconexion->escape_string($Objeto->getDocumento()) . "')";

        $this->ejecutarQuery();

        $agenteID = $this->bdconexion->insert_id;   

        $this->bdconexion->commit();

        return $agenteID;

    } catch (\Exception $ex) {
        $this->bdconexion->rollback();
        throw $ex;
    }
}


    public function update($Objeto)
    {;
    }
}
