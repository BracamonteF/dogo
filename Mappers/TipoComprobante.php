<?php

namespace Mappers;

use phpDocumentor\Reflection\Types\Boolean;

/**
 * Mapper de la clase TipoComprobante
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class TipoComprobante extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "tipo_comprobante";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda . " ORDER BY descripcion DESC ");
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
     * @see CAST (int)((bool) Elmento) 
     * Valida los elementos checkbox como booleanos, y los convierte a 0 o 1.
     * 
     * @param \Modelo\TipoComprobante $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, "
            . "'{$this->bdconexion->escape_string($Objeto->getDescripcion())}', "
            . (int)($Objeto->getEsEntrada()) . ", "
            . (int)($Objeto->getEsSalida())
            . ")";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    /**
     * @param \Modelo\TipoComprobante $Objeto
     */
    public function update($Objeto)
    {
        $this->query = "UPDATE {$this->nombreTabla} "
            . "SET descripcion = '{$this->bdconexion->escape_string($Objeto->getDescripcion())}', "
            . "es_entrada = " . (int)($Objeto->getEsEntrada()) . ", "
            . "es_salida = " . (int)($Objeto->getEsSalida()) . " "
            . "WHERE {$this->nombreAtributoId} = {$Objeto->getId()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }
}
