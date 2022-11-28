<?php

foreach($_POST["fk_articulo"] as $fk_Articulo => $fkA) {
    echo "Id : " . $_POST["fk_articulo"][$fkA] . "<br />";
    echo "Cantidad : " . $_POST["cantidad"][$fkA] . "<br />";
    echo "Precio : " . $_POST["preciounitario"][$fkA] . "<br />";
}
