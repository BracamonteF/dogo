<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_SALIDAS);

$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMoviles = new \Mappers\DestinoMovil();
$MapperDestinos = new \Mappers\Destino();


$ArrayFindAllAgentes = $MapperAgentes->findBusqueda("");
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles("");
$ArrayFindAllAreas = $MapperDestinos->findDescripcionCompletaAreas("");
$ArrayFindAllExternos = $MapperDestinos->findDescripcionCompletaExterno("");
$ArrayFindAllDelegaciones = $MapperDestinos->findDescripcionCompletaDelegacion("");
$ArrayFindAllObras = $MapperDestinos->findDescripcionCompletaObras("");
$ArrayFindAllDistritos = $MapperDestinos->findDescripcionCompletaDistritos("");

$solicitantes = array();
$moviles = array();

foreach ($ArrayFindAllDistritos as $Distrito) {
    $solicitantes[] =  array("id" => $Distrito["id"], "label" => $Distrito["descripcioncompleta"]);
}
foreach ($ArrayFindAllAreas as $Area) {
    $solicitantes[] =  array("id" => $Area["id"], "label" => $Area["descripcioncompleta"]);
}
foreach ($ArrayFindAllExternos as $Externo) {
    $solicitantes[] =  array("id" => $Externo["id"], "label" => $Externo["descripcioncompleta"]);
}
foreach ($ArrayFindAllDelegaciones as $Delegacion) {
    $solicitantes[] =  array("id" => $Delegacion["id"], "label" => $Delegacion["descripcioncompleta"]);
}
foreach ($ArrayFindAllAgentes as $Agente) {
    $solicitantes[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
}
foreach ($ArrayFindAllMoviles as $Movil) {
    $moviles[] =  array("id" => $Movil["id"], "label" => $Movil["descripcioncompleta"]);
}

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_salida = 1");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);

$MapperDepositoArticulo = new \Mappers\DepositoArticulo();

$Gasoil = $MapperDepositoArticulo->findArticuloDeposito($_SESSION['distrito'], 1);
$Nafta = $MapperDepositoArticulo->findArticuloDeposito($_SESSION['distrito'], 108);

$MapperArticulo = new \Mappers\Articulo();

//COLECCION DE SOLO DEPOSITOS DE COMBUSTIBLE
$MapperDepositos = new \Mappers\Deposito();
$ArrayFindAll = $MapperDepositos->findAllCombustible($_SESSION['distrito']);
$ColeccionDepositos = new \Modelo\DepositoColeccion($ArrayFindAll);

?>
<input type="hidden" name="id" id="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="precio_combustible_existente" id="precio_combustible_existente" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getArticulos_movimiento()[0]->getPrecio_unitario() : null; ?>">

<?php if (isset($ObjetoCreado)) { ?>
    <input type="hidden" name="fecha_creada" class="form-control" id="fecha_creada" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
    <input type="hidden" name="comprobante_creado" class="form-control" id="comprobante_creado" value="<?= $ObjetoCreado->getNumero_comprobante(); ?>" />
    <input type="hidden" name="tipo_creado" class="form-control" id="tipo_creado" value="<?= $ObjetoCreado->getFkTipoComprobante(); ?>" />
<?php } ?>

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="fk_deposito">Depósito</label>
        <div class="ui-widget">
            <select id="fk_deposito" name="fk_deposito" class="form-control" aria-describedby="depositoHelp" required onchange="cambiarStock()">
                <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>

                    <option value="<?= $Deposito->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_deposito() == $Deposito->getId())) echo "selected"; ?>><?php if ($Deposito->getCombustible() == "SI") echo $Deposito->getLegajo() . " - " ?><?= $Deposito->getDescripcion(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-4">
        <label for="combobox">Tipo de Comprobante</label>
        <div class="ui-widget">
            <select id="fk_articulo" name="fk_articulo" class="form-control" onchange="cambiarStock();" aria-describedby="emailHelp" required>
                <option value="1">Vale Gas Oil</option>
                <option value="108">Vale Nafta</option>
            </select>
            <input type="hidden" id="fk_tipo_comprobante" name="fk_tipo_comprobante" value="7">
        </div>
    </div>

    <div class="form-group col-md-4">
        <label for="numero_comprobante">Nº de Comprobante</label>
        <input id="numero_comprobante" type="number" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getNumero_comprobante() : NULL; ?>" onchange="comprobarComprobante();" required />
    </div>

    <div class="form-group col-md-4">
        <label for="combobox">Fecha de Comprobante</label>
        <div class="ui-widget">
            <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="combobox">Tipo de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="text" name="Tipo_comprobante_asociado" class="form-control" id="Tipo_comprobante_asociado" value="Orden de Compra" readonly />
        </div>
    </div>

    <div class="form-group col-md-4">
        <label for="combobox">Nº de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="number" name="Numero_comprobante_asociado" class="form-control" id="Numero_comprobante_asociado" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getNumero_comprobante_asociado() : NULL; ?>" />
        </div>
    </div>

    <div class="form-group col-md-4">
        <label for="combobox">Fecha de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="date" name="Fecha_comprobante_asociado" class="form-control" id="Fecha_comprobante_asociado" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="combobox">Solicitante</label>
        <select id="combobox" name="fk_solicitante" class="form-control" aria-describedby="proveedorHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <?php foreach ($solicitantes as $solicitante) { ?>
                <option value="<?= $solicitante["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFkSolicitante() == $solicitante["id"])) echo "selected"; ?>><?= $solicitante["label"]; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group col-md-4">
        <label for="fk_destino">M&oacute;vil de Destino</label>
        <select id="combobox2" name="fk_destino" class="form-control" aria-describedby="proveedorHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <?php foreach ($moviles as $destinatario) { ?>
                <option value="<?= $destinatario["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getDestino() == $destinatario["id"])) echo "selected"; ?>><?= $destinatario["label"]; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group col-md-1">
        <label for="cantidad">Cantidad Litros</label>
        <div class="ui-widget">
            <input id="cantidad" name="cantidad" type="number" step="0.01"   class="form-control" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getArticulos_movimiento()[0]->getCantidad() : NULL; ?>" onfocus="this.value=''" required onchange="comprobarStock()" />
        </div>
    </div>
    <div class="form-group col-md-1">
        <label for="stock">Litros disponibles</label>
        <div class="ui-widget">
            <input id="stock" name="stock" type="number" class="form-control" readonly />
        </div>
    </div>
    <div class="form-group col-md-2">
        <label for="preciounitario">Precio</label>
        <select id="preciounitario" name="preciounitario" class="form-control" aria-describedby="proveedorHelp" required>

        </select>
    </div>
