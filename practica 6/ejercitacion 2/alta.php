<?php
include("conexion.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ciudad = $_POST['ciudad'];
    $pais = $_POST['pais'];
    $habitantes = $_POST['habitantes'];
    $superficie = $_POST['superficie'];
    $metro = isset($_POST['tieneMetro']) ? 1 : 0;


    $sql = "INSERT INTO Ciudades (ciudad, pais, habitantes, superficie, tieneMetro)
            VALUES ('$ciudad','$pais','$habitantes','$superficie','$metro')";


    if (mysqli_query($link, $sql)) {
        echo "<p>Ciudad agregada correctamente.</p>";
    } else {
        echo "<p>Error: ".mysqli_error($link)."</p>";
    }
}
mysqli_close($link);
?>


<h2>Agregar Ciudad</h2>
<form method="post">
    Ciudad: <input type="text" name="ciudad" required><br>
    País: <input type="text" name="pais" required><br>
    Habitantes: <input type="number" name="habitantes" required><br>
    Superficie: <input type="text" name="superficie" required><br>
    Tiene Metro: <input type="checkbox" name="tieneMetro"><br>
    <input type="submit" value="Agregar">
</form>