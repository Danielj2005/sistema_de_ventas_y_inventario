<?php 
// endpoint para añadir productos a la lista de productos a registrar un productos

require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/alert_model.php";
require_once "../../modelo/productos_model.php";
require_once "../../modelo/marca_model.php";
require_once "../../modelo/categoria_model.php";
require_once "../../modelo/presentacion_model.php";

# realizar revision para saber esta donde llega o implementar try catch
if (!isset($_POST['UID'])) {
    alert_model::alerta_simple("¡Ocurrio un error!","No se está recibiendo correctamente el identificador del producto","error");
    exit();
}

$id = modeloPrincipal::decryptionId($_POST["UID"]);
$id = modeloPrincipal::limpiar_cadena($id);

producto_model::productos_compra_a_proveedores($id);