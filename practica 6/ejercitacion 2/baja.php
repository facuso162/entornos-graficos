<?php
include("conexion.php");


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM Ciudades WHERE id=$id";
    mysqli_query($link, $sql) or die(mysqli_error($link));
    echo "<p>Ciudad eliminada correctamente.</p>";
}


$result = mysqli_query($link, "SELECT id, ciudad FROM Ciudades");
echo "<h2>Eliminar Ciudad</h2>";
while ($fila = mysqli_fetch_array($result)) {
    echo $fila['id']." - ".$fila['ciudad']." <a href='baja.php?id=".$fila['id']."'>Eliminar</a><br>";
}


mysqli_close($link);
?>
