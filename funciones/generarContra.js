const btn_masyusculas = document.getElementById('btn_masyusculas');
const btn_minusculas = document.getElementById('btn_minusculas');
const btn_numeros = document.getElementById('btn_numeros');
const btn_simbolos = document.getElementById('btn_simbolos');
const btn_generar = document.getElementById('btn_generar');

const copiar = document.getElementById('copiar');
const barra = document.getElementById('barra');

/* copiar.addEventListener('click', () => {
    const contra = document.getElementById('contra').textContent;
    navigator.clipboard.writeText(contra);
}); */

copiar.addEventListener('click', () => {
    // Fallback para navegadores antiguos
    const tempInput = document.createElement('textarea');
    const contra = document.getElementById('contra').textContent;
    tempInput.value = contra;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    console.log('Texto copiado con método alternativo');
});

barra.addEventListener('input', () => {
    document.getElementById('valor').innerText = barra.value;
    generarContra(); // Generar contraseña al cambiar la longitud
});

btn_masyusculas.addEventListener('click', () => {
    btn_masyusculas.classList.toggle('on');
    generarContra(); // Generar contraseña al cambiar la selección
});

btn_minusculas.addEventListener('click', () => {
    btn_minusculas.classList.toggle('on');
    generarContra(); // Generar contraseña al cambiar la selección
});

btn_numeros.addEventListener('click', () => {
    btn_numeros.classList.toggle('on');
    generarContra(); // Generar contraseña al cambiar la selección
});

btn_simbolos.addEventListener('click', () => {
    btn_simbolos.classList.toggle('on');
    generarContra(); // Generar contraseña al cambiar la selección
});

btn_generar.addEventListener('click', () => {
    generarContra(); // Generar contraseña al hacer clic en el botón
});

function generarContra() {
    // valores que puede tomar la contraseña
    const mayusculas = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const minusculas = "abcdefghijklmnopqrstuvwxyz";
    const numeros = "0123456789";
    const simbolos = "!@#$%^&*()_+[]{}|;:,.<>?";
    let caracteres = "";

    // obteniendo los valores de los botones y la barra de longitud
    const longitud = parseInt(document.getElementById('barra').value);
    const incluirMayusculas = btn_masyusculas.classList.contains('on');
    const incluirMinusculas = btn_minusculas.classList.contains('on');
    const incluirNumeros = btn_numeros.classList.contains('on');
    const incluirSimbolos = btn_simbolos.classList.contains('on');

    if (incluirMayusculas) {
        caracteres += mayusculas;
    }
    if (incluirMinusculas) {
        caracteres += minusculas;
    }
    if (incluirNumeros) {
        caracteres += numeros;
    }
    if (incluirSimbolos) {
        caracteres += simbolos;
    }

    if (caracteres.length === 0) {
        caracteres = mayusculas + minusculas; // Si no se selecciona nada, usar todos los caracteres
    }

    let contra = "";
    for (let i = 0; i < longitud; i++) {
        const indice = Math.floor(Math.random() * caracteres.length);
        const caracter = caracteres.charAt(indice);

        contra += caracter;
    }
    
    // Mostrando la contraseña generada en el campo de texto
    document.getElementById('contra').textContent = contra;
    console.log("Contraseña generada:", contra);
}