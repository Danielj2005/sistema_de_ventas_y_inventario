/* 
@{btn_add_card_product}
- obtiene y almacena el id del boton.
- al darle click agregará una card para registrar otro producto
*/
function add_product_to_list() {
    $.ajax({
        data: {},
        url:  `../api/products/add_to_list.php`,
        type:  'post',
        success:function(valores){
            $(`#table_list_products`).append(valores);
        },
        error: function(){
            Swal.fire("ocurrio un error!","la solicitud no pudo ser procesada","error");
        }
    });

};

document.addEventListener('keydown', (e) => {
  // Evitar repetir la acción si el usuario mantiene presionada la tecla F9
    if (e.repeat) return;

    if (e.key === 'F9' || e.code === 'F9') {
        e.preventDefault();

        // Si tu función necesita parámetros (ej. id de producto o cantidad), pásalos aquí
        if (typeof add_product_to_list === 'function') {
            add_product_to_list();
        }
    }
});