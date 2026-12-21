

<div class="modal fade" id="addEntrada" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class="modal-fullscreen modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-plus-circle text-lg"></i> 

                    Añadir Entrada
                </h5>
                <button id="btnCloseModal" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                
                <div id="tableRegisterEntries" class="show ">
                    
                    <form id="registrar_entrada" action="../controlador/registrar_entrada.php" method="post" class="SendFormAjax row" autocomplete="off" data-type-form="save">
                        <input type="hidden" name="id_dolar" id="dolar" value="<?= modeloPrincipal::obtener_id_precio_dolar(); ?>">
                        <input type="hidden" name="modulo" value="Guardar">

                        <label class="form-label dark:text-slate-300">Tipo de Compra <span style="color:#f00;">*</span></label>
                        <div class="col-12 col-md-12 mb-3">
                            <select onchange="dataBuyEntries()" name="tipo_compra" id="tipo_compra_id" class="form-select form-select-sm">
                                <option selected disabled>Seleccione una opción</option>
                                <option value="adquisicion_propia">Compra Directa (Personal)</option>
                                <option value="compra_proveedor">Compra a Proveedor</option>
                            </select>
                        </div>
                        
                        <h5 class="datProvider d-none border-bottom dark:text-slate-300 mb-3">Información del Proveedor</h5> 
                        <div id="datProvider" class="datProvider d-none mb-3">
                            <!-- datos del proveedor al que se le compró -->
                            
                            
                            <div class="border dark:border-slate-400 w-full text-center bg-[#fff] dark:bg-slate-800 rounded-2xl">
                                
                            
                                <details class="group/dropdown">
                                    <summary class="flex items-center justify-between px-3 py-2 rounded-xl text-gray-700 hover:bg-gray-100 dark:text-slate-300 dark:hover:bg-slate-800/60 transition-all cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                        <div class="flex items-center gap-3">
                                            <i class="bi bi-box-seam-fill text-lg dark:text-slate-400 group-open/dropdown:text-blue-600 dark:group-open/dropdown:text-blue-400"></i>
                                            <span class="text-lg">Información del proveedor</span>
                                            
                                        </div>
                                        <i class="bi bi-chevron-down text-xs dark:text-gray-400 transition-transform duration-200 group-open/dropdown:rotate-180"></i>
                                    </summary>

                                    <ul class="mt-1 space-y-1 pl-3 pr-2 text-start">
                                        <li class=" grid grid-cols-1 md:grid-cols-5 gap-3 ">
                                            <div class="">
                                                <label for="cedula" class="form-label dark:text-slate-300">CI / RIF <span style="color:#f00;">*</span></label>
                                                <div class="col-md-4 input-group">
                                                    <select class="input-group-text ps-2 rounded-md text-sm" id="nacionalidad" name="nacionalidad">
                                                        <option value="V-">V</option>
                                                        <option value="R-">RIF</option>
                                                        <option value="J-">J</option>
                                                        <option value="E-">E</option>
                                                    </select>
                                                    <input type="text" class="form-control form-control-sm" minlength="7" maxlength="8" placeholder="ingresa la cédula / RIF" onblur="buscar_proveedor()"; name="cedula" id="cedula">
                                                </div>
                                            </div>

                                            <div class="">
                                                <label for="nombre_proveedor" class="form-label dark:text-slate-300">Nombre <span style="color:#f00;">*</span></label>
                                                <input type="text" class="form-control form-control-sm" minlength="3" maxlength="80" placeholder="ingresa el nombre" id="nombre_proveedor" name="nombre_proveedor">
                                            </div>

                                            <div class="">
                                                <label for="correo" class="form-label dark:text-slate-300">Correo <span style="color:#f00;">*</span></label>
                                                <input type="text" class="form-control form-control-sm"  minlength="10" maxlength="150" placeholder ="ingresa el correo" id="correo" name="correo">
                                            </div>

                                            <div class="">
                                                <label for="telefono" class="form-label dark:text-slate-300">Teléfono <span style="color:#f00;">*</span></label>
                                                <input type="text" class="form-control form-control-sm" minlength="11" maxlength="11"  name="telefono" placeholder="ingresa el teléfono" id="telefono">
                                            </div>

                                            <div class="mb-3">
                                                <label for="direccion" class="form-label dark:text-slate-300">Dirección <span style="color:#f00;">*</span></label>
                                                <input type="text" class="form-control form-control-sm" minlength="3" maxlength="250" name="direccion" placeholder="ingresa la dirección" id="direccion">
                                            </div>

                                        </li>
                                    </ul>
                                </details>
                            </div> 
                        </div>

                        <!-- datos de el (los) producto(s) comprados al proveedor -->
                        
                        <h5 class="border-bottom dark:text-slate-300 mb-3">Información del Producto</h5> 
                        
                        <div class="w-full mb-1 ">
                            <label class="form-label dark:text-slate-300">Selecciona los productos a cargar <span style="color:#f00;">*</span></label>
                            <div class="mb-3">
                                <select id_tbody="tableddata" em_url="add_to_input.php" name="producto" id="producto_id" class="em_addBtn select form-select">
                                    <option selected>Seleccione un producto</option>
                                    <?php producto_model::options(); ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 mb-1">
                            <div class="">
                                <h5 class="mb-2 dark:text-slate-300">Lista de productos</h5>

                                <div class="w-full mb-3 text-center flex flex-wrap justify-center gap-2 p-3 rounded-2xl" id="tableddata">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <div class="justify-content-center">
                                <label class="form-label dark:text-slate-300">Fecha de Entrada <span style="color:#f00;"> *</span> </label>
                                <input class="form-control form-control-sm" value="<?= date("Y-m-d"); ?>" required type="date" id="fecha_entrada" name="fecha_entrada">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <div class="justify-content-center">
                                <label class="form-label dark:text-slate-300">Hora de Entrada <span style="color:#f00;"> *</span> </label>
                                <input class="form-control form-control-sm" value="<?=  $fecha2 = date("H:i:s"); ?>" required type="time" id="hora_entrada" name="hora_entrada">
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="border-bottom mb-2 text-xl col-12 dark:text-slate-300">Inversión Total</h5>
                            
                            <input id="total_Dolar" type="hidden" class="totalDolar" name="totalDolar">

                            <table class="dark:bg-slate-300 bg-slate-300  rounded-2xl table table-striped table-borderless overflow-x-auto">
                                <tbody>
                                    <tr class="">
                                        <td class="text-xl text-center col">Total ($): <strong> <span id="totalDolar">0</span> </strong></td> 
                                        <td class="text-lg text-center col">Total (Bs.): <strong> <span id="totalBolivar">0</span> </strong></td> 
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
                </div>

            </div>

            <div class="modal-footer">
                <button form="registrar_entrada" type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>