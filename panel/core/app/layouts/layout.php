<?php

require_once __DIR__ . "/../../controller/Security.php";

Security::init();
Security::validateSession();

if (isset($_SESSION["userid"])) {
    $user = UsuarioData::verid($_SESSION["userid"]);

    // Protección por roles (solo Admin puede acceder a "usuario" y "reportes")
    $vistaActual = $_GET["view"] ?? "index";

    $esAdmin = ($user->nivel == 1);

    if (($vistaActual === "usuario" || $vistaActual === "reportes") && !$esAdmin) {
        header("Location: index.php");
        exit;
    }
?>

    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SICAP - AACD</title>
        <link rel="icon" href="assets/images/logo.ico">
        <link rel="stylesheet" href="assets/css/principal.css?v=3">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>

    <body>

        <div class="container">
            <!-- SIDEBAR -->
            <aside class="sidebar no-print" id="sidebar">
                <div>
                    <div class="head-sidebar">
                        <div class="menu-option">
                            <button id="toggle-btn" class="toggle-btn">
                                <img src="assets/images/icon_menu.png" alt="menu">
                            </button>
                        </div>
                        <div class="logo-section">
                            <img src="assets/images/logo_b.png" alt="Logo IESTP AACD" class="logo">
                        </div>
                    </div>

                    <nav class="menu">

                        <!-- Siempre visible para todos -->
                        <a href="index" class="menu-item">
                            <img src="assets/images/icon_dashboard.png" alt=""> <span>Dashboard</span>
                        </a>

                        <!-- SOLO ADMIN (nivel 1) -->
                        <?php if ($user->nivel == 1): ?>
                            <a href="usuario" class="menu-item">
                                <img src="assets/images/icon_users.png" alt=""> <span>Usuarios</span>
                            </a>
                        <?php endif; ?>

                        <!-- Visible para Admin (1) y Colaborador (2) -->
                        <a href="cursos" class="menu-item">
                            <img src="assets/images/icon_courses.png" alt=""> <span>Capacitaciones</span>
                        </a>

                        <a href="inscripciones" class="menu-item">
                            <img src="assets/images/icon_list.png" alt=""> <span>Inscripciones</span>
                        </a>

                        <!-- SOLO ADMIN (nivel 1) -->
                        <?php if ($user->nivel == 1): ?>
                            <a href="reportes" class="menu-item">
                                <img src="assets/images/icon_report.png" alt=""> <span>Reportes</span>
                            </a>
                        <?php endif; ?>

                    </nav>

                </div>
                <div class="user-section">
                    <div class="user">
                        <img src="<?= (!empty($user->empleado_foto) &&
                                        $user->empleado_foto !== "\r" &&
                                        $user->empleado_foto !== "\n" &&
                                        $user->empleado_foto !== "\\r")
                                        ? $user->empleado_foto
                                        : 'assets/images/user_sample.png' ?>"
                            alt="User" class="user-img">


                        <div class="user-info">
                            <h4><?= htmlspecialchars($user->usuario ?: $user->usuario) ?></h4>
                            <p><?= $user->nivel == 1 ? "Administrador" : "Colaborador" ?></p>
                        </div>
                    </div>
                    <a href="#" class="logout-btn" id="logoutSidebar">
                        <img src="assets/images/icon_logout.png" alt="logout">
                    </a>
                </div>
            </aside>

            <!-- MAIN CONTENT -->
            <main class="main">

                <header class="header">
                    <div class="header-left">
                        <h2>ÁREA DE FORMACIÓN CONTINUA IESTP “AACD”</h2>
                        <p>Optimiza la gestión de capacitación y certificación</p>
                    </div>

                    <div class="header-right no-print">
                        <div class="user-header" id="userHeader">
                            <img src="<?= (!empty($user->empleado_foto) &&
                                            $user->empleado_foto !== "\r" &&
                                            $user->empleado_foto !== "\n" &&
                                            $user->empleado_foto !== "\\r")
                                            ? $user->empleado_foto
                                            : 'assets/images/user_sample.png' ?>"
                                alt="User" class="user-img">
                            <div class="header-user-info">
                                <span class="header-user-name"><?= htmlspecialchars($user->emp_nombre ?: $user->usuario) ?></span>
                                <span class="header-user-role"><?= $user->nivel == 1 ? "Administrador" : "Colaborador" ?></span>
                            </div>
                            <button class="header-menu-btn" id="headerMenuBtn" aria-label="Abrir menú usuario">
                                <img src="assets/images/icon_dots.png" alt="menu">
                            </button>
                        </div>

                        <div class="header-user-dropdown" id="userDropdown" aria-hidden="true">
                            <a href="#" id="logoutLink">
                                <img src="assets/images/icon_logout_b.png" alt=""> Cerrar sesión
                            </a>
                        </div>
                    </div>
                </header>

                <section class="dashboard">
                    <?php
                    View::load("index");
                    ?>
                </section>

            </main>
        </div>

        <!-- ===== TOAST DE BIENVENIDA ===== -->
        <?php if (!isset($_SESSION["bienvenida"])): ?>
            <div id="toastBienvenida" class="toast-bienvenida">
                <div class="toast-icon">
                    <img src="assets/images/icon-check-green.png" alt="ok">
                </div>
                <span>¡Bienvenido(a), <?= htmlspecialchars($user->usuario) ?>!</span>
            </div>
            <?php $_SESSION["bienvenida"] = true; ?>
        <?php endif; ?>

        <!-- ===== MODAL DE CONFIRMACIÓN DE CIERRE DE SESIÓN ===== -->
        <div id="logoutModal" class="logout-modal">
            <div class="logout-modal-content">
                <div class="logout-icon">
                    <span>!</span>
                </div>
                <h2>Cerrar Sesión</h2>
                <p>¿Desea cerrar sesión?</p>

                <div class="logout-buttons">
                    <button id="confirmLogout" class="btn confirmar">Aceptar</button>
                    <button id="cancelLogout" class="btn cancelar">Cancelar</button>
                </div>
            </div>
        </div>

        <script src="assets/js/principal.js"></script>
    </body>

    </html>
