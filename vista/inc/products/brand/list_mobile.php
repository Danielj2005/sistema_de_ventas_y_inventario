<?php 

$consulta = marca_model::consultar_marca();

?>



<div class="modal fade" id="listbrands" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div id="modal_tamano" class="modal-lg modal-dialog modal-dialog-scrollable">
        <div class="modal-content dark:bg-slate-800  dark:text-slate-300 ">
            <div class="modal-header">
                <h5 class="modal-title  dark:text-slate-300" id="exampleModalLabel">
                    <i class="bi bi-award-fill text-lg"></i> Lista de Marcas
                </h5>
                <button id="btnCloseModal" type="button" class="dark:bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body row m-0">

                <div id="list_mobile_category" class="w-full mb-3 text-center flex flex-wrap justify-center gap-2 p-3 rounded-2xl">

                <?php while ($query = mysqli_fetch_assoc($consulta)) { 
                        $idSecure = modeloPrincipal::encryptionId($query["id"]); 
                    ?>
                    
                    <div class="bg-[#fff] border dark:bg-slate-800 dark:border-slate-400 h-12 px-2 rounded-2xl text-center w-full">
                        <div class="flex items-center gap-3">
                        
                            <i class="bi bi-award-fill  text-lg"></i>
                            
                            <div class="text-start">
                                <p class="dark:text-slate-400">Nombre: </p>
                                <p class="text-md "><?= $query['nombre']; ?></p>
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