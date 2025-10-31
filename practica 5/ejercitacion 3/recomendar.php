<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // 1. Capturar los datos del formulario
    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $amigo_email = $_POST['amigo_email'];
    $mensaje_personal = $_POST['mensaje'];


    // 2. Configurar los datos del correo
    $asunto = "$tu_nombre te recomienda este sitio web";


    // 3. Construir el cuerpo del mensaje en HTML
    $cuerpo = "
    <html>
    <head><title>Recomendación de sitio web</title></head>
    <body>
    <h3>Hola!</h3>
    <p>$nombre ($email) te recomienda visitar nuestro sitio web.</p>
    <p>Mensaje del remitente:<br>$mensaje_personal</p>
    <p>Puedes visitar el sitio aquí: <a href='http://www.tu-sitio.com'>www.tu-sitio.com</a></p>
    <hr>
    <p style='font-size:12px;color:gray;'>Mensaje enviado automáticamente desde el formulario web</p>
    </body>
    </html>
    ";


    // 4. Encabezados del correo
    $cabeceras  = "MIME-Version: 1.0" . "\r\n";
    $cabeceras .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $cabeceras .= "From: $nombre <$email>" . "\r\n";
    $cabeceras .= "Reply-To: $email" . "\r\n";


    // 5. Enviar correo y mostrar resultado
    if (mail($amigo_email, $asunto, $cuerpo, $cabeceras)) {
        echo "<p style='color:green;'>Tu recomendación fue enviada correctamente a $amigo_email.</p>";
    } else {
        echo "<p style='color:red;'>No se pudo enviar el correo. Inténtalo más tarde.</p>";
    }
}
?>


<!-- 6. Formulario HTML -->
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Recomendar este sitio</title>
</head>
<body>
<h2>Recomienda nuestro sitio a un amigo</h2>
<form action="" method="post">
    <label>Tu nombre:</label><br>
    <input type="text" name="nombre" required><br><br>


    <label>Tu email:</label><br>
    <input type="email" name="email" required><br><br>


    <label>Email de tu amigo:</label><br>
    <input type="email" name="amigo_email" required><br><br>


    <label>Mensaje opcional:</label><br>
    <textarea name="mensaje" rows="5" cols="40"></textarea><br><br>


    <input type="submit" value="Enviar recomendación">
</form>
</body>
</html>
