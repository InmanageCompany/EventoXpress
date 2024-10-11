/* parte del boton con distintas opciones (nav)*/
// Agrega el evento de clic para la imagen
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.dropbtn').addEventListener('click', function() {
        document.querySelector('.dropdown-content').classList.toggle('show');
    });

    // Cierra el menú si se hace clic fuera de él
window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
};
});
/* parte del boton con distintas opciones (nav)*/

document.addEventListener('click', function(event) {
    const menu = document.querySelector('.dropdown-menu');
    const menuIcon = document.querySelector('.menu-icon');

    if (!menu.contains(event.target) && !menuIcon.contains(event.target)) {
    menu.style.display = 'none'; 
    }
    });
function toggleMenu() {
    const menu = document.querySelector('.dropdown-menu');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
}
/* parte del formulario */
// JavaScript para manejar la selección de provincia
document.addEventListener('DOMContentLoaded', function() {
    const selectElement = document.getElementById('province');

    selectElement.addEventListener('change', function() {
        // Aquí se actualiza el valor seleccionado en la casilla
        // Si se requiere alguna acción adicional, se puede agregar aquí
        console.log('Provincia seleccionada:', this.value);
    });
});
/* parte del formulario*/

/* parte de event information */
document.addEventListener("DOMContentLoaded", function() {
    const quantityInputs = document.querySelectorAll(".ticket-quantity");
    quantityInputs.forEach(input => {
        input.addEventListener("input", updateTotal);
    });

    function updateTotal() {
        let row = this.closest("tr");
        let price = parseInt(this.dataset.price);
        let quantity = parseInt(this.value);
        let totalCell = row.querySelector(".ticket-total");
        totalCell.textContent = `$${(price * quantity).toLocaleString()}`;
    }
});
/* parte de event information */