<?php } else { ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar Sesión - SICAP</title>
        <link rel="icon" href="assets/images/logo.ico">
        <link rel="stylesheet" href="assets/css/estilologin.css?v=3">
        <!-- Font Awesome CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <!-- FONTS -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>

    <body>
        <main class="login-container">
            <section class="login-content">
                <!-- ===== LOGIN BOX ===== -->
                <div class="login-box">
                    <div class="logo-area">
                        <img src="assets/images/logo_n.png" alt="Logo IESTP">
                        <div class="logo-text">
                            <h4>ÁREA DE FORMACIÓN CONTINUA</h4>
                        </div>
                    </div>

                    <h2>Ingresa a tu cuenta</h2>
                    <p class="subtitle">Ingresa tus credenciales para iniciar sesión</p>
                    <form action="index.php?action=acceso" method="POST">
                        <label for="usuario">Usuario</label>
                        <div class="input-group">
                            <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario" required>
                            <span class="icon"><i class="fas fa-user"></i></span>
                        </div>

                        <label for="password">Contraseña</label>
                        <div class="input-group-edit">
                            <input type="password" id="password" name="password" placeholder="Ingrese su contraseña" required>
                            <span class="icon eye" id="togglePassword">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit">INICIAR SESIÓN</button>

                        <!-- Popup de error -->
                        <div id="popup-error" class="popup-error">
                            <div class="popup-content">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <p>Usuario o contraseña incorrectos</p>
                            </div>
                        </div>
                    </form>

                </div>
            </section>
            <section>
                <div class="imagen-box">
                    <video autoplay muted loop class="video-background">
                        <source src="../../../assets/video/video.mp4" type="video/mp4">
                        Tu navegador no soporta videos HTML5.
                    </video>

                    <div class="overlay">
                        <h2>¡Hola,<br><span>bienvenido!</span></h2>
                        <div class="subbox">SISTEMA DE CAPACITACIÓN DEL IESTP “AACD”</div>
                        <p>Optimiza la gestión de capacitación y certificación interna con procesos claros, centralizados y efectivos.</p>
                    </div>
                </div>

            </section>
        </main>
        <script src="assets/js/login.js"></script>


    </body>

    </html>

<?php
}
?>