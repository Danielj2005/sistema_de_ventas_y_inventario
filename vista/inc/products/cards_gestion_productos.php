<?php

$cards = [
    "categories" => ["bi-grid","Categorías","addCategoria", "../api/products/list_category.php", "Lista de Categorías"],
    "presentacion" => ["bi-rulers","Presentaciones","addPresentation", "../api/products/list_presentation.php", "Lista de Presentaciones"],
    "brands" => ["bi-award-fill","Marcas","addBrand", "../api/products/list_brand.php", "Lista de Marcas"],
];

?>

<div id="card_gestion_productos" class="w-full mb-3 text-center grid md:grid-cols-3 grid-cols-2 gap-2">

<?php foreach ($cards as $key => $value) : ?>
    
    <div class=" bg-[#fff] card dark:bg-slate-800 rounded-2xl shadow-black/5 shadow-xl text-center">
        <h3 class="text-center mt-2 text-sm dark:text-slate-300 mb-4">
            <i class="bi <?= $value[0]; ?>"></i> 
            <?= $value[1]; ?>
        </h3>
        <div class="flex flex-wrap gap-2 justify-center">

            <div class="text-center mb-2">
                <button type="button" data-bs-toggle="modal" data-bs-target="#<?= $value[2]; ?>" 
                    class="text-sm rounded-2xl btn btn-success">
                        <i class="bi bi-plus"></i> 
                        <span class=""> Añadir </span>
                </button>
            </div>

            <div class="text-center mb-2">
                <button em_url="<?= $value[3]; ?>" 
                    em_title="<?= $value[4]; ?>"
                    em_icon="<?= $value[0]; ?>"
                    em_trigger="list"
                    data-bs-toggle="modal"
                    data-bs-target="#em_lists"
                    class="em_trigger text-sm rounded-2xl btn btn-secondary">
                        <i class="bi bi-list-task"></i> 
                        <span class="">Lista</span>
                </button>
            </div>
        </div> 
    </div> 
    
<?php endforeach; ?>
</div> 

