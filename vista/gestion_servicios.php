<?php 
session_start();

require_once "../include/modelos_include.php"; // se incluyen los modelos necesarios para la vista

$id_usuario = $_SESSION['id_usuario']; // se obtiene el id del usuario
// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();

include_once "../include/verificacion_primer_inicio_usuario.php"; // se incluyen los modelos necesarios para la vista

$permiso_servicios = modeloPrincipal::verificar_permisos_requeridos($_SESSION['permisosRequeridos']['servicio']);

// se guardan los permisos del rol del usuario que inició sesión
$r_servicio = modeloPrincipal::verificar_permisos_requeridos(['r_servicio']);
$l_servicio = modeloPrincipal::verificar_permisos_requeridos(['l_servicio']);
$m_servicio = modeloPrincipal::verificar_permisos_requeridos(['m_servicio']);

if ($permiso_servicios) { ?>
	<!DOCTYPE html>
	<html lang="en">
		<head>
			<!-- titulo -->
			<title>Gestión de Servicios</title>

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
				<div class="pagetitle pt-4">
					<a href="./" class="btn btn-outline-secondary shadow-sm mb-3">
						<i class="bi bi-chevron-left"></i> 
						<span>Volver al Panel Principal</span>
					</a>

					<h1 class="titulosH my-2 dark:text-slate-100">Gestión de Servicios</h1> 
				</div>

				<section class="section dashboard">
					<div class="row">
						<div class="col-12">
							<div class=" bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/8 ">

								<?php if ($r_servicio == 1 && $l_servicio == 1) : ?>

									<div class="flex items-center w-100 p-2 text-center gap-3">
										
                                        <button em_url="../api/service/addService.php" 
											em_title="Añadir Servicio" em_size="modal-xl"
											em_icon="bi-card-list"
                                            id="btn_ver_listas_presentacion" 
                                            type="button" 
                                            class="rounded-2xl shadow-lg shadow-green-500/30 btn btn btn-success em_trigger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#em_lists">
												<i class="bi bi-plus"></i> Añadir Servicio
                                        </button>
									</div>
									<hr>

								<?php endif; ?>
								
								<div class="card-body pb-3 dark:border-t-slate-300">

									<?php if ($l_servicio == 1) : ?>

										<h5 class="card-title dark:text-slate-500 dark:border-b-slate-300">Lista de servicios</h5>
										<div class="table-responsive dark:text-slate-300">
											<table class="dark:bg-[#fff] border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400  rounded-2xl table table-hover table-responsive" id="example">
												<thead>
													<tr>
														<th class="col-1 text-center"scope="col">#</th>
														<th class="col-4 text-center"scope="col">Nombre</th>
														<th class="col-4 text-center"scope="col">Precio de Venta ($)</th>
														<th class="col-1 text-center" scope="col">Detalles</th>
	
														<?php if ($m_servicio == 1) : ?>
															<th class="col-1 text-center" scope="col">Modificar</th>
															<th class="col-1 text-center" scope="col">Estado</th>
														<?php endif; ?>
													</tr>
												</thead>

												<tbody> <?php servicio_model::lista(); ?> </tbody>
											</table>
										</div>

									<?php endif; ?>
								</div>
							</div>
						</div>
				</div>
				</section>

			</main>
		
			<script>
				// funcion para agregar mas productos al modificar un servicio
				const addProductOnService = () => {
					$.ajax({
						data: '',
						url:  "../include/tr_producto_modificar_servicio.php",
						type:  'post',
						success:function(valores){
							$(`#tableModifyService`).append(valores);
							btn_selectores_in_modal();
						},
						error: function(){
							Swal.fire("ocurrio un error!","la solicitud no pudo ser procesada","error");
						}
					});
				};
				
				
				// funcionalidad para calcular automaticamente el precio en bs de un servicio en base a la tasa del dia
				/*const input_dolar = document.getElementById('precio_dolar_servicio');
				const input_bs = document.getElementById('precio_bolivar_servcio');
				input_dolar.addEventListener('keyup',(e) => {
					e.preventDefault();
					let tasa = document.getElementById('tasa_dolar').textContent.replace(",",".");
					// tasa = parseFloat(tasa);
					input_bs.value = (input_dolar.value * tasa).toFixed(2);
				});*/


			</script>

			<?php 
				include_once "./modal/plantillaModalCustom.php"; 
				
				// se incluye el footer / pie de pagina a la vista
				//include_once "../include/footer.php";
				// se incluyen los script de javascript a la vista 
				include_once "./inc/scripts_include.php";
			
				model_user::validar_sesion_activa($id_usuario);

				config_model::verificar_actualizacion_configuracion();
			?>
		</body>
	</html>
<?php }else{
	// se registran las acciones del usuario en la bitacora y es redirijido al inicio
	bitacora::intento_de_acceso_a_vista_sin_permisos("lista de servicios");
}