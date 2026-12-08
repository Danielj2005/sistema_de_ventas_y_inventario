<?php 
session_start();

// importacion de la conexion a la base de datos y al modelo de usuario
include_once "../include/modelos_include.php"; // se incluyen los modelos necesarios para la vista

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

$r_productos = modeloPrincipal::verificar_permisos_requeridos(['r_productos']);
$l_productos = modeloPrincipal::verificar_permisos_requeridos(['l_productos']);

$categoria = modeloPrincipal::verificar_permisos_requeridos(['r_categoria', 'l_categoria']);
$r_categoria = modeloPrincipal::verificar_permisos_requeridos(['r_categoria']);
$l_categoria = modeloPrincipal::verificar_permisos_requeridos(['l_categoria']);

$presentacion = modeloPrincipal::verificar_permisos_requeridos(['r_presentacion','l_presentacion']);
$r_presentacion = modeloPrincipal::verificar_permisos_requeridos(['r_presentacion']);
$l_presentacion = modeloPrincipal::verificar_permisos_requeridos(['l_presentacion']);

$marca = modeloPrincipal::verificar_permisos_requeridos(['r_marca', 'l_marca']);
$r_marca = modeloPrincipal::verificar_permisos_requeridos(['r_marca']);
$l_marca = modeloPrincipal::verificar_permisos_requeridos(['l_marca']);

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
                    <h1 class="text-center titulosH my-2 dark:text-slate-500">Gestión de Productos</h1>
                </div>
                <section class="section dashboard">
                    <div class="row m-0"> 

                        <?php include_once "./inc/products/cards_gestion_productos.php"; ?>

                        <!-- registro y listado de productos -->

                        <div class="col-12 mb-3 pagetitle text-center">
                            <div class="card bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 ">
                                <div class="card-body row p-3">
                                
                                    <div class="setCol col-md-6 text-center col-md-4 col-12 mb-3">
                                        <button id="btn-toggle" onclick="toggle()" type="button" class="rounded-2xl col-12 btn btn-success">
                                            <i class="bi bi-plus-circle"></i> Registrar Productos </button>
                                    </div>

                                    <div class="tableRegisterProducts text-center col-12 col-md-4 mb-3 <?= $l_productos == 0 ? 'col-md-6' : 'd-none'?> ">
                                        <button type="button" id="btn_add_card_product" class="rounded-2xl col-12 btn btn-success bi bi-plus-circle">&nbsp;Agregar a la Lista de Producto</button>
                                    </div>

                                    <div class="setCol text-center col-12 col-md-4 mb-2 <?= $r_productos == 0 ? 'col-md-12' : 'col-md-6'?>">
                                        <div class="col-12 dropdown">
                                            <button class="col-12 btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                    
                                    <h3 id="titleModuleProducts" class="my-2 col-12 fs-3 titulosH  dark:text-slate-500"><?= $l_productos == 1 ? 'Inventario de Productos' : 'Registro de Productos'?></h3>
                                    <div class="my-3 col-12 text-start">
                                        <p class="text-secondary fs-6 fw-bold mb-1 card-title dark:border-b-slate-400">Productos de color: </p>
                                        <small class="flex flex-wrap gap-3 justify-center p-3 ">
                                            <span class=" dark:border-blue-500 dark:bg-[#0000] dark:border text-[0.9rem] px-3 rounded-2xl fw-bold bg-blue-600 dark:text-blue-600 text-[#fff]">Gran cantidad de stock (40 o más)</span>
                                            <span class=" dark:border-amber-500 dark:bg-[#0000] dark:border text-[0.9rem] px-3 rounded-2xl fw-bold bg-amber-500  dark:text-amber-500 text-[#fff]">Poca cantidad de stock (30 o menos)</span> 
                                            <span class=" dark:border-red-500 dark:bg-[#0000] dark:border  text-[0.9rem] px-3 rounded-2xl fw-bold bg-red-500  dark:text-red-500 text-[#fff]">Baja cantidad de stock (20 o menos)</span>
                                        </small>
                                    </div>
                                    <?php if ($l_productos == 1 ): ?>

                                        <div id="tableListProducts" class=" dark:text-slate-300 table-responsive">
                                            <table class="dark:bg-[#fff] table-hover  border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400  rounded-2xl table mb-3 table-responsive" id="example">
                                                <thead>                                                    
                                                    <tr>
                                                        <th class="col text-center" scope="col">N.º</th>
                                                        <th class="col text-center" scope="col">Producto</th>
                                                        <th class="col text-center" scope="col">Stock</th>
                                                        <th class="col text-center" scope="col">Precio de Venta ($)</th>
                                                        <th class="col text-center" scope="col">Última Entrada</th>
                                                        <th class="col text-center" scope="col">Editar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php producto_model::lista(); ?>  
                                                </tbody>
                                            </table>
                                        </div>

                                    <?php endif; if ($r_productos == 1 ): ?>
                                        <form id="registrar_producto" action="../controlador/producto_controlador.php" method="post" class="<?= $l_productos == 0 ? '' : 'd-none'?> tableRegisterProducts text-start SendFormAjax row justify-content-around" autocomplete="off" data-type-form="save">
                                            <input type="hidden" name="id_dolar" id="dolar" value="<?= modeloPrincipal::obtener_id_precio_dolar(); ?>">
                                            <input type="hidden" name="modulo" value="Guardar">
                                                
                                            <div id="reader" style="display: none;"></div>

                                            <div id="result"></div>

                                            <div class="col-12 mb-1">
                                                <div class="form-group">
                                                    <p class="form-p">Los campos con <span style="color:#f00;">*</span> son obligatorios</p>
                                                </div>
                                            </div>

                                            <div id="tableRegisterProducts" class="<?= $l_productos == 0 ? '' : 'd-none'?> table table-responsive">
                                                <table class="table mb-3">
                                                    <thead>
                                                        <tr>
                                                            <th class="col text-center" scope="col">Código<span style="color:#f00;"> * </span></th>
                                                            <th class="col text-center" scope="col">Nombre <span style="color:#f00;"> * </span></th>
                                                            <th class="col text-center" scope="col">Marca <span style="color:#f00;"> * </span></th>
                                                            <th class="col text-center" scope="col">Presentación <span style="color:#f00;"> * </span></th>
                                                            <th class="col text-center" scope="col">Categoría <span style="color:#f00;"> * </span></th>
                                                            <th class="col text-center" scope="col">Quitar</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tableProduct">
                                                        <tr id="producto_1">

                                                            <td class="col text-center">
                                                                <div class="col-12 mb-3 input-group">
                                                                    <button type="button" id="startButton" class="bi-qr-code-scan input-group-text"></button>
                                                                    <input type="text" minlength="2" maxlength="13" class="form-control" name="code[]" id="code" placeholder="Escribe el código del producto" autocomplete="off">
                                                                </div>
                                                            </td>

                                                            <td class="col text-center">
                                                                <input type="text" class="form-control mb-3" list="datalist_nombre_productos" name="nombre_producto[]" id="input_nombre_producto2" placeholder="ingresa el nombre" autocomplete="off">
                                                                <datalist id="datalist_nombre_productos">
                                                                    <?php producto_model::options_nombres_productos(); ?> 
                                                                </datalist>
                                                            </td>

                                                            <td class="col text-center">
                                                                <select id="marcas_1" class="form-select mb-3" name="marcas[]" id="input_nombre_marca" >
                                                                    <option selected disabled> Selecciona una opción</option>
                                                                    <?php marca_model::optionsId(); ?>
                                                                </select>
                                                            </td>

                                                            <td class="col text-center">
                                                                <select id="presentacion_1" class="form-select mb-3" name="presentacion[]" id="input_nombre_presentacion">
                                                                    <option selected disabled> Selecciona una opción</option>
                                                                    <?php presentacion_model::optionsId(); ?>
                                                                </select>
                                                            </td>

                                                            <td class="col text-center">
                                                                <select id="categoria_1" class="form-select mb-3" name="categoria[]">
                                                                    <option selected disabled> Selecciona una opción</option>
                                                                    <?php category_model::optionsId(); ?>
                                                                </select>
                                                            </td>

                                                            <td class="col text-center">
                                                                <button type="button" onclick="document.getElementById(`producto_1`).remove();" class="btn btn-outline-danger bi bi-trash"></button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </form>

                                        <div class="tableRegisterProducts text-center <?= $l_productos == 0 ? '' : 'd-none'?> ">
                                            <button type="submit" form="registrar_producto" class="btn btn-success bi bi-plus">&nbsp;Registrar Producto(s)</button>
                                        </div>
                                    <?php endif; ?>  
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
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

                const toggle = ()=> {
                    const btnToggle = document.getElementById('btn-toggle');
                    btnToggle.classList.toggle('btn-success');
                    btnToggle.classList.toggle('btn-secondary');

                    const titleBtn = [
                        '<i class="bi bi-plus-circle"></i> Registrar Productos ',
                        `<i class="bi bi-list-columns-reverse"></i> Ver lista `
                    ];

                    btnToggle.innerHTML = btnToggle.innerHTML == titleBtn[0] ? titleBtn[1] : titleBtn[0];

                    document.getElementById('tableRegisterProducts').classList.toggle('d-none');
                    document.getElementById('tableListProducts').classList.toggle('d-none');

                    const titleRegister = "Registro de Productos";
                    const titleList = "Inventario de Productos";
                    const titleModule = document.getElementById('titleModuleProducts');
                    
                    titleModule.textContent == titleList ? titleModule.textContent = titleRegister : titleModule.textContent = titleList;

                    document.querySelectorAll('.tableRegisterProducts').forEach(element => {
                        element.classList.toggle('d-none');
                    });
                    document.querySelectorAll('.setCol').forEach(element => {
                        element.classList.toggle('col-md-6');
                    });
                };
            
            </script>

            <?php 
                include_once "./modal/plantillaModalCustom.php"; 
                
                // se incluyen los script de javascript a la vista 
                include_once "./inc/scripts_include.php"; 
            
                model_user::validar_sesion_activa($id_usuario);
        
                config_model::verificar_actualizacion_configuracion(); 
            ?>
            <script src="./js/añadir_producto.js"></script>
        </body>
    </html>

<?php }else{
    // se registran las acciones del usuario en la bitacora y es redirijido al inicio
    bitacora::intento_de_acceso_a_vista_sin_permisos("Gestión de Productos");
}