<?php
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ . "/../modelo/modeloPrincipal.php";
require_once __DIR__ . "/../modelo/modelo_usuario.php";
require_once __DIR__ . "/../modelo/bitacora_model.php";
require_once __DIR__ . "/../modelo/configuracion_model.php";
require_once __DIR__ . "/../modelo/proveedor_model.php";

// Obtener el user agent del cliente
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();

// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();
model_user::verificar_primer_inicio();

$fecha_actual = date('Y-m-d'); // se guarda la fecha actual para su posterior uso

// se guardan los permisos del rol del usuario que inició sesión
$proveedores = modeloPrincipal::verificar_permisos_requeridos('g_proveedor');


// se evalua que este rol tenga el acceso a esta vista
if ($proveedores) {  ?>
	<!DOCTYPE html>
	<html lang="en">

	<head>
		<!-- titulo -->
		<title>Proveedores</title>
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
		<input type="hidden" id="fecha_actual" name="fecha_actual" value="<?= $fecha_actual ?>">
		<main id="main" class="main">
			<div class="pagetitle row">
				<div class="col-12 col-sm-12 col-md-12 mb-4">
					<a href="./" class="btn btn-outline-secondary shadow-sm mb-3">
						<i class="bi bi-chevron-left"></i>
						<span>Volver al Panel Principal</span>
					</a>
					<h1 class="mt-3 dark:text-gray-100">Gestión de Proveedores</h1>
				</div>
			</div>

			<section class="section dashboard">
				<div class="row">
					<div class="col-12">
						<div class="card top-selling bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 ">
							<div class="flex flex-wrap items-center w-100 p-2 text-center gap-3">

								<div id="btn_register_container" class=" mb-3">
									<button type="button" class="rounded-2xl btn btn-success" data-bs-toggle="modal" data-bs-target="#addProveedor">
										<i class="bi bi-plus text-lg"></i> Añadir Proveedor
									</button>
								</div>


								<div class=" mb-3">
									<a class="rounded-2xl btn btn-secondary"
										target="_blank"
										href="./reportes/lista_proveedores.php">
										<i class="bi bi-file-earmark-arrow-down"></i>
										<span>Exportar Lista (.PDF)</span>
									</a>
								</div>
							</div>

							<hr class="mb-3 divider border-bottom border-2 border-slate-500">
					

							<div class="card-body pb-0">
								<div id="tableListSupliers" class=" dark:text-slate-300 table-responsive">
									<table class="table dark:bg-[#fff] table-hover  border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl  mb-3 table-responsive" id="example">
										<thead>
											<tr>
												<th class="col text-center" scope="col">#</th>
												<th class="col text-center" scope="col">Proveedor</th>
												<th class="col text-center" scope="col" class="text-center">Modificar</th>
												<th class="col text-center" scope="col" class="text-center">Historial de Compras</th>
											</tr>
										</thead>
										<tbody> <?php proveedor_model::lista_proveedores_registrados(); ?> </tbody>
									</table>
								</div>

							</div>
						</div>
					</div>
				</div>
			</section>

		</main>

		<?php
		include_once "./inc/proveedor/add_proveedor.php";

		include_once "./modal/plantillaModalCustom.php";
		// se incluyen los script de javascript a la vista 
		include_once "./inc/scripts_include.php";

		model_user::validar_sesion_activa();
		config_model::verificar_actualizacion_configuracion();

		?>

		<script>
			// funcion para mostrar y ocultar elementos en proveedores

			
			// Esta funcionalidad se encarga de mostrar un boton [const btnReportesFechas = document.getElementById('btnReportesFechas');]
			// para generar un reporte por fechas de las entradas registradas en el sistema
			function validateDate(id) {

				const btnReportesFechas = document.getElementById('btnReportesFechas_' + id);

				const msjDate = document.querySelector('.showThis_' + id);
				const dateToday = document.getElementById('fecha_actual').value;
				const fechaReporteInicio = document.getElementById(`fechaReporteInicio_${id}`).value;
				const fechaReporteFin = document.getElementById(`fechaReporteFin_${id}`).value;

				if (fechaReporteInicio != "" && fechaReporteFin != "") {

					if (fechaReporteInicio > fechaReporteFin || fechaReporteInicio > dateToday || fechaReporteFin > dateToday) {
						msjDate.classList.contains('d-none') ? msjDate.classList.remove('d-none') : '';
						btnReportesFechas.classList.contains('d-none') ? '' : btnReportesFechas.classList.add('d-none');
					} else {
						msjDate.classList.contains('d-none') ? '' : msjDate.classList.add('d-none');
						btnReportesFechas.classList.contains('d-none') ? btnReportesFechas.classList.remove('d-none') : btnReportesFechas.classList.add('d-none');
					}
					// Esta funcionalidad se encarga de resetear el input de las fechas seleccionadas para el reporte de entradas
					// y también se encarga de ocultar nuevamente el boton de generar reporte.
					btnReportesFechas.addEventListener('click', () => {
						setTimeout(() => {
							document.getElementById(`fechaReporteInicio_${id}`).value = '';
							btnReportesFechas.classList.add('d-none');
						}, 2000);
					});
				}
			};
		</script>
	</body>

	</html>
<?php } else {
	// se registran las acciones del usuario en la bitacora y es redirijido al inicio
	bitacora::intento_de_acceso_a_vista_sin_permisos("lista de proveedores");
}
