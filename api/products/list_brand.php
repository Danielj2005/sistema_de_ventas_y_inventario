<?php 
// endpoint para añadir productos a la lista de productos a registrar un productos

require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/alert_model.php";
require_once "../../modelo/marca_model.php";

?>


<div class=" dark:text-slate-300 table-responsive text-sm">
    <table class="em_table_data dark:bg-[#fff] table-hover border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400 rounded-2xl table mb-3" id="">
        <thead>
            <tr>
                <th class="col text-center" scope="col">Nº</th>
                <th class="col text-center" scope="col">Nombre</th>
            </tr>
        </thead>
        <tbody> <?php marca_model::lista(); ?> </tbody>
    </table>
</div>