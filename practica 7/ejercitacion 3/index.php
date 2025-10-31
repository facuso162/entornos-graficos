<?php
if (isset($_POST['usuario'])) {
    $usuario = $_POST['usuario'];


    setcookie("usuario", $usuario, time() + (30 * 24 * 60 * 60));


    $mensaje = "Hola <strong>$usuario</strong>, tu nombre ha sido guardado.";
} elseif (isset($_COOKIE['usuario'])) {
    $usuario = $_COOKIE['usuario'];
    $mensaje = "Bienvenido nuevamente, <strong>$usuario</strong>.";
} else {
    $usuario = "";
    $mensaje = "Bienvenido, por favor ingresa tu nombre.";
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Recordar Usuario con Cookie</title>
</head>
<body>
    <h2>Formulario de Usuario</h2>


    <p><?php echo $mensaje; ?></p>


    <form method="post" action="">
        <label>Nombre de usuario:</label>
        <input type="text" name="usuario" value="<?php echo $usuario; ?>" required>
        <input type="submit" value="Guardar">
    </form>
</body>
</html>