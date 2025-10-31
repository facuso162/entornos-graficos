<?php
function comprobar_nombre_usuario($nombre_usuario) {
    if (strlen($nombre_usuario) < 3 || strlen($nombre_usuario) > 20) {
        echo $nombre_usuario . " no es válido<br>";
        return false;
    }
    $permitidos = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_";
    for ($i = 0; $i < strlen($nombre_usuario); $i++) {
        if (strpos($permitidos, substr($nombre_usuario, $i, 1)) === false) {
            echo $nombre_usuario . " no es válido<br>";
            return false;
        }
    }
    echo $nombre_usuario . " es válido<br>";
    return true;
}


// Pruebas
comprobar_nombre_usuario("facu");           // válido
comprobar_nombre_usuario("f@cu");           // no válido (carácter no permitido)
comprobar_nombre_usuario("f");              // no válido (demasiado corto)
comprobar_nombre_usuario("usuario_con_guion"); // válido
comprobar_nombre_usuario("nombre_excesivamente_largo_para_probar"); // no válido

// Salida esperada:

// facu es válido
// f@cu no es válido
// f no es válido
// usuario_con_guion es válido
// nombre_excesivamente_largo_para_probar no es válido
?>
