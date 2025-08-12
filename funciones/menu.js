document.addEventListener('DOMContentLoaded', () => {
    const menu = document.getElementById('menu');
    const btn = document.getElementById('menu-btn');

    btn.addEventListener('click', () => {
        menu.classList.toggle('expandir');
    });

    // Si el usuario hace clic fuera del menu y del botón, cerramos (quitamos 'expandir')
    document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove('expandir');
        }
    });
});  