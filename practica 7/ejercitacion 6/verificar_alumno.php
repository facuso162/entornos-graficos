<?php
session_start();


// Datos de conexión
$host = "localhost";
$user = "root";
$pass = "";
$db = "base2";


$link = mysqli_connect($host, $user, $pass, $db)
    or die("Error al conectar con la base de datos: " . mysqli_connect_error());


$mail = $_POST['mail'];


$sql = "SELECT nombre FROM alumnos WHERE mail='$mail'";
$resultado = mysqli_query($link, $sql);


if ($fila = mysqli_fetch_array($resultado)) {
    $_SESSION['nombre'] = $fila['nombre'];
    echo "<p>Bienvenido, <b>" . $_SESSION['nombre'] . "</b>.</p>";
    echo '<p><a href="bienvenida.php">Ir a la página de bienvenida</a></p>';
} else {
    echo "<p>No existe ningún alumno con el correo ingresado.</p>";
    echo '<p><a href="login_alumno.php">Volver</a></p>';
}


mysqli_close($link);
?>
