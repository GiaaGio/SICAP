<?php

// Ruta base del panel (subir un nivel desde /public/)
$panelPath = realpath(__DIR__ . '/../panel/core');

if (!$panelPath) {
    die("Error: No se pudo encontrar el directorio del panel.");
}

// ------------ CONTROLADORES PRINCIPALES ------------
$requiredControllers = [
    "controller/Core.php",
    "controller/Database.php",
    "controller/Executor.php",
    "controller/Model.php",
    "controller/Security.php",
    "controller/Lb.php",
    "controller/Action.php",
    "controller/Layout.php",
    "controller/View.php",
];

// Cargar controladores
foreach ($requiredControllers as $file) {
    $filepath = $panelPath . "/" . $file;
    if (file_exists($filepath)) {
        include_once $filepath;
    } else {
        die("Error: Falta el archivo requerido → $filepath");
    }
}


// ------------ MODELOS (CursoData, etc.) ------------
$modelPath = $panelPath . "/app/model/";

foreach (glob($modelPath . "*.php") as $modelFile) {
    include_once $modelFile;
}

?>
