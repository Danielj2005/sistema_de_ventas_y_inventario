<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/categoria_model.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/alert_model.php";

// modulo a trabajar

$modulo = modeloprincipal::limpiar_cadena($_POST["modulo"]);


if (!isset($_POST["modulo"])) {
    alert_model::alerta_simple("Ocurrio un error!","Ha ocurrido un error al procesar tu solicitud","error");
    exit();
}

if($modulo === "Guardar"){

    /* 
        Se recibe el nombre del categoría.
        se limpia la cadena con la función limpiar_cadena().
        se convierte a minúsculas con la función strtolower().
        luego se pone la primera letra de cada palabra en mayúscula con la función ucwords().
    */
    $nombre = modeloPrincipal::primeraLetraMayus(modeloPrincipal::limpiar_cadena($_POST['nombre']));
    $descripcion = modeloPrincipal::limpiar_cadena($_POST['descripcion']);
    
    modeloPrincipal::validar_campos_vacios([$nombre, $descripcion]); // Se verifica que no se hayan recibido campos vacíos.

    // se comprueba que no exista un registro con los mismos datos
    if(mysqli_num_rows(modeloPrincipal::consultar("SELECT nombre, descripcion FROM categoria WHERE nombre = '$nombre' OR descripcion = '$descripcion'")) > 0){
        /********** No se puede registrar un usuario si ya existe **********/
        alert_model::alerta_simple("¡Ocurrio un error!","Esta Categoría ya existe.","");
        exit(); 
    }

    if (modeloPrincipal::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}",$nombre)) {
        alert_model::alert_of_format_wrong("'nombre'");
        exit();
    }

    if (modeloPrincipal::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,200}",$descripcion)) {
        alert_model::alert_of_format_wrong("'descripción'");
        exit();
    }
    
    
    // se registran los datos del categoría
    try {
        $registrar = category_model::registrar($nombre, $descripcion);
        
        if (!$registrar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar una categoría.","");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar la categoría debido a un error interno, recargue la página e intente nuevamente.", "error");
        exit();
    }
    
    // se realiza la bitácora con los datos del categoría a registrar
    try {
        $id_categoria = category_model::obtener_id_categoria_recien_registrada();

        $datos_originales = mysqli_fetch_array(category_model::consultar_categoria_por_id("*", $id_categoria));
        
        $datos_originales['estado'] = $datos_originales['estado'] == 1 ? 'Activo' : 'Inactivo';

        bitacora::bitacora("Registro exitoso de una categoría.","Se registró un nuevo usuario con la siguiente informacón:\n\n Nombre: ".$datos_originales['nombre']."\n Descripción: ".$datos_originales['descripcion']."\n Estado: ".$datos_originales['estado']." ");
        alert_model::alert_reg_success();
        
        exit();
    } catch (Exception $e) {
        alert_model::alert_reg_error();
        exit();
    }
}

$id_categoria = modeloPrincipal::decryptionId($_POST["UID"]);
$id_categoria = modeloPrincipal::limpiar_cadena($id_categoria);

if ($modulo === "activo") {
    
    $datos_originales = category_model::consultar_categoria_por_id("*", $id_categoria);
    $datos_originales = mysqli_fetch_array($datos_originales);
    $datos_originales['estado'] = $datos_originales['estado'] == 1 ? 'Activo' : 'Inactivo';

    try {
        $actualizar = category_model::actualizar_estado("0", "$id_categoria");
        
        if (!$actualizar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al modificar el estado una categoría.","error");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo modificar el estado la categoría debido a un error de consulta.", "error");
        exit();
    }
    

    // se realiza la bitácora con los datos del categoría a registrar
    try {

        $datos_actuales = category_model::consultar_categoria_por_id("*", $id_categoria);
        $datos_actuales = mysqli_fetch_array($datos_actuales);
        $datos_actuales['estado'] = $datos_actuales['estado'] == 1 ? 'Activo' : 'Inactivo';

        $cambios = [
            "nombre" => config_model::obtener_comparacion([$datos_originales['nombre'], $datos_originales['nombre']], [ $datos_actuales['nombre'], $datos_actuales['nombre']]),

            "descripcion" => config_model::obtener_comparacion([$datos_originales['descripcion'], $datos_originales['descripcion']], [ $datos_actuales['descripcion'], $datos_actuales['descripcion']]),

            "estado" => config_model::obtener_comparacion([$datos_originales['estado'], $datos_originales['estado']], [ $datos_actuales['estado'], $datos_actuales['estado']])
        ];

        category_model::bitacora_modificar_estado_categoria($cambios);
        
        alert_model::alert_mod_success();

        exit();
    } catch (Exception $e) {
        alert_model::alert_mod_error();
        exit();
    }
}

if ($modulo === "inactivo") {

    $datos_originales = category_model::consultar_categoria_por_id("*", $id_categoria);
    $datos_originales = mysqli_fetch_array($datos_originales);
    $datos_originales['estado'] = $datos_originales['estado'] == 1 ? 'Activo' : 'Inactivo';

    try {
        $actualizar = category_model::actualizar_estado("1", $id_categoria);
        
        if (!$actualizar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al modificar el estado una categoría.","error");
        }
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo modificar el estado la categoría debido a un error de consulta.", "error");
        exit();
    }
    

    // se realiza la bitácora con los datos del categoría a registrar
    try {

        $datos_actuales = category_model::consultar_categoria_por_id("*", $id_categoria);
        $datos_actuales = mysqli_fetch_array($datos_actuales);
        $datos_actuales['estado'] = $datos_actuales['estado'] == 1 ? 'Activo' : 'Inactivo';

        $cambios = [
            "nombre" => config_model::obtener_comparacion([$datos_originales['nombre'], $datos_originales['nombre']], [ $datos_actuales['nombre'], $datos_actuales['nombre']]),

            "descripcion" => config_model::obtener_comparacion([$datos_originales['descripcion'], $datos_originales['descripcion']], [ $datos_actuales['descripcion'], $datos_actuales['descripcion']]),

            "estado" => config_model::obtener_comparacion([$datos_originales['estado'], $datos_originales['estado']], [ $datos_actuales['estado'], $datos_actuales['estado']])
        ];

        category_model::bitacora_modificar_estado_categoria($cambios);
        
        alert_model::alert_mod_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_mod_error();
        exit();
    }
}