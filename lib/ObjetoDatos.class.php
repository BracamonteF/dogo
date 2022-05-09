<?php

//include_once '../modelo/BDConfig.php';

/**
 * Description of ObjetoDatos
 *
 * @author esantos
 */
class ObjetoDatos extends \mysqli {

    protected $datos;
    protected $consulta;
    public static $instancia;

    function __construct() {
        parent::__construct(\Uargflow\BDConfig::HOST, \Uargflow\BDConfig::USUARIO, \Uargflow\BDConfig::PASS, \Uargflow\BDConfig::SCHEMA);
    }

    function getQuery() {
        return $this->consulta;
    }

    function setQuery($query) {
        $this->consulta = $query;
    }

    function setDatos($consulta_ = null) {
        $this->datos = $this->query(isset($consulta_) ? $consulta_ : $this->consulta);
    }
    /**
     * 
     * @param type $consulta_
     * @return mysqli_result
     */
    function ejecutarQuery($consulta_ = null) {
        return $this->query(isset($consulta_) ? $consulta_ : $this->consulta);
    }
    
    /**
     * 
     * @return mysqli_result
     */
    static function getDatos() {
        return $this->datos;
    }

    /**
     * 
     * @return ObjetoDatos
     */
    public static function getInstancia() {
        if (!self::$instancia instanceof self) {
            self::$instancia = new self;
        }
        return self::$instancia;
    }
}
