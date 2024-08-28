<?php
// Itera sobre cada usuario en el array $usuarios
foreach ($usuarios as $usuario) {
    // Muestra el nombre de cada usuario dentro de un elemento <h1>
    echo "<h1>" . htmlspecialchars($usuario['nombre']) . "</h1>";
}
?>