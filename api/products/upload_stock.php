<?php

require_once "../../modelo/modeloPrincipal.php"; 
require_once "../../modelo/proveedor_model.php";
require_once "../../modelo/alert_model.php"; 

# realizar revision para saber esta donde llega o implementar try catch
if (!isset($_GET['id'])) {
    alert_model::alerta_simple("¡Ocurrio un error!","No se está recibiendo correctamente el identificador del proveedor","error");
    exit();
}

$id_producto = modeloPrincipal::decryptionId($_GET["id"]);
$id_producto = modeloPrincipal::limpiar_cadena($id_producto);

