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

?> 

<form  id="em_form"  action="../controlador/registrar_entrada.php" method="post" class="SendFormAjax" data-type-form="update">   
    <input type="hidden" name="modulo" value="Guardar">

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

    <div class="col-12 row align-items-center mb-1 row m-0">
        <h5 class="col-12 mb-3 card-title dark:text-slate-300">Productos de la Entrada</h5>

        <label class="form-label dark:text-slate-300">Producto <span style="color:#f00;">*</span></label>
        <div class="col-12 col-md-9 mb-3">
            <select name="producto" id="producto_id" class="select form-select">
                <option selected>Seleccione un producto</option>
                <?php producto_model::options(); ?>
            </select>
        </div>
        
        <div class="col-12 col-sm-12 col-md-3 mb-3">
            <button type="button" name="btn_producto" class="btn btn-success bi bi-plus btn_add">Añadir a la Entrada</button>
        </div>
    </div>
    
    <div class="col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-1 row m-0">
        <div class="row justify-content-around">
            <h5 class="card-title col-12 mb-2 dark:text-slate-300">Lista de productos</h5>

            <div class="col-12 table-responsive m-0 p-0">
                <table class="table table-borderless table-striped" id="">
                    <thead>
                        <tr>
                            <th class="col text-center" scope="col">Producto</th>
                            <th class="col text-center" scope="col">Cantidad</th>
                            <th class="col text-center" scope="col">Costo Unitario ($)</th>
                            <th class="col text-center" scope="col"> </th>
                            <th class="col text-center" scope="col">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="lista_producto"></tbody>
                </table>
            </div>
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