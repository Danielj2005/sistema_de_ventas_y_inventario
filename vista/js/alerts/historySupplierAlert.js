
// funcion para mostrar alerta de un proveedor sin historial de compras (a ese proveedor)

document.addEventListener('DOMContentLoaded', () => {

    const alertHistoryt = document.querySelectorAll('.alert-history');
    
    alertHistoryt.forEach(alert => {
        alert.addEventListener('click', () => {
            // alert with toastify library
            toastAlert(' Este proveedor se encuentra sin un historial de compras.', "bi bi-exclamation-triangle-fill fs-5", 3000, "#6c757d");
        });
    });
    
});