<?php
$conexion = mysqli_connect("localhost", "root", "", "prueba")
    or die("Error de conexión con la base de datos.");


$nombre = $_GET['nombre'];


$consulta = "SELECT * FROM buscador WHERE canciones LIKE '%$nombre%'";
$resultado = mysqli_query($conexion, $consulta);


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultados de Búsqueda</title>
</head>
<body>
    <h2>Resultados de la búsqueda: "<?php echo htmlspecialchars($nombre); ?>"</h2>


    <?php
    if (mysqli_num_rows($resultado) > 0) {
        echo "<ul>";
        while ($fila = mysqli_fetch_array($resultado)) {
            echo "<li>" . htmlspecialchars($fila['canciones']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No se encontraron canciones con ese nombre.</p>";
    }


    mysqli_close($conexion);
    ?>


    <p><a href="index.php">Volver al buscador</a></p>
</body>
</html>