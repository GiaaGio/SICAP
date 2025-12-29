<?php
$actions = $_POST['actions'];

function guardarFotoCurso($inputName)
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $folder = "uploads/cursos/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
    $nombreNuevo = "curso_" . uniqid() . "." . $ext;

    $rutaDestino = $folder . $nombreNuevo;

    if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino)) {
        return $rutaDestino;
    }

    return null;
}


// ============ CREAR CURSO ============
if ($actions == 1) {

    session_start();

    $registro = new CursoData();
    $registro->nom_curso = $_POST['nom_curso'];
    $registro->modalidad_curso = $_POST['modalidad_curso'];
    $registro->descripcion_curso = $_POST['descripcion_curso'];
    $registro->fechini_curso = $_POST['fechini_curso'];
    $registro->fechfin_curso = $_POST['fechfin_curso'];
    $registro->hora_curso = $_POST['hora_curso'];
    $registro->lugar_curso = $_POST['lugar_curso'];
    $registro->estado_curso = $_POST['estado_curso'] ?? 'vigente';
    $registro->organizador_curso = $_POST['organizador_curso'];
    $registro->certificacion_curso = $_POST['certificacion_curso'] ?? 0;
    $registro->duracion_curso = $_POST['duracion_curso'];
    $registro->costo_curso = $_POST['costo_curso'] !== '' ? floatval($_POST['costo_curso']) : null;
    $registro->creditos_curso = $_POST['creditos_curso'] !== '' ? $_POST['creditos_curso'] : null;

    // FOTO
    $registro->foto_curso = guardarFotoCurso('foto_curso');

    $registro->tipo_curso = $_POST['tipo_curso'] ?? null;

    // Guardar ID del usuario creador automáticamente
    $registro->creado_por = $_SESSION['userid'] ?? null;
    error_log("CURSO CREADO POR: " . $registro->creado_por);


    $registro->registro();
    header("Location: index.php?view=cursos&msg=creado");
    exit;
}



// ============ ACTUALIZAR CURSO ============
if ($actions == 2) {

    $actualizar = new CursoData();
    $actualizar->id = $_POST['id'];

    $actualizar->nom_curso = $_POST['nom_curso'];
    $actualizar->modalidad_curso = $_POST['modalidad_curso'];
    $actualizar->descripcion_curso = $_POST['descripcion_curso'];
    $actualizar->fechini_curso = $_POST['fechini_curso'];
    $actualizar->fechfin_curso = $_POST['fechfin_curso'];
    $actualizar->hora_curso = $_POST['hora_curso'];
    $actualizar->lugar_curso = $_POST['lugar_curso'];
    $actualizar->estado_curso = $_POST['estado_curso'];
    $actualizar->organizador_curso = $_POST['organizador_curso'];
    $actualizar->certificacion_curso = $_POST['certificacion_curso'] ?? 0;
    $actualizar->duracion_curso = $_POST['duracion_curso'];
    $actualizar->costo_curso = $_POST['costo_curso'] !== '' ? floatval($_POST['costo_curso']) : null;
    $actualizar->creditos_curso = $_POST['creditos_curso'] !== '' ? $_POST['creditos_curso'] : null;

    // FOTO
    $fotoNueva = guardarFotoCurso('foto_curso');

    $fotoAnterior = CursoData::verid($_POST['id'])->foto_curso;

    $actualizar->foto_curso = $fotoNueva ? $fotoNueva : $fotoAnterior;


    $actualizar->tipo_curso = $_POST['tipo_curso'] ?? null;

    $actualizar->actualizar();
    header("Location: index.php?view=cursos&msg=editado");
    exit;
}


// ============ ELIMINAR ============
if ($actions == 3) {

    $eliminar = CursoData::verid($_POST['id_curso']);

    if ($eliminar) {

        // 1. Verificar si tiene inscripciones
        if ($eliminar->tieneInscripciones()) {
            // Guardar mensaje y redirigir
            header("Location: index.php?view=cursos&error=no_eliminar_inscripciones");
            exit;
        }

        // 2. Si no tiene inscripciones, eliminar
        $eliminar->eliminar();

        header("Location: index.php?view=cursos&msg=eliminado");
        exit;
    }

    // Fallback si no existe el curso
    header("Location: index.php?view=cursos&error=curso_no_encontrado");
    exit;
}

