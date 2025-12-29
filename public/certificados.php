<?php
define('SECRET_KEY', 'MI_CLAVE_SECRETA_ALEATORIA_123!'); // clave secreta para HMAC

function generarUrlSegura($dni)
{
    $hash = hash_hmac('sha256', $dni, SECRET_KEY);
    return "certificado_detalle.php?dni=$dni&hash=$hash";
}
?>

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
    <?php require_once "partials/banner.php"; ?>

    <section class="certificates-section">
        <div class="container">
            <h2 class="certificates-title">Certificados</h2>
            <p class="certificates-description">
                Para iniciar el proceso de visualización y descarga de certificados de sus capacitaciones, debe ingresar su número
                de documento (sin espacios, puntos ni comas) y luego dar clic en el botón “BUSCAR CERTIFICADOS”.
            </p>
            <div class="search-form">
                <input type="text" class="search-input-certi" placeholder="Buscar por DNI" maxlength="8" required pattern="\d{8}">
                <button type="submit" class="search-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.1-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                    </svg>
                </button>
            </div>
            <button class="search-button-certi">BUSCAR CERTIFICADOS</button>

            <p id="msgAdvertencia" class="msg-advertencia" style="display:none; font-weight:400;"></p>


        </div>
    </section>
    <!-- JS -->
    <script src="assets/js/home.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {

            const input = document.querySelector(".search-input-certi");
            const btnBuscar = document.querySelector(".search-button-certi");
            const msg = document.getElementById("msgAdvertencia");

            btnBuscar.addEventListener("click", () => {
                let dni = input.value.trim();

                // Reset mensaje
                msg.style.display = "none";
                msg.textContent = "";

                if (!/^[0-9]{8}$/.test(dni)) {
                    msg.style.display = "block";
                    msg.textContent = "Ingrese un DNI válido";
                    return;
                }

                // Redirigir a PHP que genera la URL segura
                window.location.href = "generar_url_segura.php?dni=" + dni;
            });

            // Enter también ejecuta la búsqueda
            input.addEventListener("keyup", (e) => {
                if (e.key === "Enter") btnBuscar.click();
            });

        });
    </script>



</body>

<?php require_once "partials/footer.php"; ?>


</html>