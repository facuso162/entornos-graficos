<?php
if (isset($_POST['titular'])) {
    $titular = $_POST['titular'];
    setcookie("titular", $titular, time() + (30 * 24 * 60 * 60));
} elseif (isset($_COOKIE['titular'])) {
    $titular = $_COOKIE['titular'];
} else {
    $titular = "todos";
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mi Periódico</title>
</head>
<body>
    <h1>Bienvenido a Mi Periódico</h1>


    <form method="post" action="">
        <p>Seleccione el tipo de titular que desea ver:</p>
        <input type="radio" name="titular" value="politica"
            <?php if ($titular == 'politica') echo 'checked'; ?>> Política<br>
        <input type="radio" name="titular" value="economia"
            <?php if ($titular == 'economia') echo 'checked'; ?>> Economía<br>
        <input type="radio" name="titular" value="deportes"
            <?php if ($titular == 'deportes') echo 'checked'; ?>> Deportes<br>
        <input type="radio" name="titular" value="todos"
            <?php if ($titular == 'todos') echo 'checked'; ?>> Todos<br><br>
        <input type="submit" value="Guardar preferencia">
    </form>


    <hr>


    <?php
    echo "<h2>Titulares de hoy:</h2>";


    if ($titular == "politica" || $titular == "todos") {
        echo "<p><b>[Política]</b> El congreso aprueba nuevas reformas constitucionales.</p>";
    }


    if ($titular == "economia" || $titular == "todos") {
        echo "<p><b>[Economía]</b> El mercado bursátil cierra la semana con ganancias históricas.</p>";
    }


    if ($titular == "deportes" || $titular == "todos") {
        echo "<p><b>[Deportes]</b> El equipo nacional obtiene la clasificación al mundial.</p>";
    }
    ?>


    <hr>
    <p><a href="borrar_cookie.php">Borrar configuración de titular</a></p>
</body>
</html>