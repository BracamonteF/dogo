<?php

namespace Modelo;

/**
 * Description of Mesa
 *
 * @author usuario
 */
class Mesa extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var Int 
     * @see \Constantes::TURNOS_MESAS
     */
    protected $turno;

    /**
     *
     * @var String 
     */
    protected $carrera, $asignatura, $departamento, $fechaCarga;

    /**
     *
     * @var \DateTime Formato dd/mm/yyyy
     */
    protected $llamado1_fecha;

    /**
     *
     * @var \DateTime Formato HH:ii (hora y minutos)
     */
    protected $llamado1_hora;

    /**
     *
     * @var \DateTime Formato dd/mm/yyyy
     */
    protected $llamado2_fecha;

    /**
     *
     * @var \DateTime Formato HH:ii (hora y minutos)
     */
    protected $llamado2_hora;

    /**
     *
     * @var String
     */
    protected $docente_presidente, $docente_vocal1, $docente_vocal2,
            $docente_suplente1, $docente_suplente2, $docente_suplente3;

    function getTurno() {
        return $this->turno;
    }

    function getCarrera() {
        return $this->carrera;
    }

        function getAsignatura() {
        return $this->asignatura;
    }

    function getLlamado1_fecha() {
        return $this->llamado1_fecha;
    }

    function getLlamado1_hora() {
        return $this->llamado1_hora;
    }

    function getLlamado2_fecha() {
        return $this->llamado2_fecha;
    }

    function getLlamado2_hora() {
        return $this->llamado2_hora;
    }

    function getDocente_presidente() {
        return $this->docente_presidente;
    }

    function getDocente_vocal1() {
        return $this->docente_vocal1;
    }

    function getDocente_vocal2() {
        return $this->docente_vocal2;
    }

    function getDocente_suplente1() {
        return $this->docente_suplente1;
    }

    function getDocente_suplente2() {
        return $this->docente_suplente2;
    }

    function getDocente_suplente3() {
        return $this->docente_suplente3;
    }

}
