<?php

namespace Mappers;

/**
 * Mapper de la clase Mesa
 * 
 * @author Eder dos Santos - <esantos>
 * @author Franco Bianchiotti <fbianchiotti>
 * 
 */
class Mesa extends \Uargflow\BDMapper implements \Uargflow\MapperInterface {

    function __construct() {
        $this->nombreTabla = "mesa";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    /**
     * 
     * @param array $filtrosBusqueda
     * @return \Modelo\Mesa[]
     */
    public function findAll($filtrosBusqueda = null) {
        foreach (parent::findAll($filtrosBusqueda) as $item => $arrayDatos) {
            $this->coleccion[] = new \Modelo\Mesa($arrayDatos);
        }
        return $this->coleccion;
    }

    /**
     * 
     * @param Int $idObjeto 
     */
    public function findById($idObjeto) {
        parent::findById($idObjeto);
    }

    /**
     * 
     * @param Int $idObjeto 
     */
    public function delete($idObjeto) {
        parent::delete($idObjeto);
    }

    /**
     * 
     * @return void 
     * @author Franco Bianchiotti <fbianchitotti>
     * @param String $departamento
     * @throws \Exception
     */
    public function deleteAll($departamento_ = null) {
        $this->query = "DELETE FROM {$this->nombreTabla} ";
        
        if(isset($departamento_)) {
            $this->query .= " WHERE departamento = '" . filter_var($departamento_, FILTER_SANITIZE_STRING) . "'";
        }

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error);
        }
    }

    /**
     * @param \Modelo\Mesa $Objeto 
     * @return Int id del objeto creado.
     */
    public function insert($Objeto) {

        $this->query = "INSERT INTO {$this->nombreTabla} VALUES ("
                . "NULL,"
                . "'{$Objeto->getTurno()}',"
                . "'{$Objeto->getCarrera()}',"
                . "'{$Objeto->getAsignatura()}',"
                . "'{$Objeto->getDocente_presidente()}',"
                . "'{$Objeto->getDocente_vocal1()}',"
                . "'{$Objeto->getDocente_vocal2()}',"
                . "'{$Objeto->getDocente_suplente1()}',"
                . "'{$Objeto->getDocente_suplente2()}',"
                . "'{$Objeto->getDocente_suplente3()}',"
                . "'{$Objeto->getLlamado1_fecha()}',"
                . "'{$Objeto->getLlamado1_hora()}',"
                . "'{$Objeto->getLlamado2_fecha()}',"
                . "'{$Objeto->getLlamado2_hora()}',"
                . "'{$Objeto->getDepartamento()}',"
                . "NOW())"
        ;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error);
        }

        return $this->bdconexion->insert_id;
    }

    /**
     * @param \Modelo\Mesa $Objeto 
     * @return void 
     */
    public function update($Objeto) {
        $this->query = "UPDATE {$this->nombreTabla} SET"
                . "turno = '{$Objeto->getTurno()}',"
                . "carrera = '{$Objeto->getCarrera()}',"
                . "asignatura = '{$Objeto->getAsignatura()}',"
                . "llamado1_fecha = '{$Objeto->getLlamado1_fecha()}',"
                . "llamado1_hora = '{$Objeto->getLlamado1_hora()}',"
                . "llamado2_fecha = '{$Objeto->getLlamado2_fecha()}',"
                . "llamado2_hora = '{$Objeto->getLlamado2_hora()}',"
                . "presidente = '{$Objeto->getDocente_presidente()}',"
                . "vocal1 = '{$Objeto->getDocente_vocal1()}',"
                . "vocal2 = '{$Objeto->getDocente_vocal2()}',"
                . "suplente1 = '{$Objeto->getDocente_suplente1()}',"
                . "suplente2 = '{$Objeto->getDocente_suplente2()}',"
                . "suplente3 = '{$Objeto->getDocente_suplente3()}')"
        ;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error);
        }
    }

}
