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
        $MapperDestino = new \Mappers\Destino();

        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $articulosBuscados = $MapperDistritoArticulo->stockArticulos($distrito, $articulos); //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----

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
                <p ><b>Fecha:</b> {$fechaGenerado} <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]} </p>
                <table cellpadding="5">
                    <thead>
                        <tr bgcolor="#F7DF08">
                            <th align="center" style="width:300px"><b>Artículo</b></th>
                            <th align="center" style="width:120px"><b>Stock</b></th>
                            <th align="center" style="width:120px"><b>Unidad de Medida</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;

        $i = 0;

        foreach ($articulosBuscados as $articuloBuscado) {

            if ($i % 2 != 0) {

                $cuerpoHtmlDocumento .= <<<EOD
                <tr bgcolor="#F7F6EF" nobr="true">
                    <td align="justify" style="width:300px">{$articuloBuscado["descripcioncompleta"]}</td>
                    <td align="center" style="width:120px">{$articuloBuscado['derivado_stock']}</td>
                    <td align="center" style="width:120px">{$articuloBuscado['unidad_medida']}</td>
                </tr>
                EOD;
            } else {

                $cuerpoHtmlDocumento .= <<<EOD
                <tr nobr="true">
                    <td align="justify" style="width:300px">{$articuloBuscado["descripcioncompleta"]}</td>
                    <td align="center" style="width:120px">{$articuloBuscado['derivado_stock']}</td>
                    <td align="center" style="width:120px">{$articuloBuscado['unidad_medida']}</td>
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

    static function generarInformeSalidaDestinos($fechaActual = null, $fechaInicial = null, $fechaFinal = null, $distrito = null, $destinos = null)
    {
        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);
        $MapperMovimientoSalida = new \Mappers\MovimientoSalida();

        $destinatarios = $MapperMovimientoSalida->salidasByDestinatario($fechaActual, $fechaInicial, $fechaFinal, $distrito, $destinos);

        $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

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
                <p ><b>Fecha:</b> {$fechaGenerado} <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                <table cellpadding="5">
                    <thead>
                        <tr bgcolor="#F7DF08">
                            <th align="center"><b>Salida</b></th>
                            <th align="center"><b>Fecha</b></th>
                            <th align="center"><b>Nº comprobante</b></th>
                            <th align="center"><b>Total</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;

        $i = 0;
        foreach ($destinatarios as $destinatario) {

            $cuerpoHtmlDocumento .= <<<EOD
                        <tr bgcolor="#F7DF08" nobr="true">
                            <td align="center"  colspan="4">{$destinatario['destino']}</td>
                        </tr>
            EOD;
            foreach ($destinatario["movimiento"] as $movimiento) { 
        
            if ($i % 2 != 0) {
                $cuerpoHtmlDocumento .= <<<EOD
                <tr bgcolor="#F7F6EF" nobr="true">
                    <td align="center">{$movimiento['id']}</td>
                    <td align="center">{$movimiento['numero_comprobante']}</td>
                    <td align="center">{$movimiento["tipo_comprobante"]}</td>
                    <td align="center">{$movimiento["total_comprobante"]}</td>
                </tr>
                EOD;
            } else {
                $cuerpoHtmlDocumento .= <<<EOD
                <tr nobr="true">
                    <td align="center">{$movimiento['id']}</td>
                    <td align="center">{$movimiento["numero_comprobante"]}</td>
                    <td align="center">{$movimiento["tipo_comprobante"]}</td>
                    <td align="center">{$movimiento["total_comprobante"]}</td>
                </tr>
                EOD;
            }

            foreach ($movimiento["articulos"] as $articulo) {
                $cuerpoHtmlDocumento .= <<<EOD
                <tr nobr="true">
                    <td align="center">{$articulo['id']}</td>
                    <td align="center">{$articulo["numero_comprobante"]}</td>
                    <td align="center">{$articulo["tipo_comprobante"]}</td>
                </tr>
                EOD;
            }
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
