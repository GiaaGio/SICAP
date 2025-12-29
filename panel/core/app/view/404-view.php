<div class="error404-container">
    <div class="error-content">
        <img src="assets/images/404.svg" class="error-img" alt="404">

        <h1>Ups... página no encontrada</h1>
        <p>
            La vista que intentas abrir no existe, fue movida o no está disponible en este momento.
        </p>

        <a href="index" class="btn-volver">
            <span>&larr;</span> Volver al inicio
        </a>
    </div>
</div>

<style>
/* === CONTENEDOR PRINCIPAL === */
.error404-container {
    min-height: 800px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0% 20px;
    animation: fadeInPage .6s ease-in-out;
}

/* Caja del contenido */
.error-content {
    text-align: center;
    padding: 0% 40px;
    border-radius: 25px;
    max-width: 450px;
    width: 100%;
    animation: riseUp .7s ease-out;
}

/* Imagen SVG */
.error-img {
    width: 230px;
    margin-bottom: 20px;
    transform: scale(1);
    animation: floatImg 3s ease-in-out infinite;
}

/* Título */
.error-content h1 {
    font-size: 32px;
    font-weight: 700;
    color: #0B132B;
    margin-bottom: 10px;
}

/* Descripción */
.error-content p {
    color: #555;
    font-size: 16px;
    margin-bottom: 25px;
    line-height: 1.5;
}

/* Botón */
.btn-volver {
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

.btn-volver span {
    margin-right: 5px;
}

.btn-volver:hover {
    transform: translateX(-3px);
    background: linear-gradient(135deg, #0F3460, #0B132B);
    box-shadow: 0px 5px 15px rgba(0,0,0,0.15);
}

/* === ANIMACIONES === */
@keyframes fadeInPage {
    from { opacity: 0; }
    to { opacity:1; }
}

@keyframes riseUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes floatImg {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

</style>
<script src="assets/js/principal.js"></script>