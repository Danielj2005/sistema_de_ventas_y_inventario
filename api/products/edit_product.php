<?php

require_once "../../modelo/modeloPrincipal.php"; 
require_once "../../modelo/proveedor_model.php";
require_once "../../modelo/alert_model.php"; 
 // se incluye el modelo producto
require_once "../../modelo/categoria_model.php"; // se incluye el modelo categoria
require_once "../../modelo/presentacion_model.php"; // se incluye el modelo presentacion
require_once "../../modelo/marca_model.php"; 

try {

    $method = $_SERVER['REQUEST_METHOD'];

    // --- OBTENER PRODUCTOS PARA EDITAR (GET) ---
    if ($method === 'GET') {
        
            // info producto a editar
            $id = modeloPrincipal::decryptionId($_GET['UID']);

            $stmt = $conn->prepare("SELECT M.nombre as marca, 
                PS.cantidad AS presentacion, R.nombre AS representacion, P.stock_actual, P.precio_venta,
                P.id_producto, P.codigo, P.nombre_producto, P.id_marca, C.nombre AS categoria, P.fecha_ultima_actualizacion,
                (SELECT MAX(dolar) FROM dolar) AS tasa
                FROM producto AS P
                INNER JOIN categoria AS C ON C.id_categoria = P.id_categoria 
                INNER JOIN presentacion AS PS ON PS.id = P.id_presentacion
                INNER JOIN representacion AS R ON R.id = PS.id_representacion
                INNER JOIN marca AS M ON M.id = P.id_marca
                WHERE P.id_producto = ?");

            $stmt->bindParam(1, $id);
            $stmt->execute();

            $product = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $product = $product[0];
            
            ?>

            <form  id="em_form"  action="../controlador/producto_controlador.php" method="post" class="SendFormAjax" data-type-form="update">   
                <div class="row">

                    <input type="hidden" name="modulo" value="Modificar">

                    <input name="id" value="<?= modeloPrincipal::encryptionId($product['id_producto']) ?>" type="hidden">

                    <div class="col-12 mb-3 input-group">
                        <label class=" dark:text-slate-300"> Código de barras <span style="color: red; font-size: 20px;"> * </span></label>
                        <div class=" input-group">
                            <button type="button" id="startButton" class="bi-qr-code-scan input-group-text"></button>
                            <input value="<?= $product["codigo"] ?>" type="text" minlength="2" maxlength="13" class="form-control form-control-sm" name="code" id="code" placeholder="Escribe el código del producto" autocomplete="off">
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class=" dark:text-slate-300"> Nombre <span style="color: red; font-size: 20px;"> * </span></label>
                        <input value="<?= $product["nombre_producto"] ?>" type="text" class="form-control form-control-sm" list="datalist_nombre_productos" name="nombre_producto" id="input_nombre_producto2" placeholder="ingresa el nombre" autocomplete="off">
                        
                    </div>
                    <div class="col-6 mb-3">
                        <label class=" dark:text-slate-300">Marca<span style="color: red; font-size: 20px;"> * </span></label>
                        <select class="form-select form-select-sm" name="marcas" id="marca">
                            <option disabled>Selecciona una marca</option>
                            <?php marca_model::optionsId($product["id_marca"]); ?> 
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class=" dark:text-slate-300"> Presentación<span style="color: red; font-size: 20px;"> * </span></label>
                        <select class="form-select form-select-sm" name="presentacion" id="presentacion">
                            <option disabled>Selecciona una presentación</option>
                            <?php presentacion_model::optionsId($product["id_presentacion"]); ?>
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class=" dark:text-slate-300"> Categoría<span style="color: red; font-size: 20px;"> * </span></label>
                        <select class="form-select form-select-sm" name="categoria" id="categoria">
                            <option disabled>Selecciona una categoría</option>
                            <?php category_model::optionsId($product["id_presentacion"]); ?>
                        </select>
                    </div>
                    
                    <div class="col-6 mb-3">
                        <label class=" dark:text-slate-300">Precio ($) <span style="color: red; font-size: 20px;"> * </span></label>
                        <input <?= $product["stock_actual"] == "0" || $product["stock_actual"] === null ? "disabled" : '' ?> value="<?= $product["precio_venta"] ?>" type="text" class="form-control form-control-sm" name="precio_venta" id="input_precio_venta" placeholder="ingresa el precio de venta" autocomplete="off">
                        
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-group col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-3">
                            <p class=" dark:text-slate-300"> Los campos con <span style="color: red; font-size: 20px;"> * </span> son obligatorios </p>
                        </div>
                    </div>

                </div>

                
            </form>

    <?php  
    }

    
} catch(PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>