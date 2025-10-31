<?php
session_start();
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Datos de Sesión</title>
</head>
<body>
    <h2>Datos almacenados en la sesión:</h2>


    <?php
    if (isset($_SESSION['usuario']) && isset($_SESSION['clave'])) {
        echo "<p><b>Usuario:</b> " . $_SESSION['usuario'] . "</p>";
        echo "<p><b>Clave:</b> " . $_SESSION['clave'] . "</p>";
    } else {
        echo "<p>No existen variables de sesión activas.</p>";
    }
    ?>
</body>
</html>