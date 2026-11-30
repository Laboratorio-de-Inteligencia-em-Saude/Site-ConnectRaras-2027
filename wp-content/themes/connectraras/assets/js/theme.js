(function () {
  // Clique: alterna o tema e guarda a escolha do visitante
  var botao = document.querySelector("[data-theme-toggle]");
  if (botao) {
    botao.addEventListener("click", function () {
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
})();
