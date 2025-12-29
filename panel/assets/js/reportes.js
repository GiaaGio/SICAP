document.addEventListener("DOMContentLoaded", () => {

    const fModalidad = document.getElementById("filtroModalidad");
    const fEstado = document.getElementById("filtroEstado");
    const fTipo = document.getElementById("filtroTipo");
    const fCurso = document.getElementById("filtroCurso");

    const tipoSelect = document.getElementById("tipoReporte");

    // FUNCIÓN PRINCIPAL PARA MOSTRAR FILTROS SEGÚN TIPO
    function mostrarFiltrosSegunTipo(tipo) {

        // Ocultar todos primero
        fModalidad.style.display = "none";
        fEstado.style.display = "none";
        fTipo.style.display = "none";
        fCurso.style.display = "none";

        if (tipo === "recaudacion") {
            fModalidad.style.display = "flex";
            fEstado.style.display = "flex";
            fTipo.style.display = "flex";
            fCurso.style.display = "flex";
        }
        
        if (tipo === "inscritos") {
            fCurso.style.display = "flex";
        }
    }

    // 1) Al cargar la página (POST o normal)
    mostrarFiltrosSegunTipo(tipoSelect.value);

    // 2) Cuando cambien el tipo de reporte
    tipoSelect.addEventListener("change", () => {
        mostrarFiltrosSegunTipo(tipoSelect.value);
    });

});
