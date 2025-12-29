<?php
// action_guardar.php  (o el fragmento que corresponde a index.php?action=guardar)
require_once __DIR__ . '/../../controller/Database.php';
require_once __DIR__ . '/../../controller/Executor.php';
require_once __DIR__ . '/../../controller/Model.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?view=inscripciones");
    exit;
}

$pdo = Database::getInstance()->getConnection();

try {
    $inscripcionId = isset($_POST['inscripcion']) ? intval($_POST['inscripcion']) : 0;
    $cursoId       = isset($_POST['curso']) ? intval($_POST['curso']) : 0;

    if (!$inscripcionId) {
        header("Location: index.php?view=inscripciones&error=no_inscripcion");
        exit;
    }

    // obtener inscripcion y curso relacionados
    $sql = "SELECT i.*, c.costo_curso, c.duracion_curso
            FROM inscripcion i
            LEFT JOIN curso c ON i.curso = c.id
            WHERE i.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $inscripcionId]);
    $ins = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ins) {
        header("Location: index.php?view=inscripciones&error=inscripcion_no_encontrada");
        exit;
    }

    $cursoId = $ins['curso'];
    $costo_curso = isset($ins['costo_curso']) ? floatval($ins['costo_curso']) : 0;
    $duracion_curso = $ins['duracion_curso'] ?? '';

    // helper calcular sesiones
    function calcularCantidadSesiones($duracion_curso)
    {
        $duracion_curso = strtolower(trim($duracion_curso));
        if ($duracion_curso === '') return 1;
        if (str_contains($duracion_curso, 'día') || str_contains($duracion_curso, 'dias')) {
            preg_match('/\d+/', $duracion_curso, $m);
            return isset($m[0]) ? intval($m[0]) : 1;
        } elseif (str_contains($duracion_curso, 'hora') || str_contains($duracion_curso, 'horas')) {
            preg_match('/\d+/', $duracion_curso, $m);
            $horas = isset($m[0]) ? intval($m[0]) : 1;
            return max(1, (int)ceil($horas / 24));
        }
        return 1;
    }
    $totalSesiones = calcularCantidadSesiones($duracion_curso);

    // ---------- manejar archivo certificado ----------
    // ------------------ manejo archivo certificado (robusto, acepta certificado_archivo) ------------------
    $uploadedFileName = null;

    // Determinar qué campo file se envió (soportamos ambos por compatibilidad)
    $fileField = null;
    if (!empty($_FILES['certificado_archivo']) && $_FILES['certificado_archivo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $fileField = 'certificado_archivo';
    } elseif (!empty($_FILES['certificado']) && $_FILES['certificado']['error'] !== UPLOAD_ERR_NO_FILE) {
        $fileField = 'certificado';
    }

    if ($fileField !== null && isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES[$fileField]['tmp_name'];
        $origName = basename($_FILES[$fileField]['name']);

        // Normalizar nombre seguro
        $safeName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $origName);
        $timestamp = date('YmdHis');
        $random = bin2hex(random_bytes(4));
        $uploadedFileName = $timestamp . "_" . $random . "_" . $safeName;

        // Ruta donde guardar: ajusta si tu estructura la requiere.
        // Intentamos guardar en ../../uploads/certificados (relativo a este archivo)
        $uploadDir = __DIR__ . '/../../../uploads/certificados/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                error_log("No se pudo crear directorio uploads: $uploadDir");
                $uploadedFileName = null;
            }
        }

        if ($uploadedFileName) {
            $dest = $uploadDir . $uploadedFileName;
            if (!move_uploaded_file($tmp, $dest)) {
                // registrar error concreto
                $err = error_get_last();
                error_log("move_uploaded_file falló para $tmp -> $dest; error: " . json_encode($err));
                $uploadedFileName = null;
            }
        }
    }



    // ---------- pago ----------
    $pagoChecked = isset($_POST['pago']) && $_POST['pago'] == '1';

    // si costo > 0 y pago checked -> crear/actualizar registro en pago_cap
    if ($costo_curso > 0) {
        $stmt = $pdo->prepare("SELECT id, estado_pago FROM pago_cap WHERE inscripcion = :ins LIMIT 1");
        $stmt->execute([':ins' => $inscripcionId]);
        $pagoExist = $stmt->fetch(PDO::FETCH_ASSOC);

        $monto = number_format($costo_curso, 2, '.', '');

        if ($pagoChecked) {
            if ($pagoExist) {
                $stmt = $pdo->prepare("UPDATE pago_cap SET monto_pago = ?, fecha_pago = CURDATE(), estado_pago = ? WHERE id = ?");
                $stmt->execute([$monto, 'confirmado', intval($pagoExist['id'])]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO pago_cap (monto_pago, fecha_pago, estado_pago, inscripcion) VALUES (?, CURDATE(), ?, ?)");
                $stmt->execute([$monto, 'confirmado', $inscripcionId]);
            }
        } else {
            // si se desmarca el pago -> dejar estado pendiente (si existe) o no insertar
            if ($pagoExist) {
                $stmt = $pdo->prepare("UPDATE pago_cap SET estado_pago = ? WHERE id = ?");
                $stmt->execute(['pendiente', intval($pagoExist['id'])]);
            }
        }
    }

    // ---------- asistencia ----------
    $asis = $_POST['asis'] ?? []; // array con keys de sesiones marcadas
    $marcadas = 0;
    if (is_array($asis)) {
        foreach ($asis as $k => $v) {
            if ($v == '1' || $v == 1) $marcadas++;
        }
    }
    $porcentaje = $totalSesiones > 0 ? ($marcadas / $totalSesiones) : 0;
    $asistencia_flag = ($porcentaje >= 0.75) ? 1 : 0;

    // ---------- certificacion ----------
    $certificacion_flag = null;
    if ($costo_curso > 0) {
        // comprobar pago confirmado
        $stmt = $pdo->prepare("SELECT id, estado_pago FROM pago_cap WHERE inscripcion = :ins LIMIT 1");
        $stmt->execute([':ins' => $inscripcionId]);
        $pagoRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($pagoRow && $pagoRow['estado_pago'] === 'confirmado' && $asistencia_flag == 1) {
            $certificacion_flag = 1;
        } else {
            $certificacion_flag = 0;
        }
    } else {
        $certificacion_flag = null;
    }

    // ---------- insertar/actualizar tabla asistencia_cap ----------
    // obtener asistencia_cap id actual
    $stmt = $pdo->prepare("SELECT asistencia_cap FROM inscripcion WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $inscripcionId]);
    $insRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $existingAsistId = $insRow['asistencia_cap'] ?? null;

    if ($existingAsistId) {
        // recuperar archivo anterior (si existe)
        $stmt = $pdo->prepare("SELECT certificado_archivo FROM asistencia_cap WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => intval($existingAsistId)]);
        $prev = $stmt->fetch(PDO::FETCH_ASSOC);
        $prevFile = $prev['certificado_archivo'] ?? null;

        // decidir archivo final (si se subió uno nuevo, usarlo; si no, conservar anterior)
        $certificadoFinal = $uploadedFileName ?: $prevFile;

        $stmt = $pdo->prepare("UPDATE asistencia_cap SET asistencia = :asist, certificacion = :cert, certificado_archivo = :archivo WHERE id = :id");
        $stmt->execute([
            ':asist' => $asistencia_flag,
            ':cert' => $certificacion_flag,
            ':archivo' => $certificadoFinal,
            ':id' => intval($existingAsistId)
        ]);

        $asistenciaCapId = intval($existingAsistId);
    } else {
        // insertar nuevo (si se subió archivo lo guardamos, si no $uploadedFileName será null)
        $stmt = $pdo->prepare("INSERT INTO asistencia_cap (asistencia, certificacion, certificado_archivo) VALUES (:asist, :cert, :archivo)");
        $stmt->execute([
            ':asist' => $asistencia_flag,
            ':cert' => $certificacion_flag,
            ':archivo' => $uploadedFileName
        ]);
        $asistenciaCapId = intval($pdo->lastInsertId());
    }

    // actualizar campo inscripcion.asistencia_cap
    $stmt = $pdo->prepare("UPDATE inscripcion SET asistencia_cap = :asid WHERE id = :id");
    $stmt->execute([':asid' => $asistenciaCapId ?: null, ':id' => $inscripcionId]);


    // redirigir manteniendo curso si viene
    $redirect = "index.php?view=inscripciones";
    if ($cursoId) $redirect .= "&curso=" . intval($cursoId);
    $redirect .= "&msg=guardado";

    header("Location: $redirect");
    exit;
} catch (Exception $e) {
    error_log("Error guardar-action: " . $e->getMessage());
    $redirect = "index.php?view=inscripciones&error=guardado_error";
    if (isset($cursoId) && $cursoId) $redirect .= "&curso=" . intval($cursoId);
    header("Location: $redirect");
    exit;
}
