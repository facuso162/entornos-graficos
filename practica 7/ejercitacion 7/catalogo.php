<?php
session_start();


$conexion = mysqli_connect("localhost", "root", "", "compras")
    or die("Error al conectar con la base de datos.");


$resultado = mysqli_query($conexion, "SELECT * FROM catalogo");
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
</head>
<body>
    <h2>Catálogo de productos</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Agregar</th>
        </tr>
        <?php while ($fila = mysqli_fetch_array($resultado)) { ?>
            <tr>
                <td><?php echo $fila['producto']; ?></td>
                <td>$<?php echo number_format($fila['precio'], 2); ?></td>
                <td><a href="agregar.php?id=<?php echo $fila['id']; ?>">Agregar al carrito</a></td>
            </tr>
        <?php } ?>
    </table>


    <p><a href="carrito.php">Ver carrito</a></p>
</body>
</html>


<?php mysqli_close($conexion); ?>