<?php 
// endpoint para añadir productos a la lista de productos a registrar un productos

require_once "../../config/SERVER.php";
require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/alert_model.php";
require_once "../../modelo/productos_model.php";
require_once "../../modelo/marca_model.php";
require_once "../../modelo/categoria_model.php";
require_once "../../modelo/presentacion_model.php";

producto_model::añadir_productos_para_registrar();

