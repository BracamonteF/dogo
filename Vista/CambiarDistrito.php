<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CAMBIO_DE_DISTRITO_RG_SC); 


$mapperUsuario = new \Mappers\Usuario();
$mapperDistrito = new \Mappers\Distrito();


// Obtener el valor actual del distrito
$distritoActual = $_SESSION['distrito'];

$objetoDistritoViejo = new \Modelo\Distrito($mapperDistrito->findById($_SESSION['distrito']));

// Cambiar el valor del distrito
$nuevoDistrito = ($distritoActual == \Cruda\Constantes::DISTRITO_RIO_GALLEGOS) ? \Cruda\Constantes::DISTRITO_SEDE_CENTRA : \Cruda\Constantes::DISTRITO_RIO_GALLEGOS;

// Actualizar la variable de sesión con el nuevo valor
$_SESSION['distrito'] = $nuevoDistrito;


try{
    $mapperUsuario->cambiarDistrito($_SESSION['nombre_usuario'], $_SESSION['distrito']);
}
catch (\Exception $ex){
    throw $ex;
}
$objetoDistrito = new \Modelo\Distrito($mapperDistrito->findById($_SESSION['distrito']));

// Crear un array con el nuevo distrito
$response = array('distrito' => $_SESSION['distrito'], 'nombre_distrito' => $objetoDistrito->getDescripcion(), "distrito_viejo" => $objetoDistritoViejo->getDescripcion());

// Devolver la respuesta al JavaScript
echo json_encode($response);
?>