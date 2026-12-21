// se obtienen los botones para agregar datos a una lista

const em_addBtn = document.querySelectorAll('.em_addBtn');
const listElement = new Set();

// se obtienen los selects de productos o servicios
const selects_element_to_list = document.querySelectorAll('.select');

// funcion para quitar un elemento de una lista 
function quitar_elemento(id){
    let tr = document.getElementById(`tr_${id}`);
    tr.remove();
    listElement.delete(id)
    monto_total_productos();
}

// funcion para validar si un producto o servicio ya se encuentra en la lista
function validar_existencia(id_tr) {
    listElement.forEach(row => {
        if (row.value == id_tr) {
            return true;
        }
    });
    return false;
}

const urlAPI = (btnAddName) => {

    if (get_url() == "sell") {
        if (btnAddName == "btn_producto") {
            return "añadir_productos_a_venta";
        }else if (btnAddName == "btn_add_servicio") {
            return "añadir_servico_a_venta";
        }
    }

    switch (get_url()) {
        // endpoints para el modulo de Ventas
        case "generar_venta": 
            if (btnAddName == "btn_producto") {
                return "añadir_productos_a_venta";
            }else if (btnAddName == "btn_add_servicio") {
                return "añadir_servico_a_venta";
            }
            break;
        // endpoints para el modulo de Productos
        case "entrada_de_productos": return "productos_compra_a_proveedores";

        // endpoints para el modulo de Servicios
        case "gestion_servicios": return "añadir_productos_a_servicio";

        default: return "";
    }
};

em_addBtn.forEach(btn => {

    btn.addEventListener('change', (e) => {
        e.preventDefault();
        let URL_API = "../api/products/"; 
        let idNormalizado = String(btn.value);
        let url = btn.getAttribute('em_url') ?? null;
        let id_tbody = btn.getAttribute('id_tbody') ?? null;
        
        if (listElement.has(idNormalizado)) {
            Swal.fire(
                "Advertencia!",
                "El producto o servicio seleccionado ya existe en la lista, Por favor elija otra opción",
                "warning"
            );
            return false;
        }

        $.ajax({
            data: {'UID': idNormalizado},
            url:  URL_API + url,
            type:  'post',
            success:function(valores){
                listElement.add(idNormalizado);
                $(`#${id_tbody}`).append(valores);
            },
            error: function(){
                Swal.fire("ocurrio un error!","la solicitud no pudo ser procesada","");
            }
        });
    });

});
