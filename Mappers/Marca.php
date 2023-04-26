<?php

namespace Mappers;

use Cruda\BDConexion;

/**
 * Mapper de la clase Marca
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Marca extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "marca";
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

    /**
     * 
     * @param \Modelo\Marca $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        try {

            $this->query = "INSERT INTO {$this->nombreTabla} "
                . "VALUES (NULL, '"
                . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "')";



            $idArticuloCreado = $this->bdconexion->insert_id;

            $this->ejecutarQuery();
            
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $idArticuloCreado;
    }

    /**
     * 
     * @param \Modelo\Marca $Objeto
     *
     */
    public function update($Objeto)
    {
        $this->query = "UPDATE {$this->nombreTabla} SET "
            . "descripcion = '" . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "' "
            . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return true;
    }
}
