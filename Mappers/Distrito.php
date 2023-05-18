<?php

namespace Mappers;

/**
 * Mapper de la clase Distrito
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Distrito extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = \Cruda\BDConfig::SCHEMA_DISTRITOS.".distritos";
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

}
