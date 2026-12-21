

// mostrar u ocultar el campo de datos del proveedor segun el tipo de compra seleccionado
const dataBuyEntries = () => {
    const tipoCompra = document.querySelector('#tipo_compra_id').value;
    const datProvider = document.querySelectorAll('.datProvider');
    
    if (tipoCompra === 'compra_proveedor') {
        datProvider.forEach((div) => {
            if (div.classList.contains('d-none')) {
                div.classList.remove('d-none');
            }
        });
    }else{
        datProvider.forEach((div) => {
            if (!div.classList.contains('d-none')) {
                div.classList.add('d-none');
            }
        });
    }
};
