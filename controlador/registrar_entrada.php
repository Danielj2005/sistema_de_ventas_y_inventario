<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/alert_model.php";

// modulo a trabajar
$modulo = modeloprincipal::limpiar_cadena($_POST["modulo"]);

if (!isset($_POST["modulo"])) {
    alert_model::alerta_simple("Ocurrio un error!","Ha ocurrido un error al procesar tu solicitud","error");
    exit();
}


$id_usuario = $_SESSION['dataUsuario']['id_usuario'];

if($modulo == 'Guardar'){

    $tipo_compra = modeloPrincipal::limpiar_cadena($_POST['tipo_compra']);

    if ($tipo_compra != "adquisicion_propia" && $tipo_compra != "compra_proveedor") {
        alert_model::alerta_simple("¡Ocurrió un error!","El tipo de compra no es válido.","error");
        exit();
    }

    $tipo_compra = $tipo_compra === 'adquisicion_propia' ? 'Adquisición propia' : 'Compra a proveedor';

    // datos de la entrada
    $total_dolar = $_POST['totalDolar'];

    $fecha_entrada = $_POST['fecha_entrada'];
    $hora_entrada_recibida = $_POST['hora_entrada'];

    $fecha_entrada = $fecha_entrada." ".$hora_entrada_recibida;

    $fecha_entrada = date('Y-m-d H:i:s', strtotime($fecha_entrada));
    // detalles de la entrada
    $id_productos = $_POST['id_producto'];
    $cantidad_productos = $_POST['cantidad'];
    $precio_unidad_dolar = $_POST['precio_unidad_dolar'];
    // actualizacion para stock de productos
    $precio_venta_dolar = $_POST['precio_venta_dolar'];
    
    // cedula_rif del proveedor
    $cedula_proveedor = modeloPrincipal::limpiar_cadena($_POST['nacionalidad'].$_POST['cedula']);
    
    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([$id_productos, $cantidad_productos, $precio_unidad_dolar, $precio_venta_dolar, $total_dolar, $fecha_entrada, $tipo_compra]);
    
    if ($tipo_compra == 'Compra a proveedor') {
        
        $existe_proveedor = modeloPrincipal::Consultar("SELECT * FROM proveedor WHERE cedula_rif = '$cedula_proveedor'");
    
        if(mysqli_num_rows($existe_proveedor) < 1){
    
            $cedula = modeloPrincipal::limpiar_cadena($_POST['nacionalidad'].$_POST['cedula']);
            $nombre = modeloPrincipal::limpiar_mayusculas($_POST["nombre_proveedor"]);
            $correo = modeloPrincipal::limpiar_cadena($_POST["correo"]);
            $direccion = modeloPrincipal::limpiar_mayusculas($_POST["direccion"]);
            $telefono = modeloPrincipal::limpiar_cadena($_POST["telefono"]);
    
            if (!proveedor_model::registrar ($cedula, $nombre, $correo, $telefono, $direccion)) {
                alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar el proveedor.","error");
                exit();
            }
            
            // se obtiene el id del proveedor recien registrado
            $proveedor = mysqli_fetch_array(modeloprincipal::consultar("SELECT MAX(id_proveedor) AS id_proveedor FROM proveedor"));
            $id_proveedor = $proveedor['id_proveedor'];
    
        }else {
            $id_proveedor = mysqli_fetch_array($existe_proveedor);
            $id_proveedor = $id_proveedor['id_proveedor'];
        }
    }

    $id_dolar = modeloPrincipal::obtener_id_precio_dolar();

    // se registran los datos de la entrada
    try {
        $query = $tipo_compra == 'Adquisición propia' 
        ? "tipo_compra, total_dolar, fecha_entrada, id_dolar, id_usuario" 
        : "tipo_compra, id_proveedor, total_dolar, fecha_entrada, id_dolar, id_usuario";
        
        $fields = $tipo_compra == 'Adquisición propia' 
        ? "$tipo_compra, $total_dolar, '$fecha_entrada',$id_dolar, $id_usuario" 
        : "$tipo_compra, $id_proveedor, $total_dolar, '$fecha_entrada',$id_dolar, $id_usuario";

        $registrar = modeloPrincipal::InsertSQL( "entrada", $query, $fields);

        if (!$registrar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar la entrada en la base de datos.","");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar la entrada de productos en la base de datos debido a un error de consulta.", "");
        exit();
    }

    // se registran los detalles de la entrada
    $dolar = mysqli_fetch_array(modeloprincipal::consultar("SELECT dolar FROM dolar WHERE id_dolar = $id_dolar"));
    $dolar = $dolar['dolar'];

    $entrada = mysqli_fetch_array(modeloprincipal::consultar("SELECT MAX(id_entrada) AS id_entrada FROM entrada"));
    $id_entrada = $entrada['id_entrada'];

    try {

        for($i = 0; $i < count($cantidad_productos); $i++){

            $total_producto_dolar = $cantidad_productos[$i] * $precio_unidad_dolar[$i];
            $total_producto_bs = $total_producto_dolar * $dolar;
            // Se registran los datos verificados
            $registrar = modeloPrincipal::InsertSQL(
            "detalles_entrada",
            "id_entrada, id_producto, cantidad_comprada, precio_unitario_dolar, precio_unitario_bs, total_dolar, total_bs",
            "$id_entrada, " . modeloPrincipal::decryptionId($id_productos[$i]) . ", " . $cantidad_productos[$i] . ", " . $precio_unidad_dolar[$i] . ", $total_producto_dolar, $total_producto_bs"
            );
        }
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar los detalles de la entrada de productos.", "error");
        exit();
    }

    try {

        for($i = 0; $i < count($cantidad_productos); $i++){
            // se registra por primera vez el producto en inventario
            
            if (mysqli_num_rows(modeloprincipal::consultar("SELECT stock_actual FROM producto WHERE id_producto = ".modeloPrincipal::decryptionId($id_productos[$i])."")) < 1) {
                
                modeloPrincipal::UpdateSQL(
                "producto",
                "stock_actual = ".$cantidad_productos[$i].", precio_venta = ".$precio_venta_dolar[$i].", fecha_ultima_actualizacion = '$fecha_entrada', estado = 1",
            "id_producto = ".modeloPrincipal::decryptionId($id_productos[$i])."");

            }else{

                modeloPrincipal::UpdateSQL(
                "producto",
                "stock_actual = stock_actual + ".$cantidad_productos[$i].", precio_venta = ".$precio_venta_dolar[$i].", fecha_ultima_actualizacion = '$fecha_entrada', estado = 1",
            "id_producto = ".modeloPrincipal::decryptionId($id_productos[$i])."");
            }
        
        }
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo actualizar el stock de productos.", "error");
        exit();
    }

    try {
        
        
        if ($tipo_compra == 1) {
            
            $infoUser = [
                "cedula" => $_SESSION['dataUsuario']['dni'],
                "nombre" => $_SESSION['dataUsuario']['nombre'],
                "apellido" => $_SESSION['dataUsuario']['apellido'],
                "correo" => $_SESSION['dataUsuario']['correo'],
                "telefono" => $_SESSION['dataUsuario']['telefono'],
                "direccion" => $_SESSION['dataUsuario']['direccion']
            ];

            $dataProvider = '<h4 class="text-center card-title"><b> Registrado por el Usuario </b></h4>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Cédula</p> <span>'.$infoUser["cedula"].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Nombre y Apellido</p>
                    <span>'.modeloPrincipal::primeraLetraMayus($infoUser['nombre']).' '.modeloPrincipal::primeraLetraMayus($infoUser['apellido']).'</span>
                </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Correo</p> <span>'.$infoUser['correo'].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Dirección</p> <span>'.$infoUser['direccion'].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Teléfono</p> <span>'.$infoUser['telefono'].'</span> </div>';

        }else{
            $datos_originales = proveedor_model::consultar_proveedor_por_id("*", $id_proveedor);
            $infoUser = mysqli_fetch_array($datos_originales);

            $dataProvider = '<h4 class="text-center card-title"><b> Información del Proveedor </b></h4>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Cédula / RIF</p> <span>'.$infoUser["cedula_rif"].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Nombre</p>
                    <span>'.modeloPrincipal::primeraLetraMayus($infoUser['nombre']).' '.modeloPrincipal::primeraLetraMayus($infoUser['apellido']).'</span>
                </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Correo</p> <span>'.$infoUser['correo'].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Dirección</p> <span>'.$infoUser['direccion'].'</span> </div>
                <div class="d-flex justify-content-between border-bottom mb-2"> <p> Teléfono</p> <span>'.$infoUser['telefono'].'</span> </div>';

        }

        $datos_entrada = modeloprincipal::consultar("SELECT E.total_dolar, E.total_bs,
            E.fecha_entrada, D.dolar AS tasa
            FROM entrada AS E 
            INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
            WHERE E.id_entrada = $id_entrada");

        $datos_entrada = mysqli_fetch_array($datos_entrada);

        bitacora::bitacora("Registro exitoso de una entrada.",
        '<p class="mb-3 text-primary-emphasis text-center"><i class="bi bi-exclamation-circle-fill"></i>&nbsp;El usuario registró una Entrada con la Siguiente Información.</p>
                '.$dataProvider.'
                <h4 class="text-center card-title"><b> Información de la Entrada </b></h4>
                <div class="d-flex justify-content-between border-bottom">
                    <p> Total ($)</p>
                    <span>'.$datos_entrada['total_dolar'].' $</span>
                </div>
                <div class="d-flex justify-content-between border-bottom">
                    <p> Total (Bs)</p>
                    <span>'.$datos_entrada['total_bs'].' Bs</span>
                </div>
                <div class="d-flex justify-content-between border-bottom">
                    <p> Fecha y Hora</p>
                    <span>'.date("d-m-Y | h:i:a",strtotime($datos_entrada['fecha_entrada'])).'</span>
                </div>
                <div class="d-flex justify-content-between border-bottom">
                    <p> Tasa de Cambio</p>
                    <span>'.$dolar.' Bs</span>
                </div>
                <p><b>Para más detalles sobre la entrada, Ve a La Lista de Entradas </b></p>
        ');

        alert_model::alert_reg_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_reg_error();
        exit();
    }
}


if($modulo == 'Cargar'){

    $tipo_compra = modeloPrincipal::limpiar_cadena($_POST['tipo_compra']);

    if ($tipo_compra != "adquisicion_propia" && $tipo_compra != "compra_proveedor") {
        alert_model::alerta_simple("¡Ocurrió un error!","El tipo de compra no es válido.","error");
        exit();
    }

    $tipo_compra = $tipo_compra === 'adquisicion_propia' ? 'Adquisición propia' : 'Compra a proveedor';

    // datos de la entrada
    $total_dolar = modeloPrincipal::limpiar_cadena($_POST['totalDolar']);
    $fecha_entrada = modeloPrincipal::limpiar_cadena($_POST['fecha_entrada']);
    $hora_entrada_recibida = modeloPrincipal::limpiar_cadena($_POST['hora_entrada']);

    $fecha_entrada = $fecha_entrada." ".$hora_entrada_recibida;

    $fecha_entrada = date('Y-m-d H:i:s', strtotime($fecha_entrada));
    // detalles de la entrada
    $id_productos = modeloPrincipal::limpiar_cadena($_POST['id_producto']);
    $cantidad_productos = modeloPrincipal::limpiar_cadena($_POST['cantidad']);
    $precio_unidad_dolar = modeloPrincipal::limpiar_cadena($_POST['precio_unidad_dolar']);
    // actualizacion para stock de productos
    $precio_venta_dolar = modeloPrincipal::limpiar_cadena($_POST['precio_venta_dolar']);
    
    // cedula_rif del proveedor
    $cedula_proveedor = modeloPrincipal::limpiar_cadena($_POST['nacionalidad'].$_POST['cedula']);
    
    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([$id_productos, $cantidad_productos, $precio_unidad_dolar, $precio_venta_dolar, $total_dolar, $fecha_entrada, $tipo_compra]);
    
    if ($tipo_compra == 'Compra a proveedor') {
        
        $existe_proveedor = modeloPrincipal::Consultar("SELECT * FROM proveedor WHERE cedula_rif = '$cedula_proveedor'");
    
        if(mysqli_num_rows($existe_proveedor) < 1){
    
            $cedula = modeloPrincipal::limpiar_cadena($_POST['nacionalidad'].$_POST['cedula']);
            $nombre = modeloPrincipal::limpiar_mayusculas($_POST["nombre_proveedor"]);
            $correo = modeloPrincipal::limpiar_cadena($_POST["correo"]);
            $direccion = modeloPrincipal::limpiar_mayusculas($_POST["direccion"]);
            $telefono = modeloPrincipal::limpiar_cadena($_POST["telefono"]);
    
            if (!proveedor_model::registrar ($cedula, $nombre, $correo, $telefono, $direccion)) {
                alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar el proveedor.","error");
                exit();
            }
            
            // se obtiene el id del proveedor recien registrado
            $proveedor = mysqli_fetch_array(modeloprincipal::consultar("SELECT MAX(id_proveedor) AS id_proveedor FROM proveedor"));
            $id_proveedor = $proveedor['id_proveedor'];
    
        }else {
            $id_proveedor = mysqli_fetch_array($existe_proveedor);
            $id_proveedor = $id_proveedor['id_proveedor'];
        }
    }

    $id_dolar = modeloPrincipal::obtener_id_precio_dolar();
    $id_dolar = $id_dolar['id_dolar'];

    // se registran los detalles de la entrada
    $dolar = mysqli_fetch_array(modeloprincipal::consultar("SELECT dolar FROM dolar WHERE id_dolar = $id_dolar"));
    $dolar = $dolar['dolar'];

    // se registran los datos de la entrada
    try {
        $fields = $tipo_compra == 'Adquisición propia' 
        ? "tipo_compra, total_dolar, fecha_entrada, id_dolar, id_usuario" 
        : "tipo_compra, id_proveedor, total_dolar, fecha_entrada, id_dolar, id_usuario";
        
        $values = $tipo_compra == 'Adquisición propia' 
        ? "'$tipo_compra', $total_dolar, '$fecha_entrada', $id_dolar, $id_usuario" 
        : "'$tipo_compra', $id_proveedor, $total_dolar, '$fecha_entrada',$id_dolar, $id_usuario";

        $registrar = modeloPrincipal::InsertSQL("entrada", $fields, $values);

        if (!$registrar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar la entrada en la base de datos.","");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar la entrada de productos en la base de datos debido a un error de consulta.", "");
        exit();
    }

    $entrada = mysqli_fetch_array(modeloprincipal::consultar("SELECT MAX(id_entrada) AS id_entrada FROM entrada"));
    $id_entrada = $entrada['id_entrada'];

    try {

        $total_producto_dolar = $cantidad_productos * $precio_unidad_dolar;

        // Se registran los datos verificados
        $registrar = modeloPrincipal::InsertSQL(
            "detalles_entrada",
            "id_entrada, id_producto, cantidad_comprada, precio_unitario_dolar",
            "$id_entrada, ".modeloPrincipal::decryptionId($id_productos).", $cantidad_productos, $precio_unidad_dolar"
        );
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar los detalles de la entrada de productos.", "error");
        exit();
    }

    try {
        $id_producto = modeloPrincipal::decryptionId($id_productos);
        
        modeloPrincipal::UpdateSQL("producto",
            "stock_actual = stock_actual + $cantidad_productos, precio_venta = $precio_venta_dolar, fecha_ultima_actualizacion = '$fecha_entrada', estado = 1",
            "id_producto = $id_producto");

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo actualizar el stock de productos.", "error");
        exit();
    }

    try {
        
        $infoUser = '';
        
        if ($tipo_compra == 'Adquisición propia') {
            
            $infoUser = $_SESSION['dataUsuario']['id_usuario'];

        }else{
            $datos_proveedor = proveedor_model::consultar_proveedor_por_id("*", $id_proveedor);
            $infoUser = mysqli_fetch_array($datos_proveedor);

            $infoUser = 'Información del Proveedor: Cédula / RIF: '.$infoUser["cedula_rif"].'';

        }

        $datos_entrada = modeloprincipal::consultar("SELECT E.total_dolar, E.fecha_entrada, 
            D.dolar AS tasa
            FROM entrada AS E 
            INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
            WHERE E.id_entrada = $id_entrada");

        $datos_entrada = mysqli_fetch_array($datos_entrada);

        bitacora::bitacora("Registro exitoso de una entrada.",
            "El usuario registró una Entrada con la Siguiente Información.\n\n$infoUser\n\n\n
            Información de la Entrada\n\nTotal ($):".$datos_entrada['total_dolar']." $\n
            Total (Bs): ".$datos_entrada['total_bs']." Bs\n
            Fecha y Hora: ".date("d-m-Y | h:i:a",strtotime($datos_entrada['fecha_entrada']))."\n
            Tasa de Cambio: ".$dolar." Bs\n\n
            Para más detalles sobre la entrada, Ve a La Lista de Entradas
        ");

        alert_model::alert_reg_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_reg_error();
        exit();
    }
}
