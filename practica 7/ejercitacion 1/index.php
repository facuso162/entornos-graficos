<?php
if (isset($_POST['estilo'])) {
    $estilo = $_POST['estilo'];
    // La cookie dura 30 días
    setcookie("estilo_usuario", $estilo, time() + (30 * 24 * 60 * 60));
    header("Location: index.php");
    exit;
}


// Si ya existe cookie, la usamos; si no, estilo por defecto
$estilo = isset($_COOKIE['estilo_usuario']) ? $_COOKIE['estilo_usuario'] : 'claro';
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Estilo Personalizado</title>
    <link rel="stylesheet" href="estilos/<?php echo htmlspecialchars($estilo); ?>.css">
</head>
<body>


<h1>Ejercicio 1 - Selección de estilo</h1>
<p>Elija el aspecto que desea para esta página. Su preferencia será recordada.</p>


<form method="post">
    <label><input type="radio" name="estilo" value="claro" <?php if($estilo=='claro') echo 'checked'; ?>> Claro</label><br>
    <label><input type="radio" name="estilo" value="oscuro" <?php if($estilo=='oscuro') echo 'checked'; ?>> Oscuro</label><br><br>


    <input type="submit" value="Guardar Preferencia">
</form>


<hr>
<p>Estilo actual: <strong><?php echo ucfirst($estilo); ?></strong></p>


</body>
</html>