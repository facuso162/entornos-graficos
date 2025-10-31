<?php
session_start();


$_SESSION['usuario'] = $_POST['usuario'];
$_SESSION['clave'] = $_POST['clave'];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sesión creada</title>
</head>
<body>
    <h2>Sesión iniciada correctamente</h2>
    <p>Se guardaron las variables de sesión.</p>


    <a href="mostrar_sesion.php">Ir a la página que muestra los datos</a>
</body>
</html>