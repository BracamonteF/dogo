<?php 
echo ($_POST['fk_proveedor'] && $_POST['fk_tipo_comprobante'] && $_POST['numero_comprobante']) ? "OK" : "NO OK";
