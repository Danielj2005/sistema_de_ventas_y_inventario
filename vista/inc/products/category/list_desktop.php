

<div class="modal fade" id="listCategoria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class="modal-lg modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-grid text-lg"></i> 
                    Lista de Categorías
                </h5>
                <button id="btnCloseModal" type="button" class="dark:bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                                
                <div class=" dark:text-slate-300 table-responsive text-sm">
                    <table class="example dark:bg-[#fff] table-hover border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl table mb-3" id="tableCategoryOfProducts">
                        <thead>
                            <tr>
                                <th class="col text-center" scope="col">Nº</th>
                                <th class="col text-center" scope="col">Nombre</th>
                                <th class="col text-center" scope="col">Descripción</th>
                                <th class="col text-center" scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php category_model::lista(); ?>  
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>