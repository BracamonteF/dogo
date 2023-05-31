<?php
class generador extends \Cruda\BDMapper implements \Cruda\MapperInterface
{
    function __construct()
    {
        $this->nombreTabla = \Cruda\BDConfig::SCHEMA_USUARIOS.".permiso";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    function generar()
    {
        $this->query = "SELECT id, descripcion FROM {$this->nombreTabla} WHERE fk_sistema = 1";
        $this->resultset = $this->bdconexion->query($this->query);

        // Verificar si hay resultados
        if ($this->resultset->num_rows > 0) {
            $archivo = fopen('Permisos.php', 'w');
    
            // Escribir el encabezado del archivo
            fwrite($archivo, "<?php\n\n");
            fwrite($archivo, "namespace Cruda;\n\n");
            fwrite($archivo, "setlocale(LC_TIME, 'es_AR.utf8');\n\n");
            fwrite($archivo, "/**\n");
            fwrite($archivo, " *\n");
            fwrite($archivo, " * Clase para almacenar los permisos de sistema.\n");
            fwrite($archivo, " * Debe coincidir con la bd.\n");
            fwrite($archivo, " *\n");
            fwrite($archivo, " */\n");
            fwrite($archivo, "class Permisos {\n\n");
            
            // Recorrer los resultados y generar las constantes
            while ($fila = $this->resultset->fetch_assoc()) {
                // Obtener el nombre de la constante a partir de la descripción
                $nombreConstante = strtoupper(str_replace(' ', '_', $fila['descripcion']));
                $nombreConstante = str_replace('-', '_', $nombreConstante);
                
                // Escribir la constante en el archivo
                fwrite($archivo, "    const $nombreConstante = {$fila['id']};\n");
            }
            
            // Escribir el cierre de la clase
            fwrite($archivo, "}\n");
            
            // Cerrar el archivo
            fclose($archivo);
            
            echo "Archivo de constantes generado exitosamente.";
        } else {
            echo "No se encontraron datos en la tabla 'permiso'.";
        }
    }
}

?>
