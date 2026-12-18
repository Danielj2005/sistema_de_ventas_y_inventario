
<div class="modal fade" id="addPresentation" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class=" modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-plus-circle text-lg"></i> 
                    Añadir Presentación
                </h5>
                <button id="btnCloseModal" type="button" class="dark:bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body row m-0">
                <form id="form_presentation" action="../controlador/presentacion.php" method="post" class="SendFormAjax" autocomplete="off" data-type-form="save">
                    <input type="hidden" name="modulo" value="Guardar">          
                    <div class="row mb-3 ">

                        <div class="col-12 col-md-12 mb-2">
                            <label class="col-form-label">Definir Presentación <span style="color:#f00;">*</span> </label>
                            <input type="text" 
                                pattern="[0-9.]+" 
                                required="" 
                                placeholder="Ejemplo: 1, 500, 1.5, etc." 
                                class="form-control" 
                                id="nombre_presentacion" 
                                name="cantidad_presentacion" 
                            />
                        </div>

                        <div class="col-12 col-md-12 mb-2"> 
                            <label class="col-form-label">Unidad de Medida<span style="color:#f00;">*</span> </label>
                            <select name="representacion" id="representacion" class="form-select">
                                <option selected disabled>Seleccione la unidad de medida</option>
                                <?php presentacion_model::selectOptions(); ?>
                            </select>
                        </div>

                        <div class="col-12 mb-3 text-start">
                            <p class="form-p">Los campos con <span style="color:#f00;">*</span> son obligatorios</p>
                        </div>
                </form>
            </div>

            <div class="modal-footer">
                <button form="form_presentation" type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>