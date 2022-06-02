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
     * @var \DateTime Formato dd/mm/yyyy y 99:99
     */
    protected $llamado1_fecha, $llamado1_hora, $llamado2_fecha, $llamado2_hora;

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

    function getDocentesVocales() {
        return $this->docente_vocal1 . ($this->docente_vocal2 ? "; " . $this->docente_vocal2 : null);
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

    function getDocentesSuplentes() {
        return $this->docente_suplente1 . ($this->docente_suplente2 ? "; " . $this->docente_suplente2 : null) . ($this->docente_suplente3 ? "; " . $this->docente_suplente3 : null);
    }
    
    function getDepartamento() {
        return $this->departamento;
    }

    function getFechaCarga() {
        return date("d/m/Y", strtotime($this->fechaCarga));
    }

    function setDepartamento($departamento) {
        $this->departamento = $departamento;
    }

    function setFechaCarga($fechaCarga) {
        $this->fechaCarga = $fechaCarga;
    }

    function setTurno($turno) {
        $this->turno = $turno;
    }

    function setCarrera($carrera) {
        $this->carrera = $carrera;
    }

    function setAsignatura($asignatura) {
        $this->asignatura = $asignatura;
    }

    function setLlamado1_fecha($llamado1_fecha) {
        $this->llamado1_fecha = $llamado1_fecha;
    }

    function setLlamado1_hora($llamado1_hora) {
        $this->llamado1_hora = $llamado1_hora;
    }

    function setLlamado2_fecha($llamado2_fecha) {
        $this->llamado2_fecha = $llamado2_fecha;
    }

    function setLlamado2_hora($llamado2_hora) {
        $this->llamado2_hora = $llamado2_hora;
    }

    function setDocente_presidente($docente_presidente) {
        $this->docente_presidente = $docente_presidente;
    }

    function setDocente_vocal1($docente_vocal1) {
        $this->docente_vocal1 = $docente_vocal1;
    }

    function setDocente_vocal2($docente_vocal2) {
        $this->docente_vocal2 = $docente_vocal2;
    }

    function setDocente_suplente1($docente_suplente1) {
        $this->docente_suplente1 = $docente_suplente1;
    }

    function setDocente_suplente2($docente_suplente2) {
        $this->docente_suplente2 = $docente_suplente2;
    }

    function setDocente_suplente3($docente_suplente3) {
        $this->docente_suplente3 = $docente_suplente3;
    }

}
