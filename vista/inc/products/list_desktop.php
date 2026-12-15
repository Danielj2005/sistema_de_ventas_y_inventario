<div id="tableListProducts" class=" dark:text-slate-300 table-responsive">
    <table class="dark:bg-[#fff] table-hover  border-1 pb-3 border-b-slate-400 border-t-slate-400 border-l-slate-400 border-r-slate-400  rounded-2xl table  mb-3 table-responsive" id="example">
        <thead>                                                    
            <tr>
                <th class="col text-center" scope="col">N.º</th>
                <th class="col text-center" scope="col">Producto</th>
                <th class="col text-center" scope="col">Stock</th>
                <th class="col text-center" scope="col">Precio de Venta ($)</th>
                <th class="col text-center" scope="col">Última Entrada</th>
                <th class="col text-center" scope="col">Editar</th>
                <th class="col text-center" scope="col">Cargar Stock</th>
            </tr>
        </thead>
        <tbody> <?php producto_model::lista(); ?> </tbody>
    </table>
</div>