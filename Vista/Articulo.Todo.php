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
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Articulos</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Articulos
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="Articulo.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>

                <script>
                    var columnasSinSort = [3];
                </script>
                <script src="../gui/tablaSort.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Nomenclador</th>
                            <th class="exporta">Descripci&oacute;n</th>
                            <th class="exporta">Unidad</th>
                            <th style="text-align: center; width: 13%">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <?php
                            /*
                            Explicación - descripción
                            $idCuenta = $Item->getFk_cuenta();
                            $arrayBD = $Mapper->findCuentaById($idCuenta);
                            $CuentaInstanciada = new \Modelo\Cuenta($arrayBD);
                            $Item->setCuenta($CuentaInstanciada);
                            */
                            $Item->setNomenclador(new \Modelo\Nomenclador($Mapper->findNomencladorById($Item->getFk_nomenclador())));
                            if ($Item->getFk_unidadMedida())
                                $Item->setUnidadMedida(new \Modelo\UnidadMedida($Mapper->findUnidadMedidaById($Item->getFk_unidadMedida())));
                            ?>
                            <tr>
                                <td title="<?= $Item->getNomenclador(); ?>">
                                    <?= $Item->getNomenclador()->getId(); ?>
                                </td>
                                <td>
                                    <?= $Item->getDescripcion(); ?>
                                </td>
                                <td>
                                    <?= $Item->getUnidadMedida(); ?>
                                </td>
                                <td style="text-align: center; width: 13%">
                                    <a name="" id="" class="btn btn-outline-warning" href="Articulo.Editar.php?id=<?= $Item->getId(); ?>" role="button"><i class="oi oi-pencil"> </i> Editar</a>
                                    <a name="" id="generar_barcode_<?= $Item->getId(); ?>" class="btn btn-outline-success" href="#" data-toggle="modal" data-target="#modalCodigo" role="button" onclick="codigo(<?= $Item->getId(); ?>)"><i class="bi bi-upc"> </i> Código</a>
                                </td>
                            </tr>
                        <?php
                        } ?>

                    </tbody>
                </table>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="modalCodigo" aria-hidden="true" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered" style=" max-width: 900px !important; width: auto !important; margin: 0 auto;">
                    <div class="modal-content">
                        <div class="modal-header bg-secondary">
                            <h5 class="modal-title" style="color: aliceblue;">Código de Barras</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" id="modal_body" style="display: flex; justify-content: center;">

                            <form action="#" id="modalForm" method="post">
                                <img style="align-items: center;" id="img_print" src="" />
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <input type="button" id="printButton" class="btn btn-success" value="imprimir" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <p>Opciones</p>
            <p>
                <a href="Articulo.Agregar.php" class="btn btn-success">
                    <i class="oi oi-plus"> </i> Agregar
                </a>
            </p>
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
            // Redirigir a la página HTML original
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