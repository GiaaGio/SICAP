<?php

// Cursos recientes
$cursosRecientes = DashboardData::cursosRecientes();

foreach ($cursosRecientes as &$c) {
    $cursoObj = CursoData::verid($c['id']);
    $cursoObj = CursoData::actualizarEstadoAutomatico($cursoObj);
    $c['estado_curso'] = $cursoObj->estado_curso;
}

// Destruir la variable de referencia para que el siguiente foreach no se confunda
unset($c);


// Capacitaciones con incremento
$totalCursos = DashboardData::totalCursosVigentes();
$cursosHoy   = DashboardData::cursosCreadosHoy();
$cursosAyer  = DashboardData::cursosCreadosAyer();
$incCursos   = DashboardData::incrementoCursos($cursosHoy, $cursosAyer);

// Inscripciones con incremento
$totalIns     = DashboardData::totalInscripciones();
$insHoy = DashboardData::totalInscripcionesHoy();
$insAyer = DashboardData::totalInscripcionesAyer();
$incIns  = DashboardData::incrementoInscripciones($insHoy, $insAyer);

// Totales sin incremento
$totalUsuarios = DashboardData::totalUsuarios();
$resultado = DashboardData::totalRecaudacion();
$totalRecaudacion = $resultado['total'];
$mesActual = $resultado['mes'];

//Usuarios recientes
$ultimosUsuarios = UsuarioData::ultimosUsuarios(3);

$anio = date("Y");
$recaudacionMeses = DashboardData::recaudacionPorMes($anio);

// Generamos arrays para JS
$labels = [];
$montos = [];

$mesesNombre = [
    1 => "Enero",
    2 => "Febrero",
    3 => "Marzo",
    4 => "Abril",
    5 => "Mayo",
    6 => "Junio",
    7 => "Julio",
    8 => "Agosto",
    9 => "Septiembre",
    10 => "Octubre",
    11 => "Noviembre",
    12 => "Diciembre"
];

foreach ($recaudacionMeses as $fila) {
    $labels[] = $mesesNombre[$fila["mes"]];
    $montos[] = floatval($fila["total"]);
}
?>



<link rel="stylesheet" href="assets/css/dashboard.css?v=2">

<h1>Dashboard</h1>
<p class="subtitle">SIS - CAPACITACIÓN</p>

<div class="stats">

    <!-- CAPACITACIONES (con incremento) -->
    <div class="card">
        <div class="card-imagen">
            <img src="assets/images/icon_courses.png" alt="">
        </div>
        <div>
            <p>Capacitaciones</p>
            <h2><?= $totalCursos ?><?= $incCursos ?></h2>
        </div>
    </div>

    <!-- INSCRIPCIONES (con incremento) -->
    <div class="card">
        <div class="card-imagen">
            <img src="assets/images/icon_list.png" alt="">
        </div>
        <div>
            <p>Inscripciones</p>
            <h2>
                <?= $totalIns ?><?= $incIns ?>
            </h2>
        </div>
    </div>

    <!-- USUARIOS (sin incremento) -->
    <div class="card">
        <div class="card-imagen">
            <img src="assets/images/icon_users.png" alt="">
        </div>
        <div>
            <p>Usuarios</p>
            <h2><?= $totalUsuarios ?></h2>
        </div>
    </div>

    <!-- RECAUDACIÓN (por mes) -->
    <div class="card">
        <div class="card-imagen">
            <img src="assets/images/icon_money.png" alt="">
        </div>
        <div>
            <p>Recaudación</p>
            <h2>S/ <?= number_format($totalRecaudacion, 2) ?> <?= $mesActual ?></h2>
        </div>
    </div>


</div>



<div class="content-grid">
    <!-- Lista de capacitaciones -->
    <div class="box">
        <h3>Capacitaciones recientes</h3>

        <?php if (empty($cursosRecientes)): ?>

            <div class="no-cursos">
                <img src="assets/images/empty_cursos.png" alt="Sin capacitaciones">
                <p class="titulo">Sin Datos Disponibles</p>
                <p class="subtitulo">Registra una nueva capacitación</p>
            </div>

        <?php else: ?>

            <div class="capacitacion-list">

                <?php foreach ($cursosRecientes as $c): ?>
                    <div class="capacitacion-item">

                        <!-- Imagen -->
                        <img src="<?= $c['foto_curso'] ?: 'assets/images/curso_sample.jpg' ?>"
                            alt="Curso" class="capacitacion-img">

                        <div class="capacitacion-info">

                            <!-- Nombre -->
                            <h4><?= htmlspecialchars($c['nom_curso']) ?></h4>

                            <!-- Número de inscripciones -->
                            <p>Inscripciones: <?= $c['total_inscripciones'] ?></p>

                            <!-- Modalidad -->
                            <span class="badge <?= $c['modalidad_curso'] ?>">
                                <?= strtoupper($c['modalidad_curso']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </div>


    <div class="right-box">
        <!-- Gráfica -->
        <div class="box">
            <h3>Gráfica de recaudación por mes - 2025</h3>
            <canvas id="chartRecaudacion"></canvas>
        </div>

        <!-- Usuarios del sistema -->
        <div class="box full">
            <h3>Usuarios del sistema</h3>

            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th></th>
                        <th>Usuario</th>
                        <th>Nombre Completo</th>
                        <th>Rol</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($ultimosUsuarios as $u): ?>
                        <tr>
                            <td>
                                <img src="<?=
                                            (!empty($u['empleado_foto']) &&
                                                $u['empleado_foto'] !== "\r" &&
                                                $u['empleado_foto'] !== "\n" &&
                                                $u['empleado_foto'] !== "\\r")
                                                ? $u['empleado_foto']
                                                : 'assets/images/user_sample.png'
                                            ?>" class="user-avatar-tabla">
                            </td>

                            <td><?= htmlspecialchars($u['usuario']) ?></td>

                            <td><?= htmlspecialchars($u['emp_nombre'] ?: 'Sin asignar') ?></td>

                            <td><?= $u['nivel'] == 1 ? 'Administrador' : 'Colaborador' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>


    </div>
</div>
<script>
    const meses = <?= json_encode($labels) ?>;
    const montos = <?= json_encode($montos) ?>;
</script>

<script src="assets/js/dashboard.js"></script>