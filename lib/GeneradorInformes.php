<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
require_once("./tcpdf/tcpdf.php");
require_once("./tcpdf/config/tcpdf_config.php");
/**
 * Clase encargada de generar los distintos informes del sistema. 
 */
class GeneradorInformes extends TCPDF
{

    private static $cabecera = '<img src="./img/imagenes_reportes/articulos_stock.png">';
    private static $estiloCssContenido = <<<EOD
            <style type="text/css">
                table {
                    border-collapse: collapse;
                }
            </style>
            EOD;

    static function generarInformeStockArticulos($distrito = null, $articulos = null)
    {

        $MapperDistritoArticulo = new \Mappers\DistritoArticulo();

        /* CONDICIONALES DE ACUERDO A LOS DATOS POR LOS QUE SE FILTRA EL INFORME */

        if (empty($distrito) && empty($articulos)) { // No se completó el distrito ni articulos.

            $articulosBuscados = $MapperDistritoArticulo->findAll();
            
        } else if (!empty($distrito) && empty($articulos)) { // Si se completó el distrito pero no articulos.

            $articulosBuscados = $MapperDistritoArticulo->findAll(); //BUSCAR POR ID DE DISTRITO TODOS LOS ARTICULOS-----

        } else if (empty($distrito) && !empty($articulos)) { // Si se completó el articulos pero no distrito.
            
            $articulosBuscados = $MapperDistritoArticulo->articulosByID(null, $articulos); //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE TODOS LOS DISTRITOS-----
           
        } else {

            $articulosBuscados = $MapperDistritoArticulo->articulosByID($distrito, $articulos); //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----
        }

        $documentoPdf = new GeneradorInformes(PDF_PAGE_FORMAT, PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y H:i:s");

        /* INFORMACIÓN BÁSICA DEL DOCUMENTO */
        $documentoPdf->SetCreator(PDF_CREATOR);
        $documentoPdf->SetKeywords("Deposito Operativo de Gestión Online, DOGO, PDF, Informe");

        /* PROPIEDADES DEL DOCUMENTO */
        $documentoPdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        $documentoPdf->SetFont(PDF_FONT_NAME_MAIN, "", PDF_FONT_SIZE_MAIN - 2);
        $documentoPdf->setFooterData(array(128, 128, 128), array(230, 230, 230));
        $documentoPdf->setFooterFont(array(PDF_FONT_NAME_DATA, "", PDF_FONT_SIZE_DATA));
        $documentoPdf->setFooterMargin(PDF_MARGIN_FOOTER);
        $documentoPdf->Footer();
        $documentoPdf->SetTextColorArray(array(0, 0, 0));
        $documentoPdf->AddPage();

        $documentoPdf->writeHTML(GeneradorInformes::$cabecera);

        /* SECCIÓN DEL INFORME: TABLA */

        $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha:</b> {$fechaGenerado} <b>Lugar:</b> </p>
                <table cellpadding="5">
                    <thead>
                        <tr bgcolor="#F7DF08">
                            <th align="center"><b>Artículo</b></th>
                            <th align="center"><b>Stock</b></th>
                            <th align="center"><b>Unidad de Medida</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
                
        $i = 0;
        foreach ($articulosBuscados as $articuloBuscado) {
            
            if($i%2 != 0){
                $cuerpoHtmlDocumento .= <<<EOD
                <tr bgcolor="#F7F6EF" nobr="true">
                    <td align="center">{$articuloBuscado['id']}</td>
                    <td align="center">{$articuloBuscado['derivado_stock']}</td>
                    <td align="center">{$articuloBuscado['derivado_precio']}</td>
                </tr>
                EOD;
            }else{
                $cuerpoHtmlDocumento .= <<<EOD
                <tr nobr="true">
                    <td align="center">{$articuloBuscado['id']}</td>
                    <td align="center">{$articuloBuscado['derivado_stock']}</td>
                    <td align="center">{$articuloBuscado['derivado_precio']}</td>
                </tr>
                EOD;
            }
            
            $i++;
        }

        $cuerpoHtmlDocumento .= '</tbody></table>';

        $documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        return $documentoPdf->Output("DOGO_Articulos_Stock_" . $fechaGeneradoNombreArchivo . ".pdf", "I");
    }

    
}
