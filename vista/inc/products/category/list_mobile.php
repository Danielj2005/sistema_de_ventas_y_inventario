<?php 

$consulta = category_model::consultar_categoria("*");
        
?>

<div class="modal fade" id="listCategoria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class="modal-lg modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-grid-circle text-lg"></i> Lista de Categorías
                </h5>
                <button id="btnCloseModal" type="button" class="dark:bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body row m-0">

                <div id="list_mobile_category" class="w-full mb-3 text-center flex flex-wrap justify-center gap-2 p-3 rounded-2xl">

                <?php while ($query = mysqli_fetch_assoc($consulta)) { 
                        $idSecure = modeloPrincipal::encryptionId($query["id_categoria"]); 
                    ?>
                    
                    <div class="px-2 border dark:border-slate-400 w-full text-center bg-[#fff] dark:bg-slate-800 rounded-2xl">
                        <div class="flex items-center gap-3">
                        
                            <i class="bi bi-grid text-lg"></i>
                            
                            <div class="text-start py-4">
                                <p class="dark:text-slate-400">Nombre: </p>
                                <p class="text-md "><?= $query['nombre']; ?></p>
                                
                                <div class="flex items-center justify-between gap-3 border-top pt-2">
                                    <span class="text-sm">
                                        <p class="dark:text-slate-400">Descripción: </p>
                                        <span class="dark:text-slate-500"><?= $query['descripcion']; ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                    </div> 
                <?php } ?> 
                </div> 
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>