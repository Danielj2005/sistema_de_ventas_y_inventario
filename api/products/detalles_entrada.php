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

$query = modeloPrincipal::consultar("SELECT PS.cantidad AS presentacion, R.nombre AS representacion,
    P.id_producto, P.codigo, P.nombre_producto, E.total_dolar, (E.total_dolar * D.dolar) as total_bs,
    D.dolar AS tasa,
    C.nombre AS categoria,
    DE.cantidad_comprada, DE.precio_unitario_dolar AS precio_dolar, 
    DE.precio_unitario_dolar * D.dolar AS precio_bs,
    M.nombre AS marca, 
    U.cedula AS dni, U.nombre AS usuario
    FROM detalles_entrada AS DE
    INNER JOIN entrada AS E ON E.id_entrada = DE.id_entrada 
    INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
    INNER JOIN producto AS P ON P.id_producto = DE.id_producto 
    INNER JOIN usuario AS U ON U.id_usuario = E.id_usuario 
    INNER JOIN categoria AS C ON C.id_categoria = P.id_categoria 
    INNER JOIN marca AS M ON M.id = P.id_marca
    INNER JOIN presentacion AS PS ON PS.id = P.id_presentacion
    INNER JOIN representacion AS R ON R.id = PS.id_representacion
    WHERE DE.id_entrada = $id");

?> 

<div class=" dark:text-slate-300 table-responsive">
    <table class="dark:bg-[#fff] table-hover em_table_data border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400  rounded-2xl table  mb-3 table-responsive">
        <thead class=" dark:bg-[#fff] ">
            <tr>
                <th class="col text-center" scope="col">N.º</th>
                <th class="col text-center" scope="col">Producto</th>
                <th class="col text-center" scope="col">Unidades Compradas</th>
                <th class="col text-center" scope="col">Costos Unitario</th>
                <th class="col text-center" scope="col">Registrado por</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $i = 1;
            // se guardan los datos en un array y se imprime
            while ( $mostrar = mysqli_fetch_array($query)) { ?>    
                <tr class="">
                    <td class="col text-center"></td>
                    <td class="text-start">
                        <p class="fw-bold mb-1"> Código: <?= $mostrar["codigo"] ?> </p>
                        <p class="text-<?=  $mostrar["cantidad_comprada"] == 0 ? "danger" : "primary" ?>  fw-bold mb-1">
                            <?= $mostrar["marca"] . ' - ' . $mostrar["nombre_producto"] . ' - ' . $mostrar["presentacion"] . ' ' . $mostrar["representacion"] ?>
                        </p>
                        <small class="d-block text-muted"> <span class="fw-bold">Categoria:</span> <?= $mostrar["categoria"] ?> </small>
                    </td>
                    <td class="col text-center">
                        <p class=""><span class="rounded-2xl badge text-bg-success px-3 fs-6"><?= $mostrar["cantidad_comprada"]; ?></p>
                    </td>
                    <td class="col text-center">
                        
                        <div class="text-center flex flex-col gap-2">
                            <p class=""><span class="rounded-2xl badge text-bg-primary px-3 fs-6"> <?= modeloPrincipal::number_format_prices($mostrar["precio_dolar"]); ?> $ </span></p>
                            <p class=""><span class="rounded-2xl badge text-bg-secondary px-3 fs-6"> <?= modeloPrincipal::number_format_prices($mostrar["precio_bs"]); ?> Bs</span> </p>
                        </div>
                        
                    </td>
                    <td class="col text-center"><?= $mostrar["dni"]; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>