</div>
<span id="error_comprobante" class="text-danger">Número de comprobante repetido. <br></span>
<span id="error_stock" class="text-danger">No hay suficiente stock. <br></span>
<input type="submit" id="btnConfirmar" class="btn btn-lg btn-primary" value="Guardar" />
</div>

<script>
    function comprobarStock() {
        if ($('#cantidad').val() != "") {
            var litros_a_sacar = $('#cantidad').val();

        } else {
            var litros_a_sacar = 0;
        }

        if ($('#stock').val() != "") {
            var litros_disponibles = $('#stock').val();

        } else {
            var litros_a_sacar = 0;
        }

        var submitBtn = document.getElementById("btnConfirmar");
        var errorStocks = document.getElementById("error_stock");

        errorStocks.style.display = "none";
        submitBtn.disabled = false;

        $('#stock').removeClass('is-invalid');
        $('#cantidad').removeClass('is-invalid');
        if (litros_a_sacar * 1 > litros_disponibles * 1) {
            $('#stock').addClass('is-invalid');
            $('#cantidad').addClass('is-invalid');
            submitBtn.disabled = true;
            errorStocks.style.display = "inline";
        }
    }
</script>

<script>
    $('#error_comprobante').hide();
    $('#error_stock').hide();
    $('#btnConfirmar').show();

    function comprobarComprobante() {
        var es_edicion = $("#comprobante_creado").val();

        if (es_edicion != undefined) {
            var fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
            var numero_comprobante = $("#numero_comprobante").val();
            var fecha = new Date($("#fecha_movimiento").val()).getFullYear();

            var fk_tipo_comprobante_creado = $("#tipo_creado").val();
            var numero_comprobante_creado = $("#comprobante_creado").val();
            var fecha_creada = new Date($("#fecha_creada").val()).getFullYear();

            var tipos_igaules = (fk_tipo_comprobante == fk_tipo_comprobante_creado);
            var numeros_igaules = (numero_comprobante_creado == numero_comprobante);
            var fechas_igaules = (fecha == fecha_creada);

            if (!(tipos_igaules && numeros_igaules && fechas_igaules)) {
                $('#btnConfirmar').hide();
                verificaDatosComprobanteEdicion();
            } else {
                $('#error_comprobante').hide();
                $('#btnConfirmar').show();
            }
        } else {
            verificaDatosComprobante();
        }


    }
</script>

<script>
    $(document).ready(function() {
        listarPrecios();
    });

    $("#fk_articulo").change(function() {
        listarPrecios();
    });

    $("#fecha_movimiento").change(function() {
        listarPrecios();
    });

    function listarPrecios() {
        var id = $("#fk_articulo").val();
        var fecha = $("#fecha_movimiento").val();
        var precio_existente = $("#precio_combustible_existente").val();

        $.ajax({
            type: 'POST',
            url: "Precio.AjaxCombustible.php",
            data: {
                id: id,
                fecha: fecha
            },
            dataType: 'json',
            success: function(data) {

                document.getElementById("preciounitario").innerHTML = "";

                $.each(data.data, function(idx, obj) {
                    if (data.data != undefined) {
                        var option = document.createElement("OPTION");
                        option.value = obj.precio_unitario;
                        option.innerHTML = "$ " + obj.precio_unitario + " | " + obj.fecha_movimiento.substring(0, 10);
                        document.getElementById("preciounitario").appendChild(option);
                    }
                });

                var sel = document.getElementById("preciounitario");

                for (var i = 0; i < sel.length; i++) {
                    var opt = sel[i];
                    if (opt.value === precio_existente) {
                        document.getElementById("preciounitario").value = precio_existente;
                    }
                }

            }
        });
    }
</script>

<script>
    window.addEventListener("load", cambiarStock());

    //TODO: mejorar usando parametros por POST a la consulta ajax
    function cambiarStock() {
        // URL del archivo PHP que genera el JSON
        const url = 'SalidaCombustible.AjaxStock.php';

        // Realizar la solicitud
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error en la solicitud: ${response.status}`);
                }
                return response.json(); // Convertir la respuesta a JSON
            })
            .then(data => {
                // Acceder y trabajar con los datos
                console.log('Datos recibidos:', data);
                deposito = document.getElementById("fk_deposito").value;
                articulo = document.getElementById("fk_articulo").value;

                // Por ejemplo, recorrer los datos y mostrarlos
                data.forEach(item => {
                    if (item.fk_deposito == deposito && item.fk_articulo == articulo) {
                        document.getElementById("stock").value = item.derivado_stock;
                    }
                    console.log(`Depósito: ${item.fk_deposito}, Artículo: ${item.fk_articulo}, Stock: ${item.derivado_stock}`);
                });
            })
            .catch(error => {
                // Manejar errores
                console.error('Error al obtener los datos:', error);
            });
    }
</script>