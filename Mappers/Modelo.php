<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Modelo
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Modelo extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    var $viewMarcaModelo;
var $tablaModeloMarca;
    function __construct()
    {
        $this->nombreTabla = "modelo";
        $this->viewMarcaModelo = "vw_marca_modelo";
        $this->tablaModeloMarca = "modelo_marca";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function findByIdMarca($idMarca)
    {

        $this->query = "SELECT * " .
            " FROM {$this->viewMarcaModelo} WHERE fk_marca = {$idMarca}";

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

    /**
     * 
     * @param \Modelo\Modelo $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {
        $this->bdconexion->autocommit(false);

        try {

            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '"
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "' )";

            $this->ejecutarQuery();

            $idModeloCreado = $this->bdconexion->insert_id;

            $this->query = "INSERT INTO {$this->tablaModeloMarca} "
                . "VALUES (NULL, "
                . $idModeloCreado .", "
                . (int)($Objeto->getFk_marca()) . " )";

            $this->ejecutarQuery();

            $idModeloMarcaCrado = $this->bdconexion->insert_id;

        } catch (\Exception $ex) {
            $this->bdconexion->rollback();
            throw $ex;
        }

        $this->bdconexion->commit();
        $this->bdconexion->autocommit(true);
        return $idModeloMarcaCrado;
    }

    /**
     * 
     * @param \Modelo\Modelo $Objeto
     *
     */
    public function update($Objeto)
    {
        try {
            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "descripcion = '" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "' "
                . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";


            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return true;
    }

    public function findMarcaModelo()
    {
        $this->query = "SELECT * " .
            " FROM {$this->viewMarcaModelo}";

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findMarcaModeloById($id)
    {
        $this->query = "SELECT * " .
            " FROM {$this->viewMarcaModelo} WHERE id = {$id}";

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC)[0];
    }
}
