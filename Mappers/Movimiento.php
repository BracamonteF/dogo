<?php

namespace Mappers;

/**
 * Mapper de la clase Movimiento
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Movimiento extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    

    function __construct()
    {
        $this->nombreTabla = "movimiento";
        $this->nombreAtributoId = "id";

        parent::__construct();
    }

    public function findById($id)
    {
        return parent::findById($id);
    }


}
