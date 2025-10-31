<?php
// 1. Iniciar la sesión
session_start();


// 2. Comprobar si existe la variable de sesión para el contador
if (isset($_SESSION['contador'])) {
    $_SESSION['contador'] += 1;
} else {
    $_SESSION['contador'] = 1;
}


// 3. Mostrar el número de páginas visitadas durante la sesión
echo "<h2>Contador de páginas visitadas en esta sesión</h2>";
echo "<p>Has visitado esta página <b>" . $_SESSION['contador'] . "</b> veces durante esta sesión.</p>";
?>
