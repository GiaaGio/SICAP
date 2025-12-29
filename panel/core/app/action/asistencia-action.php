<?php
$actions = $_POST['actions'];

if ($actions == 1) {
    // REGISTRAR ASISTENCIA
    $registro = new AsistenciaCapData();
    $registro->asistencia = isset($_POST['asistencia']) ? 1 : 0;
    $registro->certificacion = isset($_POST['certificacion']) ? 1 : 0;

    // archivo certificado
    if (!empty($_FILES['certificado_archivo']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES["certificado_archivo"]["name"]);
        $rutaDestino = "uploads/certificados/" . $nombreArchivo;

        if (move_uploaded_file($_FILES["certificado_archivo"]["tmp_name"], $rutaDestino)) {
            $registro->certificado_archivo = $nombreArchivo;
        } else {
            $registro->certificado_archivo = null;
        }
    } else {
        $registro->certificado_archivo = null;
    }

    $registro->registro();
    header("Location: index.php?view=asistencia_cap&msg=creado");
    exit;
}

if ($actions == 2) {
    // ACTUALIZAR ASISTENCIA
    $actualizar = new AsistenciaCapData();
    $actualizar->id = $_POST['id_asistencia'];
    $actualizar->asistencia = isset($_POST['asistencia']) ? 1 : 0;
    $actualizar->certificacion = isset($_POST['certificacion']) ? 1 : 0;

    // si suben nuevo archivo de certificado
    if (!empty($_FILES['certificado_archivo']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES["certificado_archivo"]["name"]);
        $rutaDestino = "uploads/certificados/" . $nombreArchivo;

        if (move_uploaded_file($_FILES["certificado_archivo"]["tmp_name"], $rutaDestino)) {
            $actualizar->certificado_archivo = $nombreArchivo;
        }
    } else {
        // mantener el archivo actual
        $actualizar->certificado_archivo = $_POST['certificado_actual'];
    }

    $actualizar->actualizar();
    header("Location: index.php?view=asistencia_cap&msg=editado");
    exit;
}

if ($actions == 3) {
    // ELIMINAR ASISTENCIA
    $eliminar = AsistenciaCapData::verid($_POST['id_asistencia']);
    if ($eliminar) {
        $eliminar->eliminar();
    }
    header("Location: index.php?view=asistencia_cap&msg=eliminado");
    exit;
}
