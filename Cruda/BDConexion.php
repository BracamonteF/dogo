<?php

namespace Cruda;

class BDConexion extends \mysqli
{
    private static $_instance; //The single instance

    /*
	Get an instance of the Database
	@return Instance
	*/
    public static function getInstance()
    {
        if (!self::$_instance) { // If no instance then make one
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct()
    {
        parent::__construct(\Cruda\BDConfig::HOST, \Cruda\BDConfig::USUARIO, \Cruda\BDConfig::PASS, \Cruda\BDConfig::SCHEMA);
        if ($this->connect_error) {
            echo "Error de Conexion a la base de datos. Esto se trata con excepciones y mensajes amigables <br />";
        }
    }

}
