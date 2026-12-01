(function () {
  // Tema: o clique alterna e guarda a escolha do visitante
  var botaoTema = document.querySelector("[data-theme-toggle]");
  if (botaoTema) {
    botaoTema.addEventListener("click", function () {
      var escuro = document.documentElement.classList.toggle("dark");
      try {
        localStorage.setItem("tema", escuro ? "dark" : "light");
      } catch (e) {}
    });
  }

  // Se o visitante nunca escolheu, acompanha o tema do dispositivo
  window
    .matchMedia("(prefers-color-scheme: dark)")
    .addEventListener("change", function (evento) {
      var salvo = null;
      try {
        salvo = localStorage.getItem("tema");
      } catch (e) {}
      if (!salvo) {
        document.documentElement.classList.toggle("dark", evento.matches);
      }
    });

  // Menu do celular: abre e fecha o painel
  var botaoMenu = document.querySelector("[data-menu-button]");
  var painelMenu = document.querySelector("[data-menu-panel]");

  function alternarMenu(abrir) {
    if (!botaoMenu || !painelMenu) return;
    var abrirMenu =
      typeof abrir === "boolean"
        ? abrir
        : painelMenu.classList.contains("hidden");
    painelMenu.classList.toggle("hidden", !abrirMenu);
    botaoMenu.setAttribute("aria-expanded", String(abrirMenu));
  }

  if (botaoMenu) {
    botaoMenu.addEventListener("click", function () {
      alternarMenu();
    });
  }

  // Fecha o menu ao escolher um link
  if (painelMenu) {
    painelMenu.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        alternarMenu(false);
      });
    });
  }
})();
