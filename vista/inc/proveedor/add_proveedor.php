

<div class="modal fade" id="addProveedor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class=" modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-plus-circle text-lg"></i>

                    Añadir Proveedor
                </h5>
                <button id="btnCloseModal" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <form id="form_registrar_proveedor" action="../controlador/proveedor_controller.php" method="post" class="SendFormAjax" autocomplete="off" data-type-form="save">
                    <input type="hidden" name="modulo" value="Guardar">
                    <div class=" py-2 grid grid-cols-2 gap-3">
    
                        <div class="">
                            <label class="form-label">CI / RIF <span style="color:#f00;">*</span></label>
                            <div class=" input-group">
                                <select class="input-group-text ps-2 rounded-md text-sm" id="nacionalidad" name="nacionalidad" required>
                                    <option value="V-">V</option>
                                    <option value="E-">E</option>
                                    <option value="G-">G</option>
                                    <option value="J-">J</option>
                                    <option value="P-">P</option>
                                    <option value="R-">RIF</option>
                                </select>
                                <input type="text" class="form-control-sm form-control" pattern="[0-9]{7,8}" minlength="6" maxlength="8" placeholder="ingresa la cédula / RIF" name="cedula" id="cedula" required>
                            </div>
                        </div>

                        <div class="">
                            <label for="validationDefault02" class="form-label">Nombre <span style="color:#f00;">*</span></label>
                            <input type="text" class="form-control-sm form-control" placeholder="ingresa el nombre" id="nombre_proveedor" name="nombre_proveedor" required>
                        </div>
                        <div class="">
                            <label for="validationDefault02" class="form-label">Correo <span style="color:#f00;">*</span></label>
                            <input type="text" class="form-control-sm form-control" placeholder="ingresa el correo" id="correo" name="correo" required>
                        </div>
                        <div class="">
                            <label for="validationDefault05" class="form-label">Teléfono <span style="color:#f00;">*</span></label>
                            <input type="text" class="form-control-sm form-control" maxlength="11" name="telefono" placeholder="ingresa el teléfono" id="telefono" required>
                        </div>

                    </div>
                    <div class="w-full mb-3">
                        <label for="validationDefault03" class="form-label">Dirección <span style="color:#f00;">*</span></label>
                        <input type="text" class="form-control-sm form-control" name="direccion" placeholder="ingresa la dirección" id="direccion" required>
                    </div>
                    <div class="3 text-center">
                        <div class="text-start">
                            <p>Los campos con <span style="color:#f00;">*</span> son obligatorios</p>
                        </div>
                    </div>
                </form>

            </div>

            <div class="modal-footer">
                <button form="form_registrar_proveedor" type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>