
function convertir_usd_a_bs (id_precio_dolar) {
    let tasa = document.getElementById('tasa_dolar').textContent.replace(",",".");
    // tasa = parseFloat(tasa);

    const costoUnitarioDolar = document.getElementById(`precio_unidad_dolar_${id_precio_dolar}`).value;
    const costoUnitarioBs = document.getElementById(`precio_unidad_bs_${id_precio_dolar}`);

    const precio = costoUnitarioDolar * tasa;
    costoUnitarioBs.value = parseFloat(precio).toFixed(2);
}

function calcular_total () {
    let tasa = document.getElementById('tasa_dolar').textContent.replace(",",".");

    // tasa = parseFloat(tasa);
    
    // console.log('tasa_dolar es: ' + tasa); 
    const cantidad_item = document.querySelectorAll('.cantidad');
    // console.log('cantidad_item es: ' + cantidad_item);
    const precio_unidad_dolar = document.querySelectorAll(`.precio_unidad_dolar`);
    // console.log('<br> precio_bs es: ' + precio_bs);

    const totalDolar = document.getElementById('totalDolar');
    const totalBolivar = document.getElementById('totalBolivar');

    const input_dolar = document.querySelector(".totalDolar");

    let total_dolar = 0;
    let cantidad = 0;

    for (let i = 0; i < cantidad_item.length; i++) {
        cantidad += (cantidad_item[i].value !== '') ? parseInt(cantidad_item[i].value) : 0;
        total_dolar += (precio_unidad_dolar[i].value !== '') ? parseFloat(precio_unidad_dolar[i].value) * cantidad_item[i].value : 0;
    }

    totalDolar.textContent = formatNumber(total_dolar);
    totalBolivar.textContent = formatNumber(total_dolar * tasa);
    
    input_dolar.value = parseFloat(total_dolar).toFixed(2);
}
