<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set("America/Lima");

require_once '../security.php';
// Incluir el archivo de seguridad
// Si viene desde sitio público, cargar solo lo necesario
if (isset($_GET['public'])) {
    require_once '../autoload_public.php';
}

$actions = $_POST['actions'];


if ($actions == 1) {

    $dni = trim($_POST['dni']);
    $curso = intval($_POST['curso']);

    // ❗ Validar DNI duplicado
    $existe = InscripcionData::buscarPorCursoYDni($curso, $dni);

    if ($existe) {
        echo json_encode([
            "status" => "error",
            "message" => "Este DNI ya está inscrito en este curso."
        ]);
        exit;
    }

    $registro = new InscripcionData();

    $registro->noms_ins        = $_POST['nombres'];
    $registro->apaterno_ins    = $_POST['apaterno'];
    $registro->amaterno_ins    = $_POST['amaterno'];
    $registro->dni_ins         = $_POST['dni'];
    $registro->telefono_ins    = $_POST['telefono'];
    $registro->correo_ins      = $_POST['correo'];
    $registro->institucion_ins = $_POST['institucion'];
    $registro->lugar_ins       = $_POST['lugar'];
    $registro->asistencia_cap  = null;
    $registro->curso           = $curso;
    $cursoData = CursoData::verId($curso);
    $registro->tipo = $cursoData->tipo_curso;


    $registro->fecha_ins = date("Y-m-d H:i:s");
    $registro->registro();

    // Retornar JSON y NO redirigir directo
    $idCurso = $curso;
    $hash = hash_hmac('sha256', $idCurso, SECRET_KEY);

    echo json_encode([
        "status" => "ok",
        "redirect" => "../curso_detalle.php?id={$idCurso}&hash={$hash}&inscrito=1"
    ]);
    exit;
}






// =========================
//   ACTUALIZAR INSCRIPCIÓN
// =========================
if ($actions == 2) {

    $actualizar = new InscripcionData();

    $actualizar->id            = $_POST['id'];

    $actualizar->noms_ins        = $_POST['noms_ins'];
    $actualizar->apaterno_ins    = $_POST['apaterno_ins'];
    $actualizar->amaterno_ins    = $_POST['amaterno_ins'];
    $actualizar->dni_ins         = $_POST['dni_ins'];
    $actualizar->telefono_ins    = $_POST['telefono_ins'];
    $actualizar->correo_ins      = $_POST['correo_ins'];
    $actualizar->institucion_ins = $_POST['institucion_ins'];
    $actualizar->lugar_ins       = $_POST['lugar_ins'];
    $actualizar->asistencia_cap  = $_POST['asistencia_cap'] ?? 0;

    $actualizar->curso = $_POST['curso'];
    $actualizar->tipo  = $_POST['tipo'];

    $actualizar->actualizar();

    header("Location: curso_detalle.php");
    exit;
}


// =========================
//   ELIMINAR INSCRIPCIÓN
// =========================
if ($actions == 3) {

    $eliminar = InscripcionData::verid($_POST['id_inscripcion']);

    if ($eliminar) {
        $eliminar->eliminar();
    }

    header("Location: curso_detalle.php");
    exit;
}
