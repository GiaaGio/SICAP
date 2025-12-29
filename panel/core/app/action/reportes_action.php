<?php
// action_guardar.php 
require_once __DIR__ . '/../../controller/Database.php';
require_once __DIR__ . '/../../controller/Executor.php';
require_once __DIR__ . '/../../controller/Model.php';


$tipo = $_POST["tipo"];

if ($tipo === "recaudacion") {

    $modalidad = $_POST["modalidad"] ?? null;
    $estado = $_POST["estado"] ?? null;
    $tipoCurso = $_POST["tipoCurso"] ?? null;

    $data = CursoData::reporteRecaudacion($modalidad, $estado, $tipoCurso);

    echo json_encode($data);
    exit;
}

echo json_encode([]);
