<?php
if (isset($_COOKIE['contador'])) {
    $contador = $_COOKIE['contador'] + 1;
    $mensaje = "Has visitado esta página <strong>$contador</strong> veces.";
} else {
    $contador = 1;
    $mensaje = "¡Bienvenido! Es la primera vez que visitas esta página.";
}


// la cookie dura 30 días
setcookie("contador", $contador, time() + (30 * 24 * 60 * 60));
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contador de visitas con cookie</title>
</head>
<body>
    <h1>Contador de visitas</h1>
    <p><?php echo $mensaje; ?></p>
</body>
</html>