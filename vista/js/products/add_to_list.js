/* 
@{btn_add_card_product}
- obtiene y almacena el id del boton.
- al darle click agregará una card para registrar otro producto

const btn_add_card_product = document.getElementById('btn_add_card_product');

btn_add_card_product.addEventListener('click', (e) => {
    e.preventDefault();
    $.ajax({
        data: {'module' : "añadir_productos_para_registrar", id : ""},
        url:  URL_API,
        type:  'post',
        success:function(valores){
            $(`#tableProduct`).append(valores);
        },
        error: function(){
            Swal.fire("ocurrio un error!","la solicitud no pudo ser procesada","error");
        }
    });

});

*/



async function add_product_to_list() {
    try {

        // Consultamos al PHP que trae los datos de MySQL
        const response = await fetch(`../api/products/add_to_list.php`);
        if (!response.ok) throw new Error("Error en la petición");
        
        const data = await response.text();
        const tbody = document.getElementById('tableProduct');
        tbody.innerHTML += data;
        console.log(data);
    } catch (error) {
        console.error("Error al cargar los productos:", error);
        toastAlert("Error al cargar los productos", "bi bi-exclamation-triangle-fill fs-5", 3000, "#dc3545");
    }
}
