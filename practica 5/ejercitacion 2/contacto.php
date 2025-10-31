<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // 1. Capturar los datos enviados desde el formulario
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];


    // 2. Configurar los datos del correo
    $destinatario = "webmaster@tu-dominio.com";
    $titulo = "Consulta desde la página de contacto: " . $asunto;


    // 3. Construir el cuerpo del mensaje en formato HTML
    $cuerpo = "
    <html>
    <head><title>Consulta de Contacto</title></head>
    <body>
    <h3>Nuevo mensaje desde la página de contacto</h3>
    <p><b>Nombre:</b> $nombre</p>
    <p><b>Email:</b> $email</p>
    <p><b>Asunto:</b> $asunto</p>
    <p><b>Mensaje:</b><br>$mensaje</p>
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


    // 5. Enviar el correo y mostrar el resultado
    if (mail($destinatario, $titulo, $cuerpo, $cabeceras)) {
        echo "<p style='color:green;'>Gracias, tu mensaje ha sido enviado correctamente.</p>";
    } else {
        echo "<p style='color:red;'>Error al enviar el mensaje. Inténtalo más tarde.</p>";
    }
}
?>


<!-- 6. Formulario HTML -->
<!DOCTYPE html>
<html>
<head>
<title>Contacto</title>
<meta charset="UTF-8">
</head>
<body>
<h2>Formulario de Contacto</h2>
<form action="" method="post">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>


    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>


    <label>Asunto:</label><br>
    <input type="text" name="asunto" required><br><br>


    <label>Mensaje:</label><br>
    <textarea name="mensaje" rows="6" cols="40" required></textarea><br><br>


    <input type="submit" value="Enviar consulta">
</form>
</body>
</html>