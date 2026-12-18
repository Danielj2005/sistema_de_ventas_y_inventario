<?php 

require_once "../../modelo/modeloPrincipal.php";
require_once "../../modelo/presentacion_model.php";

?>

<div class="table table-responsive">
    <table class="em_table_data table dark:bg-[#fff] tablePresentationOfProducts mb-3" id="tablePresentationOfProducts">
        <thead>
            <tr>
                <th class="col text-center" scope="col">Nº</th>
                <th class="col text-center" scope="col">Nombre</th>
                <th class="col text-center" scope="col">Descripción</th>
                <th class="col text-center" scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php presentacion_model::lista(); ?>  
        </tbody>
    </table>
</div>