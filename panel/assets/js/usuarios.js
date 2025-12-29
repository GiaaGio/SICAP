document.addEventListener("DOMContentLoaded", () => {

  /* ---------------------------
     Abrir modal crear
  --------------------------- */
  const modalCrear = document.getElementById("modalCrear");
  const btnAbrirModal = document.getElementById("btnAbrirModalCrear");

  if (btnAbrirModal && modalCrear) {
    btnAbrirModal.addEventListener("click", () => {
      modalCrear.style.display = "flex";
    });
  }

  /* ---------------------------
     Abrir modal editar
  --------------------------- */
  document.querySelectorAll(".edit").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;
      const modalEditar = document.getElementById(`modalEditar-${id}`);

      if (!modalEditar) return;

      modalEditar.style.display = "flex";
    });
  });

  /* ---------------------------
     Abrir modal eliminar
  --------------------------- */
  document.querySelectorAll(".delete").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;
      const confirmBox = document.getElementById(`confirmEliminar-${id}`);
      if (!confirmBox) return;

      confirmBox.style.display = "flex";

      const btnCancelar = confirmBox.querySelector(".cancelar");
      if (btnCancelar) {
        btnCancelar.addEventListener("click", e => {
          e.preventDefault();
          confirmBox.style.display = "none";
        });
      }
    });
  });

  /* ---------------------------
     Cerrar modales al hacer clic fuera
  --------------------------- */
  document.querySelectorAll(".modal, .confirm-overlay").forEach(modal => {
    modal.addEventListener("click", e => {
      if (e.target === modal) modal.style.display = "none";
    });
  });

  /* ---------------------------
     Mostrar / ocultar contraseña
  --------------------------- */
  document.querySelectorAll(".toggle-password").forEach(icon => {
    icon.addEventListener("click", () => {
      const input = icon.previousElementSibling;
      input.type = input.type === "password" ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  });

  /* ---------------------------
     Cerrar con tecla ESC
  --------------------------- */
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") {
      document.querySelectorAll(".modal, .confirm-overlay").forEach(m => {
        if (m.style.display === "flex") m.style.display = "none";
      });
    }
  });

  /* ---------------------------
     Buscar empleado (fusionado)
  --------------------------- */
  const inputBuscar = document.getElementById('buscarEmpleado');
  const listaResultados = document.getElementById('resultadoBusqueda');
  const inputUsuario = document.getElementById('nombreCompletoUsuario');

  if (inputBuscar && listaResultados && inputUsuario) {

    function debounce(fn, delay) {
      let timer;
      return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
      };
    }

    async function buscar(q) {
      if (!q || q.length < 2) {
        listaResultados.style.display = 'none';
        listaResultados.innerHTML = '';
        return;
      }

      const url = `core/app/action/buscar_empleado.php?q=${encodeURIComponent(q)}`;

      try {
        const res = await fetch(url, { cache: 'no-store' });
        if (!res.ok) return;

        const data = await res.json();
        listaResultados.innerHTML = '';

        if (!Array.isArray(data) || data.length === 0) {
          listaResultados.style.display = 'none';
          return;
        }

        data.forEach(emp => {
          const li = document.createElement('li');
          li.textContent = emp.apnom_emp;
          li.dataset.id = emp.id;
          li.style.padding = '8px 10px';
          li.style.cursor = 'pointer';

          li.addEventListener('click', () => {
            inputBuscar.value = emp.apnom_emp;
            inputUsuario.value = emp.apnom_emp;
            document.getElementById('idEmpleadoSeleccionado').value = emp.id;

            const foto = emp.foto_emp?.trim();
            document.getElementById('fotoPreviewCrear').src =
              foto && foto !== "" && foto !== "\\r" && foto !== "\r"
                ? foto
                : "assets/images/user_sample.png";

            listaResultados.style.display = 'none';
          });

          li.addEventListener('mouseover', () => li.style.background = '#f0f0f0');
          li.addEventListener('mouseout', () => li.style.background = '#fff');

          listaResultados.appendChild(li);
        });

        listaResultados.style.display = 'block';

      } catch (err) {
        listaResultados.style.display = 'none';
      }
    }

    inputBuscar.addEventListener('input', debounce(e => {
      buscar(e.target.value.trim());
    }, 250));

    document.addEventListener('click', e => {
      if (!listaResultados.contains(e.target) && e.target !== inputBuscar) {
        listaResultados.style.display = 'none';
      }
    });

  }

});

/* ---------------------------
   Toast
--------------------------- */
function showToast(message) {
  const toast = document.querySelector('.usuarios-section .toast');
  if (!toast) return;

  toast.textContent = message;
  toast.classList.add('show');

  setTimeout(() => toast.classList.remove('show'), 2000);
}
