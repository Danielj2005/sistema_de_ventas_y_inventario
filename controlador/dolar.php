<?php 
session_start();
// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/alert_model.php";
require_once __DIR__ ."/../modelo/configuracion_model.php";

$priceUpdate = str_replace(",", ".", $_POST['priceDolar']); // Reemplazar coma por punto
$priceUpdate = floatval($priceUpdate);

$fecha_precio = date('Y-m-d H:i:s');

$manera = modeloprincipal::limpiar_cadena($_POST["manera"]);

if (!isset($_POST["manera"])) {
    alert_model::alerta_simple("Ocurrio un error!","Ha ocurrido un error al procesar tu solicitud","error");
    exit();
}

modeloPrincipal::validar_campos_vacios([$priceUpdate, $manera]);

// verificar que los datos cumplen con los parametros de formato
if (modeloPrincipal::verificar_datos("[0-9\.]{2,8}", $priceUpdate)) {
    alert_model::alerta_simple("¡Ocurrio un error!","El campo precio no cumple con el formato establecido, en este solo se debe ingresar números enteros o decimales con un . por ejemplo(98.6)","error");
    exit();
}

$verificarExistencias = modeloPrincipal::consultar("SELECT MAX(dolar) as dolar FROM dolar");

if (mysqli_num_rows($verificarExistencias) > 0) {
    $datos_dolar = mysqli_fetch_array($verificarExistencias);
    
    if ($priceUpdate == $datos_dolar['dolar']) {
        alert_model::alerta_simple("¡Alerta!","La tasa se encuentra actualizada.","");
        exit();
    }

    $id_dolar_original = modeloPrincipal::obtener_id_recien_registrado( "id_dolar","dolar");
    $datos_originales = modeloPrincipal::consultar("SELECT * FROM dolar WHERE id_dolar = $id_dolar_original");
    $datos_originales = mysqli_fetch_array($datos_originales);
}else{
    $datos_originales = [ 'dolar' => 'N/A', 'fecha_precio' => 'N/A' ];
}


// se registran los datos de la tasa del dolar
try {
    $registrar = modeloPrincipal::InsertSQL("dolar","dolar, fecha_precio","'$priceUpdate','$fecha_precio'");
    
    if (!$registrar) {
        alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar la tasa del dolar debido a un error de consulta.","");
    }

} catch (Exception $e) {
    echo $e;

    alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar la tasa del dolar.", "");
    exit();
}


// se realiza la bitácora con los datos de la tasa del dolar
try {
    $id_dolar = modeloPrincipal::obtener_id_recien_registrado("id_dolar","dolar");
    
    $datos_actual = mysqli_fetch_array(modeloPrincipal::consultar("SELECT * FROM dolar WHERE id_dolar = $id_dolar"));

    $fechaOriginal = date("d-m-Y / h:i:a", strtotime($datos_originales['fecha_precio']));
    $fechaActual = date("d-m-Y / h:i:a", strtotime($datos_actual['fecha_precio']));

    bitacora::bitacora("Actualización Exitosa de la Tasa del Dolar.", "El usuario actualizó la Tasa del Dolar de Manera ".$manera.".\n\nTasa de cotización: ".$priceUpdate." => ".$datos_actual['dolar']."\n Fecha y Hora: ".$fechaOriginal." => ".$fechaActual."");

    alert_model::alerta_condicional("¡Actualización de la Tasa Exitosa!","La Tasa se Actualizó y se Registró Exitosamente","");
    exit();
} catch (Exception $e) {
    alert_model::alert_mod_error();
    exit();
}