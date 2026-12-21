<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/modelo_usuario.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/configuracion_model.php";
require_once __DIR__ ."/../modelo/productos_model.php";
require_once __DIR__ ."/../modelo/categoria_model.php";
require_once __DIR__ ."/../modelo/presentacion_model.php";
require_once __DIR__ ."/../modelo/marca_model.php";
// Obtener el user agent del cliente
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();

// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();
model_user::verificar_primer_inicio();

$entrada = modeloPrincipal::verificar_permisos_requeridos('g_compra');

$fecha_actual = date('Y-m-d');

$fecha1 = !isset($_POST['fecha_inicio']) ? '' : $_POST['fecha_inicio'];
$fecha2 = !isset($_POST['fecha_fin']) ? '' : $_POST['fecha_fin']; 

$tipoCompra = !isset($_POST['tipoCompra']) ? 'Adquisición propia' : $_POST['tipoCompra'];
$consulta = "";
if ($tipoCompra == 'Adquisición propia'){
	$consulta = modeloPrincipal::consultar("SELECT U.cedula as dni, U.nombre, U.apellido, 
		E.total_dolar, (E.total_dolar * D.dolar) as total_bs, E.fecha_entrada, E.id_entrada, D.dolar AS tasa
		FROM entrada AS E
		INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
		INNER JOIN usuario AS U ON U.id_usuario = E.id_usuario 
		WHERE E.tipo_compra = '$tipoCompra'
		ORDER BY E.fecha_entrada DESC 
		LIMIT 100
	");
	
}else if($tipoCompra == 'Compra a proveedor'){
	$consulta = modeloPrincipal::consultar("SELECT PROV.nombre, PROV.cedula_rif as dni,
		E.total_dolar, (E.total_dolar * D.dolar) as total_bs, E.fecha_entrada, E.id_entrada, D.dolar AS tasa
		FROM entrada AS E
		INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
		INNER JOIN proveedor AS PROV ON PROV.id_proveedor = E.id_proveedor 
		WHERE E.tipo_compra = '$tipoCompra'
		ORDER BY E.fecha_entrada DESC 
		LIMIT 100
	");

}else if($fecha1 !== "" && $fecha2 !== ""){
	$consulta = modeloPrincipal::consultar("SELECT PROV.nombre, E.total_dolar,
		E.fecha_entrada, E.id_entrada, D.dolar AS tasa
		FROM entrada AS E 
		INNER JOIN proveedor AS PROV ON PROV.id_proveedor = E.id_proveedor 
		INNER JOIN dolar AS D ON D.id_dolar = E.id_dolar 
		WHERE E.fecha_entrada 
		BETWEEN DATE('$fecha1') AND DATE('$fecha2') 
		ORDER BY E.fecha_entrada DESC
	");
}
// se evalua que este rol tenga el acceso a esta vista
if ($entrada) {   ?>

<!DOCTYPE html>
<html lang="en">
    <head>
		<!-- titulo -->
		<title>Registro de Compras</title>
            <?php 
                // se incluyen los meta datos 
                include_once "./inc/meta_include.php"; 
                // se incluyen los estilos css y sus librerias a la vista
                include_once "./inc/css_include.php";
            ?>
    </head>
    <body class="dark:bg-gray-900 bg-gray-400/20 ">
		<?php
			// se incluye el header / encabezado a la vista
			include_once "./inc/header.php";
			// se incluye el menu lateral a la vista 
			include_once "./inc/sliderbar.php";
		
		?>
        
		<main id="main" class="main">
			<div class="pagetitle row">
				<div class="col-12">
					<a class="btn btn-outline-secondary mb-3" href="./">
						<i class="bi bi-chevron-left"></i> 
						<span>Volver al Panel Principal</span>
					</a>

					<h1 class="tituloUno my-3 dark:text-gray-100">Historial de Compras</h1>
					<?php include_once "./inc/products/entrada/component_help.php"; ?>
				</div>
			</div>

			<section class="section dashboard">
				<div class="card-body p-3 bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 ">
					<div class="flex flex-wrap items-center w-100 p-2 text-center gap-3">

						<div class="mb-2">
							<button type="button" class="rounded-2xl btn btn-success"
								data-bs-toggle="modal" data-bs-target="#addEntrada">
									<i class="bi bi-plus"></i> Registrar Entrada 
								</button>
						</div>

						<div class="mb-2 ">
							<div class="dropdown">
								<button class="rounded-2xl btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
									<i class="bi bi-file-text"></i>
									<span>Exportar Entradas</span>
								</button>

								<ul class="w-[20rem] dropdown-menu bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 border dark:border-gray-100 border-black ">
									<li class="p-2 text-center">
										<a class="btn btn-outline-success" target="_blank" href="./reportes/lista_entradas.php">
											<i class="bi bi-file-text"></i> 
											<span>Exportar todas las Entradas</span>
										</a>
									</li>
									<li> <hr class="dropdown-divider dark:border-t-slate-300"> </li>
									<li class="p-2 text-center">
										<label class="text-gray-800 dark:text-slate-400 my-3">Exportar Lista de las compras por Fecha</label>
										<form action="./reportes/lista_de_entradas_por_fechas.php" method="post" class="p-2" id="" target="_blank">
											
											<div class="grid grid-cols-2 gap-3">
												<div class="mb-3 w-full">
													<label class="control-label dark:text-slate-300">Fecha de Inicio <span class="text-danger">*</span></label>

													<input class="reportDates form-control form-control-sm" type="date" id="fechaReporteInicio" name="fechaReporteInicio">
												</div>										
												<div class="mb-3 w-full">

													<label class="control-label dark:text-slate-300">Fecha de fin &nbsp;<span class="text-danger">*</span></label>
													<input class="reportDates form-control form-control-sm" value="<?= date('Y-m-d') ?>" type="date" id="fechaReporteFin" name="fechaReporteFin">
												</div>											
											</div>

											
											<div class="mb-3">
												<p class="dark:text-gray-100 rounded-2xl px-3 py-2 bg-red-500/50 mb-3 flex flex-wrap gap-3 items-center text-balance text-sm d-none" id="mensajefechaReporteInicio" style="width: fit-content;">
													<span>La Fecha de inicio no puede ser posterior a la Fecha de fin.</span>
													<span>Las fechas seleccionadas no pueden ser posteriores a la Fecha actual.</span>		
												</p>
											</div>

											<div class="col-12 text-center">
												<button type="submit" class="d-none btn btn-sm btn-success" id="btnReportesFechas">
													<i class="bi bi-file-text"></i>
													<span>Generar Reporte (PDF)</span>
												</button>
											</div>
										</form>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<hr class="mb-3 divider border-bottom border-2 border-slate-500">
					
					<div class="card-body">

						<div id="tableListEntries" class="">
							
							<form method="post" class="" id="rango_fechas">
								<input type="hidden" id="fecha_actual" name="fecha_actual" value="<?= $fecha_actual ?>">
								<div class="mb-1">
									<p class="dark:text-gray-100 rounded-2xl dark:bg-gray-200/50 px-3 py-2 bg-cyan-500/20 " style="width: fit-content;">
										Selecciona el rango de fechas para consultar el historial de entradas.
									</p>
								</div>

								<div class="flex flex-wrap gap-3 items-center mb-3">
									<div class="">
										<label class="text-sm control-label dark:text-slate-300">Fecha de Inicio <span class="text-danger">*</span></label>
										
										<input class="form-control form-control-sm" onchange="dateValidate()" type="date" id="fecha_inicio" name="fecha_inicio">
									</div>
									<div class="">
										<label class="text-sm control-label dark:text-slate-300">Fecha de fin <span class="text-danger">*</span></label>
										
										<input class="form-control form-control-sm" onchange="dateValidate()" value="<?= date('Y-m-d') ?>" type="date" id="fecha_fin" name="fecha_fin">
									</div>
									<div class="text-center">
										<button type="submit" class="d-none btn btn-sm btn-primary bi bi-search" id="btn_fechas">&nbsp; Buscar por Fecha</button>
									</div>
								</div>


								<div class="col-12 mb-3">
									<!-- mensajes -->
									<p class="dark:text-gray-100 rounded-2xl px-3 py-2 bg-red-500/50 mb-3 flex flex-wrap gap-3 items-center text-sm d-none" id="mensaje_fecha_iguales" style="width: fit-content;">
									
										<span>La Fecha de inicio no puede ser posterior a la Fecha de fin.</span>
										<span>Las fechas seleccionadas no pueden ser posteriores a la Fecha actual.</span>										
									</p>
									<p class="dark:text-gray-100 rounded-2xl px-3 py-2 bg-slate-400/20 mb-3 <?= ($fecha1 == "" && $fecha2 == "") ? 'd-none' : '' ?>" style="width: fit-content;">
										Historial de Compras
										<br>
										Fecha de inicio: <b> <?= date ("d-m-Y",strtotime($fecha1)); ?> </b> 
										<br> 
										Fecha de fin: <b><?= date ("d-m-Y",strtotime($fecha2)); ?> </b> 
									</p>
								</div>
							</form>

							
							<form method="post" class="show row m-0 p-0" id="tipo_compra">
								<div class="col-12 col-sm-12 col-md-12 mb-2 text-center">
									<input class="form-control" value="<?= $tipoCompra == 'Adquisición propia' ? 'Compra a proveedor' : 'Adquisición propia'?>" type="hidden" name="tipoCompra">
									<button type="submit" class="btn btn-outline-<?= $tipoCompra == 'Adquisición propia' ? "success" : "danger" ?> bi bi-<?= $tipoCompra == 'Adquisición propia' ? "person" : "truck" ?>">&nbsp;<?= $tipoCompra == 'Adquisición propia' ? "Ver Adquisiciones Propias" : "Ver Compras a Proveedores" ?></button>
								</div>
							</form>
							
							<div class=" dark:text-slate-300 table-responsive">
								<table class="table dark:bg-[#fff] table-hover  border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl  mb-3 table-responsive" id="example">
									<thead>
										<tr>
											<th class="col text-center" scope="col">N.º</th>
											<th class="col text-center" scope="col"><?= $tipoCompra == 'Adquisición propia' ? "Proveedor" : "Usuario" ?></th>
											<th class="col text-center" scope="col">Última entrada</th>
											<th class="col text-center" scope="col">Total </th>
											<th class="col text-center" scope="col">Tasa de Cambio</th>
											<th class="col text-center" scope="col">Ver Detalles</th>
											<th class="col text-center" scope="col">Reporte</th>
										</tr>
									</thead>

									<tbody class=" ">

										<?php

											// se guardan los datos en un array y se imprime
											while ( $mostrar = mysqli_fetch_array($consulta)) { 
												$mostrar["nombre"] = $tipoCompra == 'Adquisición propia' ? $mostrar["nombre"]." ".$mostrar["apellido"] : $mostrar["nombre"];

            									$idSecure = modeloPrincipal::encryptionId($mostrar["id_entrada"]); 
												
												?>    
												<tr>
													<td class="col text-center"></td>
													<td class="col text-start">
														<small class="d-block">
															<span class="fw-bold">C.I./RIF:</span> 
															<?= $mostrar["dni"] ?>
														</small>

														<small class="d-block">
															<span class="fw-bold">
																<?= $tipoCompra == 'Adquisición propia' ? "Usuario:" : "Proveedor:" ?>
															</span> 
															<?= $mostrar["nombre"]; ?>
														</small>
													</td>
													
													<td class="col text-center">
														<small class="d-block">
															<span class="fw-bold">Fecha:</span> <?= date("d-m-Y", strtotime($mostrar["fecha_entrada"])); ?>
														</small>
														<small class="d-block">
															<span class="fw-bold">Hora:</span> <?= date("h:i:a", strtotime($mostrar["fecha_entrada"])); ?>
														</small>
													</td>

													<td class="col text-center">
												
														<div class="text-center justify-center flex flex-wrap gap-2">
															<p class="">
																<span class="badge text-bg-primary fs-6 rounded-2xl">
																	<?= modeloPrincipal::number_format_prices($mostrar["total_dolar"]); ?> $
																</span>
															</p>
															<p class="">
																<span class="badge text-bg-secondary fs-6 rounded-2xl">
																	<?= modeloPrincipal::number_format_prices($mostrar["total_bs"]); ?> Bs
																</span>
															</p>
														</div>
														
													</td>

													<td class="col text-center">
														<span class="badge text-bg-success fs-6 rounded-2xl">
															<?= modeloPrincipal::number_format_prices($mostrar["tasa"]).' Bs.'; ?>
														</span>
													</td>

													<td class="col text-center" scope="col">
														<button em_url="../api/products/detalles_entrada.php?UID=<?= $idSecure ?>" 
															em_title="Detalles de la Entrada" em_size="modal-lg" em_trigger="list"
															em_icon="bi-eye" data-bs-toggle="modal" data-bs-target="#em_lists"
															class="em_trigger btn btn-info">
																<i class="bi bi-eye"></i> 
														</button>
													</td>
													
													<td class="col text-center" scope="col">
														<form action="./reportes/detalles_de_entrada.php" method="post" target="_blank">
															<input type="hidden" name="UIDE" value="<?= modeloPrincipal::encryptionId($mostrar["id_entrada"]); ?>">
															<button type="submit" class="btn btn-primary">
																<i class="bi bi-file-text"></i> 
																<span>PDF</span>
															</button>
														</form>
													</td>
												</tr>
											<?php } ?>
									</tbody>
								</table>
							</div>
							
						</div>

					</div>
					
				</div>
				
			</section>

		</main>

		<script src="./js/rango_fechas.js"></script>

		<script src="./js/tipo_compra.js"></script>
		<script src="./js/convertir_dolar_bs.js"></script>
		<?php 
			include_once "./inc/products/entrada/add_entrada.php";

			include_once "./modal/plantillaModalCustom.php";
			// se incluyen los script de javascript a la vista 
			include_once "./inc/scripts_include.php"; 

			model_user::validar_sesion_activa();
			config_model::verificar_actualizacion_configuracion();
		?>

	</body>
</html>

<?php }else{
	// se registran las acciones del usuario en la bitacora y es redirijido al inicio
	bitacora::intento_de_acceso_a_vista_sin_permisos("lista de entradas");
}