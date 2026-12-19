<?php 
session_start();

// se incluyen los modelos necesarios para la vista
require_once __DIR__ ."/../modelo/modeloPrincipal.php";
require_once __DIR__ ."/../modelo/modelo_usuario.php";
require_once __DIR__ ."/../modelo/bitacora_model.php";
require_once __DIR__ ."/../modelo/configuracion_model.php";
require_once __DIR__ ."/../modelo/venta_model.php";

// validación para verificar que el usuario inicio sesion de manera correcta
model_user::verificar_intento_de_acceso_al_sistema();
model_user::verificar_primer_inicio();

?>

<!DOCTYPE html>
<html lang="en" class="dark">

  <head>
    <!-- titulo -->
    <title>Panel de Control</title>
    <!-- metadatos -->  
    <?php 
      include_once "./inc/meta_include.php";
      // estilos y librerias css
      include_once "./inc/css_include.php";
    ?>
  </head>
  
  <body class="dark:bg-gray-900 bg-gray-400/20 ">
    <?php   
      // se incluye el header / encabezado a la vista
      include_once "./inc/header.php";
      include_once "./inc/sliderbar.php";

      $total_ventas_del_dia = venta_model::totales_ventas_del_dia();

      $total_hoy_dolar = $total_ventas_del_dia['dolares'];
      $total_hoy_bs = $total_ventas_del_dia['bs'];
    ?>
    <main id="main" class="p-4 sm:p-6 lg:p-8 mt-16 transition-all duration-300">
      <div class="mb-6">
        <h1 class="mb-2 text-2xl font-bold text-gray-800 dark:text-gray-100">Panel de Control</h1>
        <span class="text-sm font-bold rounded-2xl text-white py-2 px-3 bg-emerald-600 dark:text-slate-400 mt-1">Resumen de la actividad y ventas del día.</span>
      </div> 

      <section class="space-y-6">

        <!-- Tarjetas de Totales del Día -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

          <!-- Total USD -->
          <div class="bg-emerald-700 dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 border border-gray-100 dark:border-slate-700/60 p-3 transition-all hover:shadow-2xl">
            <div class="flex items-center justify-between mb-4">
              <span class="font-bold text-gray-100 dark:text-slate-400">Total Ventas en Dólares</span>
            </div>
            <div class="flex items-start gap-2">
              <div class="w-full p-2 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-xl">
                <span class="w-full px-4 py-2 md font-bold"><?= ($total_hoy_dolar == "") ? 0 : modeloPrincipal::number_format_prices($total_hoy_dolar) ?></span>
                <i class="bi bi-currency-dollar text-xl"></i>
              </div>
            </div>
          </div>

          <!-- Total Bs -->
          <div class="bg-blue-700 dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 border border-gray-100 dark:border-slate-700/60 p-3 transition-all hover:shadow-2xl">
            <div class="flex items-center justify-between mb-4">
              <span class="font-bold text-gray-100 dark:text-slate-400">Total Ventas en Bolívares</span>
            </div>
            
            <div class="flex items-baseline gap-2">
              <div class="w-full p-2 bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 rounded-xl">
                <span  id="TotalBS" class="w-full px-4 py-2 md font-bold"><?= ($total_hoy_bs == "") ? '0 ' : modeloPrincipal::number_format_prices($total_hoy_bs) ?></span>
                <span class="text-lg font-bold">Bs.</span>
              </div>
            </div>
          </div>

        </div>

        <!-- Sección de Ventas Recientes -->
        <div class="bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 border border-gray-100 dark:border-slate-700/60 overflow-hidden">

          <div class="p-2 mb-4 border-b border-gray-100 dark:border-slate-700/60 flex items-center justify-between">
            <h5 class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2">
              <i class="bi bi-receipt text-blue-600 dark:text-blue-400"></i>
              Ventas Recientes
            </h5> 
          </div>

          <div class="px-3 mb-3 overflow-x-auto dark:text-slate-100">
            <table class="  w-full text-left border-collapse" id="example">
              <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-gray-100 dark:border-slate-700/60">
                  <th class="py-4 px-6 text-center w-[5%]">N.°</th>
                  <th class="py-4 px-6 text-center">N.° de Ticket</th>
                  <th class="py-4 px-6 text-center">Cliente</th>
                  <th class="py-4 px-6 text-center w-[15%]">Total</th>
                  <th class="py-4 px-6 text-center">Fecha y Hora</th>
                  <th class="py-4 px-6 text-center ">Detalles</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 dark:divide-slate-700/40 text-sm text-gray-700 dark:text-slate-300">
                <?php venta_model::lista_ventas_diarias(); ?>
              </tbody>
            </table>
          </div>
        </div>

      </section>
    </main>
    
    <?php   
      include_once "./modal/plantillaModalCustom.php";
      include_once "./inc/scripts_include.php";
      include_once "./inc/update_dolar.php";
      
      model_user::validar_sesion_activa();
      
      config_model::verificar_actualizacion_configuracion(); 
    ?>
  </body>
</html>