<?php 

require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/presentacion_model.php";

?>

<div class=" dark:text-slate-300 table-responsive text-sm">
    <table class="example dark:bg-[#fff] table-hover border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl table mb-3" id="">
        <thead>
            <tr>
                <th class="col text-center" scope="col">Nº</th>
                <th class="col text-center" scope="col">Nombre</th>
                <th class="col text-center" scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php presentacion_model::lista(); ?>  
        </tbody>
    </table>
</div>
