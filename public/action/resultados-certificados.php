<?php
// resultados-certificados.php
require_once __DIR__ . '/../autoload_public.php';

$pdo = Database::getInstance()->getConnection();

// obtener DNI desde GET o POST (mejor GET)
$dni = isset($_GET['dni']) ? trim($_GET['dni']) : '';

$errors = [];
$results = [];

if ($dni !== '') {
    // validar formato DNI (8 dígitos)
    if (!preg_match('/^[0-9]{8}$/', $dni)) {
        $errors[] = "Ingrese un DNI válido de 8 dígitos (sin espacios ni guiones).";
    } else {
        // Consulta: inscripcion + curso + asistencia
        $sql = "SELECT 
                  i.id AS inscripcion_id,
                  i.noms_ins,
                  i.apaterno_ins,
                  i.amaterno_ins,
                  i.dni_ins,
                  c.nom_curso,
                  c.fechini_curso,
                  c.fechfin_curso,
                  ac.id AS asistencia_id,
                  ac.certificacion,
                  ac.certificado_archivo
                FROM inscripcion i
                LEFT JOIN asistencia_cap ac ON i.asistencia_cap = ac.id
                LEFT JOIN curso c ON i.curso = c.id
                WHERE i.dni_ins = :dni
                  AND ac.certificado_archivo IS NOT NULL
                ORDER BY c.fechini_curso DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':dni' => $dni]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
