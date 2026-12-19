<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/configuracion_model.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/alert_model.php";
require_once __DIR__ ."/../modelo/productos_model.php";
require_once __DIR__ ."/../modelo/marca_model.php";
require_once __DIR__ ."/../modelo/presentacion_model.php";
require_once __DIR__ ."/../modelo/categoria_model.php";

// modulo a trabajar
modeloPrincipal::verificarModuloATrabajar("modulo");

$modulo = modeloprincipal::limpiar_cadena($_POST["modulo"]);

// verificar si el modulo es guardar
if($modulo === 'Guardar'){
    
    $code = $_POST['code']; // codigo de barras (opcional)
    $nombre_producto = $_POST['nombre_producto'];
    $marcas = $_POST['marcas'];
    $presentacion = $_POST['presentacion'];
    $categoria = $_POST['categoria'];

    
    $vista = (!isset($_POST['vista'])) ? 0 : modeloPrincipal::limpiar_cadena($_POST['vista']);
    
    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([$code, $categoria, $presentacion, $nombre_producto, $marcas]);
    
    // se comprueba que no exista un producto con los mismos datos
    producto_model::verificar_producto_existe($code, $nombre_producto, $marcas, $presentacion, $categoria);
    
    // se valida el campo nombre del producto
    producto_model::validar_nombre_producto($nombre_producto);
    
    // se registran los datos del producto
    try {
        $registrar = producto_model::registrar($code, $categoria, $nombre_producto, $presentacion, $marcas);

        if (!$registrar) {
            alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al registrar un producto.","");
        }

    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo registrar el producto, revisa los datos e intenta nuevamente.","");
        exit();
    }

    // se realiza la bitácora con los datos del producto a registrar
    try {
        $id_productos = modeloPrincipal::obtener_array_id_producto_recien_registrado(count($nombre_producto));

        $datos_productos_registrados = producto_model::obtener_datos_recien_registrados($id_productos);

        $bitacora = "";

        for ( $i = 0;  $i < count($id_productos); $i++) {

            $bitacora .= "Información del producto".$code[$i]."\nCódigo: ".$code[$i]."\nNombre: ".modeloPrincipal::primeraLetraMayus($datos_productos_registrados['nombre'][$i])."\nMarca: ".modeloPrincipal::primeraLetraMayus($datos_productos_registrados['marca'][$i])."\nFormato: ".modeloPrincipal::primeraLetraMayus($datos_productos_registrados['presentacion'][$i])."\nCategoría: ".modeloPrincipal::primeraLetraMayus($datos_productos_registrados['categoria'][$i])."\n\n\n\n";

        }
        
        bitacora::bitacora("Registro Exitoso de uno o más Productos.","El usuario registró los siguientes productos.\n\n $bitacora");
        
        if ($vista == 1) {
            alert_model::alerta_condicional("¡Registro Exitoso!","Los Datos Se Registraron Correctamente", "success","document.querySelector('.btn-danger').click();");
            exit();
        }

        alert_model::alert_reg_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_reg_error();
        exit();
    }
    
}


