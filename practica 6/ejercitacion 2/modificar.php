<?php
include("conexion.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $ciudad = $_POST['ciudad'];
    $pais = $_POST['pais'];
    $habitantes = $_POST['habitantes'];
    $superficie = $_POST['superficie'];
    $metro = isset($_POST['tieneMetro']) ? 1 : 0;


    $sql = "UPDATE Ciudades SET ciudad='$ciudad', pais='$pais', habitantes='$habitantes',
            superficie='$superficie', tieneMetro='$metro' WHERE id=$id";
    mysqli_query($link, $sql) or die(mysqli_error($link));
    echo "<p>Ciudad modificada correctamente.</p>";
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($link, "SELECT * FROM Ciudades WHERE id=$id");
    $fila = mysqli_fetch_array($result);
    ?>
    <h2>Modificar Ciudad</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
        Ciudad: <input type="text" name="ciudad" value="<?php echo $fila['ciudad']; ?>" required><br>
        País: <input type="text" name="pais" value="<?php echo $fila['pais']; ?>" required><br>
        Habitantes: <input type="number" name="habitantes" value="<?php echo $fila['habitantes']; ?>" required><br>
        Superficie: <input type="text" name="superficie" value="<?php echo $fila['superficie']; ?>" required><br>
        Tiene Metro: <input type="checkbox" name="tieneMetro" <?php if($fila['tieneMetro']) echo "checked"; ?>><br>
        <input type="submit" value="Modificar">
    </form>
    <?php
} else {
    $result = mysqli_query($link, "SELECT id, ciudad FROM Ciudades");
    echo "<h2>Modificar Ciudad</h2>";
    while ($fila = mysqli_fetch_array($result)) {
        echo $fila['id']." - ".$fila['ciudad']." <a href='modificar.php?id=".$fila['id']."'>Modificar</a><br>";
    }
}
mysqli_close($link);
?>
