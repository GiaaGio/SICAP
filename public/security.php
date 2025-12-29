<?php
define('SECRET_KEY', 'MI_CLAVE_SECRETA_UNICA_2025_!@#832asd');  

function generarUrlCurso($id) {
    $hash = hash_hmac('sha256', $id, SECRET_KEY);
    return "curso_detalle.php?id=$id&hash=$hash";
}
