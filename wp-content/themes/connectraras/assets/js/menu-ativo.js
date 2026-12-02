(function () {
  var links = document.querySelectorAll("#menu-desktop a, #menu-mobile a");
  var itens = [];

  // Cada link do menu aponta para uma secao (#sobre, #programacao...).
  // O link sem # (Inicio) aponta para a secao #inicio.
  links.forEach(function (link) {
    var id = link.hash ? link.hash.slice(1) : "inicio";
    var alvo = document.getElementById(id);

    if (alvo) {
      itens.push({ link: link, alvo: alvo });
    }
  });

  if (!itens.length) {
    return;
  }

  var LIMITE_TOPO = 120; // px: folga do menu flutuante
  var aguardando = false;

  function atualizar() {
    aguardando = false;

    // A secao atual e a que mais se aproximou do topo sem passar dele.
    var atual = null;
    var melhorTopo = -Infinity;

    itens.forEach(function (item) {
      var topo = item.alvo.getBoundingClientRect().top;

      if (topo <= LIMITE_TOPO && topo > melhorTopo) {
        melhorTopo = topo;
        atual = item.alvo;
      }
    });

    itens.forEach(function (item) {
      var ativo = item.alvo === atual;

      item.link.classList.toggle("border-rosa", ativo);
      item.link.classList.toggle("border-transparent", !ativo);

      if (ativo) {
        item.link.setAttribute("aria-current", "true");
      } else {
        item.link.removeAttribute("aria-current");
      }
    });
  }

  function pedirAtualizacao() {
    if (!aguardando) {
      aguardando = true;
      window.requestAnimationFrame(atualizar);
    }
  }

  window.addEventListener("scroll", pedirAtualizacao, { passive: true });
  window.addEventListener("resize", pedirAtualizacao);
  atualizar();
})();
