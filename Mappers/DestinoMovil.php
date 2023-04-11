<?php

namespace Mappers;

/**
 * Mapper de la clase DestinoMovil
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class DestinoMovil extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $view;

    function __construct()
    {
        $this->nombreTabla = "destino_movil";
        $this->view = "vw_movil_descripcion_completa";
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
     * @param \Modelo\DestinoMovil $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, '"
            . $this->bdconexion->escape_string($Objeto->getDestino())
            . $this->bdconexion->escape_string($Objeto->getDominio()) . "')";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    public function update($Objeto)
    {;
    }

    public function findDescripcionCompletaMoviles($filtrosBusqueda)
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
}
