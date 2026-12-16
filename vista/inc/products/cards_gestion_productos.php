<?php

$cards = [
    "categories" => ["Categorías","registrarCategoria","listaCategoria"],
    "presentacion" => ["Presentaciones","registrarPresentacion","listaPresentacion"],
    "representacion" => ["Representaciones","registrarRepresentacion","listaRepresentacion"],
    "brands" => ["Marcas","registrarMarca","listaMarca"],
];



?>

<div id="card_gestion_productos" class="w-full mb-3 text-center grid md:grid-cols-4 grid-cols-2 gap-2">

<?php foreach ($cards as $key => $value) : ?>
    
    <div class=" bg-[#fff] card dark:bg-slate-800 rounded-2xl shadow-black/5 shadow-xl text-center">
        <h3 class="text-center mt-2 text-sm dark:text-slate-500 mb-4"><?= $value[0]; ?></h3>
        <div class="flex flex-wrap gap-2 justify-center">

            <div class="text-center mb-2">
                <button 
                    modal="<?= $value[1]; ?>" 
                    type="button" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modal" 
                    class="text-sm rounded-2xl btn_modal btn btn-success">
                    <i class="bi bi-plus"></i> 
                    <span class="hidden sm:inline-block">
                        Añadir
                    </span>
                </button>
            </div>

            <div class="text-center mb-2">
                <button 
                    modal="<?= $value[2]; ?>" 
                    type="button" 
                    class="text-sm rounded-2xl btn_modal btn btn btn-secondary" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modal">
                    <i class="bi bi-list-task"></i> 
                    <span class="hidden sm:inline-block">
                        Lista
                    </span>
                </button>
            </div>
        </div> 
    </div> 
    
<?php endforeach; ?>
</div> 

