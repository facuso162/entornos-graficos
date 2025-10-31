<?php
$destinatario = "destinatario@ejemplo.com";
$asunto = "Correo de prueba en formato HTML";


// Cuerpo del mensaje en HTML
$mensaje = "
<html>
<head>
<title>Prueba de correo HTML</title>
</head>
<body>
<h2 style='color: #2E86C1;'>¡Hola!</h2>
<p>Este es un <b>correo de prueba</b> enviado desde un script en PHP.</p>
<p>Incluye formato <i>HTML</i> y estilos básicos.</p>
<hr>
<p style='font-size:12px;color:gray;'>Enviado automáticamente desde el servidor PHP</p>
</body>
</html>
";


// Encabezados adicionales
$cabeceras  = "MIME-Version: 1.0" . "\r\n";
$cabeceras .= "Content-type: text/html; charset=UTF-8" . "\r\n";
$cabeceras .= "From: Remitente <remitente@dominio.com>" . "\r\n";
$cabeceras .= "Reply-To: remitente@dominio.com" . "\r\n";


// Envío del correo
if (mail($destinatario, $asunto, $mensaje, $cabeceras)) {
    echo "Correo enviado correctamente.";
} else {
    echo "Error al enviar el correo.";
}
?>
