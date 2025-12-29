<?php
// cargar cursos
$cursosTodos = CursoData::vercontenido();

$pdo = Database::getInstance()->getConnection();

// helpers para obtener pago / asistencia por inscripcion
function getPagoPorInscripcion(PDO $pdo, $inscripcionId)
{
    $stmt = $pdo->prepare("SELECT * FROM pago_cap WHERE inscripcion = :ins LIMIT 1");
    $stmt->execute([':ins' => intval($inscripcionId)]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getAsistenciaPorInscripcion(PDO $pdo, $inscripcionId)
{
    $stmt = $pdo->prepare("SELECT * FROM asistencia_cap WHERE id = (SELECT asistencia_cap FROM inscripcion WHERE id = :ins LIMIT 1) LIMIT 1");
    $stmt->execute([':ins' => intval($inscripcionId)]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function calcularCheckboxesLocal($duracion_curso)
{
    $duracion_curso = strtolower(trim($duracion_curso));
    if (str_contains($duracion_curso, 'día') || str_contains($duracion_curso, 'dias')) {
        preg_match('/\d+/', $duracion_curso, $matches);
        $cantidad = intval($matches[0] ?? 1);
        return max(1, $cantidad);
    } elseif (str_contains($duracion_curso, 'hora') || str_contains($duracion_curso, 'horas')) {
        preg_match('/\d+/', $duracion_curso, $matches);
        $horas = intval($matches[0] ?? 1);
        return max(1, (int)ceil($horas / 24));
    }
    return 1;
}
?>

<link rel="stylesheet" href="assets/css/inscripciones.css?v=3">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<section class="inscripciones-section">
    <h1>Inscripciones</h1>
    <p class="subtitle">En esta sección se gestiona a los inscritos por curso, validando manualmente el pago con su váucher, registrando asistencia y determinando si corresponde la emisión del certificado.</p>

    <h3>Seleccione la capacitación</h3>

    <!-- Buscadores (mantengo tu estructura) -->
    <div class="buscadores">
        <div class="buscador">
            <div class="select-container">
                <input type="text" id="searchInput" placeholder="Buscar capacitación" autocomplete="off">
                <div id="dropdown" class="dropdown-list">
                    <?php foreach ($cursosTodos as $c): ?>
                        <div class="dropdown-item" data-id="<?= $c->id ?>"><?= htmlspecialchars($c->nom_curso) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button><i class="fa fa-search"></i></button>
        </div>

        <a href="index.php?view=inscripciones" class="reset">Restablecer</a>

        <div class="buscador">
            <input type="text" placeholder="Buscar participante" value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>">
            <button><i class="fa fa-search"></i></button>
        </div>
        <a href="index.php?view=inscripciones<?php if (isset($_GET['curso'])) echo '&curso=' . intval($_GET['curso']); ?>" class="reset">Restablecer</a>
    </div>

    <?php
    // lógica para obtener registros (mantengo la tuya)
    $cursoSeleccionado = isset($_GET["curso"]) ? intval($_GET["curso"]) : 0;
    $buscarParticipante = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";

    if ($cursoSeleccionado > 0) {
        if ($buscarParticipante !== "") {
            $registros = InscripcionData::buscarPorParticipante($cursoSeleccionado, $buscarParticipante);
        } else {
            $registros = InscripcionData::verPorCurso($cursoSeleccionado);
        }
    } else {
        $registros = [];
    }

    $totalRecaudado = 0;

    if ($cursoSeleccionado > 0) {

        // Obtener costo del curso seleccionado
        $cursoInfo = CursoData::verid($cursoSeleccionado);
        $costoCurso = floatval($cursoInfo->costo_curso ?? 0);

        if ($costoCurso > 0) {
            // Contar pagos confirmados
            $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM pago_cap 
            WHERE estado_pago = 'confirmado'
            AND inscripcion IN (
                SELECT id FROM inscripcion WHERE curso = :curso
            )
        ");
            $stmt->execute([':curso' => $cursoSeleccionado]);
            $confirmados = intval($stmt->fetchColumn());

            // Calcular total
            $totalRecaudado = $confirmados * $costoCurso;
        }
    }

    ?>

    <div class="summary-card">
        <div class="summary-item">
            <span class="label">Total participantes</span>
            <span class="value participants"><?= count($registros) ?></span>
        </div>
        <div class="summary-divider"></div>
        <div class="summary-item">
            <span class="label">Total recaudado</span>
            <span class="value raised">S/. <?= number_format($totalRecaudado, 2) ?></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table tabla-registros">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>A.Paterno</th>
                    <th>A.Materno</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Pago</th>
                    <th>Asistencia</th>
                    <th>Certificado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r): ?>

                    <?php

                    // obtener info existente
                    $pagoRow = getPagoPorInscripcion($pdo, $r->id); // puede ser false
                    $asisRow = getAsistenciaPorInscripcion($pdo, $r->id); // puede ser false

                    // determinar si hay datos guardados (solo verdadero si existe valor real)
                    $tienePago = ($pagoRow && $pagoRow['estado_pago'] !== null);
                    $tieneAsistencia = ($asisRow && $asisRow['asistencia'] !== null);
                    $tieneCertificado = ($asisRow && !empty($asisRow['certificado_archivo']));

                    // obtener curso y duración (para modal y para inputs si no hay datos)
                    $curso = CursoData::verid($r->curso);
                    $hoy = date('Y-m-d');
                    $fechaFinCurso = $curso->fechfin_curso ?? null;
                    $correoVigente = ($fechaFinCurso && $hoy <= $fechaFinCurso);

                    $duracion = calcularCheckboxesLocal($curso->duracion_curso ?? '');

                    // Para llenar checkboxes en modal: si hay asistencia guardada y es 1 -> marcar todas por defecto; si no -> nada.
                    $asisFlag = ($asisRow && isset($asisRow['asistencia'])) ? intval($asisRow['asistencia']) : null;

                    $esGratuito = (isset($curso->costo_curso) && floatval($curso->costo_curso) == 0);

                    ?>

                    <?php if ($tienePago || $tieneAsistencia || $tieneCertificado): ?>
                        <!-- FILA LECTURA: mostrar estados y acciones editar/eliminar -->
                        <tr>
                            <td><?= $r->id ?></td>
                            <td><?= htmlspecialchars($r->noms_ins) ?></td>
                            <td><?= htmlspecialchars($r->apaterno_ins) ?></td>
                            <td><?= htmlspecialchars($r->amaterno_ins) ?></td>
                            <td><?= htmlspecialchars($r->dni_ins) ?></td>
                            <td><?= htmlspecialchars($r->telefono_ins) ?></td>
                            <td><?= htmlspecialchars($r->correo_ins) ?></td>


                            <!-- Pago (estado) -->
                            <td class="pago">
                                <?php if ($esGratuito): ?>
                                    <span class="estado ok">Gratuito</span>

                                <?php elseif ($tienePago): ?>
                                    <span class="estado <?= ($pagoRow['estado_pago'] === 'confirmado') ? 'ok' : 'no' ?>">
                                        <?= ($pagoRow['estado_pago'] === 'confirmado') ? 'Confirmado' : 'Pendiente' ?>
                                    </span>

                                <?php else: ?>
                                    <span class="estado no">Por confirmar</span>
                                <?php endif; ?>
                            </td>



                            <!-- Asistencia (estado) -->
                            <td class="asistencia">
                                <span class="estado <?= ($asisFlag === 1) ? 'ok' : 'no' ?>">
                                    <?= ($asisFlag === 1) ? 'Positivo' : 'Negativo' ?>
                                </span>
                            </td>

                            <!-- Certificado -->
                            <td class="file_cer">

                                <?php
                                // 1) Validar si el curso permite certificado
                                if ($curso->certificacion_curso === 0):
                                ?>
                                    <button class="btn-block" style="opacity:0.9; cursor:not-allowed;" disabled>
                                        <i class="fa fa-ban"></i> Curso sin certificado
                                    </button>

                                <?php
                                // 2) Si no está confirmado el pago
                                elseif (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado')):
                                ?>
                                    <button class="btn-alert" style="opacity:0.8; cursor:not-allowed;" disabled>
                                        <i class="fa fa-circle-exclamation"></i> Pago sin confirmar
                                    </button>

                                <?php
                                // 3) Si SÍ tiene certificado
                                elseif ($tieneCertificado):
                                ?>
                                    <button class="btn-ver-certificado" onclick="verPDF('<?= htmlspecialchars($asisRow['certificado_archivo']) ?>')">
                                        <i class="fa-solid fa-file-pdf"></i>
                                        <span>Ver Certificado</span>
                                    </button>

                                     <!-- Botón generar -->
                                        <button
                                            class="btn-generar"
                                            onclick="abrirGenerar(this)"

                                            data-inscripcion="<?= $r->id ?>"
                                            data-curso-id="<?= $cursoSeleccionado ?>" 

                                            data-nombre="<?= htmlspecialchars($r->noms_ins . ' ' . $r->apaterno_ins . ' ' . $r->amaterno_ins) ?>"
                                            data-dni="<?= htmlspecialchars($r->dni_ins) ?>"

                                            data-curso="<?= htmlspecialchars($r->nombre_curso) ?>"
                                            data-tipo="<?= htmlspecialchars($r->nombre_tipocurso) ?>"
                                            data-modalidad="<?= htmlspecialchars($r->modalidad_curso) ?>"
                                            data-creditos="<?= htmlspecialchars($r->creditos_curso) ?>"
                                            data-organizador="<?= htmlspecialchars($r->organizador_curso) ?>"
                                            data-duracion="<?= htmlspecialchars($r->duracion_curso) ?>"
                                            data-pago="<?= htmlspecialchars($r->monto_pago ? 'S/ ' . $r->monto_pago : 'Gratuito') ?>"

                                            data-fechaini="<?= htmlspecialchars($r->fechini_curso) ?>"
                                            data-fechafin="<?= htmlspecialchars($r->fechfin_curso) ?>">
                                            <i class="fa-solid fa-certificate"></i> Generar
                                        </button>

                                <?php
                                // 4) Si NO tiene certificado pero está permitido y pago confirmado
                                else:
                                ?>
                                    <button type="button" class="btn-subir" title="Subir certificado" onclick="abrirEditar(<?= $r->id ?>)">
                                        <i class="fa fa-upload"></i> Subir certificado
                                    </button>

                                    <button
                                        class="btn-generar"
                                        onclick="abrirGenerar(this)"

                                        data-inscripcion="<?= $r->id ?>"
                                        data-curso-id="<?= $cursoSeleccionado ?>" 

                                        data-nombre="<?= htmlspecialchars($r->noms_ins . ' ' . $r->apaterno_ins . ' ' . $r->amaterno_ins) ?>"
                                        data-dni="<?= htmlspecialchars($r->dni_ins) ?>"

                                        data-curso="<?= htmlspecialchars($r->nombre_curso) ?>"
                                        data-tipo="<?= htmlspecialchars($r->nombre_tipocurso) ?>"
                                        data-modalidad="<?= htmlspecialchars($r->modalidad_curso) ?>"
                                        data-creditos="<?= htmlspecialchars($r->creditos_curso) ?>"
                                        data-organizador="<?= htmlspecialchars($r->organizador_curso) ?>"
                                        data-duracion="<?= htmlspecialchars($r->duracion_curso) ?>"
                                        data-pago="<?= htmlspecialchars($r->monto_pago ? 'S/ ' . $r->monto_pago : 'Gratuito') ?>"

                                        data-fechaini="<?= htmlspecialchars($r->fechini_curso) ?>"
                                        data-fechafin="<?= htmlspecialchars($r->fechfin_curso) ?>">
                                        <i class="fa-solid fa-certificate"></i> Generar
                                    </button>


                                <?php endif; ?>

                            </td>

                            <td class="actions-cell">

                                <!-- EDITAR -->
                                <i class="fa-solid fa-pen-to-square edit-icon"
                                    title="Editar inscripción"
                                    onclick="abrirEditar(<?= $r->id ?>)"></i>


                                <!-- ELIMINAR -->
                                <i class="fa-solid fa-trash trash-icon"
                                    title="Eliminar inscripción"
                                    onclick="abrirEliminar(<?= $r->id ?>)"></i>


                                <!-- EMAIL -->
                                <?php if ($correoVigente): ?>
                                    <i class="fa-solid fa-envelope email-icon"
                                        title="Enviar recordatorio por correo"
                                        onclick="solicitarEnvioCorreo(
            '<?= htmlspecialchars($r->correo_ins) ?>',
            '<?= htmlspecialchars($r->noms_ins) ?>',
            '<?= htmlspecialchars($curso->nom_curso) ?>',
            '<?= htmlspecialchars($curso->fechini_curso) ?>',
            '<?= htmlspecialchars($curso->hora_curso) ?>',
            '<?= htmlspecialchars($curso->lugar_curso) ?>'
        )"></i>
                                <?php endif; ?>


                                <!-- WHATSAPP (solo si NO es gratuito) -->
                                <?php if (!$esGratuito): ?>
                                    <i class="fa-brands fa-whatsapp whatsapp-icon"
                                        title="Enviar recordatorio de pago por WhatsApp"
                                        onclick="enviarWhatsApp(
               '<?= htmlspecialchars($r->telefono_ins) ?>',
               '<?= htmlspecialchars($r->noms_ins) ?>',
               '<?= htmlspecialchars($curso->nom_curso) ?>',
               '<?= number_format($curso->costo_curso, 2) ?>'
           )"></i>
                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php else: ?>
                        <!-- FILA EDITABLE: envolver en form para enviar directamente desde tabla -->
                        <form action="index.php?action=guardar" method="POST" enctype="multipart/form-data">
                            <tr>
                                <td><?= $r->id ?></td>
                                <td><?= htmlspecialchars($r->noms_ins) ?></td>
                                <td><?= htmlspecialchars($r->apaterno_ins) ?></td>
                                <td><?= htmlspecialchars($r->amaterno_ins) ?></td>
                                <td><?= htmlspecialchars($r->dni_ins) ?></td>
                                <td><?= htmlspecialchars($r->telefono_ins) ?></td>
                                <td><?= htmlspecialchars($r->correo_ins) ?></td>


                                <!-- Pago: checkbox para confirmar pago -->
                                <td class="pago">
                                    <?php if ($esGratuito): ?>
                                        <span class="estado ok">Gratuito</span>
                                    <?php else: ?>
                                        <label class="checkbox-pago">
                                            <input type="checkbox" name="pago" value="1">
                                            <span>Por confirmar</span>
                                        </label>
                                    <?php endif; ?>
                                </td>


                                <!-- Asistencia: mostrar checkboxes por sesión -->
                                <td class="asistencia">
                                    <div style="display:flex; gap:6px; align-items:center;">
                                        <?php for ($i = 1; $i <= $duracion; $i++): ?>
                                            <label class="checkbox-asistencia">
                                                <input type="checkbox" name="asis[<?= $i ?>]" value="1">
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                </td>

                                <!-- Certificado: input file activo -->
                                <td class="file_cer">

                                    <?php if ($curso->certificacion_curso === "no"): ?>

                                        <label class="custom-file-block uploadLabel" style="opacity:0.9; cursor:not-allowed;">
                                            <i class="fa fa-ban"></i>
                                            <span>Curso sin certificado</span>
                                            <input type="file" disabled>
                                        </label>

                                    <?php elseif (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado')): ?>

                                        <label class="custom-file-alert uploadLabel" style="opacity:0.8; cursor:not-allowed;">
                                            <i class="fa fa-circle-exclamation"></i>
                                            <span>Pago sin confirmar</span>
                                            <input type="file" disabled>
                                        </label>

                                    <?php else: ?>

                                        <label class="custom-file-upload uploadLabel">
                                            <i class="fa fa-upload"></i>
                                            <span class="uploadText">Subir certificado</span>
                                            <input type="file" name="certificado_archivo" accept=".pdf" class="archivoCert">
                                        </label>

                                        <!-- Botón generar -->
                                        <button
                                            class="btn-generar"
                                            onclick="abrirGenerar(this)"

                                            data-inscripcion="<?= $r->id ?>"
                                            data-curso-id="<?= $cursoSeleccionado ?>" 

                                            data-nombre="<?= htmlspecialchars($r->noms_ins . ' ' . $r->apaterno_ins . ' ' . $r->amaterno_ins) ?>"
                                            data-dni="<?= htmlspecialchars($r->dni_ins) ?>"

                                            data-curso="<?= htmlspecialchars($r->nombre_curso) ?>"
                                            data-tipo="<?= htmlspecialchars($r->nombre_tipocurso) ?>"
                                            data-modalidad="<?= htmlspecialchars($r->modalidad_curso) ?>"
                                            data-creditos="<?= htmlspecialchars($r->creditos_curso) ?>"
                                            data-organizador="<?= htmlspecialchars($r->organizador_curso) ?>"
                                            data-duracion="<?= htmlspecialchars($r->duracion_curso) ?>"
                                            data-pago="<?= htmlspecialchars($r->monto_pago ? 'S/ ' . $r->monto_pago : 'Gratuito') ?>"

                                            data-fechaini="<?= htmlspecialchars($r->fechini_curso) ?>"
                                            data-fechafin="<?= htmlspecialchars($r->fechfin_curso) ?>">
                                            <i class="fa-solid fa-certificate"></i> Generar
                                        </button>


                                    <?php endif; ?>

                                </td>


                                <!-- Acciones: botón Guardar y eliminar -->
                                <td class="actions-cell">
                                    <input type="hidden" name="inscripcion" value="<?= $r->id ?>">
                                    <input type="hidden" name="curso" value="<?= isset($_GET['curso']) ? intval($_GET['curso']) : $r->curso ?>">

                                    <!-- GUARDAR -->
                                    <button type="submit" class="action-button save-button">
                                        <i class="fa-solid fa-floppy-disk"></i> Guardar
                                    </button>

                                    <!-- ELIMINAR -->
                                    <i class="fa-solid fa-trash trash-icon"
                                        title="Eliminar inscripción"
                                        onclick="abrirEliminar(<?= $r->id ?>)"></i>

                                    <!-- EMAIL (solo si está vigente) -->
                                    <?php if ($correoVigente): ?>
                                        <i class="fa-solid fa-envelope email-icon"
                                            title="Enviar recordatorio por correo"
                                            onclick="solicitarEnvioCorreo(
                '<?= htmlspecialchars($r->correo_ins) ?>',
                '<?= htmlspecialchars($r->noms_ins) ?>',
                '<?= htmlspecialchars($curso->nom_curso) ?>',
                '<?= htmlspecialchars($curso->fechini_curso) ?>',
                '<?= htmlspecialchars($curso->hora_curso) ?>',
                '<?= htmlspecialchars($curso->lugar_curso) ?>'
            )"></i>
                                    <?php endif; ?>

                                    <!-- WHATSAPP (solo si NO es gratuito) -->
                                    <?php if (!$esGratuito): ?>
                                        <i class="fa-brands fa-whatsapp whatsapp-icon"
                                            title="Enviar recordatorio por WhatsApp"
                                            onclick="enviarWhatsApp(
                '<?= htmlspecialchars($r->telefono_ins) ?>',
                '<?= htmlspecialchars($r->noms_ins) ?>',
                '<?= htmlspecialchars($curso->nom_curso) ?>',
                '<?= number_format($curso->costo_curso, 2) ?>'
            )"></i>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        </form>
                    <?php endif; ?>

                    <!-- MODAL EDITAR (por cada registro) -->
                    <div class="modal-editar" id="modalEditar-<?= $r->id ?>" style="display:none;">
                        <div class="modal-box">
                            <h3>Editar Inscripción #<?= $r->id ?></h3>

                            <form action="index.php?action=guardar" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="inscripcion" value="<?= $r->id ?>">
                                <input type="hidden" name="curso" value="<?= isset($_GET['curso']) ? intval($_GET['curso']) : $r->curso ?>">

                                <!-- Checkbox de pago como toggle -->
                                <div class="modal-row">
                                    <label>Estado del Pago</label>

                                    <?php if (!empty($esGratuito)): ?>
                                        <label class="checkbox-toggle disabled">
                                            <input type="checkbox" disabled>
                                            <span class="toggle-text">Curso gratuito</span>
                                        </label>
                                    <?php else: ?>
                                        <label class="checkbox-toggle">
                                            <input type="checkbox"
                                                id="pagoCheck-<?= $r->id ?>"
                                                name="pago"
                                                value="1"
                                                <?= ($pagoRow && $pagoRow['estado_pago'] === 'confirmado') ? 'checked' : '' ?>>
                                            <span class="toggle-slider">
                                                <span class="toggle-icon">✕</span>
                                                <span class="toggle-icon-check">✓</span>
                                            </span>
                                            <span class="toggle-text">
                                                <?= ($pagoRow && $pagoRow['estado_pago'] === 'confirmado') ? 'Confirmado' : 'Pendiente' ?>
                                            </span>
                                        </label>
                                    <?php endif; ?>
                                </div>


                                <!-- Checkboxes de sesiones como tarjetas -->
                                <div class="modal-row">
                                    <label>Asistencia (seleccione las sesiones asistidas)</label>
                                    <div class="asis-box">
                                        <?php for ($i = 1; $i <= $duracion; $i++):
                                            $checked = ($asisFlag === 1) ? 'checked' : '';
                                        ?>
                                            <label class="checkbox-card">
                                                <input type="checkbox" name="asis[<?= $i ?>]" value="1" <?= $checked ?>>
                                                <div class="session-card">
                                                    <span class="session-number"><?= $i ?></span>
                                                    <span class="session-label">Sesión <?= $i ?></span>
                                                    <div class="check-icon">
                                                        <i class="fas fa-check"></i>
                                                    </div>
                                                </div>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <!-- Área de subida de archivos -->
                                <div class="modal-row">
                                    <label>Certificado (PDF)</label>

                                    <?php if ($curso->certificacion_curso == 0): ?>

                                        <div class="input-file-modern disabled-field curso-no-cert"
                                            id="certArea-<?= $r->id ?>">
                                            <div class="upload-icon"><i class="fas fa-ban"></i></div>
                                            <span class="upload-text">Curso sin certificado</span>
                                            <div class="file-hint">No se permite subir certificados</div>
                                            <input type="file" disabled>
                                        </div>

                                    <?php else: ?>

                                        <!-- Si llega aquí, el curso sí tiene certificado -->
                                        <div class="input-file-modern 
        <?= (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado')) ? 'disabled-field' : '' ?>"
                                            id="certArea-<?= $r->id ?>">

                                            <div class="upload-icon">
                                                <i class="fas <?= (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado'))
                                                                    ? 'fa-circle-exclamation' : 'fa-cloud-upload-alt' ?>"></i>
                                            </div>

                                            <span class="upload-text">
                                                <?= (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado'))
                                                    ? 'Pago sin confirmar' : 'Subir certificado' ?>
                                            </span>

                                            <div class="file-hint">
                                                <?= (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado'))
                                                    ? 'Confirme el pago para habilitar la subida'
                                                    : 'Arrastra o haz clic para subir archivo PDF (máx. 5MB)' ?>
                                            </div>

                                            <input type="file"
                                                name="certificado_archivo"
                                                accept=".pdf"
                                                <?= (!$esGratuito && (!$tienePago || $pagoRow['estado_pago'] !== 'confirmado'))
                                                    ? 'disabled' : '' ?>>
                                        </div>
                                    <?php endif; ?>

                                </div>


                                <!-- Botones de acción -->
                                <div class="modal-actions">
                                    <button type="submit" class="btn guardar">
                                        <i class="fas fa-save" style="margin-right: 8px;"></i>
                                        Guardar cambios
                                    </button>
                                    <button type="button" class="btn cancelar" onclick="cerrarEditar(<?= $r->id ?>)">
                                        Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- MODAL ELIMINAR INSCRIPCIÓN (manténlo igual) -->
                    <div class="confirm-overlay" id="confirmEliminar-<?= $r->id; ?>" onclick="cerrarOutside(event, <?= $r->id; ?>)">
                        <div class="confirm-box">
                            <form action="index.php?action=inscripcion" method="POST">
                                <h3>Eliminar Usuario</h3>
                                <p>¿Desea eliminar el registro?</p>

                                <input type="hidden" name="id_inscripcion" value="<?= $r->id; ?>">
                                <input type="hidden" name="actions" value="3">
                                <input type="hidden" name="curso_actual" value="<?= isset($_GET['curso']) ? intval($_GET['curso']) : '' ?>">

                                <div class="confirm-actions">
                                    <button type="submit" class="btn confirmar">Aceptar</button>
                                    <button type="button" class="btn cancelar" onclick="document.getElementById('confirmEliminar-<?= $r->id; ?>').style.display='none'">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- MODAL CONFIRMAR ENVÍO DE CORREO -->
                    <div class="confirm-overlay" id="confirmCorreo" onclick="cerrarCorreoOutside(event)">
                        <div class="confirm-box">
                            <h3>Enviar correo</h3>
                            <p>¿Desea enviar el recordatorio por correo electrónico?</p>

                            <div class="confirm-actions">
                                <button class="btn confirmar" id="btnEnviarCorreo" onclick="confirmarEnvioCorreo()">
                                    <span class="btn-text">Enviar</span>
                                    <span class="btn-loader" style="display:none;">
                                        <i class="fa fa-spinner fa-spin"></i> Enviando...
                                    </span>
                                </button>

                                <button class="btn cancelar" onclick="cancelarCorreo()">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>



                <?php endforeach; ?>

            </tbody>
        </table>

        <!-- MODAL VER PDF -->
        <div id="modalPDF" class="pdf-overlay" style="display:none;">
            <div class="pdf-box">
                <span class="close-pdf" onclick="cerrarPDF()">&times;</span>
                <iframe id="visorPDF" src="" frameborder="0" style="width:100%;height:80vh;"></iframe>
            </div>
        </div>

        <!-- Modal global generar certificado -->
        <div id="modalGenerarCert" class="modal-editar-cer" style="display:none;">
            <div class="modal-box-cer">
                <h3 id="modalGenerarTitulo">Generar certificado</h3>

                <form id="formGenerarCert" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="generar_certificado">
                    <input type="hidden" name="inscripcion" id="g_inscripcion" value="">
                    <input type="hidden" name="cursoId" id="g_idcurso" value="">

                    <div class="info-grid">
                        <div class="info-section-title">Datos del Certificado</div>

                        <div class="modal-row-compact">
                            <label>Nombre inscrito</label>
                            <input type="text" id="g_nombre_inscrito" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>DNI</label>
                            <input type="text" id="g_dni_inscrito" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Curso</label>
                            <input type="text" id="g_curso_nombre" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Tipo de curso</label>
                            <input type="text" id="g_tipo_curso" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Modalidad</label>
                            <input type="text" id="g_curso_modalidad" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Créditos</label>
                            <input type="text" id="g_curso_creditos" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Duración</label>
                            <input type="text" id="g_duracion" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Organizador</label>
                            <input type="text" id="g_organizador" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Fecha inicio</label>
                            <input type="date" id="g_fecha_inicio" readonly>
                        </div>

                        <div class="modal-row-compact">
                            <label>Fecha fin</label>
                            <input type="date" id="g_fecha_fin" readonly>
                        </div>



                        <div class="modal-row-compact">
                            <label>Fecha de emisión</label>
                            <input type="date" id="g_fecha_emision"
                                value="<?= date('Y-m-d') ?>"
                                onchange="actualizarPrevisualizacion()">
                        </div>
                    </div>


                    <div class="modal-row">
                        <label>Plantilla</label>
                        <select name="plantilla" id="g_plantilla" onchange="actualizarPrevisualizacion()">
                            <option value="1">IESTP AACD</option>
                            <option value="2">IESTP + Coorganizador</option>
                            <option value="3">Editable</option>
                        </select>
                    </div>


                    <div class="modal-row">
                        <label>Previsualización</label>
                        <iframe
                            id="iframeCertificado"
                            src=""
                            style="width:100%; height:700px; border:1px solid #ddd;">
                        </iframe>
                    </div>


                    <div class="config-group" id="configGroup" style="display:none;">
                        <h4>Opciones Adicionales del Certificado</h4>

                        <div class="input-file-control" id="inputFileControl" style="display:none;">
                            <label for="g_logo2_hidden">Logo del coorganizador</label>

                            <div class="file-upload-wrapper">
                                <input type="file"
                                    id="g_logo2_hidden"
                                    name="logo"
                                    accept="image/png,image/jpeg"
                                    onchange="displayFileName(this); actualizarPrevisualizacion()">


                                <label for="g_logo2_hidden" class="file-upload-button">
                                    Seleccionar archivo...
                                </label>

                                <div class="file-name-display" id="g_logo2_name">
                                    Ningún archivo seleccionado
                                </div>
                            </div>
                        </div>

                        <div class="checkbox-list">
                            <label class="toggle-switch">
                                <span class="toggle-switch-label">Mostrar Fecha</span>
                                <input type="checkbox"
                                    id="mostrar_fecha_ini_fin"
                                    name="mostrar_fecha"
                                    value="1"
                                    checked>
                                <span class="switch-slider"></span>
                            </label>

                            <label class="toggle-switch">
                                <span class="toggle-switch-label">Mostrar créditos</span>
                                <input type="checkbox"
                                    id="mostrar_creditos"
                                    name="mostrar_creditos"
                                    value="1"
                                    checked>
                                <span class="switch-slider"></span>
                            </label>

                            <label class="toggle-switch">
                                <span class="toggle-switch-label">Mostrar Modalidad</span>
                                <input type="checkbox"
                                    id="mostrar_modalidad"
                                    name="mostrar_modalidad"
                                    value="1"
                                    checked>
                                <span class="switch-slider"></span>
                            </label>

                            <label class="toggle-switch">
                                <span class="toggle-switch-label">Mostrar Duración</span>
                                <input type="checkbox"
                                    id="mostrar_duracion"
                                    name="mostrar_duracion"
                                    value="1"
                                    checked>
                                <span class="switch-slider"></span>
                            </label>

                            <label class="toggle-switch">
                                <span class="toggle-switch-label">Mostrar Organizador</span>
                                <input type="checkbox"
                                    id="mostrar_organizador"
                                    name="mostrar_organizador"
                                    value="1"
                                    checked>
                                <span class="switch-slider"></span>
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="nombre" id="g_nombre">
                    <input type="hidden" name="dni" id="g_dni">
                    <input type="hidden" name="tipo" id="g_tipo">
                    <input type="hidden" name="modalidad" id="g_modalidad">
                    <input type="hidden" name="creditos" id="g_creditos">
                    <input type="hidden" name="fechaini" id="g_fechaini">
                    <input type="hidden" name="fechafin" id="g_fechafin">
                    <input type="hidden" name="fecha" id="g_fecha">
                    <input type="hidden" name="duracion" id="g_duracion_hidden">
                    <input type="hidden" name="organizador" id="g_organizador_hidden">
                    <input type="hidden" name="curso" id="g_curso_hidden">
                    <input type="hidden" name="plantilla" id="g_plantilla_hidden" value="1">



                    <div class="modal-actions">
                        <button type="button" class="btn guardar" onclick="generarYGuardarCertificado()">
                            <i class="fa-solid fa-certificate"></i> Generar y Guardar
                        </button>
                        <button type="button" class="btn cancelar" onclick="cerrarGenerar()">Cancelar</button>
                    </div>
                </form>
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        document
                            .querySelectorAll(
                                "#mostrar_fecha_ini_fin, #mostrar_creditos, #mostrar_modalidad, #mostrar_duracion, #mostrar_organizador"
                            )
                            .forEach(cb => {
                                cb.addEventListener("change", actualizarPrevisualizacion);
                            });
                    });
                </script>

            </div>
        </div>
        <!-- Modal de Confirmación para Generar y Guardar Certificado -->
        <div id="confirmGenerarCert" class="confirm-overlay" style="display:none;">
            <div class="confirm-box">
                <h3>Confirmar Generación de Certificado</h3>
                <p>¿Está seguro de que desea generar y guardar el certificado?</p>
                <div class="confirm-actions">
                    <button type="button" class="btn confirmar" onclick="confirmarGenerarCert()">Sí, generar y guardar</button>
                    <button type="button" class="btn cancelar" onclick="cerrarConfirmacionGenerar()">Cancelar</button>
                </div>
            </div>
        </div>

    </div>

    <!-- Toast de notificación -->
    <div id="toast" class="toast"></div>

    <script>
document.getElementById('certForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('generar_certificado.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.ok) {
            // Usar showToast existente
            showToast('Certificado generado correctamente!');
            // Opcional: abrir PDF en nueva pestaña
            window.open('../uploads/certificados/' + data.archivo, '_blank');
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    })
    .catch(err => {
        showToast('Error inesperado: ' + err.message, 'error');
    });
});
</script>


    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById("toast");
            toast.textContent = message;

            if (type === 'error') {
                toast.style.backgroundColor = '#f44336';
                toast.style.color = '#ffffff';
            } else {
                toast.style.backgroundColor = '';
                toast.style.color = '';
            }

            toast.classList.add("show");
            setTimeout(() => toast.classList.remove("show"), 4000);
        }
    </script>

    <script>
        function displayFileName(input) {
            const display = document.getElementById('g_logo2_name');
            if (input.files.length > 0) {
                // Muestra el nombre del primer archivo
                display.textContent = input.files[0].name;
                display.style.color = '#333';
                display.style.fontStyle = 'normal';
            } else {
                // Vuelve al estado predeterminado
                display.textContent = 'Ningún archivo seleccionado';
                display.style.color = '#555';
                display.style.fontStyle = 'italic';
            }
        }

        // Inicialización: Renombrar el ID del input original para que funcione el JS/CSS
        document.getElementById('g_logo2').id = 'g_logo2_hidden';
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            let url = new URL(window.location);

            if (<?= isset($_GET['msg']) ? 'true' : 'false' ?>) {
                const msgMap = {
                    'editado': 'Inscripción actualizada',
                    'eliminado': 'Inscripción eliminada',
                    'guardado': 'Cambios guardados'
                };
                showToast(msgMap["<?= $_GET['msg'] ?? '' ?>"] || "Cambios guardados");
                url.searchParams.delete('msg');
            }

            if (<?= isset($_GET['error']) ? 'true' : 'false' ?>) {
                const errorMap = {
                    'no_eliminar_pagos': 'No puedes eliminar esta inscripción porque tiene pagos registrados.',
                    'inscripcion_no_encontrada': 'Inscripción no encontrada'
                };
                showToast(errorMap["<?= $_GET['error'] ?? '' ?>"] || "No se pudo realizar esta acción.", 'error');
                url.searchParams.delete('error');
            }

            window.history.replaceState({}, document.title, url);
        });
    </script>

