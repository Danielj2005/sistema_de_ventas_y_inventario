<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/alert_model.php";
require_once __DIR__ ."/../modelo/proveedor_model.php";

// modulo a trabajar
$modulo = modeloprincipal::limpiar_cadena($_POST["modulo"]);

if (!isset($_POST["modulo"])) {
    alert_model::alerta_simple("Ocurrio un error!","Ha ocurrido un error al procesar tu solicitud","error");
    exit();
}

// modulo para Guardar un registro
if($modulo === "Guardar" ){

    $cedula = modeloPrincipal::limpiar_cadena($_POST['nacionalidad'].$_POST['cedula']);
    $nombre = modeloPrincipal::limpiar_mayusculas($_POST["nombre_proveedor"]);
    $correo = modeloPrincipal::limpiar_cadena($_POST["correo"]);
    $direccion = modeloPrincipal::limpiar_mayusculas($_POST["direccion"]);
    $telefono = modeloPrincipal::limpiar_cadena($_POST["telefono"]);

    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([$cedula, $nombre, $correo, $direccion, $telefono]);

    // Se verifica que no el proveedor aha registrar no exista.    
    if(mysqli_num_rows(modeloPrincipal::consultar("SELECT cedula_rif, correo FROM proveedor WHERE cedula_rif = '$cedula' || correo = '$correo'")) > 0){
        alert_model::alerta_simple(
        "Ocurrio un error!", 
        'El documento de identidad o Correo ingreados ya se encuentran registrados en el sistema, le sugerimos revisar los datos o utilizar una información diferente.', 
        "error");
        exit(); 
    }

    if (modeloprincipal::verificar_datos("[V|E|R|G|J|P][0-9|-]{5,13}",$cedula)) {
        alert_model::alerta_simple("¡Ocurrio un error!","El campo cédula no cumple con el formato requerido o fue alterado. Por favor verifique e intente de nuevo ", "error");
        exit();
    }
    
    if (modeloPrincipal::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}",$nombre)) {
        alert_model::alert_of_format_wrong("'nombre'");
        exit();
    }
    
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        alert_model::alert_of_format_wrong("correo");
        exit();
    }
    

    if (modeloPrincipal::verificar_datos("[0-9]{11}",$telefono)) {
        alert_model::alert_of_format_wrong("'teléfono'");
        exit();
    }

    if (modeloprincipal::verificar_datos("[A-Za-zÁÉÍÚÓáéíóúñÑ0-9-, ]{10,50}",$direccion)) {
        alert_model::alert_of_format_wrong("'dirección'");
        exit();
    }

    // se registran los datos del proveedor
    try {
        $actualizar = proveedor_model::insertar_proveedor($cedula, $nombre, $correo, $telefono, $direccion);
        
        if (!$actualizar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar un proveedor en la base de datos.","error");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar el proveedor en la base de datos debido a un error de consulta.", "error");
        exit();
    }
    
    // se realiza la bitácora con los datos del proveedor a registrar
    try {
        $id_proveedor = proveedor_model::obtener_id_proveedor_recien_registrado();

        $datos_originales = proveedor_model::consultar_proveedor_por_id("*", $id_proveedor);
        $datos_originales = mysqli_fetch_array($datos_originales);

        bitacora::bitacora("Registro exitoso de un proveedor","El usuario registró un Proveedor con la Siguiente Información.\n\n\n
            Información del Proveedor:\n\n
            Cédula / RIF: ".$datos_originales["cedula_rif"]."\n
            Nombre ".modeloPrincipal::primeraLetraMayus($datos_originales['nombre'])."\n
            Correo: ".$datos_originales['correo']."\n
            Dirección: ".$datos_originales['direccion']."\n
            Teléfono: ".$datos_originales['telefono']."");

        alert_model::alert_reg_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_reg_error();
        exit();
    }

}

// modulo para Modificar un registro

if($modulo === "Modificar"){

    $id_proveedor = modeloPrincipal::limpiar_cadena($_POST["id"]);
    $cedula = modeloPrincipal::limpiar_mayusculas($_POST['nacionalidad'].$_POST["cedula"]);
    $nombre = modeloPrincipal::limpiar_mayusculas($_POST["nombre"]);
    $correo = modeloPrincipal::limpiar_cadena($_POST["correo"]);
    $direccion = modeloPrincipal::limpiar_mayusculas($_POST["direccion"]);
    $telefono = modeloPrincipal::limpiar_cadena($_POST["telefono"]);

    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([$cedula, $nombre, $correo, $direccion, $telefono, $id_proveedor]);

    if (modeloprincipal::verificar_datos("[V|E|R|G|J|P][0-9|-]{5,13}",$cedula)) {
        alert_model::alerta_simple("¡Ocurrio un error!","El campo cédula no cumple con el formato requerido o fue alterado. Por favor verifique e intente de nuevo ", "error");
        exit();
    }
    
    if (modeloPrincipal::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}",$nombre)) {
        alert_model::alert_of_format_wrong("'nombre'");
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        alert_model::alert_of_format_wrong("correo");
        exit();
    }

    if (modeloPrincipal::verificar_datos("[0-9]{11}",$telefono)) {
        alert_model::alert_of_format_wrong("'teléfono'");
        exit();
    }

    if (modeloprincipal::verificar_datos("[A-Za-zÁÉÍÚÓáéíóúñÑ0-9-, ]{5,50}",$direccion)) {
        alert_model::alert_of_format_wrong("'dirección'");
        exit();
    }
    
    // se obtienen los datos originales del proveedor antes de la actualización para realizar la bitácora
    $actualizar = proveedor_model::consultar_proveedor_por_id("*", $id_proveedor);
    $datos_originales = mysqli_fetch_array($actualizar);

    // se actualizan los datos del proveedor
    try {
        $actualizar = proveedor_model::actualizar_proveedor($cedula, $nombre, $correo, $telefono, $direccion, $id_proveedor);
        
        if (!$actualizar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al modificar el proveedor en la base de datos.","error");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo modificar el proveedor en la base de datos debido a un error de consulta.", "error");
        exit();
    }
    
    // se realiza la bitácora con los cambios de los datos del proveedor
    try {
        $datos_actuales = proveedor_model::consultar_proveedor_por_id("*", $id_proveedor);

        $datos_actuales = mysqli_fetch_array($datos_actuales);

        bitacora::bitacora("Modificación exitosa de un proveedor.", "El usuario modificó un Proveedor con la Siguiente Información.\n\n\n
            Información del Proveedor:\n\n
            C.I. / RIF: ".$datos_originales["dni"]." => ".$datos_actuales['dni']."\n
            Nombre: ".$datos_originales['nombre']." => ".$datos_actuales['nombre']."\n
            Correo: ".$datos_originales['correo']." => ".$datos_actuales['correo']."\n
            Dirección: ".$datos_originales['direccion']." => ".$datos_actuales['direccion']."\n
            Teléfono: ".$datos_originales['telefono']." => ".$datos_actuales['telefono']."");

        alert_model::alert_mod_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_mod_error();
        exit();
    }

}
