<?php

namespace Modelo;

class ParametrosSistema {

    private $turnos;
    private $departamentos;

    function __construct() {
        $this->turnos = array(2 => "Febrero / Marzo", 4 => "Abril", 5 => "Mayo", 6 => "Junio", 7 => "Julio / Agosto", 9 => "Septiembre", 10 => "Octubre", 12 => "Diciembre");
        $this->departamentos = array("Exactas", "Sociales");
    }

    function getTurnos() {
        return $this->turnos;
    }

    function getDepartamentos() {
        return $this->departamentos;
    }

    function getTurno($turnoInt_) {
        return $this->turnos[$turnoInt_];
    }

    function setTurnos($turnos) {
        $this->turnos = $turnos;
    }

    function setDepartamentos($departamentos) {
        $this->departamentos = $departamentos;
    }

}
