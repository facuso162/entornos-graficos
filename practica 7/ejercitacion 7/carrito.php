<?php
session_start();
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
</head>
<body>
    <h2>Tu carrito de compras</h2>


    <?php
    if (!isset($_SESSION['carrito']) || count($_SESSION['carrito']) == 0) {
        echo "<p>El carrito está vacío.</p>";
    } else {
        $total = 0;
        echo "<table border='1' cellpadding='5'>
                <tr><th>Producto</th><th>Precio</th></tr>";
        foreach ($_SESSION['carrito'] as $item) {
            echo "<tr>
                    <td>{$item['producto']}</td>
                    <td>$" . number_format($item['precio'], 2) . "</td>
                  </tr>";
            $total += $item['precio'];
        }
        echo "<tr><td><b>Total</b></td><td><b>$" . number_format($total, 2) . "</b></td></tr>";
        echo "</table>";
    }
    ?>


    <p><a href="catalogo.php">Volver al catálogo</a></p>
    <p><a href="vaciar.php">Vaciar carrito</a></p>
</body>
</html>