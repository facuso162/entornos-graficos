<?php
session_start();
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Página de Bienvenida</title>
</head>
<body>
<?php
if (isset($_SESSION['nombre'])) {
    echo "<h2>Bienvenido nuevamente, " . $_SESSION['nombre'] . "!</h2>";
    echo "<p>Nos alegra verte de nuevo.</p>";
} else {
    echo "<h3>No puede acceder a esta página sin iniciar sesión.</h3>";
    echo '<p><a href="login_alumno.php">Ir al inicio</a></p>';
}
?>
</body>
</html>