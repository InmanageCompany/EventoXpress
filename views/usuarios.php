<?php
// Verifica si el array $usuarios no está vacío
if (!empty($usuarios)) {
    // Itera sobre cada usuario en el array $usuarios
    foreach ($usuarios as $usuario) {
        // Muestra el nombre de cada usuario dentro de un elemento <h2>
        echo "<h2>" . htmlspecialchars($usuario['nombre']) . "</h2>";
        
        // Puedes mostrar más información si lo deseas
        // echo "<p>Email: " . htmlspecialchars($usuario['email']) . "</p>";
    }
} else {
    // Mensaje si no hay usuarios
    echo "<p>No hay usuarios disponibles.</p>";
}
?>