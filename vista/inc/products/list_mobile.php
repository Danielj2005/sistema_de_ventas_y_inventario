<?php

$consulta = modeloPrincipal::consultar("SELECT M.nombre as marca, 
    PS.cantidad AS presentacion, R.nombre AS representacion, P.stock_actual, P.precio_venta,
    P.id_producto, P.codigo, P.nombre_producto, C.nombre AS categoria, P.fecha_ultima_actualizacion,
    (SELECT MAX(dolar) FROM dolar) AS tasa
    FROM producto AS P
    INNER JOIN categoria AS C ON C.id_categoria = P.id_categoria 
    INNER JOIN presentacion AS PS ON PS.id = P.id_presentacion
    INNER JOIN representacion AS R ON R.id = PS.id_representacion
    INNER JOIN marca AS M ON M.id = P.id_marca
    ORDER BY P.stock_actual
");

?>

<div id="list_mobile_productos" class="w-full mb-3 text-center flex flex-wrap justify-center gap-2 p-3 rounded-2xl">

<?php while ($query = mysqli_fetch_assoc($consulta)) { 
        $idSecure = modeloPrincipal::encryptionId($query["id_producto"]); 
    
        $colorText = "";
        $colorTextBg = "";

        if ($query["stock_actual"] > "0" && $query["stock_actual"] < "30") {

            $colorText = "text-danger";
            $colorTextBg = "text-bg-danger";

        }else if ($query["stock_actual"] > "31" && $query["stock_actual"] < "59") {

            $colorText = "text-warning";
            $colorTextBg = "text-bg-warning";

        }else if ($query["stock_actual"] > "59") {

            $colorText = "text-primary";
            $colorTextBg = "text-bg-primary";
        }
    ?>
    
    <div class="border dark:border-slate-400 w-full text-center bg-[#fff] dark:bg-slate-800 rounded-2xl">
        
    
        <details class="group/dropdown">
            <summary class="h-28 flex items-center justify-between px-3 py-3 rounded-xl text-gray-700 hover:bg-gray-100 dark:text-slate-300 dark:hover:bg-slate-800/60 transition-all cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                <div class="flex items-center gap-3">
                    <i class="bi bi-box-seam-fill text-lg <?= $colorText ?>  dark:text-slate-400 group-open/dropdown:text-blue-600 dark:group-open/dropdown:text-blue-400"></i>
                    
                    <div class="text-start py-4">
                        <p class="text-md font-bold "><?= $query['codigo']; ?></p>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-lg"><?= $query['nombre_producto']; ?></span>
                            <span class="text-lg dark:text-slate-200 rounded-2xl font-bold bg-emerald-500/50 px-3">
                                <?= " $ ".$query['precio_venta']; ?>
                            </span>
                        </div>
                        <p class="text-md ">
                            <?= $query['marca']." - ".$query['presentacion']." ".$query['representacion']; ?>
                        </p>
                    </div>
                </div>
                <i class="bi bi-chevron-down text-xs dark:text-gray-400 transition-transform duration-200 group-open/dropdown:rotate-180"></i>
            </summary>

            <ul class="mt-1 space-y-1 pl-3 pr-2">
                <li>
                    <div class="text-start py-4">
                        <p class="text-md font-bold dark:text-gray-400 mb-3">
                            <i class="bi bi-list dark:text-gray-400"></i>
                            Categoría: 
                            <span class="dark:text-gray-200 bg-indigo-600/50 border border-indigo-600 p-2 rounded-full font-bold">
                                <?= $query['categoria']; ?>
                            </span>
                        </p>
                        <span class="text-md  font-bold dark:text-gray-400 mb-3">
                            <i class="bi bi-clock dark:text-gray-400"></i>

                            Última actualización: 
                            
                            <span class="dark:text-gray-300">
                                <?= date("d-m-Y", strtotime($query['fecha_ultima_actualizacion'])); ?>
                            </span>
                        </span>
                    </div>  
                    <div class="flex flex-wrap gap-2 justify-center">
                        
                        <div class="text-center mb-2">
                            <button em_url="../api/products/edit_product.php?UID=<?= $idSecure ?>" 
                                em_title="Modificar producto"
                                em_icon="bi-pencil-square"
                                data-bs-toggle="modal"
                                data-bs-target="#em_lists"
                                <?= $query["stock_actual"] == "0" || $query["stock_actual"] === null ? "disabled" : '' ?>
                                class="text-sm em_trigger btn btn-warning">
                                    <i class="<?= ICONO_MODIFICAR ?>"></i>
                                    Editar
                            </button>
                        </div>
                        <div class="text-center mb-2">
                            <button em_url="../api/products/upload_stock.php?UID=<?= $idSecure ?>" 
                                em_title="Cargar stock" em_size="modal-fullscreen"
                                em_icon="bi-upload"
                                data-bs-toggle="modal"
                                data-bs-target="#em_lists"
                                class="text-sm btn btn-info em_trigger">
                                    <i class="bi bi-upload"></i>
                                    Cargar stock
                            </button>
                        </div>
                    </div> 
                </li>
            </ul>
        </details>
    </div> 
    
<?php }; ?>
</div> 

