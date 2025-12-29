document.addEventListener("DOMContentLoaded", () => {
  // === ABRIR MODAL CREAR ===
  const modalCrear = document.getElementById("modalCrearCapacitacion");
  const btnAbrirModalCrear = document.getElementById("btnAbrirModalCrear");

  if (btnAbrirModalCrear) {
    btnAbrirModalCrear.addEventListener("click", () => {
      modalCrear.style.display = "flex";
    });
  }

  // === CERRAR MODAL HACIENDO CLICK AFUERA ===
  modalCrear.addEventListener("click", e => {
    if (e.target === modalCrear) {
      modalCrear.style.display = "none";
    }
  });

  // === CERRAR CON ESC ===
  document.addEventListener("keydown", e => {
    if (e.key === "Escape" && modalCrear.style.display === "flex") {
      modalCrear.style.display = "none";
    }
  });


  // === VALIDACIÓN Y ENVÍO DEL FORMULARIO ===
  const formCrear = document.getElementById("formCapacitacion");

  formCrear.addEventListener("submit", (e) => {
    e.preventDefault(); // evitar doble envío

    const formData = new FormData(formCrear);

    fetch("index.php?action=curso", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(() => {
        window.location.href = "index.php?view=cursos&msg=creado";
      })
      .catch(err => console.error(err));
  });

  document.querySelectorAll(".btn-ver").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;
      const modalVer = document.getElementById("modalVerCapacitacion");
      modalVer.style.display = "flex";

      const data = cursosJS.find(x => x.id == id);

      document.getElementById("verTitulo").textContent = data.nom_curso;
      document.getElementById("verTipo").textContent = data.nombre_tipo;
      document.getElementById("verOrganizador").textContent = data.organizador_curso;
      document.getElementById("verLugar").textContent = data.lugar_curso;
      document.getElementById("verFechas").textContent = data.fechini_curso + " al " + data.fechfin_curso;
      document.getElementById("verHora").textContent = data.hora_curso;
      document.getElementById("verDuracion").textContent = data.duracion_curso;
      document.getElementById("verCreditos").textContent = data.creditos_curso;
      document.getElementById("verCertificado").textContent =
        (data.certificacion_curso == 1) ? "Sí" : "No";
      document.getElementById("verModalidad").textContent = data.modalidad_curso.charAt(0).toUpperCase() + data.modalidad_curso.slice(1);
      document.getElementById("verCosto").textContent = data.costo_curso;
      document.getElementById("verEstado").textContent = data.estado_curso.charAt(0).toUpperCase() + data.estado_curso.slice(1);;
      document.getElementById("verDescripcion").textContent = data.descripcion_curso;

      document.getElementById("verFoto").src =
        (data.foto_curso && data.foto_curso.trim() !== "")
          ? data.foto_curso.trim()
          : "assets/images/curso_sample.jpg";

    });
  });



  document.querySelectorAll(".card-evento button[title='Editar']").forEach(btn => {
    btn.addEventListener("click", () => {

      const id = btn.dataset.id;
      const data = cursosJS.find(x => x.id == id);

      const modalEditar = document.getElementById("modalEditarCapacitacion");
      modalEditar.style.display = "flex";

      // === LLENAR CAMPOS ===
      document.getElementById("editar_id").value = data.id;
      document.getElementById("editar_nombre").value = data.nom_curso;
      document.getElementById("editar_modalidad").value = data.modalidad_curso;
      document.getElementById("editar_tipo").value = data.tipo_curso;
      document.getElementById("editar_hora").value = data.hora_curso;
      document.getElementById("editar_fecha_inicio").value = data.fechini_curso;
      document.getElementById("editar_fecha_fin").value = data.fechfin_curso;
      document.getElementById("editar_lugar").value = data.lugar_curso;
      document.getElementById("editar_organizador").value = data.organizador_curso;
      document.getElementById("editar_duracion").value = data.duracion_curso;
      document.getElementById("editar_creditos").value = data.creditos_curso;
      document.getElementById("editar_costo").value = data.costo_curso;
      document.getElementById("editar_descripcion").value = data.descripcion_curso;
      document.getElementById("cert_si").checked = data.certificacion_curso == 1;
      document.getElementById("cert_no").checked = data.certificacion_curso != 1;

    });
  });




  document.querySelectorAll(".card-evento .delete").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;

      const modal = document.getElementById("modalConfirmarEliminar");
      const inputID = document.getElementById("delete_id");

      inputID.value = id; // ← Aquí colocamos la ID del curso

      modal.style.display = "flex";
    });
  });

  // === BOTÓN CANCELAR ELIMINAR ===
  const btnCancelarEliminar = document.getElementById("btnCancelarEliminar");
  const modalEliminar = document.getElementById("modalConfirmarEliminar");

  if (btnCancelarEliminar) {
    btnCancelarEliminar.addEventListener("click", () => {
      modalEliminar.style.display = "none";
    });
  }



  // === CERRAR MODALES AL HACER CLIC FUERA ===
  document.querySelectorAll(".modal, .confirm-overlay").forEach(modal => {
    modal.addEventListener("click", e => {
      if (e.target === modal) modal.style.display = "none";
    });
  });

  // === CERRAR CON ESC ===
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") {
      document.querySelectorAll(".modal, .confirm-overlay").forEach(m => {
        if (m.style.display === "flex") m.style.display = "none";
      });
    }
  });
});

/* ---------------------------
   Toast
--------------------------- */
function showToast(message) {
  const toast = document.querySelector('.capacitaciones-section .toast');
  if (!toast) return;

  toast.textContent = message;
  toast.classList.add('show');

  setTimeout(() => toast.classList.remove('show'), 2000);
}

// Limpiar la URL al cerrar el modal de VER
document.querySelectorAll("#modalVerCapacitacion").forEach(el => {
  el.addEventListener("click", e => {
    if (e.target === el) {
      window.history.pushState({}, "", "index.php?view=cursos");
    }
  });
});


function actualizarDuracion() {
  const valor = document.getElementById('duracion_valor').value;
  const unidad = document.getElementById('duracion_unidad').value;
  const campoFinal = document.getElementById('duracion_curso');

  if (valor && unidad) {
    campoFinal.value = valor + ' ' + unidad;
  } else {
    campoFinal.value = '';
  }
}

document.querySelectorAll(".edit").forEach(btn => {

    btn.addEventListener("click", () => {

        const id = btn.dataset.id;
        const curso = cursosJS.find(c => c.id == id);

        // Obtener duración "5 días" → separarlo:
        const partes = curso.duracion_curso.split(" ");
        const cantidad = parseInt(partes[0]);
        const unidad = partes[1];

        document.getElementById("editar_duracion_valor").value = cantidad;
        document.getElementById("editar_duracion_unidad").value = unidad;

        // actualizar el hidden
        document.getElementById("editar_duracion").value = curso.duracion_curso;

        // mostrar modal
        document.getElementById("modalEditarCapacitacion").style.display = "flex";
    });

});


function actualizarDuracionEdicion() {
    const valor = document.getElementById('editar_duracion_valor').value;
    const unidad = document.getElementById('editar_duracion_unidad').value;

    const campoFinal = document.getElementById('editar_duracion');

    if (valor && unidad) {
        campoFinal.value = valor + ' ' + unidad;
    } else {
        campoFinal.value = '0 ' + unidad;
    }
}

