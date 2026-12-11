const RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
const HD = 61;
const clamp = (v) => Math.min(1, Math.max(0, v));
class Component extends DCLogic {
  constructor(p) { super(p); this.state = Object.assign({ view: 'home', sel: 0, idx: 0, cat: 0, menu: false }, window.ServicosRota.inicial()); this.lock = 0; }
  box() { return document.scrollingElement || document.documentElement; }
  rel(el) { return el.getBoundingClientRect().top; }
  yOf(el) { return this.rel(el) + window.scrollY; }
  to(y, smooth) { window.scrollTo({ top: Math.max(0, y), behavior: smooth && !RM ? 'smooth' : 'auto' }); }
  chipTo(i, smooth) {
    const row = document.querySelector('#chips .sn'), chip = row && row.children[i];
    if (chip) row.scrollTo({ left: chip.offsetLeft - 24, behavior: smooth && !RM ? 'smooth' : 'auto' });
  }
  chipsH() { const c = document.getElementById('chips'); return c ? c.offsetHeight : 0; }
  goSec(id, smooth) { const el = document.getElementById(id); if (el) this.to(this.yOf(el) - HD, smooth); }
  // As abas filtram: a lista mostra só a área escolhida. Ao trocar, a lista volta ao começo,
  // logo abaixo das abas, e os serviços entram em cascata.
  goArea(i, smooth) {
    if (this.state.cat !== i) this.setState({ cat: i });
    const chips = document.getElementById('chips'); if (!chips) return;
    const top = this.yOf(chips.parentElement.querySelector('#svl')) - HD - this.chipsH();
    if (smooth === 'keep' && window.scrollY < top) return;
    this.to(top, smooth && smooth !== 'keep');
  }
  componentDidMount() {
    this.io = 'IntersectionObserver' in window ? new IntersectionObserver((es) => es.forEach(e => { if (e.isIntersecting) { e.target.setAttribute('data-x-in', ''); this.io.unobserve(e.target); } }), { rootMargin: '0px 0px -2% 0px', threshold: 0.02 }) : null;
    this.observe();
    this.sync();
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    let tick = false;
    addEventListener('scroll', () => {
      if (tick) return; tick = true;
      requestAnimationFrame(() => { tick = false; this.sync(); });
    }, { passive: true });
    this.popping = false;
    // voltar/avançar do navegador entre a lista e a página de cada serviço
    addEventListener('popstate', () => {
      const r = window.ServicosRota.atual(), prev = this.state, S = window.SERVICES, C = window.CATS;
      const o = { view: r.view, sel: r.sel, menu: false };
      if (r.view === 'home' && prev.view === 'detail') {
        const old = S[prev.sel];
        o.cat = Math.max(0, C.findIndex(k => k.id === old.cat));
        o.jump = { cat: o.cat, sid: prev.sel };
      }
      this.popping = true;
      this.setState(o);
      this.popping = false;
      document.title = window.ServicosRota.titulo(r.view, S[r.sel]);
    });
  }
  observe() {
    const els = document.querySelectorAll(['.rv', '.rz', '.fbg', '.stg', '.bl', '.kl'].map(c => c + ':not([data-x-in])').join(','));
    if (!this.io || RM) { els.forEach(el => el.setAttribute('data-x-in', '')); return; }
    els.forEach(el => this.io.observe(el));
  }
  // Tudo que depende da posição de leitura: progresso, linha do tempo, área atual, botão flutuante.
  sync() {
    const box = this.box(); if (!box) return;
    const r = document.documentElement, y = window.scrollY, ch = window.innerHeight, max = box.scrollHeight - ch;
    r.style.setProperty('--sp', max > 0 ? (y / max).toFixed(4) : 0);
    r.toggleAttribute('data-x-sc', y > 8);
    r.style.setProperty('--hy', Math.min(y, 1000).toFixed(0));
    if (this.state.view !== 'home') { r.removeAttribute('data-x-cta'); return; }
    const tl = document.getElementById('tlw');
    if (tl) {
      const line = ch * 0.62, top = this.rel(tl);
      r.style.setProperty('--tl', clamp((line - top - 22) / (tl.offsetHeight - 62)).toFixed(3));
      tl.querySelectorAll('.st').forEach(li => li.toggleAttribute('data-x-on', this.rel(li) + 22 < line));
    }
    const chips = document.getElementById('chips');
    if (chips) {
      chips.toggleAttribute('data-x-st', this.rel(chips) <= HD + 0.5);
      r.style.setProperty('--cp2', ((this.state.cat + 1) / window.CATS.length).toFixed(3));
    }
    const hc = document.getElementById('hcta'), ct = document.getElementById('contato');
    const show = !this.state.menu && hc && ct && this.rel(hc) + hc.offsetHeight < HD && this.rel(ct) > ch - 60;
    r.toggleAttribute('data-x-cta', !!show);
  }
  componentDidUpdate(pp, ps) {
    const st = this.state;
    if (!this.popping && (ps.view !== st.view || ps.sel !== st.sel)) window.ServicosRota.empurrar(st.view, window.SERVICES[st.sel]);
    requestAnimationFrame(() => this.observe());
    if (st.view === 'home' && ps.cat !== st.cat) requestAnimationFrame(() => {
      this.chipTo(st.cat, true); this.sync();
      if (RM) return;
      const els = document.querySelectorAll('#svl .ah, #svl li, #svl .nxa');
      els.forEach((el, k) => el.animate([{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 520, delay: Math.min(k, 7) * 55, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' }));
    });
    if (ps.view !== st.view || ps.sel !== st.sel) {
      const box = this.box();
      if (st.view === 'home' && st.jump) {
        const j = st.jump; this.state.jump = null;
        requestAnimationFrame(() => {
          this.goArea(j.cat, false);
          this.chipTo(j.cat, false);
          const row = document.querySelector('[data-sid="' + j.sid + '"]');
          if (row) { row.focus({ preventScroll: true }); if (!RM) row.animate([{ background: 'rgba(253,253,253,0.12)' }, { background: 'rgba(253,253,253,0)' }], { duration: 1600, easing: 'ease-out' }); }
          this.sync();
        });
      } else if (box) { window.scrollTo(0, 0); requestAnimationFrame(() => this.sync()); }
    }
    if (ps.menu !== st.menu) document.documentElement.style.overflow = st.menu ? 'hidden' : '';
    if (ps.menu !== st.menu) requestAnimationFrame(() => {
      const el = st.menu ? document.querySelector('#menu .mx') : document.querySelector('.hd .mb');
      if (el) el.focus({ preventScroll: true });
      this.sync();
    });
  }
  renderVals() {
    const S = window.SERVICES, C = window.CATS;
    const st = this.state;
    const catOf = (id) => C.find(k => k.id === id);
    const plural = (n) => n + (n === 1 ? ' serviço' : ' serviços');
    const countIn = (id) => S.filter(x => x.cat === id).length;
    const open = (i) => this.setState({ view: 'detail', sel: i, menu: false });
    const list = S.map((c, i) => Object.assign({}, c, { sid: i, label: catOf(c.cat).tab, open: () => open(i) }));
    const stop = (e) => { if (e && e.preventDefault) e.preventDefault(); };
    const closeThen = (fn) => (e) => { stop(e); this.setState({ menu: false }); if (fn) requestAnimationFrame(() => fn()); };
    const ci = st.cat || 0;
    const cards = C.map((k, i) => ({ num: 'Área ' + k.n, label: plural(countIn(k.id)), title: k.tab, short: k.sum, color: k.color, cta: 'Ver serviços', open: () => this.goArea(i, true), aria: 'Ver serviços de ' + k.name, glow: i === st.idx ? 0.95 : 0.5, sc: i === st.idx ? 1.1 : 1 }));
    const groups = C.map((k, i) => ({ i,
      id: k.id, hid: k.id + '-t', n: k.n, name: k.name, intro: k.intro, count: plural(countIn(k.id)),
      rows: list.filter(c => c.cat === k.id).map((c, j) => Object.assign({}, c, { k: j, pos: String(j + 1).padStart(2, '0') })),
      hasNext: i < C.length - 1, nextName: i < C.length - 1 ? C[i + 1].tab : '', next: () => this.goArea(i + 1, true)
    })).filter(g => g.i === ci);
    const chips = C.map((k, i) => ({ tab: k.tab, cur: i === ci ? 'true' : 'false', go: () => this.goArea(i, 'keep'), bg: i === ci ? '#fdfdfd' : 'rgba(9,9,10,0.35)', fg: i === ci ? '#09090a' : '#c9c9ca', bd: i === ci ? '#fdfdfd' : 'rgba(253,253,253,0.16)' }));
    const s = S[st.sel], sc = catOf(s.cat);
    const same = list.filter((c, i) => i !== st.sel && c.cat === s.cat);
    const rest = list.filter((c, i) => i !== st.sel && c.cat !== s.cat);
    const STEPS = window.ETAPAS;
    const atHome = (fn) => () => { if (this.state.view !== 'home') { this.setState({ view: 'home' }); requestAnimationFrame(() => requestAnimationFrame(fn)); } else fn(); };
    return {
      isHome: st.view === 'home',
      isDetail: st.view === 'detail',
      cards, groups, chips, s, sc,
      steps: STEPS.map((x, i) => Object.assign({}, x, { d0: (i * 60) + 'ms' })),
      incV: s.inc.map((x, i) => Object.assign({}, x, { n: String(i + 1).padStart(2, '0'), d0: (i * 80) + 'ms' })),
      others: same.concat(rest),
      othersTitle: same.length ? 'Mais em ' + sc.tab : 'Outros serviços',
      goHome: () => this.setState({ view: 'home', cat: C.indexOf(sc), jump: { cat: C.indexOf(sc), sid: st.sel } }),
      goTop: () => this.to(0, true),
      goServices: () => this.goSec('servicos', true),
      goContact: () => this.goSec('contato', true),
      menuOpen: st.menu ? 'true' : 'false',
      menuInert: st.menu ? undefined : true,
      scrInert: st.menu ? true : undefined,
      openMenu: () => { document.documentElement.removeAttribute('data-x-cta'); this.setState({ menu: true }); },
      closeMenu: () => this.setState({ menu: false }),
      menuKey: (e) => { if (e.key === 'Escape') this.setState({ menu: false }); },
      links: [
        { t: 'Início', go: closeThen(() => location.assign('/')) },
        { t: 'Sobre', go: closeThen(() => location.assign('/#foundations')) },
        { t: 'Serviços', cur: 'page', go: closeThen(atHome(() => this.goSec('servicos', true))) },
        { t: 'Comunidade', go: closeThen(() => location.assign('/#community')) },
        { t: 'Contato', go: closeThen(atHome(() => this.goSec('contato', true))) }
      ].map((l, i) => Object.assign(l, { k: i })),
      mAreas: C.map((k, i) => ({ tab: k.tab, go: closeThen(atHome(() => this.goArea(i, true))) })),
      goContactMenu: closeThen(atHome(() => this.goSec('contato', true))),
      onScroll: (e) => { const i = Math.max(0, Math.min(C.length - 1, Math.round(e.currentTarget.scrollLeft / 284))); if (i !== this.state.idx) this.setState({ idx: i }); },
      dots: C.map((k, i) => ({ w: i === st.idx ? '24px' : '8px', bg: i === st.idx ? '#fdfdfd' : '#4b4b4c', cur: i === st.idx ? 'true' : 'false', aria: 'Área ' + k.n + ': ' + k.tab, go: () => { const c = document.getElementById('car'); if (c) c.scrollTo({ left: i * 284, behavior: RM ? 'auto' : 'smooth' }); } })),
      counter: (st.idx + 1) + ' / ' + C.length,
      faq: window.FAQ.map((f, i) => Object.assign({}, f, { d0: (i * 60) + 'ms' }))
    };
  }
}

mountDC(Component);
