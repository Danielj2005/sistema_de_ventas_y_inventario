<?php

$cards = [
    "categories" => ["Categorías","registrarCategoria","listaCategoria"],
    "presentacion" => ["Presentaciones","registrarPresentacion","listaPresentacion"],
    "brands" => ["Marcas","registrarMarca","listaMarca"],
];



?>

<div id="card_gestion_productos" class="col-12 mb-3 pagetitle text-center row m-0 p-0 justify-content-around">

<?php foreach ($cards as $key => $value) : ?>
    
    <div class="text-center col-12 col-md-3 fs-4 card bg-[#fff] dark:bg-slate-800 rounded-2xl shadow-xl shadow-black/5 ">
        <h3 class="text-center mt-2 titulosH text-md dark:text-slate-500 mb-4"><?= $value[0]; ?></h3>
        <div class="flex flex-wrap gap-6 justify-center">

            <div class="text-center mb-2">
                <button 
                    modal="<?= $value[1]; ?>" 
                    type="button" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modal" 
                    class="rounded-2xl btn_modal btn btn-success">
                    <i class="bi bi-plus"></i> Añadir
                </button>
            </div>

            <div class="text-center mb-2">
                <button 
                    modal="<?= $value[2]; ?>" 
                    type="button" 
                    class="rounded-2xl btn_modal btn btn btn-secondary" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modal">
                    <i class="bi bi-list-task"></i> Lista
                </button>
            </div>
        </div>   
    </div> 

<?php endforeach;

