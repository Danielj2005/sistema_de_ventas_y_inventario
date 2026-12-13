<?php 
session_start();

include_once "../config/SERVER.php";
include_once "../modelo/modeloPrincipal.php";

include_once "../modelo/productos_model.php"; // se incluye el modelo producto
include_once "../modelo/categoria_model.php"; // se incluye el modelo categoria
include_once "../modelo/presentacion_model.php"; // se incluye el modelo presentacion
include_once "../modelo/marca_model.php"; 

include_once "../modelo/bitacora_model.php"; // se incluye el modelo de bitacora
include_once "../modelo/configuracion_model.php"; 

include_once "../modelo/modelo_usuario.php";  


$id_usuario = $_SESSION['id_usuario']; // se obtiene el id del usuario
// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();

$primer_inicio = $_SESSION['primer_inicio'];

if($primer_inicio == '1' || $_SESSION['dataUsuario']["primer_inicio"] == '1'){
    echo "<script type='text/javascript'>
            window.location.href='./mi_perfil.php';
        </script>";
    exit();
}

$permiso_productos = modeloPrincipal::verificar_permisos_requeridos($_SESSION['permisosRequeridos']['producto']['productos']);

// se evalua que este rol tenga el acceso a esta vista
if ($permiso_productos) {  ?>

    <!DOCTYPE html>
    <html lang="en">
        <head>
            <!-- titulo --> 
            <title>Gestión de Productos</title> 
            <?php 
                // se incluyen los meta datos 
                include_once "../include/meta_include.php"; 
                // se incluyen los estilos css y sus librerias a la vista
                include_once "../include/css_include.php";
            ?>
        </head>
        <body class="dark:bg-gray-900 bg-gray-400/20 ">
            <?php
                // se incluye el header / encabezado a la vista
                include_once "../include/header.php";
                // se incluye el menu lateral a la vista 
                include_once "../include/sliderbar.php";
            ?>
            <main id="main" class="main">
                <div class="pagetitle">
                    <a class="btn btn-outline-secondary mb-3" href="./">
                        <i class="bi bi-chevron-left"></i> 
                        <span>Volver al Panel Principal</span>
                    </a>
                    <h1 class="text-center text-xl my-2 dark:text-slate-500">Gestión de Productos</h1>
                </div>
                <section class="section dashboard">
                    <div class="row m-0"> 

                        <?php include_once "./inc/products/cards_gestion_productos.php"; ?>

                        <!-- registro y listado de productos -->

                        <div class="col-12 mb-3 pagetitle text-center">
                            <div class="card bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 ">
                                <div class="card-body row p-3">
									<div class="flex flex-wrap items-center w-100 p-2 text-center gap-3">
                                        <button type="button" 
                                            class="rounded-2xl shadow-lg shadow-green-500/30 btn btn btn-success"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#addProduct">
                                                <i class="bi bi-plus"></i> Registrar Productos 
                                        </button>
                                        <div class="dropdown">
                                            <button class="rounded-2xl btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-file-text"></i>
                                                <span>Exportar Lista (.PDF)</span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li> <hr class="dropdown-divider"> </li>
                                                <li class="p-2 text-center">
                                                    <a class="btn btn-outline-primary" target="_blank" href="./reportes/lista_productos.php">
                                                        <i class="bi bi-file-text"></i> 
                                                        <span>Todos los Productos</span>
                                                    </a>
                                                </li>
                                                <li> <hr class="dropdown-divider"> </li>
                                                <li class="p-2 text-center">
                                                    <form action="./reportes/lista_productos.php" method="post" class="" target="_blank">
														<input type="hidden" name="UUIDS" value="<?= modeloPrincipal::encryptionId("1") ?>">
                                                            
                                                        <button type="submit" class="btn btn-outline-success">
                                                            <i class="bi bi-file-text"></i> 
                                                            <span>Productos Con Stock</span>
                                                        </button>
                                                    </form>
                                                </li>
                                                <li> <hr class="dropdown-divider"> </li>
                                                <li class="p-2 text-center">
                                                    <form action="./reportes/lista_productos.php" method="post" class="" target="_blank">
														<input type="hidden" name="UUIDS" value="<?= modeloPrincipal::encryptionId("0") ?>">
                                                            
                                                        <button type="submit" class="btn btn-outline-danger" >
                                                            <i class="bi bi-file-text"></i> 
                                                            <span>Productos sin Stock</span>
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    

                                    <hr>
                                    
                                    <div class="my-3 col-12 text-start">
                                        <p class="text-secondary fs-6 fw-bold mb-1 card-title dark:border-b-slate-400">Productos de color: </p>
                                        <small class="flex flex-wrap gap-3 justify-center p-3 ">
                                            <span class=" dark:border-blue-500 dark:bg-[#0000] dark:border text-[0.9rem] px-3 rounded-2xl fw-bold bg-blue-600 dark:text-blue-600 text-[#fff]">Gran cantidad de stock (40 o más)</span>
                                            <span class=" dark:border-amber-500 dark:bg-[#0000] dark:border text-[0.9rem] px-3 rounded-2xl fw-bold bg-amber-500  dark:text-amber-500 text-[#fff]">Poca cantidad de stock (30 o menos)</span> 
                                            <span class=" dark:border-red-500 dark:bg-[#0000] dark:border  text-[0.9rem] px-3 rounded-2xl fw-bold bg-red-500  dark:text-red-500 text-[#fff]">Baja cantidad de stock (20 o menos)</span>
                                        </small>
                                    </div>

                                        <div id="tableListProducts" class=" dark:text-slate-300 table-responsive">
                                            <table class="dark:bg-[#fff] table-hover  border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400  rounded-2xl table  mb-3 table-responsive" id="example">
                                                <thead>                                                    
                                                    <tr>
                                                        <th class="col text-center" scope="col">N.º</th>
                                                        <th class="col text-center" scope="col">Producto</th>
                                                        <th class="col text-center" scope="col">Stock</th>
                                                        <th class="col text-center" scope="col">Precio de Venta ($)</th>
                                                        <th class="col text-center" scope="col">Última Entrada</th>
                                                        <th class="col text-center" scope="col">Editar</th>
                                                        <th class="col text-center" scope="col">Cargar Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php producto_model::lista(); ?>  
                                                </tbody>
                                            </table>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <script src="./js/libraries/html5-qrcode.min.js" type="text/javascript"></script>
            <script src="./js/libraries/scanQr.js" type="text/javascript"></script>

            <script type="text/javascript">


                // mostrar u ocultar el campo de datos del proveedor segun el tipo de compra seleccionado
                const dataBuyEntries = () => {
                    const tipoCompra = document.querySelector('#tipo_compra_id').value;
                    const datProvider = document.querySelector('#datProvider');

                    if (tipoCompra === 'compra_proveedor' && datProvider.classList.contains('d-none')) {
                        datProvider.classList.remove('d-none');
                    }else{
                        datProvider.classList.add('d-none');
                    }
                };

            
            </script>
            <script type="text/javascript" src="./js/products/add_to_list.js"></script>

            <?php 
                include_once "./modal/plantillaModalCustom.php"; 
                
                // se incluyen los script de javascript a la vista 
                include_once "./inc/scripts_include.php"; 
                include_once "./inc/products/add_product.php"; 
            
                model_user::validar_sesion_activa($id_usuario);
        
                config_model::verificar_actualizacion_configuracion(); 
            ?>
        </body>
    </html>

<?php }else{
    // se registran las acciones del usuario en la bitacora y es redirijido al inicio
    bitacora::intento_de_acceso_a_vista_sin_permisos("Gestión de Productos");
}