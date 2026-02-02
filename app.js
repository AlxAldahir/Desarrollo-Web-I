// app.js - controla el pop-up en resultados.php
// Se asegura que el dom este cargado antes de ejecutar el script y agrega los eventos al cargarse la pagina
document.addEventListener("DOMContentLoaded", function () {

  const openBtn = document.getElementById("openModalBtn"); // Obtene el boton para abrir el pop-up
  const overlay = document.getElementById("popUpOverlay"); // Obtene el overlay del pop-up
  const yesBtn = document.getElementById("confirmYes"); // Obtene el boton "Si" del pop-up
  const noBtn = document.getElementById("confirmNo"); // Obtene el boton "No" del pop-up

  if (!openBtn || !overlay) return; // Si no existen los elementos necesarios, no hacer nada

  // Abrir el pop-up al hacer clic en el boton cambiando el css de display none a flex
  openBtn.addEventListener("click", function () {
    overlay.style.display = "flex";
  });

  // Cerrar el pop-up al hacer clic en "No" o redirigir al index.php al hacer clic en "Si"
  // Cambia el display del overlay a none
  if (noBtn) {
    noBtn.addEventListener("click", function () {
      overlay.style.display = "none";
    });
  }

  // Redirigir al index.php al hacer clic en "Si"
  if (yesBtn) {
    yesBtn.addEventListener("click", function () {
      window.location.href = "index.php";
    });
  }

  // Cerrar al hacer clic fuera del cuadro
  overlay.addEventListener("click", function (e) {
    if (e.target === overlay) {
      overlay.style.display = "none";
    }
  });
});
