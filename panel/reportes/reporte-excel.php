<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// -------------------------------------------------------------
// 1) CARGAR SISTEMA
// -------------------------------------------------------------
$BASE = realpath(__DIR__ . "/../");

require_once "$BASE/core/controller/Database.php";
require_once "$BASE/core/controller/Executor.php";
require_once "$BASE/core/controller/Model.php";

foreach (glob("$BASE/core/app/model/*.php") as $m) {
    require_once $m;
}

// -------------------------------------------------------------
// 2) LIBRERÍA EXCEL
// -------------------------------------------------------------
require_once __DIR__ . '/../assets/libs/simplexlsx/SimpleXLSXGen.php';

use Shuchkin\SimpleXLSXGen;

// -------------------------------------------------------------
// 3) VALIDAR TIPO REPORTE
// -------------------------------------------------------------
$tipo = $_POST['tipoReporte'] ?? '';

if ($tipo !== 'inscritos' && $tipo !== 'recaudacion') {
    die("Tipo de reporte inválido.");
}

// -------------------------------------------------------------
// 4) RECOGER DATOS SEGÚN REPORTE
// -------------------------------------------------------------

$data = [];

if ($tipo === "inscritos") {

    // Necesita curso_id
    $curso_id = intval($_POST['curso_id'] ?? 0);
    if ($curso_id <= 0) die("ID de curso inválido.");

    $cursoObj = CursoData::verid($curso_id);

    $res = InscripcionData::reporteInscritos($curso_id);
    if (!$res) die("No se pudo obtener inscritos.");

    $rows = $res->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) die("No hay inscritos para exportar.");

    // Encabezados
    $data[] = [
        'ID',
        'Apellido Paterno',
        'Apellido Materno',
        'Nombres',
        'DNI',
        'Teléfono',
        'Correo',
        'Institución',
        'Lugar',
        'Pago',
        'Asistencia'
    ];

    foreach ($rows as $r) {

        // Asistencia
        $asis = ($r["asistencia"] == 1)
            ? "Positivo"
            : (($r["asistencia"] == 0) ? "Negativo" : "No marcado");

        // ---------------------------
        // PAGO (MISMA LÓGICA QUE PDF)
        // ---------------------------
        $pagoRaw = $r['estado_pago'];

        if ($pagoRaw === 'confirmado') {

            // Obtener costo del curso
            $costo = floatval($cursoObj->costo_curso ?? 0);
            $pagoDisplay = $costo == 0
                ? "Gratuito"
                : "S/ " . number_format($costo, 2);
        } elseif ($pagoRaw === "" || $pagoRaw === "porconfirmar") {

            $pagoDisplay = "Sin confirmar";
        } elseif (is_null($pagoRaw)) {

            $pagoDisplay = "Sin registro";
        } else {

            $pagoDisplay = "Sin registro";
        }

        // Agregar fila al Excel
        $data[] = [
            $r['id'],
            $r['apaterno_ins'],
            $r['amaterno_ins'],
            $r['noms_ins'],
            $r['dni_ins'],
            $r['telefono_ins'],
            $r['correo_ins'],
            $r['institucion_ins'],
            $r['lugar_ins'],
            $pagoDisplay,
            $asis
        ];
    }

    // ---------------------------------------------
    // NOMBRE DEL ARCHIVO SEGÚN EL NOMBRE DEL CURSO
    // ---------------------------------------------
    $nombreCurso = strtolower(
        str_replace(
            ' ',
            '_',
            preg_replace('/[^A-Za-z0-9 ]/', '', $cursoObj->nom_curso)
        )
    );

    $filename = "reporte_inscritos_$nombreCurso.xlsx";
}

// -------------------------------------------------------------
// RECAUDACIÓN
// -------------------------------------------------------------
if ($tipo === "recaudacion") {

    $modalidad = $_POST['modalidad'] ?? '';
    $estado    = $_POST['estado'] ?? '';
    $tipoCurso = $_POST['tipoCurso'] ?? '';
    $curso_id  = $_POST['curso_id'] ?? '';

    // LLAMADA ACTUALIZADA (con curso_id)
    $rows = CursoData::reporteRecaudacion($modalidad, $estado, $tipoCurso, $curso_id);

    if (empty($rows)) die("No hay datos de recaudación para exportar.");

    // Encabezados actualizados
    $data[] = [
        'ID',
        'Curso',
        'Organizador',
        'Hora',
        'Estado',
        'Tipo',
        'Modalidad',
        'Inicio',
        'Fin',
        'Costo del Curso',
        'Total Recaudación'
    ];

    foreach ($rows as $r) {

        $costo = floatval($r['costo_curso']);
        $costoMostrar = $costo == 0
            ? "Gratuito"
            : "S/ " . number_format($costo, 2);

        $totalMostrar = $costo == 0
            ? "Gratuito"
            : "S/ " . number_format($r['total_recaudacion'], 2);

        $data[] = [
            $r['id'],
            $r['nom_curso'],
            $r['organizador_curso'],
            $r['hora_curso'],
            $r['estado_curso'],
            $r['tipo'],
            ucfirst($r['modalidad_curso']),
            date("d/m/Y", strtotime($r['fechini_curso'])),
            date("d/m/Y", strtotime($r['fechfin_curso'])),
            $costoMostrar,
            $totalMostrar
        ];
    }

    // Obtener nombre del curso para el archivo
    $nombreArchivoCurso = "todos";

    if (!empty($curso_id)) {
        $cursoObj = CursoData::verid($curso_id);

        if ($cursoObj) {
            // Convertir el nombre del curso en un nombre válido para archivo
            $nombreArchivoCurso = strtolower(
                str_replace(
                    ' ',
                    '_',
                    preg_replace('/[^A-Za-z0-9 ]/', '', $cursoObj->nom_curso)
                )
            );
        }
    }

    // Nombre dinámico según curso filtrado
    if (!empty($curso_id)) {
        $filename = "reporte_recaudacion_$nombreArchivoCurso.xlsx";
    } else {
        $filename = "reporte_recaudacion.xlsx";
    }
}

// -------------------------------------------------------------
// 5) GENERAR EXCEL
// -------------------------------------------------------------
$xlsx = SimpleXLSXGen::fromArray($data);
$xlsx->downloadAs($filename);
exit;
