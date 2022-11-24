<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
include_once 'Workflow.class.php';

/**
 * Clase de constantes del sistema de Roles y Permisos
 * 
 * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
 */
class PermisosSistema {

    const PERMISO_CONSULTAR = "Consultar";
    const PERMISO_CARGAR = "Cargar";
    const PERMISO_SALIR = "Salir";
    const PERMISO_LOGIN = "Ingresar";
    const PERMISO_PANELCONTROL = "Panel de Control";
    const ROL_ESTANDAR = "Estandar";
    const ROL_ADMIN = "Administrador";
    const ROL_INVITADO = "Invitado";

}

/**
 * 
 * Clase para mantener control de acceso al sistema.
 * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
 * 
 */
class ControlAcceso {

    public $datos;
    public $ubicacion;

    /**
     *
     * @var UsuarioGoogle
     * @since version 2.0 [08/06/2018]
     */
    public $usuario;
    static $clasesMetodo = array("manual" => "Usuario", "google" => "UsuarioGoogle");

    const URL_INVALIDO = "usuarioinvalido.php";
    const URL_ADMIN = "subida.php";
    const URL_ESTANDAR = "subida.php";

    /**
     * 
     * Verifica si el usuario posee un permiso y en caso contrario lo redirecciona a la Home.
     * 
     * @param String $permiso_
     * @return void 
     * 
     * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
     * 
     */
    static function requierePermiso($permiso_) {
        if (!self::verificaPermiso($permiso_, $_SESSION['usuarioEMesas'])) {
            header("Location: " . Cruda\Constantes::HOMEURL);
            die();
        }
        return true;
    }

    /**
     * 
     * Verifica si el usuario posee un permiso y en caso contrario lo redirecciona a la Home.
     * 
     * @param String $permiso_
     * @return void 
     * 
     * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
     * 
     */
    static function chequeaParametroId($id) {
        if (!$id || !is_numeric($id)) {
            header("Location: " . Cruda\Constantes::HOMEURL);
            die();
        }
    }

    /**
     * 
     * Método para verificar si un usuario posee un permiso específico.
     * 
     * @param String $permiso_
     * @param Usuario $Usuario Obtenido de la Sesion
     * @return Boolean Description
     * 
     * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
     * 
     */
    static function verificaPermiso($permiso_) {
        $Usuario = $_SESSION['usuarioEMesas'];
        if ($Usuario == null) {
            return false;
        }
        foreach ($Usuario->roles as $Rol) {
            foreach ($Rol->permisos as $Permiso) {
                if ($permiso_ == $Permiso->nombre) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Verifica si el usuario está logueado en el sistema (cargado en la sesión)
     * @return mixed Redirecciona a la Home del sistema caso el usuario no esté logueado.
     */
    static function verificaLogin() {

        if (!isset($_SESSION['usuarioEMesas']) || (!is_a($_SESSION['usuarioEMesas'], "Usuario"))) {
            header("Location: " . Cruda\Constantes::HOMEURL);
        } else if ($_SESSION['usuarioEMesas']->estado == Usuario::USUARIO_INHABILITADO) {
            header("Location: " . self::URL_INVALIDO);
        }
        return null;
    }

    /**
     * 
     * @param type $email_
     * @param type $metodo_
     * @static
     * @todo [15/06/2017] El método está pensado para instanciar usuarios Google. Se debe generalizar.
     * @since version 2.0 [08/06/2018] El método deja de ser estático.
     */
    function creaSesion($email_, $metodo_ = Usuario::METODO_MANUAL, $googleid_ = null, $imagen_ = null, $nombre_ = null) {

        $this->usuario = new UsuarioGoogle($email_, $googleid_, $imagen_, $nombre_);
        $_SESSION['usuarioEMesas'] = $this->usuario;
//        var_dump($this->usuario);
    }

    /**
     * 
     */
    function __construct() {

        $this->ubicacion = Cruda\Constantes::SERVER . $_SERVER["PHP_SELF"];

        /**
         * Crea la sesión del Usuario caso la página de origen de los datos pasados por formulario sea el index.
         */
        if (isset($_SERVER["HTTP_REFERER"]) && $_SERVER["HTTP_REFERER"] == Cruda\Constantes::HOMEURL && isset($_POST['email'])) {
            $this->creaSesion($_POST['email'], Usuario::METODO_GOOGLE, $_POST['googleid'], $_POST['imagen'], $_POST['nombre']);
            $this->redireccionaIndex();
        }
        
        /**
         * Verificación Inicial del Usuario caso la página no sea el index.
         */
        if ($this->ubicacion != Cruda\Constantes::HOMEURL && $this->ubicacion != self::URL_INVALIDO) {
            unset($_SESSION["HTTP_REFERER"]);
            self::verificaLogin();
        } else {
            $_SESSION["HTTP_REFERER"] = Cruda\Constantes::HOMEURL;
        }

        $this->usuario = isset($_SESSION['usuarioEMesas']) ? $_SESSION['usuarioEMesas'] : null;


        /**
         * Luego de loguear, redireccion al index correspondiente a cada usuario.
         */
        if (
                ($this->ubicacion == Cruda\Constantes::HOMEURL) &&
                (isset($_SESSION['usuarioEMesas'])) &&
                (is_a($_SESSION['usuarioEMesas'], 'UsuarioGoogle'))
        ) {
            $this->redireccionaIndex();
        }
    }

    /**
     * 
     */
    function redireccionaIndex() {
//        if ($_SESSION['usuarioEMesas']->estado == Usuario::USUARIO_INHABILITADO) {
//            $this->ubicacion = self::URL_INVALIDO;
//        } else {
            $this->ubicacion = self::verificaPermiso(PermisosSistema::PERMISO_PANELCONTROL) ? self::URL_ADMIN : self::URL_ESTANDAR;
//        }
        header("Location: {$this->ubicacion}");
    }

}

$ControlAcceso = new ControlAcceso();
