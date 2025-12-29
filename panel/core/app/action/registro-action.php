<?php
$actions = $_POST['actions'];

if ($actions == 1) {
    // REGISTRAR USUARIO
    $registro = new UsuarioData();
    $registro->usuario = trim($_POST['usuario']);
    $registro->password = $_POST['password']; // se hashéa en UsuarioData::registro()
    $registro->estado = isset($_POST['estado']) && $_POST['estado'] === "1" ? 1 : 0;
    $registro->nivel = isset($_POST['nivel']) && in_array($_POST['nivel'], ['1', '2']) ? intval($_POST['nivel']) : 2;
    $registro->token = null;

    // si vino estuempleado (id del empleado seleccionado), validarlo y asignarlo
    if (isset($_POST['estuempleado']) && is_numeric($_POST['estuempleado'])) {
        $registro->estuempleado = intval($_POST['estuempleado']);
    } else {
        $registro->estuempleado = null;
    }

    // tipo se pone dentro de UsuarioData->registro() como 1 por defecto
    $registro->registro();
    header("Location: index.php?view=usuario&msg=creado");
    exit;
}

if ($actions == 2) {
    // ACTUALIZAR USUARIO
    $actualizar = new UsuarioData();
    $actualizar->id = $_POST['id_usuario'];
    $actualizar->usuario = $_POST['usuario'];
    $actualizar->password = $_POST['password']; // Solo se actualiza si no está vacío
    $actualizar->estado = $_POST['estado'] == "1" ? 1 : 0;
    $actualizar->nivel = $_POST['nivel'];

    $actualizar->actualizar();
    header("Location: index.php?view=usuario&msg=editado");
    exit;
}

if ($actions == 3) {
    // ELIMINAR USUARIO
    $eliminar = UsuarioData::verid($_POST['id_usuario']);
    if ($eliminar) {
        $eliminar->eliminar();
    }
    header("Location: index.php?view=usuario&msg=eliminado");
    exit;
}