</section>

<div id="toastAlert" class="toast-alert">Alerta</div>

<script src="assets/js/inscripcion.js"></script>

<!-- JS adicional para abrir modal editar y ver pdf -->
<script>
    function abrirEditar(id) {
        const el = document.getElementById('modalEditar-' + id);
        if (el) el.style.display = 'flex';
    }

    function cerrarEditar(id) {
        const el = document.getElementById('modalEditar-' + id);
        if (el) el.style.display = 'none';
    }

    function verPDF(filename) {
        if (!filename) return alert('Archivo no disponible');
        const modal = document.getElementById('modalPDF');
        const iframe = document.getElementById('visorPDF');
        iframe.src = 'uploads/certificados/' + encodeURIComponent(filename);
        modal.style.display = 'flex';
    }

    function cerrarPDF() {
        const modal = document.getElementById('modalPDF');
        const iframe = document.getElementById('visorPDF');
        iframe.src = '';
        modal.style.display = 'none';
    }

    // cerrar modal si clic fuera
    function cerrarOutside(ev, id) {
        const box = document.querySelector('#confirmEliminar-' + id + ' .confirm-box');
        if (ev.target === document.getElementById('confirmEliminar-' + id)) {
            document.getElementById('confirmEliminar-' + id).style.display = 'none';
        }
    }
