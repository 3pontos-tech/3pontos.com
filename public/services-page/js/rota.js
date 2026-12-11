/* Rotas da página de serviços: /servicos (lista) e /servicos/{slug} (um serviço). */
(function () {
  var BASE = '/servicos';

  function atual() {
    var caminho = location.pathname.replace(/\/+$/, '');
    var m = caminho.match(/\/servicos\/([^/]+)$/);
    if (m) {
      var slug = decodeURIComponent(m[1]);
      var i = window.SERVICES.findIndex(function (s) { return s.slug === slug; });
      if (i >= 0) return { view: 'detail', sel: i };
    }
    return { view: 'home', sel: 0 };
  }

  function titulo(view, servico) {
    return view === 'detail' && servico ? servico.title + ' | 3 Pontos' : window.SERVICOS_TITULO_HOME;
  }

  function empurrar(view, servico) {
    var url = view === 'detail' ? BASE + '/' + servico.slug : BASE;
    if (location.pathname !== url) history.pushState({}, '', url);
    document.title = titulo(view, servico);
    var canonical = document.querySelector('link[rel="canonical"]');
    if (canonical) canonical.setAttribute('href', location.origin + url);
  }

  window.ServicosRota = {
    atual: atual,
    titulo: titulo,
    empurrar: empurrar,
    inicial: function () {
      var r = atual();
      return { view: r.view, sel: r.sel, paused: r.view === 'detail' };
    }
  };
})();
