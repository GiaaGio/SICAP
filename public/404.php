<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO BÁSICO -->
    <title>Certificados | IESTP Andrés Avelino Cáceres Dorregaray</title>
    <meta name="description" content="Inscríbete en cursos, seminarios y capacitaciones del IESTP Andrés Avelino Cáceres Dorregaray. Certificaciones para estudiantes, docentes y público en general.">
    <meta name="keywords" content="capacitaciones, cursos, seminarios, certificados, IESTP AACD, instituto, educación técnica, formación profesional">
    <meta name="author" content="IESTP Andrés Avelino Cáceres Dorregaray">

    <!-- SEO TÉCNICO -->
    <meta name="robots" content="index, follow">
    <meta name="language" content="es">
    <meta name="distribution" content="global">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- ICONO -->
    <link rel="icon" href="assets/images/logo.ico">

    <!-- FUENTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@100..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/home.css">
</head>


<body>
    <?php require_once "partials/header.php"; ?>
    <div class="web404-container">
        <img src="assets/images/404.svg" class="web404-img">

        <h2>¡Oh no! Esta página no existe</h2>
        <p>Puede que el contenido haya sido movido o el enlace esté mal escrito.</p>

        <a href="index.php" class="btn-web-volver">Ir al inicio</a>
    </div>

    <style>
        .web404-container {
            text-align: center;
            padding: 120px 20px;
            background-color: #fff;
        }

        .web404-img {
            width: 350px;
            animation: float404 3s infinite ease-in-out;
        }

        .web404-container h2 {
            font-size: 32px;
            margin-top: 20px;
            color: #333;
        }

        .web404-container p {
            margin: 10px auto 20px;
            max-width: 400px;
            color: #666;
        }

        .btn-web-volver {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #0B132B, #0F3460);
            color: #fff;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s ease;
            font-size: 16px;
        }

        .btn-web-volver:hover {
            transform: translateX(-3px);
            background: linear-gradient(135deg, #0F3460, #0B132B);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15);
        }

        @keyframes float404 {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>



</body>

<?php require_once "partials/footer.php"; ?>


</html>