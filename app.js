// app.js - controla el pop-up en resultados.php
document.addEventListener("DOMContentLoaded", function () {
  const openBtn = document.getElementById("openModalBtn");
  const overlay = document.getElementById("popUpOverlay");
  const yesBtn = document.getElementById("confirmYes");
  const noBtn = document.getElementById("confirmNo");

  if (!openBtn || !overlay) return;

  openBtn.addEventListener("click", function () {
    overlay.style.display = "flex";
  });

  if (noBtn) {
    noBtn.addEventListener("click", function () {
      overlay.style.display = "none";
    });
  }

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
