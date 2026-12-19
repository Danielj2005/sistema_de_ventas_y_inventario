

<div class="modal fade" id="addProduct" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class="modal-fullscreen modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-plus-circle text-lg"></i> 

                    Añadir Producto
                </h5>
                <button id="btnCloseModal" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body row m-0">
                

                <form id="registrar_producto" action="../controlador/producto_controlador.php" method="post" class="tableRegisterProducts text-start SendFormAjax row justify-content-around" autocomplete="off" data-type-form="save">
                    <input type="hidden" name="modulo" value="Guardar">
                    <div class="w-full">
                        <p class="form-p">Para añadir más productos a la lista preciona 
                            <span class="font-bold p-2 text-purple-500 bg-purple-400/20 rounded-2xl text-lg ">F9</span> 
                            o haz click en el boton de abajo 
                            <i class="font-bold p-2 text-blue-500 bg-blue-400/20 rounded-2xl bi bi-arrow-down text-lg"></i> 
                        </p>

                        <button type="button" onclick="add_product_to_list()" class="rounded-2xl btn btn-success ">
                            <i class="bi bi-plus text-lg"></i> 
                            Añadir un producto a la Lista
                        </button>

                    </div>

                    
                    <div id="reader" style="display: none;"></div>

                    <div id="result"></div>

                    <div class="col-12 mb-1">
                        <div class="form-group">
                            <p class="form-p">Los campos con <span style="color:#f00;">*</span> son obligatorios</p>
                        </div>
                    </div>

                    <div id="tableRegisterPducts" class=" table-responsive dark:text-slate-300">
                        <table class="table table-hover table-responsive bg-[#fff] rounded-2xl pb-3 mb-3">
                            <thead>
                                <tr>
                                    <th class="col text-center" scope="col">Código <span style="color:#f00;"> * </span></th>
                                    <th class="col text-center" scope="col">Nombre <span style="color:#f00;"> * </span></th>
                                    <th class="col text-center" scope="col">Marca<span style="color:#f00;"> * </span></th>
                                    <th class="col text-center" scope="col">Presentación<span style="color:#f00;"> * </span></th>
                                    <th class="col text-center" scope="col">Categoría<span style="color:#f00;"> * </span></th>
                                    <th class="col text-center" scope="col">Quitar</th>
                                </tr>
                            </thead>
                            <tbody id="table_list_products">
                                <tr id="producto_1">

                                    <td class="col text-center">
                                        <div class="col-12 mb-3 input-group">
                                            <button type="button" id="startButton" class="bi-qr-code-scan input-group-text"></button>
                                            <input type="text" minlength="2" maxlength="13" class="form-control form-control-sm" name="code[]" id="code" placeholder="Escribe el código del producto" autocomplete="off">
                                        </div>
                                        
                                    </td>
                                    <td class="col text-center">

                                        <div class="col-12 mb-3">
                                            <input type="text" class="form-control mb-3 form-control-sm" list="datalist_nombre_productos" name="nombre_producto[]" id="input_nombre_producto2" placeholder="ingresa el nombre" autocomplete="off">
                                            <datalist id="datalist_nombre_productos">
                                                <?php producto_model::options_nombres_productos(); ?> 
                                            </datalist>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="col-12 mb-3">
                                            <select class="form-select form-select-sm mb-3" name="marcas[]" id="marca">
                                                <option selected disabled>Selecciona una marca</option>
                                                <?php marca_model::optionsValueId(); ?> 
                                            </select>
                                        </div>
                                        
                                    </td>
                                    <td class="col text-center">

                                        <div class="col-12 mb-3">
                                            <select class="form-select form-select-sm mb-3" name="presentacion[]" id="presentacion">
                                                <option selected disabled>Selecciona una presentación</option>
                                                <?php presentacion_model::optionsValueId(); ?>
                                            </select>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="col-12 mb-3">
                                            <select class="form-select form-select-sm" name="categoria[]" id="categoria">
                                                <option selected disabled>Selecciona una categoría</option>
                                                <?php category_model::optionsValueId(); ?>
                                            </select>
                                        </div>
                                        
                                    </td>
                                    <td class="col text-center">
                                        <button type="button" onclick="document.getElementById(`producto_1`).remove();" class="btn btn-outline-danger bi bi-trash"></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>

            </div>

            <div class="modal-footer">
                <button form="registrar_producto" type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>