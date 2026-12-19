<?php

require_once __DIR__ ."/../../modelo/modeloPrincipal.php"; 
require_once __DIR__ ."/../../modelo/proveedor_model.php";
require_once __DIR__ ."/../../modelo/alert_model.php"; 
require_once __DIR__ ."/../../modelo/productos_model.php";

# realizar revision para saber esta donde llega o implementar try catch
if (!isset($_GET['UID'])) {
    alert_model::alerta_simple("¡Ocurrio un error!","No se está recibiendo correctamente el identificador del proveedor","error");
    exit();
}

$id = modeloPrincipal::decryptionId($_GET["UID"]);
$id = modeloPrincipal::limpiar_cadena($id);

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
$query = $product[0];
?> 

<form  id="em_form"  action="../controlador/registrar_entrada.php" method="post" class="SendFormAjax" data-type-form="update">   
    <input type="hidden" name="modulo" value="Guardar">

    <div id="list_mobile_productos" class="w-full mb-3 text-center flex flex-wrap justify-center gap-2 p-3 rounded-2xl">


        <div class="border dark:border-slate-400 w-full text-center bg-[#fff] dark:bg-slate-800 rounded-2xl">
            
            <div class="flex items-center gap-3 px-3">
                <i class="bi bi-box-seam-fill text-lg <?= $colorText ?>  dark:text-slate-400 group-open/dropdown:text-blue-600 dark:group-open/dropdown:text-blue-400"></i>
                
                <div class="text-start py-4">
                    <p class="text-md font-bold "><?= $query['codigo']; ?></p>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-md"><?= $query['nombre_producto']." / ".$query['marca'] ?></span>
                        <span class="text-md dark:text-slate-200 rounded-2xl font-bold bg-emerald-500/60 px-3">
                            <?= $query['precio_venta'] < 1 ? " $0" : $query['precio_venta']."$" ?>
                        </span>
                    </div>
                    <p class="text-md mb-3">
                        <?= $query['presentacion']." ".$query['representacion']; ?>
                    </p>
                    <p class="text-sm mb-3">
                        <i class="bi bi-list dark:text-gray-400"></i>
                        Categoría: 
                        <span class="dark:text-gray-200 border border-slate-600 p-2 rounded-full">
                            <?= $query['categoria']; ?>
                        </span>
                    </p>
                    <span class="text-sm  dark:text-gray-400 mb-3">
                        <i class="bi bi-clock dark:text-gray-400"></i>

                        Última actualización: 
                        
                        <span class="dark:text-gray-300">
                            <?php echo date("d-m-Y", strtotime($query['fecha_ultima_actualizacion'])); ?>
                        </span>
                    </span>
                </div>
            </div>
        </div> 
        

    </div> 

    <label class="form-label dark:text-slate-300">Tipo de Compra <span style="color:#f00;">*</span></label>
    <div class="col-12 col-md-12 mb-3">
        <select onchange="dataBuyEntries()" name="tipo_compra" id="tipo_compra_id" class="form-select ">
            <option selected disabled>Seleccione una opción</option>
            <option value="adquisicion_propia">Compra Directa (Personal)</option>
            <option value="compra_proveedor">Compra a Proveedor</option>
        </select>
    </div>
    
    <fieldset id="datProvider" class="row m-0 p-0 d-none">
        <h5 class="card-title dark:text-slate-300">Información del Proveedor</h5> 
        <!-- datos del proveedor al que se le compró -->
        <div class="col-12 col-sm-6 col-md-6 mb-3">
            <label class="form-label dark:text-slate-300">Cédula o RIF <span style="color:#f00;">*</span></label>
            <div class="col-md-4 input-group">
                <select class="input-group-text" id="nacionalidad" name="nacionalidad">
                    <option value="V-">V</option>
                    <option value="R-">RIF</option>
                    <option value="J-">J</option>
                    <option value="E-">E</option>
                </select>
                <input type="text" class="form-control" minlength="7" maxlength="8" placeholder="ingresa la cédula / RIF" onblur="buscar_proveedor()"; name="cedula" id="cedula">
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-6 mb-3">
            <label for="validationDefault02" class="form-label dark:text-slate-300">Nombre <span style="color:#f00;">*</span></label>
            <input type="text" class="form-control" minlength="3" maxlength="80" placeholder="ingresa el nombre" id="nombre_proveedor" name="nombre_proveedor">
        </div>

        <div class="col-12 col-sm-6 col-md-6 mb-3">
            <label for="validationDefault02" class="form-label dark:text-slate-300">Correo <span style="color:#f00;">*</span></label>
            <input type="text" class="form-control"  minlength="10" maxlength="150" placeholder ="ingresa el correo" id="correo" name="correo">
        </div>

        <div class="col-12 col-sm-6 col-md-6 mb-3">
            <label   class="form-label dark:text-slate-300">Teléfono <span style="color:#f00;">*</span></label>
            <input type="text" class="form-control" minlength="11" maxlength="11"  name="telefono" placeholder="ingresa el teléfono" id="telefono">
        </div>

        <div class="col-12 col-sm-12 col-md-12 mb-3">
            <label for="validationDefault03" class="form-label dark:text-slate-300">Dirección <span style="color:#f00;">*</span></label>
            <input type="text" class="form-control" minlength="3" maxlength="250" name="direccion" placeholder="ingresa la dirección" id="direccion">
        </div>
    </fieldset>

    <!-- datos de el (los) producto(s) comprados al proveedor -->
    
    <div class="col-12 mb-1 row ">

        <div class="text-secondary fw-bold mb-1 row justify-content-center">
            <input type="text" minlength="1" maxlength="200" class="w-75 form-control form-control-sm cantidad" name="cantidad[]" onchange="calcular_total();" placeholder="ingresa la cantidad a ingresar" id="cantidad_<?= modeloPrincipal::encryptionId($query["id_producto"]) ?>" required>
        </div>

        <div class="text-secondary fw-bold mb-1 row justify-content-center">
            <input type="text" maxlength="8" class="w-75 form-control form-control-sm precio_unidad_dolar text-end" onchange="convertir_usd_a_bs('<?= modeloPrincipal::encryptionId($query['id_producto']) ?>'); calcular_total();" name="precio_unidad_dolar[]" placeholder="ingresa el Precio por unidad en $" id="precio_unidad_dolar_<?= modeloPrincipal::encryptionId($query['id_producto']) ?>" required>
        </div>

        <div class="text-secondary fw-bold mb-1 row justify-content-center">
            Costo Unitario (Bs)
            <input type="text" minlength="1" maxlength="100" readonly class="w-75 bg-secondary-subtle form-control form-control-sm precio_unidad_bs text-end" name="precio_unidad_bs[]" placeholder="ingresa el costo unitario (Bs.)" id="precio_unidad_bs_<?= modeloPrincipal::encryptionId($query["id_producto"]) ?>" required>
        </div>
        <div class="text-secondary fw-bold mb-1 row justify-content-center">
            Precio Venta ($)
            <input type="text" minlength="1" maxlength="10" readonly class="w-75 text-end bg-secondary-subtle input form-control form-control-sm" name="precio_venta_dolar[]" placeholder="ingresa el precio de venta ($)" id="precio_venta_dolar_<?= modeloPrincipal::encryptionId($query["id_producto"]) ?>" required>
        </div>
    </div>

    <hr class="divider">

    <div class="col-12 col-md-6 my-2">
        <div class="input-group justify-content-center">
            <label class="input-group-text">Fecha de Entrada &nbsp; <span style="color:#f00;"> *</span> </label>
            <input class="form-control" value="<?= date("Y-m-d"); ?>" required type="date" id="fecha_entrada" name="fecha_entrada">
        </div>
    </div>

    <div class="col-12 col-md-6 my-2">
        <div class="input-group justify-content-center">
            <label class="input-group-text">Hora de Entrada &nbsp; <span style="color:#f00;"> *</span> </label>
            <input class="form-control" value="<?=  $fecha2 = date("H:i:s"); ?>" required type="time" id="hora_entrada" name="hora_entrada">
        </div>
    </div>

    <div class="col-12 my-3">
        <h5 class="card-title col-12 dark:text-slate-300">Inversión Total</h5>
        
        <input id="total_Dolar" type="hidden" class="totalDolar" name="totalDolar">
        <input id="total_Bolivar" type="hidden" class="totalBolivar" name="totalBolivar">

        <table class="table table-striped table-borderless overflow-x-auto">
            <tbody>
                <tr>
                    <td class="fs-4 text-success text-center col">Total ($): <strong> <span id="totalDolar">0</span> </strong></td> 
                    <td class="fs-4 text-success text-center col">Total (Bs.): <strong> <span id="totalBolivar">0</span> </strong></td> 
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="col-12 mb-1">
        <div class="form-group">
            <p class="form-p dark:text-red-300">Los campos con <span class="text-[#f00] dark:text-red-200">*</span> son obligatorios</p>
        </div>
    </div>

</form>