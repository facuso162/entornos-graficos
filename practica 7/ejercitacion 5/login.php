<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
</head>
<body>
    <h2>Inicio de Sesión</h2>


    <form method="post" action="crear_sesion.php">
        <label>Nombre de usuario:</label>
        <input type="text" name="usuario" required><br><br>


        <label>Clave:</label>
        <input type="password" name="clave" required><br><br>


        <input type="submit" value="Ingresar">
    </form>
</body>
</html>