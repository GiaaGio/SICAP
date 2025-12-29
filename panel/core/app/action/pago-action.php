<?php
date_default_timezone_set("America/Lima");
$actions = $_POST['actions'];

if ($actions == 1) {
    // REGISTRAR PAGO
    $registro = new PagoCapData();
    $registro->monto_pago = isset($_POST['monto_pago']) ? floatval($_POST['monto_pago']) : 0;
    $registro->fecha_pago = !empty($_POST['fecha_pago']) ? $_POST['fecha_pago'] : null;
    $registro->estado_pago = in_array($_POST['estado_pago'], ['porconfirmar','confirmado']) 
                                ? $_POST['estado_pago'] 
                                : 'porconfirmar';
    $registro->inscripcion = is_numeric($_POST['inscripcion']) ? intval($_POST['inscripcion']) : null;

    $registro->registro();
    header("Location: index.php?view=pago_cap&msg=creado");
    exit;
}

if ($actions == 2) {
    // ACTUALIZAR PAGO
    $actualizar = new PagoCapData();
    $actualizar->id = $_POST['id_pago'];
    $actualizar->monto_pago = floatval($_POST['monto_pago']);
    $actualizar->fecha_pago = $_POST['fecha_pago'];
    $actualizar->estado_pago = $_POST['estado_pago'];
    $actualizar->inscripcion = intval($_POST['inscripcion']);

    $actualizar->actualizar();
    header("Location: index.php?view=pago_cap&msg=editado");
    exit;
}

if ($actions == 3) {
    // ELIMINAR PAGO
    $eliminar = PagoCapData::verid($_POST['id_pago']);
    if ($eliminar) {
        $eliminar->eliminar();
    }
    header("Location: index.php?view=pago_cap&msg=eliminado");
    exit;
}