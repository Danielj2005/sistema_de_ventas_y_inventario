<?php 
session_start();
// Establecer encabezados CORS para permitir solicitudes desde cualquier origen
include_once "../include/modelos_include.php"; // se incluyen los modelos necesarios para la vista

$modulo = modeloprincipal::limpiar_cadena($_POST["modulo"]);


if (!isset($_POST["modulo"])) {
    alert_model::alerta_simple("Ocurrio un error!","Ha ocurrido un error al procesar tu solicitud","error");
    exit();
}
