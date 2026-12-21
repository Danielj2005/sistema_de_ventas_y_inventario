<?php

require_once "../../modelo/modeloPrincipal.php"; 
require_once "../../modelo/proveedor_model.php";
require_once "../../modelo/alert_model.php"; 
 // se incluye el modelo producto
require_once "../../modelo/categoria_model.php"; // se incluye el modelo categoria
require_once "../../modelo/presentacion_model.php"; // se incluye el modelo presentacion
require_once "../../modelo/marca_model.php"; 


$query = "";

try {

    $method = $_SERVER['REQUEST_METHOD'];

    // --- OBTENER PRODUCTOS PARA EDITAR (GET) ---
    if ($method === 'GET') {
        
        // info producto a editar
        $id = modeloPrincipal::decryptionId($_GET['UID']);

        $stmt = $conn->prepare("SELECT * FROM proveedor WHERE id_proveedor = ?");

        $stmt->bindParam(1, $id);
        $stmt->execute();

        $query = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $query = $query[0];
        

        if (!$query) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al consultar los datos del proveedor.","error");
        }
    }

} catch (Exception $e) {
    alert_model::alerta_simple("Ocurrido un error!", "No se pudo obtener los datos del proveedor.", "error");
    exit();
}

$datos_proveedor = $query;

$cedula = $datos_proveedor['cedula_rif'];

$nacionalidad = $cedula[0].$cedula[1];

$select = strval($cedula[0]);

$cedula = trim($cedula);
$cedula = str_ireplace("V", "", $cedula);
$cedula = str_ireplace("E", "", $cedula);
$cedula = str_ireplace("R", "", $cedula);
$cedula = str_ireplace("J", "", $cedula);
$cedula = str_ireplace("-", "", $cedula);
$cedula = stripslashes($cedula);
$cedula = trim($cedula);

?>

<form id="em_form" action="../controlador/proveedor_controller.php" method="post" class="SendFormAjax" data-type-form="update">   
    <input type="hidden" name="id" value="<?= $datos_proveedor['id_proveedor']; ?>">
    <input type="hidden" name="modulo" value="Modificar">
    <div class=" grid grid-cols-2 gap-3 ">


        <div class="mb-2">
            <label class=" dark:text-slate-300">Cédula o RIF <span style="color:#f00;">*</span> </label>
            <div class="input-group">
                <select name="nacionalidad" class="input-group-text ps-2 rounded-md text-sm" aria-label="Default select example">
                    <option name="nacionalidad" <?= ( $select == 'V') ? 'selected' : '' ?> value="V-">V</option>
                    <option name="nacionalidad" <?= ( $select == 'E') ? 'selected' : '' ?> value="E-">E</option>
                    <option name="nacionalidad" <?= ( $select == 'R') ? 'selected' : '' ?> value="R-">RIF</option>
                    <option name="nacionalidad" <?= ( $select == 'J') ? 'selected' : '' ?> value="J-">J</option>
                </select>
                <input type="text" class="form-control-sm form-control" id="cedula" value="<?= $cedula ?>" name="cedula">
            </div>
        </div>

        <div class="mb-2">
            <label class=" dark:text-slate-300"> Nombre<span style="color: red; font-size: 20px;"> * </span></label>
            <input type="text" maxlength="30" value="<?= $datos_proveedor['nombre'] ?>" class="form-control-sm text-sm form-control" id="nombre" name="nombre" pattern="[A-Za-zÁÉÍÚÓáéíóúñÑ ]{3,30}" placeholder="ingrese el nombre">
        </div>

        <div class="mb-2">
            <label class=" dark:text-slate-300"> Teléfono <span style="color: red; font-size: 20px;"> * </span></label>
            <input type="text" maxlength="11" value="<?= $datos_proveedor['telefono'] ?>"  class="form-control-sm text-sm  form-control telefono" id="telefono" name="telefono" pattern="[0-9]{11}" placeholder="ingrese el teléfono" >
        </div>

        <div class="mb-2">
            <label class=" dark:text-slate-300"> Correo <span style="color: red; font-size: 20px;"> * </span></label>
            <input type="email" maxlength="30" value="<?= $datos_proveedor['correo'] ?>"  class="form-control-sm text-sm  form-control correo" id="correo" name="correo" placeholder="ingrese el correo" >
        </div>
        
    </div>
    
    <div class="mb-2 w-full">
        <label class=" dark:text-slate-300"> Dirrección <span style="color: red; font-size: 20px;"> * </span></label>
        <input type="text" maxlength="30" value="<?= $datos_proveedor['direccion'] ?>"  class="form-control-sm text-sm  form-control" id="direccion" name="direccion" pattern="[A-Za-zÁÉÍÚÓáéíóúñÑ0-9\-\. ]{5,70}" placeholder="ingrese la dirección">
    </div>
    <div class="mb-2">
        <div class="form-group col-12">
            <p class=" dark:text-slate-300"> Los campos con <span style="color: red; font-size: 20px;"> * </span> son obligatorios </p>
        </div>
    </div>
</form>