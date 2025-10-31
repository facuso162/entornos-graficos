<?php
session_start();


$id = $_GET['id'];


$conexion = mysqli_connect("localhost", "root", "", "compras")
    or die("Error al conectar con la base de datos.");


$resultado = mysqli_query($conexion, "SELECT * FROM catalogo WHERE id=$id");
$producto = mysqli_fetch_array($resultado);


if ($producto) {
    $item = [
        'id' => $producto['id'],
        'producto' => $producto['producto'],
        'precio' => $producto['precio']
    ];


    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }


    $_SESSION['carrito'][] = $item;


    echo "<p>Producto agregado: <b>{$item['producto']}</b></p>";
    echo '<p><a href="catalogo.php">Volver al catálogo</a></p>';
    echo '<p><a href="carrito.php">Ver carrito</a></p>';
} else {
    echo "Producto no encontrado.";
}


mysqli_close($conexion);
?>
