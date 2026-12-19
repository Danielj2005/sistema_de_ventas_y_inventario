<?php

require_once "../../modelo/modeloPrincipal.php"; 
require_once "../../modelo/alert_model.php"; 
 // se incluye el modelo producto
require_once "../../modelo/categoria_model.php"; 

?>

<div class=" dark:text-slate-300 table-responsive text-sm">
    <table class="em_table_data dark:bg-[#fff] table-hover border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl table mb-3" id="tableCategoryOfProducts">
        <thead>
            <tr>
                <th class="col text-center" scope="col">Nº</th>
                <th class="col text-center" scope="col">Nombre</th>
                <th class="col text-center" scope="col">Descripción</th>
            </tr>
        </thead>
        <tbody>
            <?php category_model::lista(); ?>  
        </tbody>
    </table>
</div>
