<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
require_once("./tcpdf/tcpdf.php");
require_once("./tcpdf/config/tcpdf_config.php");

/**
 * Clase encargada de generar los distintos informes del sistema. 
 */
class GeneradorInformes extends TCPDF
{
    private static $estiloCssContenido = <<<EOD
            <style type="text/css">
                table {
                    border-collapse: collapse;
                }
            </style>
            EOD;

    //INFORME DE ARTICULOS CON STOCK
    static function generarInformeStockArticulos($deposito = null, $distrito = null, $articulos = null)
    {

        $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
        $MapperDestino = new \Mappers\Destino();
        $MapperDeposito = new \Mappers\Deposito();

        $NombreDistrito = $MapperDestino->findDistritoById($distrito);
        $NombreDeposito = $MapperDeposito->findById($deposito);

        $articulosBuscados = $MapperDepositoArticulo->stockArticulos($deposito, $distrito, $articulos); //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----

        $documentoPdf = new GeneradorInformes(PDF_PAGE_FORMAT, PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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

        $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/articulos_stock.png">');

        /* SECCIÓN DEL INFORME: TABLA */
        if ($NombreDeposito["combustible"] == "SI") {
         
            $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha:</b> {$fechaGenerado} <b>  Distrito:</b> {$NombreDistrito[0]["descripcion"]} <b>  Depósito:</b> {$NombreDeposito["descripcion"]} - ({$NombreDeposito["legajo"]})</p>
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
        } else {
               
            $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha:</b> {$fechaGenerado} <b>  Distrito:</b> {$NombreDistrito[0]["descripcion"]} <b>  Depósito:</b> {$NombreDeposito["descripcion"]} </p>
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
        }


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
    //INFORME DE ARTICULOS SIN STOCK
    static function generarInformeSinStockArticulos($deposito = null, $distrito = null, $articulos = null)
    {

        $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
        $MapperDestino = new \Mappers\Destino();
        $MapperDeposito = new \Mappers\Deposito();
        
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);
        $NombreDeposito = $MapperDeposito->findById($deposito);

        $articulosBuscados = $MapperDepositoArticulo->sinStockArticulos($distrito, $articulos); //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----

        $documentoPdf = new GeneradorInformes(PDF_PAGE_FORMAT, PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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

        $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/articulos_sin_stock.png">');

        /* SECCIÓN DEL INFORME: TABLA */
        $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha:</b> {$fechaGenerado} <b>  Distrito:</b> {$NombreDistrito[0]["descripcion"]} <b>  Depósito:</b> {$NombreDeposito["descripcion"]} </p>
                <table cellpadding="5">
                    <thead>
                        <tr bgcolor="#F7DF08">
                            <th align="center" style="width:420px"><b>Artículo</b></th>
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
                    <td align="justify" style="width:420px">{$articuloBuscado["descripcioncompleta"]}</td>
                    <td align="center" style="width:120px">{$articuloBuscado['unidad_medida']}</td>
                </tr>
                EOD;
            } else {

                $cuerpoHtmlDocumento .= <<<EOD
                <tr nobr="true">
                    <td align="justify" style="width:420px">{$articuloBuscado["descripcioncompleta"]}</td>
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

        return $documentoPdf->Output("DOGO_Articulos_sin_Stock_" . $fechaGeneradoNombreArchivo . ".pdf", "I");
    }
    //INFORME DE SALIDAS A DESTINOS
    static function generarInformeSalidaDestinos($fechaActual = null, $fechaInicial = null, $fechaFinal = null, $distrito = null, $destinos = null)
    {
        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);
        $MapperMovimientoSalida = new \Mappers\MovimientoSalida();

        $destinatarios = $MapperMovimientoSalida->salidasByDestinatario($fechaActual, $fechaInicial, $fechaFinal, $distrito, $destinos);

        $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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

        $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/salidas_destinos.png">');



        //EVALUA LAS FECHAS QUE COMPRENDEN EL PERIODO
        if (!isset($fechaInicial) || empty($fechaInicial)) {
            $desde = "01/01/2023";
        } else {
            $date = date_create($fechaInicial);
            $desde = date_format($date, 'd/m/Y');
        }

        if (!isset($fechaFinal) || empty($fechaFinal)) {
            $hasta = date('d/m/Y');
        } else {
            $date = date_create($fechaFinal);
            $hasta = date_format($date, 'd/m/Y');
        }

        /* SECCIÓN DEL INFORME: TABLA */
        $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha Generado:</b> {$fechaGenerado} &nbsp;&nbsp;&nbsp;&nbsp; <b>Periodo:</b> desde  {$desde} - hasta  {$hasta} &nbsp;&nbsp;&nbsp;&nbsp; <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                EOD;
        $d = 1;

        foreach ($destinatarios as $destinatario) {

            $totalMovimientos = 0;
            $cd = <<<EOD
            <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center"><b>DESTINATARIO:</b> {$destinatario['destino']}</td>
                    </tr> 
            <table cellpadding="5">
                <thead>
                    <tr bgcolor="#F7DF08">
                        <th align="center"><b>Salida</b></th>
                        <th align="center"><b>Fecha</b></th>
                        <th align="center"><b>Nº comprobante</b></th>
                        <th align="center"><b>Tipo comprobante</b></th>
                        <th align="center"><b>Total</b></th>
                    </tr>
                </thead>
                <tbody>
            EOD;
            foreach ($destinatario["movimiento"] as $movimiento) {
                $totalMovimientos = $totalMovimientos + $movimiento["total_comprobante"];
                $cd .= <<<EOD
                <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center">{$movimiento['id']}</td>
                    <td align="center">{$movimiento['fecha_movimiento']}</td>
                    <td align="center">{$movimiento['numero_comprobante']}</td>
                    <td align="center">{$movimiento["tipo_comprobante"]}</td>
                    <td align="center">$ {$movimiento["total_comprobante"]}</td>
                </tr>
                <tr  nobr="true" >
                    <td align="center" colspan="5">
                    <table WIDTH=100% >
                    <thead >
                        <tr >
                            <th align="center" ><b>Artículo</b></th>
                            <th align="center" ><b>Cantidad</b></th>
                            <th align="center" ><b>Precio Unitario</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
                $i = 0;
                foreach ($movimiento["articulos"] as $articulo) {

                    if ($i % 2 != 0) {
                        $cd .= <<<EOD
                        <tr bgcolor="#F7F6EF" nobr="true" >
                            <td align="left">{$articulo["descripcion"]}</td>
                            <td align="center">{$articulo["cantidad"]}</td>
                            <td align="center">$ {$articulo["precio_unitario"]}</td>
                        </tr>
                        EOD;
                    } else {

                        $cd .= <<<EOD
                        <tr nobr="true" >
                            <td align="left">{$articulo["descripcion"]}</td>
                            <td align="center">{$articulo["cantidad"]}</td>
                            <td align="center">$ {$articulo["precio_unitario"]}</td>
                        </tr>
                        EOD;
                    }
                    $i++;
                }
                $cd .= <<<EOD
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    EOD;
            }
            $total = <<<EOD
            <table cellpadding="5">
                <tbody>           
                    <tr   nobr="true">
                        <td></td>
                        <td></td>
                        <td bgcolor="#EA6B4D" align="center"><b>TOTAL MOVIMIENTOS:</b> $ {$totalMovimientos}
                        </td>
                    </tr>
                </tbody>
            </table>
            EOD;
            $documentoPdf->writeHTML($cuerpoHtmlDocumento . $cd . '</tbody></table><br/><br/><br/>' . $total);

            if ($d < sizeof($destinatarios)) {
                $documentoPdf->AddPage();
            }


            $d++;
        }



        //$documentoPdf->writeHTML('</tbody></table>'); // Se escribe el código HTML correspondiente a la tabla.

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        return $documentoPdf->Output("DOGO_Salidas_Destinos_desde_" . $desde . "_hasta_" . $hasta . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "I");
    }
    //INFORME DE ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO
    static function generarInformeEntradasAutorizacionIngreso($numeroInicial = null, $numeroFinal = null, $distrito = null)
    {

        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $MapperVistaMovimientoEntrada = new \Mappers\VistaMovimientoEntrada();
        $entradas = $MapperVistaMovimientoEntrada->entradasPorRangoAutorizacionIngreso($numeroInicial, $numeroFinal);

        $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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



        /* SECCIÓN DEL INFORME: TABLA */


        $totalMovimientos = 0.00;
        $d = 1;
        foreach ($entradas as $entrada) {
            $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/entradas_por_autorizacion_ingreso.png">');
            $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha Generado:</b> {$fechaGenerado} &nbsp;&nbsp;&nbsp;&nbsp; <b>Rango:</b> desde  {$numeroInicial} - hasta  {$numeroFinal} &nbsp;&nbsp;&nbsp;&nbsp; <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                 <table cellpadding="5">
                <thead>
                    <tr bgcolor="#F7DF08">
                        <th align="center" style="width:8%"><b>Nº</b></th>
                        <th align="center" style="width:8%"><b>A.I.</b></th>
                        <th align="center" style="width:10%"><b>Fecha</b></th>
                        <th align="center" style="width:30%"><b>Proveedor (CUIT/CUIL)</b></th>
                        <th align="center" style="width:15%"><b>O.C. (AÑO)</b></th>
                        <th align="center" style="width:15%"><b>Comprobante (Nº) </b></th>
                        <th align="center" style="width:14%"><b>Total</b></th>
                    </tr>
                </thead>
                <tbody>
                EOD;

            $totalMovimientos = $totalMovimientos + floatval(substr($entrada["derivado_total_comprobante"], 1));
            $fecha = substr($entrada['fecha_movimiento'], 0, 10);

            $cd = <<<EOD
                <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center" style="width:8%">{$entrada['id']}</td>
                    <td align="center" style="width:8%"><b>{$entrada['autorizacion_ingreso']}</b></td>
                    <td align="center" style="width:10%">{$fecha}</td>
                    <td align="center" style="width:30%">{$entrada['razon_social']}</td>
                    <td align="center" style="width:15%">{$entrada['orden_compra']}</td>
                    <td align="center" style="width:15%">{$entrada['tipo_comprobante']}</td>
                    <td align="center" style="width:14%"><b>{$entrada['derivado_total_comprobante']}</b></td>
                </tr>
                <tr  nobr="true" >
                    <td align="center" colspan="7">
                    <table WIDTH=100% >
                    <thead >
                        <tr >
                            <th align="center" style="width:35%"><b>Artículo</b></th>
                            <th align="center" style="width:5%"><b>E.</b></th>
                            <th align="center" style="width:10%"><b>U.M.</b></th>
                            <th align="center" style="width:10%"><b>Cantidad</b></th>
                            <th align="center" style="width:20%"><b>Precio Unitario</b></th>
                            <th align="center" style="width:20%"><b>Total Artículo</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
            $i = 0;
            foreach ($entrada["articulos"] as $articulo) {

                if ($i % 2 != 0) {
                    $cd .= <<<EOD
                        <tr bgcolor="#F7F6EF" nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                } else {

                    $cd .= <<<EOD
                        <tr nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                }
                $i++;
            }
            $cd .= <<<EOD
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    EOD;
            $documentoPdf->writeHTML($cuerpoHtmlDocumento . $cd . '</tbody></table><br/><br/><br/>');
            //$documentoPdf->writeHTML($cuerpoHtmlDocumento . '</tbody></table><br/><br/><br/>');

            if ($d < sizeof($entradas)) {

                $documentoPdf->AddPage();
            }


            $d++;
        }
        /* $total = <<<EOD
        <table cellpadding="5">
            <tbody>           
                <tr   nobr="true">
                    <td></td>
                    <td></td>
                    <td bgcolor="#EA6B4D" align="center"><b>TOTAL MOVIMIENTOS:</b> $ {$totalMovimientos}
                    </td>
                </tr>
            </tbody>
        </table>
        EOD;
        $documentoPdf->writeHTML($total);*/

        //$documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        /* $fi=fopen("c:\\DOGO_Articulos_Stock_" . $fechaGeneradoNombreArchivo . ".html","a")
        or die("NO se pudo crear el archivo");
        fwrite($fi,$cuerpoHtmlDocumento);
        fclose($fi); */

        return $documentoPdf->Output("DOGO_Entradas_Autorizacion_Ingreso_desde_" . $numeroInicial . "_hasta_" . $numeroFinal . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "D");
    }
    //DOCUMENTO MOVIMIENTO DE BIENES
    static function generarMovimietnoBienes($distrito = null, $movimientoBienes = null)
    {

        if (isset($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto'])) {
            $ObjetoCreado = new \Modelo\MovimientoSalida($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']);
            // Obtiene los articulos del movimiento del POST
            foreach ($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']['fk_articulo'] as $idArticulo => $fkA) {

                $Articulos[] = new \Modelo\ArticuloMovimiento(array(
                    "fk_articulo" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["fk_articulo"][$fkA],
                    "cantidad" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["cantidad"][$fkA],
                    "estado" => 1,
                    "precio_unitario" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["preciounitario"][$fkA]
                ));
            }

            $ObjetoCreado->setArticulos_movimiento($Articulos);
        }

        $movimientoBienes = $_SESSION[Cruda\Constantes::ID_SISTEMA]['MovimientoBien'];

        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $pageLayout = array(216, 340);
        $documentoPdf = new GeneradorInformes('p', PDF_UNIT, $pageLayout, true, "UTF-8", false);

        $fechaGenerado = date("m-d-Y", strtotime($ObjetoCreado->getFecha_movimiento()));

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

        $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/movmiento_bienes.png">');

        /* SECCIÓN DEL INFORME: TABLA */
        $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <table cellpadding="5">
                <thead>
                    <tr>
                        <th style="width:40%" ><b>Depósito:</b> {$NombreDistrito[0]["descripcion"]} </th>
                        <th style="width:20%" ></th>
                        <th align="rigth" style="width:40%" ><b>Fecha:</b> {$fechaGenerado} </th>
                    </tr>
                    <tr><th></th></tr>
                    <tr>
                    <th style="width:20%"></th>
                        <th align="center" style="width:30%; border: black 1px solid;"><b>MOVIMIENTO DE BIENES</b></th>
                        <th align="lefth" style="width:30%; border: black 1px solid;">Nº {$movimientoBienes}</th>
                        <th style="width:20%"></th>
                    </tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr >
                        <th style="width:40%; font-size:small;">AREA ENTREGO: Deposito </th>
                        <th align="center" style="width:20%">........................</th>
                        <th style="width:5%"></th>
                        <th align="lefth" style="width:35%; font-size:small;">AREA RECIBIO: ............................................. </th>
                    </tr>
                    <tr>
                        <th style="width:40%; font-size:small;">RESPONSABLE: Jefe de Deposito </th>
                        <th align="center" style="width:20%; font-size:small;">JEFE DISTRITO</th>
                        <th style="width:5%"></th>
                        <th align="lefth" style="width:35%; font-size:small;">RESPONSABLE: ............................................. </th>
                    </tr>
                    </thead>
                </table>
                <tr><th></th></tr>
                <table border="1px" cellpadding="5">
                <thead>
                    <tr >
                        <th align="center" style="width:8%"><b>ITEM</b></th>
                        <th align="center" style="width:8%"><b>UNID</b></th>
                        <th align="center" style="width:8%"><b>CANT</b></th>
                        <th align="center" style="width:53%"><b>ELEMENTO</b></th>
                        <th align="center" style="width:5%"><b>E</b></th>
                        <th align="center" style="width:18%"><b>MATRICULA</b></th>
                    </tr>
                </thead>
                <tbody>
                EOD;

        $MaperArticulo = new \Mappers\Articulo();

        $i = 0;
        foreach ($ObjetoCreado->getArticulos_movimiento() as $articulo) {

            //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----
            $descripcionArticuloSinMarca = str_replace("- Sin Marca", "", $MaperArticulo->findDescripcionCompleta($articulo->getFk_articulo())[0]["descripcioncompleta"]);
            $descripcionArticuloSinModelo = str_replace("- Sin Modelo", "", $descripcionArticuloSinMarca);

            $cuerpoHtmlDocumento .= <<<EOD
                    <tr nobr="true" >
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%">{$articulo->getCantidad()}</td>
                        <td align="lefth" style="width:53%">{$descripcionArticuloSinModelo}</td>
                        <td align="center" style="width:5%">{$articulo->getEstado()}</td>
                        <td align="center" style="width:18%"></td>
                    </tr>
                    EOD;

            $i++;
        }

        while ($i <= 18) {

            $cuerpoHtmlDocumento .= <<<EOD
                    <tr nobr="true" >
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:53%"></td>
                        <td align="center" style="width:5%"></td>
                        <td align="center" style="width:18%"></td>
                    </tr>
                    EOD;

            $i++;
        }

        $cuerpoHtmlDocumento .= '</tbody></table>';
        $cuerpoHtmlDocumento .= <<<EOD
            <table cellpadding="5">
                <thead>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr >
                        <th align="center" style="width:25%">..................................</th>
                        <th align="center" style="width:25%">...................</th>
                        <th align="center" style="width:25%">...................</th>
                        <th align="center" style="width:25%">.......................................</th>
                    </tr>
                    <tr>
                        <th align="center" style="width:25%; font-size:small;">DEPOSITO/PATRIMONIO</th>
                        <th align="center" style="width:25%; font-size:small;">ENTREGO</th>
                        <th align="center" style="width:25%; font-size:small;">RECIBIO</th>
                        <th align="center" style="width:25%; font-size:small;">RESPONSABLE DEL CARGO</th>
                    </tr>
                </thead>
            </table>
            EOD;


        $documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        return $documentoPdf->Output("DOGO_Movimiento_Bien_Nº_" . $movimientoBienes . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "I");
    }
    //DOCUMENTO AUTORIZACION DE INGRESO
    static function generarAutorizacionIngreso($distrito = null, $movimientoBienes = null)
    {

        if (isset($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto'])) {
            $ObjetoCreado = new \Modelo\MovimientoSalida($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']);
            // Obtiene los articulos del movimiento del POST
            foreach ($_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']['fk_articulo'] as $idArticulo => $fkA) {

                $Articulos[] = new \Modelo\ArticuloMovimiento(array(
                    "fk_articulo" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["fk_articulo"][$fkA],
                    "cantidad" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["cantidad"][$fkA],
                    "estado" => 1,
                    "precio_unitario" => $_SESSION[Cruda\Constantes::ID_SISTEMA]['Objeto']["preciounitario"][$fkA]
                ));
            }

            $ObjetoCreado->setArticulos_movimiento($Articulos);

            $movimientoBienes = $_SESSION[Cruda\Constantes::ID_SISTEMA]['MovimientoBien'];

            $MapperDestino = new \Mappers\Destino();
            $NombreDistrito = $MapperDestino->findDistritoById($distrito);

            $pageLayout = array(216, 340);
            $documentoPdf = new GeneradorInformes('p', PDF_UNIT, $pageLayout, true, "UTF-8", false);

            $fechaGenerado = date("m-d-Y", strtotime($ObjetoCreado->getFecha_movimiento()));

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

            $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/movmiento_bienes.png">');

            /* SECCIÓN DEL INFORME: TABLA */
            $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <table cellpadding="5">
                <thead>
                    <tr>
                        <th style="width:40%" ><b>Depósito:</b> {$NombreDistrito[0]["descripcion"]} </th>
                        <th style="width:20%" ></th>
                        <th align="rigth" style="width:40%" ><b>Fecha:</b> {$fechaGenerado} </th>
                    </tr>
                    <tr><th></th></tr>
                    <tr>
                    <th style="width:20%"></th>
                        <th align="center" style="width:30%; border: black 1px solid;"><b>MOVIMIENTO DE BIENES</b></th>
                        <th align="lefth" style="width:30%; border: black 1px solid;">Nº {$movimientoBienes}</th>
                        <th style="width:20%"></th>
                    </tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr >
                        <th style="width:40%; font-size:small;">AREA ENTREGO: Deposito </th>
                        <th align="center" style="width:20%">........................</th>
                        <th style="width:5%"></th>
                        <th align="lefth" style="width:35%; font-size:small;">AREA RECIBIO: ............................................. </th>
                    </tr>
                    <tr>
                        <th style="width:40%; font-size:small;">RESPONSABLE: Jefe de Deposito </th>
                        <th align="center" style="width:20%; font-size:small;">JEFE DISTRITO</th>
                        <th style="width:5%"></th>
                        <th align="lefth" style="width:35%; font-size:small;">RESPONSABLE: ............................................. </th>
                    </tr>
                    </thead>
                </table>
                <tr><th></th></tr>
                <table border="1px" cellpadding="5">
                <thead>
                    <tr >
                        <th align="center" style="width:8%"><b>ITEM</b></th>
                        <th align="center" style="width:8%"><b>UNID</b></th>
                        <th align="center" style="width:8%"><b>CANT</b></th>
                        <th align="center" style="width:53%"><b>ELEMENTO</b></th>
                        <th align="center" style="width:5%"><b>E</b></th>
                        <th align="center" style="width:18%"><b>MATRICULA</b></th>
                    </tr>
                </thead>
                <tbody>
                EOD;

            $MaperArticulo = new \Mappers\Articulo();

            $i = 0;
            foreach ($ObjetoCreado->getArticulos_movimiento() as $articulo) {

                //BUSCAR POR ID DE ARTICULOS (ITERADO) SOBRE ID DE DISTRITO ESPECIFICADO-----
                $descripcionArticuloSinMarca = str_replace("- Sin Marca", "", $MaperArticulo->findDescripcionCompleta($articulo->getFk_articulo())[0]["descripcioncompleta"]);
                $descripcionArticuloSinModelo = str_replace("- Sin Modelo", "", $descripcionArticuloSinMarca);

                $cuerpoHtmlDocumento .= <<<EOD
                    <tr nobr="true" >
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%">{$articulo->getCantidad()}</td>
                        <td align="lefth" style="width:53%">{$descripcionArticuloSinModelo}</td>
                        <td align="center" style="width:5%">{$articulo->getEstado()}</td>
                        <td align="center" style="width:18%"></td>
                    </tr>
                    EOD;

                $i++;
            }

            while ($i <= 18) {

                $cuerpoHtmlDocumento .= <<<EOD
                    <tr nobr="true" >
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:8%"></td>
                        <td align="center" style="width:53%"></td>
                        <td align="center" style="width:5%"></td>
                        <td align="center" style="width:18%"></td>
                    </tr>
                    EOD;

                $i++;
            }

            $cuerpoHtmlDocumento .= '</tbody></table>';
            $cuerpoHtmlDocumento .= <<<EOD
            <table cellpadding="5">
                <thead>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr><th></th></tr>
                    <tr >
                        <th align="center" style="width:25%">..................................</th>
                        <th align="center" style="width:25%">...................</th>
                        <th align="center" style="width:25%">...................</th>
                        <th align="center" style="width:25%">.......................................</th>
                    </tr>
                    <tr>
                        <th align="center" style="width:25%; font-size:small;">DEPOSITO/PATRIMONIO</th>
                        <th align="center" style="width:25%; font-size:small;">ENTREGO</th>
                        <th align="center" style="width:25%; font-size:small;">RECIBIO</th>
                        <th align="center" style="width:25%; font-size:small;">RESPONSABLE DEL CARGO</th>
                    </tr>
                </thead>
            </table>
            EOD;


            $documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

            ob_end_clean();

            $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
            $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
            $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

            return $documentoPdf->Output("DOGO_Autorizacion_Ingreso_Nº_" . $movimientoBienes . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "I");
        }
    }
    //INFORME DE ENTRADAS POR RANGO DE MOVIMIENTO DE BIENES
    static function generarInformeEntradasMovimietnoBienes($distrito = null, $movimientoInicial = null, $movimientoFinal = null, $tipoBien = null)
    {

        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $MapperMovimiento = new \Mappers\VistaMovimientoEntrada();
        $movimientos = $MapperMovimiento->movimientoPorRangoMovimientoBienes($movimientoInicial, $movimientoFinal, $tipoBien);
        if (sizeof($movimientos) != 0) {

            $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

            $fechaGenerado = date("d/m/Y");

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

            $d = 1;
            foreach ($movimientos['data'] as $movimiento) {
                if (isset($movimiento["detalle"])) {

                    $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/entradas_movimiento_bienes.png">');

                    /* SECCIÓN DEL INFORME: TABLA */
                    $cd = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha Generado:</b> {$fechaGenerado} &nbsp;&nbsp;&nbsp;&nbsp; <b>Rango:</b> desde  {$movimientoInicial} - hasta  {$movimientoFinal} &nbsp;&nbsp;&nbsp;&nbsp; <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                EOD;
                    $cd .= <<<EOD
                <table cellpadding="5">
                <thead>
                    <tr bgcolor="#F7DF08">
                        <th align="center" style="width:15%"><b>Nº</b></th>
                        <th align="center" style="width:10%"><b>A.I.</b></th>
                        <th align="center" style="width:10%"><b>Fecha</b></th>
                        <th align="center" style="width:36%"><b>Proveedor (CUIT/CUIL)</b></th>
                        <th align="center" style="width:15%"><b>O.C. (AÑO)</b></th>
                        <th align="center" style="width:14%"><b>Total</b></th>
                    </tr>
                </thead>
                <tbody>
                EOD;

                    $numeroBien = $movimiento['numero_comprobante'] . "_" . substr($movimiento['fecha_movimiento'], 0, 4);

                    switch ($distrito) {
                        case 1:
                            $movimientoBien = $numeroBien . "/RG";
                            break;
                        case 2:
                            $movimientoBien = $numeroBien . "/CF";
                            break;
                        case 3:
                            $movimientoBien = $numeroBien . "/PB";
                        case 4:
                            $movimientoBien = $numeroBien . "/GG";
                            break;
                        case 5:
                            $movimientoBien = $numeroBien . "/PM";
                            break;
                        case 6:
                            $movimientoBien = $numeroBien . "/LH";
                            break;
                        case 7:
                            $movimientoBien = $numeroBien . "/PD";
                            break;
                        case 8:
                            $movimientoBien = $numeroBien . "/SC";
                            break;
                    }


                    $fecha = substr($movimiento['fecha_movimiento'], 0, 10);

                    $cd .= <<<EOD
                <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center" style="width:15%"><b>{$movimientoBien}</b></td>
                    <td align="center" style="width:10%">{$movimiento['autorizacion_ingreso']}</td>
                    <td align="center" style="width:10%">{$fecha}</td>
                    <td align="center" style="width:36%">{$movimiento['razon_social']}</td>
                    <td align="center" style="width:15%">{$movimiento['orden_compra']}</td>
                    <td align="center" style="width:14%"><b>$ {$movimiento['derivado_total_comprobante']}</b></td>
                </tr>
                <tr  nobr="true" >
                    <td align="center" colspan="6">
                    <table WIDTH=100% >
                    <thead >
                        <tr >
                            <th align="center" style="width:35%"><b>Artículo</b></th>
                            <th align="center" style="width:5%"><b>E.</b></th>
                            <th align="center" style="width:10%"><b>U.M.</b></th>
                            <th align="center" style="width:10%"><b>Cantidad</b></th>
                            <th align="center" style="width:20%"><b>Precio Unitario</b></th>
                            <th align="center" style="width:20%"><b>Total Artículo</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
                    $i = 0;
                    foreach ($movimiento["detalle"] as $articulo) {

                        if ($i % 2 != 0) {
                            $cd .= <<<EOD
                        <tr bgcolor="#F7F6EF" nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                        } else {

                            $cd .= <<<EOD
                        <tr nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                        }
                        $i++;
                    }
                    $cd .= <<<EOD
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    EOD;

                    $documentoPdf->writeHTML($cd . '</tbody></table><br/><br/><br/>');

                    if ($d < sizeof($movimientos['data'])) {

                        $documentoPdf->AddPage();
                    }

                    $d++;
                }
            }
            //$documentoPdf->writeHTML($cuerpoHtmlDocumento . '</tbody></table><br/><br/><br/>');

            //$documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

            ob_end_clean();

            $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
            $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
            $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

            /* $fi=fopen("c:\\DOGO_Articulos_Stock_" . $fechaGeneradoNombreArchivo . ".html","a")
        or die("NO se pudo crear el archivo");
        fwrite($fi,$cuerpoHtmlDocumento);
        fclose($fi); */
            $_SESSION['informeVacio'] = "";
            return $documentoPdf->Output("DOGO_Entradas_Movimiento_Bien_desde_" . $movimientoInicial . "_hasta_" . $movimientoFinal . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "D");
        } else {
            header("Location: ../Vista/Informes.php");
        }
    }
    //INFORME DE SALIDAS POR RANGO DE MOVIMIENTO DE BIENES
    static function generarInformeSalidasMovimietnoBienes($distrito = null, $movimientoInicial = null, $movimientoFinal = null, $tipoBien = null)
    {

        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $MapperMovimiento = new \Mappers\VistaMovimientoSalida();
        $movimientos = $MapperMovimiento->movimientoPorRangoMovimientoBienes($movimientoInicial, $movimientoFinal, $tipoBien);

        $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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

        $d = 1;
        foreach ($movimientos['data'] as $movimiento) {

            $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/salidas_movimiento_bienes.png">');

            /* SECCIÓN DEL INFORME: TABLA */
            $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha Generado:</b> {$fechaGenerado} &nbsp;&nbsp;&nbsp;&nbsp; <b>Rango:</b> desde  {$movimientoInicial} - hasta  {$movimientoFinal} &nbsp;&nbsp;&nbsp;&nbsp; <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                 <table cellpadding="5">
                <thead>
                    <tr bgcolor="#F7DF08">
                        <th align="center" style="width:10%"><b>Nº</b></th>
                        <th align="center" style="width:10%"><b>Fecha</b></th>
                        <th align="center" style="width:30%"><b>Comprobante Asociado</b></th>
                        <th align="center" style="width:35%"><b>Destinatario</b></th>
                        <th align="center" style="width:15%"><b>Total</b></th>
                    </tr>
                </thead>
                <tbody>
                EOD;

            $numeroBien = $movimiento['numero_comprobante'] . "_" . substr($movimiento['fecha_movimiento'], 0, 4);

            switch ($distrito) {
                case 1:
                    $movimientoBien = $numeroBien . "/RG";
                    break;
                case 2:
                    $movimientoBien = $numeroBien . "/CF";
                    break;
                case 3:
                    $movimientoBien = $numeroBien . "/PB";
                case 4:
                    $movimientoBien = $numeroBien . "/GG";
                    break;
                case 5:
                    $movimientoBien = $numeroBien . "/PM";
                    break;
                case 6:
                    $movimientoBien = $numeroBien . "/LH";
                    break;
                case 7:
                    $movimientoBien = $numeroBien . "/PD";
                    break;
                case 8:
                    $movimientoBien = $numeroBien . "/SC";
                    break;
            }


            $fecha = substr($movimiento['fecha_movimiento'], 0, 10);

            $cuerpoHtmlDocumento .= <<<EOD
                <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center" style="width:10%"><b>{$movimientoBien}</b></td>
                    <td align="center" style="width:10%">{$fecha}</td>
                    <td align="center" style="width:30%">{$movimiento['comprobante_asociado']}</td>
                    <td align="center" style="width:35%">{$movimiento['nombre_destino']}</td>
                    <td align="center" style="width:15%"><b>$ {$movimiento['derivado_total_comprobante']}</b></td>
                </tr>
                <tr  nobr="true" >
                    <td align="center" colspan="6">
                    <table WIDTH=100% >
                    <thead >
                        <tr >
                            <th align="center" style="width:35%"><b>Artículo</b></th>
                            <th align="center" style="width:5%"><b>E.</b></th>
                            <th align="center" style="width:10%"><b>U.M.</b></th>
                            <th align="center" style="width:10%"><b>Cantidad</b></th>
                            <th align="center" style="width:20%"><b>Precio Unitario</b></th>
                            <th align="center" style="width:20%"><b>Total Artículo</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
            $i = 0;
            foreach ($movimiento["detalle"] as $articulo) {

                if ($i % 2 != 0) {
                    $cuerpoHtmlDocumento .= <<<EOD
                        <tr bgcolor="#F7F6EF" nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                } else {

                    $cuerpoHtmlDocumento .= <<<EOD
                        <tr nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                }
                $i++;
            }
            $cuerpoHtmlDocumento .= <<<EOD
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    EOD;

            $documentoPdf->writeHTML($cuerpoHtmlDocumento . '</tbody></table><br/><br/><br/>');

            if ($d < sizeof($movimientos['data'])) {

                $documentoPdf->AddPage();
            }

            $d++;
        }

        //$documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        /* $fi=fopen("c:\\DOGO_Articulos_Stock_" . $fechaGeneradoNombreArchivo . ".html","a")
        or die("NO se pudo crear el archivo");
        fwrite($fi,$cuerpoHtmlDocumento);
        fclose($fi); */

        return $documentoPdf->Output("DOGO_Salidas_Movimiento_Bien_desde_" . $movimientoInicial . "_hasta_" . $movimientoFinal . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "D");
    }
    //INFORME DE ENTRADAS POR ORDEN DE COMPRA
    static function generarInformeEntradasPorOrdenCompra($distrito = null, $numeroOrden = null, $anoOrden = null)
    {

        $MapperDestino = new \Mappers\Destino();
        $NombreDistrito = $MapperDestino->findDistritoById($distrito);

        $MapperMovimiento = new \Mappers\VistaMovimientoEntrada();
        $movimientos = $MapperMovimiento->movimientoPorOrdenCompra($numeroOrden, $anoOrden);

        $documentoPdf = new GeneradorInformes('L', PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);

        $fechaGenerado = date("d/m/Y");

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
        $documentoPdf->writeHTML('<img src="./img/imagenes_reportes/entradas_orden_compra.png">');

        $totalMovimientos = 0.00;
        /* SECCIÓN DEL INFORME: TABLA */
        $cuerpoHtmlDocumento = GeneradorInformes::$estiloCssContenido . <<<EOD
                <p ><b>Fecha Generado:</b> {$fechaGenerado} &nbsp;&nbsp;&nbsp;&nbsp; <b>Orden de Compra:</b> Nº {$numeroOrden} - {$anoOrden} &nbsp;&nbsp;&nbsp;&nbsp; <b>Depósito:</b> {$NombreDistrito[0]["descripcion"]}</p> 
                 <table cellpadding="5">
                    <thead>
                        <tr bgcolor="#F7DF08">
                        <th align="center" style="width:15%"><b>Nº</b></th>
                        <th align="center" style="width:10%"><b>A.I.</b></th>
                        <th align="center" style="width:10%"><b>Fecha</b></th>
                        <th align="center" style="width:20%"><b>Comprobante</b></th>
                        <th align="center" style="width:30%"><b>Proveedor (CUIT/CUIL)</b></th>
                        <th align="center" style="width:15%"><b>Total</b></th>
                        </tr>
                    </thead>
                <tbody>
                EOD;
        foreach ($movimientos['data'] as $movimiento) {

            $totalMovimientos = $totalMovimientos + floatval($movimiento["derivado_total_comprobante"]);

            $fecha = substr($movimiento['fecha_movimiento'], 0, 10);

            $cuerpoHtmlDocumento .= <<<EOD
                <tr  bgcolor="#C5C58B" nobr="true">
                    <td align="center" style="width:15%"><b>{$movimiento['id']}</b></td>
                    <td align="center" style="width:10%">{$movimiento['autorizacion_ingreso']}</td>
                    <td align="center" style="width:10%">{$fecha}</td>
                    <td align="center" style="width:20%">{$movimiento['tipo_comprobante']}</td>
                    <td align="center" style="width:30%">{$movimiento['razon_social']}</td>
                    <td align="center" style="width:15%"><b>$ {$movimiento['derivado_total_comprobante']}</b></td>
                </tr>
                    <tr  nobr="true" >
                    <td align="center" colspan="5">
                    <table WIDTH=100% >
                    <thead >
                        <tr >
                            <th align="center" style="width:35%"><b>Artículo</b></th>
                            <th align="center" style="width:5%"><b>E.</b></th>
                            <th align="center" style="width:10%"><b>U.M.</b></th>
                            <th align="center" style="width:10%"><b>Cantidad</b></th>
                            <th align="center" style="width:20%"><b>Precio Unitario</b></th>
                            <th align="center" style="width:20%"><b>Total Artículo</b></th>
                        </tr>
                    </thead>
                    <tbody>
                EOD;
            $i = 0;
            foreach ($movimiento["detalle"] as $articulo) {

                if ($i % 2 != 0) {
                    $cuerpoHtmlDocumento .= <<<EOD
                        <tr bgcolor="#F7F6EF" nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                } else {

                    $cuerpoHtmlDocumento .= <<<EOD
                        <tr nobr="true" >
                            <td align="left" style="width:35%">{$articulo["descripcion"]}</td>
                            <td align="center" style="width:5%">{$articulo["estado"]}</td>
                            <td align="center" style="width:10%">{$articulo["unidad_medida"]}</td>
                            <td align="center" style="width:10%">{$articulo["cantidad"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["precio_unitario"]}</td>
                            <td align="center" style="width:20%">$ {$articulo["total_articulo"]}</td>
                        </tr>
                        EOD;
                }
                $i++;
            }
            $cuerpoHtmlDocumento .= <<<EOD
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    EOD;
        }

        $total = <<<EOD
                <table cellpadding="5">
                    <tbody>           
                        <tr   nobr="true">
                            <td></td>
                            <td></td>
                            <td bgcolor="#EA6B4D" align="center"><b>TOTAL MOVIMIENTOS:</b> $ {$totalMovimientos}
                            </td>
                        </tr>
                    </tbody>
                </table>
                EOD;
        //$documentoPdf->writeHTML($cuerpoHtmlDocumento); // Se escribe el código HTML correspondiente a la tabla.
        $documentoPdf->writeHTML($cuerpoHtmlDocumento . '</tbody></table><br/><br/><br/>' . $total);

        ob_end_clean();

        $fechaGeneradoNombreArchivo = str_replace("/", "-", $fechaGenerado); // Se reemplaza "/" por "-".
        $fechaGeneradoNombreArchivo = str_replace(" ", "-", $fechaGeneradoNombreArchivo); // Se reemplaza " " por "-".
        $fechaGeneradoNombreArchivo = str_replace(":", "", $fechaGeneradoNombreArchivo); // Se eliminan ":".

        /* $fi=fopen("c:\\DOGO_Articulos_Stock_" . $fechaGeneradoNombreArchivo . ".html","a")
        or die("NO se pudo crear el archivo");
        fwrite($fi,$cuerpoHtmlDocumento);
        fclose($fi); */

        return $documentoPdf->Output("DOGO_Entradas_Orden_Compra_" . "Nº" . $numeroOrden . "-" . $anoOrden . "_fecha_" . $fechaGeneradoNombreArchivo . ".pdf", "D");
    }
}
