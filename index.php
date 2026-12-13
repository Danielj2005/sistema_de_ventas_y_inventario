<?php 
session_start();

require_once "./config/SERVER.php";
include_once "./modelo/modeloPrincipal.php"; // se incluye el modelo principal
include_once "./modelo/configuracion_model.php"; // se incluye el modelo de configuracion

$_SESSION["intentos_sesion"] = 1;

?>
<!DOCTYPE html>
<html lang="en" class="dark">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="Sistema de Control de Inventario y Venta">
		<meta name="keywords" content="Inventario, venta, POS, gestión de clientes, gestión de proveedores">
		<meta name="author" content="DANIEL BARRUETA">

		<title>VENTOI</title>

		<link rel="stylesheet" type="text/css" href="vista/css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="vista/css/bootstrap-icons.css">
		<link rel="stylesheet" type="text/css" href="vista/css/sweetalert2.min.css">
		<link rel="stylesheet" type="text/css" href="vista/css/login.css">
		
		<script type="text/javascript" src="./vista/js/libraries/tailwind.min.js" ></script>
		<script type="text/javascript">
			// Se ejecuta al instante antes de pintar el body
			const savedTheme = localStorage.getItem('theme') ?? 'dark';
			document.documentElement.classList.add(savedTheme);
		</script>
	</head>
	<body class="bg-slate-900 h-full">
		<div class="justify-content-center">

			<!-- fomulario de inicio de sesión -->
			<div class="vh-100 d-flex justify-content-center align-items-center">
				<div class="col-12 col-sm-10 col-md-6 col-lg-4 glassmorph rounded-4 p-4 my-3 mx-auto shadow-xl shadow-cyan-500/20">
					<form method="POST" action="controlador/login.php" class="SendFormAjax" data-type-form="load">
						<div class="">

							<div class="w-full text-center mb-4">
								<h3 class="fw-bold text-xl">Acceso al Sistema</h3>
							</div>


							<div class="col-12 mb-3">
								<label for="correo" class="form-label fw-bold">Correo Electrónico</label>
								<div class="input-group">
									<span class="input-group-text">
										<i class="bi bi-envelope"></i> </span>
									<input 
										type="email" 
										class="form-control" 
										id="correo" 
										name="correo" 
										placeholder="ejemplo@dominio.com" 
										aria-label="Correo Electrónico"
										required 
										autocomplete="email" 
									>
								</div>
							</div>

							<div class="col-12 mb-3">
								<label for="pswd" class="form-label fw-bold">Contraseña</label>
								<div class="input-group shadow-sm">
									<span class="input-group-text">
										<i class="bi bi-lock-fill"></i> </span>
									<input 
										type="password" 
										class="form-control" 
										id="pswd" 
										name="contraseña" 
										placeholder="Ingresa tu contraseña"
										aria-label="Contraseña" 
										required
										autocomplete="current-password"
									>
									<button 
										id="btnEyeIcon" 
										type="button" 
										class="input-group-text btn btn-secondary" 
										title="Mostrar contraseña"
										onclick="show_password('eyeIcon', 'pswd')"
									>
										<i class="bi bi-eye" id="eyeIcon"></i> </button>
								</div>
							</div>

							<div class="row col-12 mb-1 text-center justify-content-center">
								<div class="col-12 mb-3 text-center">
									<button type="submit" class="btn btn-primary mt-2">
										<i class="bi bi-box-arrow-in-right"></i>
										<span>Iniciar Sesión</span>
									</button>
								</div>

								<div class="col-12 text-center">
									<button 
										type="button" 
										class="btn btn-link text-white-50 p-0" 
										data-bs-toggle="modal" 
										data-bs-target="#recuperar_contraseña"
									>
										<i class="bi bi-key me-2"></i> 
										¿Olvidaste tu Contraseña?
									</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			
		</div>

		<div class="msjFormSend"></div>

		<!-- modal recuperar contraseña -->
		<div class="modal fade p-5" id="recuperar_contraseña" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="post" action="./vista/recuperar_contraseña.php">
						<div class="modal-header">
							<h1 class="modal-title fs-3 text-black" id="exampleModalLabel"> Recuperar acceso</h1>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
							<div class="">
								<label class="mb-3 text-black">Correo <span class="text-danger"> * </span></label>
								<input type="text" class="input__field form-control" name="correo_recuperar_contraseña" id="correo_recuperar_contraseña" placeholder="ingresa tu correo">
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary" id="enviar">Enviar</button>
							<button type="button" class="btn btn-danger" data-bs-dismiss="modal">cancelar</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		
		<script type="text/javascript" src="vista/js/libraries/jquery-3.6.0.min.js"></script>
		<script type="text/javascript" src="vista/js/bootstrap/bootstrap.min.js"></script>
		<script type="text/javascript" src="vista/js/SendForm.js"></script>
		<script type="text/javascript" src="vista/js/libraries/sweetalert2.min.js"></script>
		<script type="text/javascript" src="vista/js/hiddeInput.js"></script>
	</body>
</html>