</script>

<script>
    // Variable global temporal
    let datosCorreo = {
        correo: '',
        nombre: '',
        curso: ''
    };

    function solicitarEnvioCorreo(email, nombre, curso, fecha, hora, lugar) {
        datosCorreo = {
            correo: email,
            nombre: nombre,
            curso: curso,
            fecha: fecha,
            hora: hora,
            lugar: lugar
        };

        // Mostrar modal de confirmación
        document.getElementById('confirmCorreo').style.display = 'flex';
    }

    function cancelarCorreo() {
        document.getElementById('confirmCorreo').style.display = 'none';

        // Limpiar datos (opcional pero recomendado)
        datosCorreo = {
            correo: '',
            nombre: '',
            curso: ''
        };
    }
</script>


<script>
    function confirmarEnvioCorreo() {

        const btn = document.getElementById('btnEnviarCorreo');
        const text = btn.querySelector('.btn-text');
        const loader = btn.querySelector('.btn-loader');

        // activar loading
        btn.disabled = true;
        text.style.display = 'none';
        loader.style.display = 'flex';

        const baseUrl = "https://script.google.com/macros/s/AKfycbyT-YrA2NBFDtSAQDdSqgBT8mtEAl8D22UFWsrMuhjSyFA6vMnj5hdZDwer8qybz2Lg/exec";

        const url =
            baseUrl +
            "?email=" + encodeURIComponent(datosCorreo.correo) +
            "&nombre=" + encodeURIComponent(datosCorreo.nombre) +
            "&curso=" + encodeURIComponent(datosCorreo.curso) +
            "&fecha=" + encodeURIComponent(datosCorreo.fecha) +
            "&hora=" + encodeURIComponent(datosCorreo.hora) +
            "&lugar=" + encodeURIComponent(datosCorreo.lugar);


        fetch(url, {
                method: 'GET',
                mode: 'no-cors'
            })
            .then(() => {
                cancelarCorreo();
                showToast("Correo enviado correctamente");
            })
            .catch(() => {
                showToastAlert("Error al enviar el correo", "error");
            })
            .finally(() => {
                // restaurar botón
                btn.disabled = false;
                text.style.display = 'inline';
                loader.style.display = 'none';
            });
    }
</script>
<script>
    function enviarWhatsApp(telefono, nombre, curso, costo) {
        telefono = telefono.replace(/\D/g, '');

        const mensaje = encodeURIComponent(
            `*Estimado/a ${nombre}*\n\n` +
            `Se le recuerda que tiene un pago pendiente para la capacitación:\n` +
            `${curso}\n\n` +
            `*Monto pendiente:*\n` +
            `S/ ${costo}\n\n` +
            `*Recordatorio importante:*\n` +
            `Para confirmar su inscripción, por favor realice el pago correspondiente.\n\n` +
            `Quedamos atentos a cualquier consulta.\n\n` +
            `— *Departamento de Formación Continua*`
        );

        const url = `https://wa.me/51${telefono}?text=${mensaje}`;
        window.open(url, '_blank');
    }
</script>