if($modulo === 'Modificar'){
        
    $id_producto = modeloPrincipal::decryptionId($_POST["id"]);
    $id_producto = modeloPrincipal::limpiar_cadena($id_producto);

    $price = modeloPrincipal::limpiar_cadena($_POST['precio_venta']) ?? null;

    $code = modeloPrincipal::limpiar_cadena($_POST['code']); // codigo de barras (opcional)
    $nombre_producto = modeloPrincipal::limpiar_cadena($_POST['nombre_producto']);
    $marcas = modeloPrincipal::decryptionId($_POST['marcas']);
    $presentacion = modeloPrincipal::decryptionId($_POST['presentacion']);
    $categoria =modeloPrincipal::decryptionId( $_POST['categoria']);

    // Se verifica que no se hayan recibido campos vacíos.
    modeloPrincipal::validar_campos_vacios([ $id_producto,$code, $nombre_producto, $marcas, $presentacion, $categoria]);

    $datos_producto_original = [
        'codigo' => [],
        'nombre_producto' =>[],
        'marca' => [],
        'presentacion' => [],
        'representacion' => [],
        'categoria' => [],
        'fecha' => [],
        'precio_venta' => [],
        'estado' => []
    ];
    
    $datos_producto_nuevo = [
        'codigo' => [],
        'nombre_producto' =>[],
        'marca' => [],
        'presentacion' => [],
        'representacion' => [],
        'categoria' => [],
        'fecha' => [],
        'precio_venta' => [],
        'estado' => []
    ];
    
    try {

        $datos_producto = mysqli_fetch_array(producto_model::consultar_por_id($id_producto));
        
        $datos_producto_original['codigo'] = $datos_producto['codigo'];
        $datos_producto_original['nombre_producto'] = $datos_producto['nombre_producto'];
        
        $datos_producto_original['marca'] = $datos_producto['marca'];

        $datos_producto_original['presentacion'] = $datos_producto['presentacion']." ".$datos_producto['representacion'];
        $datos_producto_original['categoria'] = $datos_producto['categoria'];

        $fecha = date("d-m-Y h:i:a", strtotime($datos_producto['fecha_ultima_actualizacion']));
        $datos_producto_original['fecha'] = $fecha;
        $datos_producto_original['precio_venta'] =  $datos_producto['precio_venta']." $";

        $estado = ($datos_producto['estado'] == '1') ? 'Activo' : 'Inactivo' ;
        $datos_producto_original['estado'] = $estado;
        
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo procesar la información actual del producto, revisa los datos e intenta nuevamente.","");
        exit();
    }
    // se modifican los datos del producto
    try {
        $fecha = date("Y-m-d H:i:s");
        $price = $price == null ? $datos_producto_original['precio_venta'] : $price;
        $actualizar = producto_model::actualizar_producto(
            "codigo = '$code', nombre_producto = '$nombre_producto', id_marca = $marcas, id_presentacion = $presentacion, id_categoria = $categoria, precio_venta = '$price', fecha_ultima_actualizacion = '$fecha'",
            $id_producto);
            if (!$actualizar) {
                alert_model::alerta_simple("¡Ocurrió un error!","ocurrio un error al actualizar el precio de un producto.","");
                }
                
    } catch (Exception $e) {
        alert_model::alerta_simple("Ocurrido un error!", "No se pudo actualizar el producto, revisa los datos e intenta nuevamente.","");
        exit();
    }

    // se realiza la bitácora con los datos del producto a actualizar
    try {
        
        $datos_producto = mysqli_fetch_array(producto_model::consultar_por_id($id_producto));

        $datos_producto_nuevo['codigo'] = $datos_producto['codigo'];
        $datos_producto_nuevo['nombre_producto'] = $datos_producto['nombre_producto'];
        $datos_producto_nuevo['marca'] = $datos_producto['marca'];

        $datos_producto_nuevo['presentacion'] = $datos_producto['presentacion']." ".$datos_producto['representacion'];
        $datos_producto_nuevo['categoria'] = $datos_producto['categoria'];

        $fecha = date("d-m-Y h:i:a", strtotime($datos_producto['fecha_ultima_actualizacion']));
        $datos_producto_nuevo['fecha'] = $fecha;
        $datos_producto_nuevo['precio_venta'] = $datos_producto['precio_venta']." $";
        $datos_producto_nuevo['estado'] = $datos_producto['estado'];

        $estado = ($datos_producto['estado'] == '1') ? 'Activo' : 'Inactivo' ;
        $datos_producto_nuevo['estado'] = $estado;

        $bitacora = "Información del producto ".$datos_producto_original['codigo'][0]."\n\n
            Código: ".$datos_producto_original['codigo']." => ".$datos_producto_nuevo['codigo']."\n
            Nombre: ".$datos_producto_original['nombre_producto']." => ".$datos_producto_nuevo['nombre_producto']."\n
            Marca: ".$datos_producto_original['marca']." => ".$datos_producto_nuevo['marca']."\n
            Formato: ".$datos_producto_original['presentacion']." => ".$datos_producto_nuevo['presentacion']."\n
            Categoría: ".$datos_producto_original['categoria']." => ".$datos_producto_nuevo['categoria']."\n
            Precio ($): ".$datos_producto_original['precio_venta']." => ".$datos_producto_nuevo['precio_venta']."\n
            Última Actualización: ".$datos_producto_original['fecha']." => ".$datos_producto_nuevo['fecha']."\n
            Estado: ".$datos_producto_original['estado']." => ".$datos_producto_nuevo['estado']."";

        bitacora::bitacora("Modificación Exitosa de un Producto.","El usuario modificó el siguiente producto.\n\n $bitacora");
        
        alert_model::alert_mod_success();
        exit();
    } catch (Exception $e) {
        alert_model::alert_mod_error();
        exit();
    }
    
}
