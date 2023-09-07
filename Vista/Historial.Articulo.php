<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR);

$Mapper = new \Mappers\Articulo();
$Array = $Mapper->findAll();
$Coleccion = new \Modelo\ArticuloColeccion($Array);

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <link rel="stylesheet" href="../lib/style.css" />
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Articulos</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Historial de Articulo
                </h5>
            </div>
            <div class="card-body">
               <!-- <div class="contenedor-historial">
                    <div class="contenedor-titulo">
                        <div class="titulo entradas">
                        <div class="contenedor-mensaje">
                            ENTRADAS
                        </div>
                        </div>
                        <div class="titulo salidas">
                        <div class="contenedor-mensaje">
                            SALIDAS
                        </div>
                        </div>
                    </div>
                </div>
                <div class="contenedor-historial">
                    <div class="historial">

                        <div class="mensaje entrada">
                            <div class="contenedor-mensaje">
                                <p style="font-size: 20"><i class="bi bi-plus-circle-fill" style="zoom: 150%"></i><em> 02/09/2023 - Kit de filtros toyota 2.8 [50/$58000] </em></p>
                                <p style="padding-left: 5%"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> PROVEEDOR:</b> Distribuidora Bahía Blanca [CUIT: 30158945362]</p>
                                <p style="padding-left: 5%; margin-top: -15"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> AGENTE:</b> Valeria Ayan</p>
                            </div>
                        </div>
                        <div class="mensaje salida">
                            <div class="contenedor-mensaje">
                                <p style="font-size: 20"><i class="bi bi-dash-circle-fill" style="zoom: 150%"></i><em> 10/09/2023 - Kit de filtros toyota 2.8 [3/$58000] </em></p>
                                <p style="padding-left: 5%"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> DESTINO:</b> Movil VP-PT437 [DOMINIO: LQV897]</p>
                                <p style="padding-left: 5%; margin-top: -15"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> AGENTE:</b> Gustavo La Capra</p>
                            </div>
                        </div>
                        <div class="mensaje salida">
                            <div class="contenedor-mensaje">
                                <p style="font-size: 20"><i class="bi bi-dash-circle-fill" style="zoom: 150%"></i><em> 12/09/2023 - Kit de filtros toyota 2.8 [2/$58000] </em></p>
                                <p style="padding-left: 5%"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> DESTINO:</b> Distrito Rio Gallegos</p>
                                <p style="padding-left: 5%; margin-top: -15"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> AGENTE:</b> Valeria Ayan</p>
                            </div>
                        </div>
                        <div class="mensaje entrada">
                            <div class="contenedor-mensaje">
                                <p style="font-size: 20"><i class="bi bi-plus-circle-fill" style="zoom: 150%"></i><em> 15/10/2023 - Kit de filtros toyota 2.8 [10/$75000] </em></p>
                                <p style="padding-left: 5%"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> PROVEEDOR:</b> Distribuidora Bahía Blanca [CUIT: 30158945362]</p>
                                <p style="padding-left: 5%; margin-top: -15"><i class="bi bi-circle-fill" style="zoom: 50%"></i><b> AGENTE:</b> Valeria Ayan</p>
                            </div>
                        </div>
                    </div>
                </div>-->





                
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>
<?php
//REVISAR PARA NO USAR MODAL, CODIGO DE BARRA DIRECTO A PDF PARA IMPRIMIR
/*require_once('tcpdf/tcpdf.php');

// Crea una instancia de la clase TCPDF
$pdf = new TCPDF();

// Establece la configuración del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Code 39 Barcode with Ñ');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 10);

// Agrega una nueva página
$pdf->AddPage();

// Genera el código de barras con la letra "Ñ"
$barcode = '123456';

// Agrega la letra "Ñ" como texto adicional en el código de barras

$
$barcodeWithText = 'Ñ' . $barcode;

// Dibuja el código de barras en el documento
$pdf->write1DBarcode($barcodeWithText, 'C39', '', '', '', 18, 0.4, '', 'N');

// Salida del documento PDF
$pdf->Output('barcode.pdf', 'I');*/
?>
<script type="text/javascript">
    $('#printButton').on('click', function() {

        const contenidoModal = document.querySelector('.modal-body').innerHTML;
        const ventanaImpresion = window.open('', '_blank');

        ventanaImpresion.document.write('<html><head><title>Impresión</title>');

        //Alinea el CB en el centro
        ventanaImpresion.document.write('<style>');
        ventanaImpresion.document.write('@page { size: landscape; }');
        ventanaImpresion.document.write('body { display: flex; justify-content: center;}');
        ventanaImpresion.document.write('.modal-content { display: inline-block; }');
        ventanaImpresion.document.write('.modal-content { margin: 0 auto; }');
        ventanaImpresion.document.write('</style>');

        // Cargar estilos de Bootstrap en la ventana de impresión
        //ventanaImpresion.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
        ventanaImpresion.document.write('</head><body><table>');
        ventanaImpresion.document.write('<tr><td>');
        ventanaImpresion.document.write(contenidoModal);
        ventanaImpresion.document.write('</td></tr>');
        ventanaImpresion.document.write('<tr><td>');
        ventanaImpresion.document.write(contenidoModal);
        ventanaImpresion.document.write('</td></tr>');
        ventanaImpresion.document.write('<tr><td>');
        ventanaImpresion.document.write(contenidoModal);
        ventanaImpresion.document.write('</td></tr>');
        ventanaImpresion.document.write('</table></body></html>');

        ventanaImpresion.document.close();

        ventanaImpresion.addEventListener('afterprint', function() {
            ventanaImpresion.close();
            //Redirigir a la página HTML original
            //window.location.reload();
        });

        ventanaImpresion.onload = function() {
            ventanaImpresion.print();
        }

    });

    function codigo(id) {
        var data = {
            id_articulo: id
        };

        $.ajax({
            method: "POST",
            url: "Articulo.DescripcionCompleta.php",
            data: data
        }).done(function(result) {
            articulo = $.parseJSON(result);

            $('#img_print').attr("src", "../lib/php-barcode-master\\barcode.php?text=" + articulo["label"] + "&size=150&codetype=Code39&print=true");

            $.post("guardarImagen.php", {
                filepath: "../lib/img/codigos_generados/" + articulo["label"] + ".png",
                text: articulo["label"]
            });

        }).fail(function() {
            alert("error");
        });
    };
</script>