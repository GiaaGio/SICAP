<?php
$actions = $_POST['actions'];

// ============ ACTUALIZAR INSCRIPCIÓN ============
if ($actions == 2) {

    // Buscar la instancia existente por ID
    $actualizar = InscripcionData::verid($_POST['id']);

    if ($actualizar) {
        // Asignar el ID para la operación de actualización
        $actualizar->id = $_POST['id'];

        // Asignar los nuevos datos del POST
        $actualizar->noms_ins = $_POST['noms_ins'];
        $actualizar->apaterno_ins = $_POST['apaterno_ins'];
        $actualizar->amaterno_ins = $_POST['amaterno_ins'];
        $actualizar->dni_ins = $_POST['dni_ins'];
        $actualizar->telefono_ins = $_POST['telefono_ins'];
        $actualizar->correo_ins = $_POST['correo_ins'];
        $actualizar->institucion_ins = $_POST['institucion_ins'];
        $actualizar->lugar_ins = $_POST['lugar_ins'];

        // Convertir o asignar valores numéricos/IDs
        $actualizar->asistencia_cap = $_POST['asistencia_cap'] !== '' ? intval($_POST['asistencia_cap']) : null;
        $actualizar->curso = $_POST['curso'] !== '' ? intval($_POST['curso']) : null;
        $actualizar->tipo = $_POST['tipo'] !== '' ? intval($_POST['tipo']) : null;

        // Ejecutar la actualización
        $actualizar->actualizar();

        header("Location: index.php?view=inscripciones&msg=editado");
        exit;
    }

    // Fallback si no existe la inscripción
    header("Location: index.php?view=inscripciones&error=inscripcion_no_encontrada");
    exit;
}

// ============ ELIMINAR INSCRIPCIÓN ============
if ($actions == 3) {

    $eliminar = InscripcionData::verid($_POST['id_inscripcion']);

    if ($eliminar) {

        // 1. Verificar si tiene pagos registrados
        if ($eliminar->tienePagos()) {
            // Redirigir con error
            $redirect = "Location: index.php?view=inscripciones&error=no_eliminar_pagos";

            if (!empty($_POST['curso_actual'])) {
                $redirect .= "&curso=" . intval($_POST['curso_actual']);
            }

            header($redirect);
            exit;
        }

        // 2. Si no tiene pagos, eliminar inscripción
        $eliminar->eliminar();

        // Redirección final
        $redirect = "Location: index.php?view=inscripciones&msg=eliminado";

        if (!empty($_POST['curso_actual'])) {
            $redirect .= "&curso=" . intval($_POST['curso_actual']);
        }

        header($redirect);
        exit;
    }

    // Si no se encuentra la inscripción
    header("Location: index.php?view=inscripciones&error=inscripcion_no_encontrada");
    exit;
}
