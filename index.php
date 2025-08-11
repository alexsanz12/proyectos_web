<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio - Portafolio</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <?php 
    include 'cabecera.php'; 
    include 'menu.php';
  ?>

  <main>
    <section id="info">
      <h2>Sobre mí</h2>
      <figure>
        <img src="img/mi_foto.png" alt="Foto de Alexis" />
        <figcaption id="nombre">Alexis Jesus Sanchez Alvarez</figcaption>
        <figcaption id="profesion">Ingeniero en Sistemas Computacionales</figcaption>
      </figure>

      <p>
        Soy Ingeniero en Sistemas Computacionales apasionado por el desarrollo web, 
        la programación y la innovación tecnológica. Me encanta crear soluciones funcionales 
        y visualmente atractivas, y siempre estoy buscando aprender nuevas herramientas.
      </p>
    </section>
    <section id="lenguajes">
      <h3>Competencias Técnicas</h3>
      <h4>Lenguajes de programación</h4>
      <ul>
        <li>
          <span>Java</span>
        </li>
        <li>
          <span>C++</span>
        </li>
        <li>
          <span>PHP</span>
        </li>
        <li>
          <span>JavaScript</span>
        </li>
        <li>
          <span>HTML</span>
        </li>
        <li>
          <span>CSS</span>
        </li>
      </ul>

      <h4>Bases de Datos</h4>
      <ul>
        <li>
          <span>MySQL Server</span>
        </li>
        <li>
          <span>SQL Server</span>
        </li>
      </ul>
    </section>

    <section id="contacto">
      <h3>Informacion de Contacto:</h3>
      <ul>
        <li>
          <a href="mailto:alexsanz472@gmail.com" target="_blank">
          <span class="icono"><img src="img/icono_gm.svg" alt="📪"></span>  
          <span class="texto">alexsanz472@gmail.com</span>
          </a>
        </li>
        <li>
          <a href="https://www.facebook.com/profile.php?id=100011140691107" target="_blank">
            <span class="icono"><img src="img/icono_fb.svg" alt="fb"></span>  
            <span class="texto">Alexis Sanchez</span>
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/alexsanz472/" target="_blank">
            <span class="icono"><img src="img/icono_ig.svg" alt="ig"></span>  
            <span class="texto">@alexsanz472</span>
          </a>
        </li>
      </ul>
    </section>
  </main>
  
  <button id="on">
    <img src="img/icono_on.svg" alt="Fondo" id="fondo">
  </button>

  <div id="icono_switch" class="switch">
    <div class="switch_circulo"></div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const menu = document.getElementById('menu');
      const btn = document.getElementById('menu-btn');
      const btn_on = document.getElementById('on');

      btn.addEventListener('click', () => {
        menu.classList.toggle('expandir');
      });

      // Si el usuario hace clic fuera del menu y del botón, cerramos (quitamos 'expandir')
      document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
          menu.classList.remove('expandir');
        }
      });

      // Cambiar el icono del botón al hacer clic
      btn_on.addEventListener('click', () => {
        const icono = btn_on.querySelector('#on img');
        if (icono.src.includes('icono_on.svg')) {
          icono.src = 'img/icono_off.svg'; // Cambia al icono de cerrar
        } else {
          icono.src = 'img/icono_on.svg'; // Vuelve al icono de menú
        }
      });

      const toggle = document.getElementById('icono_switch');

      toggle.addEventListener('click', () => {
        toggle.classList.toggle('on');
      });
    });
  </script>

</body>
</html>
