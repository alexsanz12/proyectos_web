<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio - Portafolio</title>
  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="css/generadorContra.css">
  <script src="funciones/menu.js" defer></script>
  <script src="funciones/generarContra.js" defer></script>
</head>
<body>
  <?php 
    include 'cabecera.php';
    include 'menu.php';
  ?>
  
  <main>
    <section id="generador">
        <div id="contenedor_titulo">
            <h2>Generador de Contraseñas</h2>
            <span id="descripcion"><p>Genera una contraseña segura para tus cuentas.</p></span>
        </div>

        <div id="contenedor_contra">
            <p id = "contra">Contraseña generada...</p>
            <img id = "copiar" src="img/icono_pegar.svg" alt="">
        </div>

        <div id="contenedor_longitud">
            <p>Longitud</p>
            <div id="contenedor_barra">
                <input type="range" min="4" max="64" value="34" id="barra">
                <p><span id="valor">34</span></p> 
            </div>
        </div>

        <div id="contenedor_caracteres">
            <p>Tipos de caracteres</p>
            <div id="contenedor_btn"> <!-- engloba botones mayúsculas, minúsculas, números y símbolos -->
                <div id = "letras"> <!-- engloba botones mayúsculas y minúsculas -->
                    <div id="mayuscula" class = "boton"> 
                        <div id="btn_masyusculas" class="switch">
                            <div class="switch_circulo"></div>
                        </div>
                        <span class = "texto">ABC</span>
                    </div>
                    <div id="minuscula" class = "boton">
                        <div id="btn_minusculas" class="switch">
                            <div class="switch_circulo"></div>
                        </div>
                        <span class = "texto">abc</span>
                    </div>
                </div>
                <div id = "num_sim"> <!-- engloba botones numeros y simbolos -->
                    <div id="numeros" class = "boton"> 
                        <div id="btn_numeros" class="switch">
                            <div class="switch_circulo"></div>
                        </div>
                        <span class = "texto">123</span>
                    </div>
                    <div id="simbolos" class = "boton">
                        <div id="btn_simbolos" class="switch">
                            <div class="switch_circulo"></div>
                        </div>
                        <span class = "texto">#@!</span>
                    </div>
                </div>
            </div>
        </div>

        <button id = "btn_generar">GENERAR</button>
    </section>
  </main>
</body>

</html>