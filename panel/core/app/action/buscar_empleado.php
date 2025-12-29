<?php
header('Content-Type: application/json; charset=utf-8');

// Cargar sistema base
require_once __DIR__ . '/../../controller/Database.php';
require_once __DIR__ . '/../../controller/Executor.php';
require_once __DIR__ . '/../../controller/Model.php';

// Modelo de empleado
require_once __DIR__ . '/../model/EmpleadoData.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q === '') {
    echo json_encode([]);
    exit;
}

try {
    $empleados = EmpleadoData::vercontenido();
    $resultados = [];

    foreach ($empleados as $emp) {
        if (stripos($emp->apnom_emp, $q) !== false) {
            $resultados[] = [
                'id' => $emp->id,
                'apnom_emp' => $emp->apnom_emp,
                'foto_emp' => $emp->foto_emp   // ← NUEVO
            ];
        }
    }

    echo json_encode(array_slice($resultados, 0, 10));

} catch (Throwable $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
