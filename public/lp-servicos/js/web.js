const EASE = 'cubic-bezier(.2,.7,.2,1)';
const RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
function enter(sel, opts) {
  if (RM) return;
  const o = Object.assign({ y: 16, dur: 550, step: 60 }, opts || {});
  document.querySelectorAll(sel).forEach((el, i) => el.animate([{ opacity: 0, transform: 'translateY(' + o.y + 'px)' }, { opacity: 1, transform: 'none' }], { duration: o.dur, delay: i * o.step, easing: EASE, fill: 'backwards' }));
}
class Component extends DCLogic {
  constructor(p) { super(p); this.state = Object.assign({ view: 'home', sel: 0, paused: false, step: 0, hov: 0, cat: 0 }, window.ServicosRota.inicial()); }
  componentDidMount() {
    const root = document.documentElement;
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    this.popping = false;
    // voltar/avançar do navegador entre a lista e a página de cada serviço
    addEventListener('popstate', () => {
      const r = window.ServicosRota.atual(), prev = this.state, S = window.SERVICES, C = window.CATS;
      const o = { view: r.view, sel: r.sel, paused: r.view === 'detail' };
      if (r.view === 'home' && prev.view === 'detail') {
        const old = S[prev.sel];
        o.cat = Math.max(0, C.findIndex(k => k.id === old.cat));
        o.hov = Math.max(0, S.filter(x => x.cat === old.cat).indexOf(old));
        o.jump = 'servicos';
      }
      this.popping = true;
      this.setState(o);
      this.popping = false;
      document.title = window.ServicosRota.titulo(r.view, S[r.sel]);
      if (r.view === 'detail') { try { window.scrollTo({ top: 0, behavior: 'instant' }); } catch (e) { window.scrollTo(0, 0); } }
    });
    this.io = 'IntersectionObserver' in window ? new IntersectionObserver((es) => es.forEach(e => { if (e.isIntersecting) { e.target.setAttribute('data-x-in', ''); this.io.unobserve(e.target); } }), { rootMargin: '0px 0px -2% 0px', threshold: 0.02 }) : null;
    this.observe();
    this.layoutPin();
    if (document.fonts) document.fonts.ready.then(() => this.layoutPin());
    setTimeout(() => this.layoutPin(), 600);
    addEventListener('resize', () => this.layoutPin());
    let tick = false;
    const onScroll = () => {
      if (tick) return; tick = true;
      requestAnimationFrame(() => {
        tick = false;
        const y = window.scrollY, max = document.documentElement.scrollHeight - innerHeight;
        root.style.setProperty('--sp', max > 0 ? (y / max).toFixed(4) : 0);
        root.style.setProperty('--hy', Math.min(y, 1400).toFixed(0));
        this.syncSteps();
        root.toggleAttribute('data-x-sc', y > 12);
        root.toggleAttribute('data-x-far', y > 900);
      });
    };
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
    addEventListener('pointermove', (e) => {
      const h = document.getElementById('hero'); if (!h) return;
      const r = h.getBoundingClientRect(); if (e.clientY > r.bottom) return;
      root.style.setProperty('--mx', (e.clientX - r.left) + 'px'); root.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });
  }
  // Seções travadas: o scroll avança pelas abas. como = 4 etapas, servicos = 6 áreas.
  pins() { return [{ id: 'como', n: 4, key: 'step', v: '' }, { id: 'servicos', n: window.CATS.length, key: 'cat', v: '2' }]; }
  layoutPin() { this.pins().forEach(c => this.layoutOne(c)); }
  layoutOne(c) {
    // Abas + painel travam logo abaixo do cabeçalho, sempre em escala 1 e no grid.
    // A altura do bloco é calculada uma vez para a maior área e fica fixa: trocar de área
    // nunca muda a altura da página (era isso que fazia o scroll pular até o FAQ).
    // Se não cabe na altura da tela (ou abaixo de 981px), fica no fluxo e funciona no clique.
    const sec = document.getElementById(c.id), box = sec && sec.querySelector('.pinbox'), pin = box && box.querySelector('.pin-in'), hd = document.querySelector('.hd');
    if (!pin) return;
    const root = document.documentElement;
    const w = pin.firstElementChild, tl = w.querySelector('[role=tablist]'), pn = w.querySelector('[role=tabpanel]');
    const tr = tl.getBoundingClientRect(), pr = pn.getBoundingClientRect();
    const head = pr.top - tr.top;
    let full, lean;
    if (c.id === 'servicos') {
      const col = pn.firstElementChild, lead = col.querySelector('p.lead'), pv = pn.querySelector('.pv');
      const C = window.CATS, S = window.SERVICES, rows = pn.querySelectorAll('.row');
      const most = Math.max.apply(null, C.map(k => S.filter(x => x.cat === k.id).length));
      const rowH = rows.length ? rows[0].getBoundingClientRect().height : 100;
      const cg = parseFloat(getComputedStyle(col).rowGap) || 0;
      // Mede a introdução mais longa entre as áreas com um clone invisível.
      const probe = lead.cloneNode(false);
      probe.className = 'lead';
      probe.setAttribute('aria-hidden', 'true');
      probe.style.cssText = lead.style.cssText;
      probe.style.setProperty('position', 'absolute'); probe.style.setProperty('visibility', 'hidden');
      probe.style.setProperty('display', 'block', 'important'); probe.style.setProperty('width', Math.min(col.clientWidth, 560) + 'px');
      col.appendChild(probe);
      let introMax = 0;
      C.forEach(k => { probe.textContent = k.intro; introMax = Math.max(introMax, probe.offsetHeight); });
      probe.remove();
      const listH = most * rowH, pvH = pv ? pv.offsetHeight : 0;
      full = head + Math.max(introMax + cg + listH, pvH);
      lean = head + Math.max(listH, pvH);
    } else {
      const sz0 = innerWidth + 'x' + innerHeight;
      if (this.pinW0 !== sz0) { this.pinW0 = sz0; this.como = 0; }
      this.como = Math.max(this.como || 0, pr.bottom - tr.top);
      full = lean = this.como;
    }
    // O cabeçalho encolhe ao rolar; quando o bloco está preso ele já está na altura compacta.
    const m = innerHeight < 820 ? 16 : 28, top = Math.min(hd ? hd.offsetHeight : 72, 72) + m, avail = innerHeight - top - m;
    const on = innerWidth > 980 && lean <= avail;
    const tight = on && full > avail;
    sec.toggleAttribute('data-nopin', !on);
    sec.toggleAttribute('data-tight', tight);
    const h = Math.ceil(tight ? lean : full);
    root.style.setProperty('--ph' + c.v, h + 'px');
    root.style.setProperty('--pm' + c.v, h + 'px');
    root.style.setProperty('--pt' + c.v, Math.round(top) + 'px');
    const sn = box.querySelector('.snaps');
    if (sn && on) {
      const range = box.offsetHeight - pin.offsetHeight;
      if (sn.children.length !== c.n) sn.innerHTML = '<i></i>'.repeat(c.n);
      [...sn.children].forEach((el, i) => { el.style.top = Math.round(range * (i + 0.5) / c.n) + 'px'; });
    }
  }
  pinRange(id) {
    const box = document.querySelector('#' + id + ' .pinbox'), pin = box && box.querySelector('.pin-in');
    if (!pin || getComputedStyle(pin).position !== 'sticky') return null;
    const pt = parseFloat(getComputedStyle(pin).top) || 0;
    return { top: box.getBoundingClientRect().top + window.scrollY - pt, pt, range: box.offsetHeight - pin.offsetHeight };
  }
  syncSteps() {
    if (this.state.view !== 'home') return;
    const root = document.documentElement;
    this.pins().forEach(c => {
      const pr = this.pinRange(c.id); if (!pr || pr.range <= 0) return;
      const p = Math.min(1, Math.max(0, (window.scrollY - pr.top) / pr.range));
      const f = p * c.n, i = Math.min(c.n - 1, Math.floor(f));
      root.style.setProperty('--tp' + c.v, (p >= 1 ? 1 : f - i).toFixed(3));
      root.style.setProperty('--cp' + c.v, p.toFixed(3));
      if (i !== this.state[c.key]) { const o = {}; o[c.key] = i; if (c.key === 'cat') o.hov = 0; this.setState(o); }
    });
  }
  goStep(i) { this.goPin('como', i); }
  goPin(id, i, instant) {
    const c = this.pins().find(x => x.id === id), pr = this.pinRange(id);
    if (!pr) { const o = {}; o[c.key] = i; this.setState(o); return; }
    window.scrollTo({ top: pr.top + pr.pt + pr.range * (i + 0.5) / c.n, behavior: instant || RM ? 'instant' : 'smooth' });
  }
  observe() {
    const els = document.querySelectorAll(['.rv', '.cnt', '.rz', '.fbg', '.stg', '.pvz', '.bl', '.kl', '.lnd'].map(c => c + ':not([data-x-in])').join(','));
    if (!this.io || RM) { els.forEach(el => el.setAttribute('data-x-in', '')); return; }
    els.forEach(el => this.io.observe(el));
  }
  componentDidUpdate(pp, ps) {
    const st = this.state;
    if (!this.popping && (ps.view !== st.view || ps.sel !== st.sel)) window.ServicosRota.empurrar(st.view, window.SERVICES[st.sel]);
    requestAnimationFrame(() => this.observe());
    if (st.view === 'home' && (ps.view !== 'home' || ps.step !== st.step || ps.cat !== st.cat)) requestAnimationFrame(() => this.layoutPin());
    if (st.view === 'home' && ps.view === 'detail' && st.jump) {
      const id = st.jump; this.state.jump = null;
      requestAnimationFrame(() => { this.layoutPin(); if (id === 'servicos') this.goPin('servicos', st.cat || 0, true); else { const el = document.getElementById(id); if (el) el.scrollIntoView({ block: 'start', behavior: 'instant' }); } });
    }
    if (st.view === ps.view && st.step !== ps.step) enter('.stp > div', { y: 12, step: 90 });
    if (st.view === ps.view && st.cat !== ps.cat) { enter('#servicos .pnl'); enter('#servicos .pvc', { y: 10, dur: 500 }); }
    else if (st.view === ps.view && st.hov !== ps.hov) enter('#servicos .pvc', { y: 8, dur: 420 });
  }
  renderVals() {
    const S = window.SERVICES, C = window.CATS;
    const st = this.state, N = S.length;
    const catOf = (id) => C.find(k => k.id === id);
    const plural = (n) => n + (n === 1 ? ' serviço' : ' serviços');
    const open = (i) => { this.setState({ view: 'detail', sel: i, paused: true }); try { window.scrollTo({ top: 0, behavior: 'instant' }); } catch (e) { window.scrollTo(0, 0); } };
    const P = { on: '#fdfdfd', off: 'rgba(253,253,253,0.14)', dim: '#a9a9aa', inv: '#09090a' };
    const list = S.map((c, i) => Object.assign({}, c, { label: catOf(c.cat).tab, open: () => open(i), aria: 'Ver detalhes: ' + c.title }));
    const countIn = (id) => S.filter(x => x.cat === id).length;
    const pickCat = (ci) => this.goPin('servicos', ci);
    const arrows = (n, cur, go, sel) => (e) => {
      const d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if (!d) return;
      e.preventDefault(); const i = (cur + d + n) % n; go(i);
      requestAnimationFrame(() => { const t = document.querySelectorAll(sel)[i]; if (t) t.focus(); });
    };
    const cards = C.map((k, ci) => ({ num: 'Área ' + k.n, label: plural(countIn(k.id)), title: k.tab, short: k.sum, color: k.color, cta: 'Ver serviços', open: () => pickCat(ci), aria: 'Ver serviços de ' + k.name }));
    const loop = cards.concat(cards).map((c, i) => Object.assign({}, c, { hid: i >= C.length ? 'true' : undefined, tab: i >= C.length ? -1 : 0 }));
    const ci = st.cat || 0, ck = C[ci];
    const idx = list.map((c, i) => i).filter(i => S[i].cat === ck.id);
    const h = Math.min(st.hov || 0, idx.length - 1);
    const rows = idx.map((gi, j) => Object.assign({}, list[gi], {
      k: j, pos: String(j + 1).padStart(2, '0'),
      hover: () => { if ((this.state.hov || 0) !== j) this.setState({ hov: j }); },
      tc: j === h ? P.on : P.dim, ab: j === h ? P.on : P.off, abg: j === h ? P.on : 'transparent', ac: j === h ? P.inv : P.on, go: j === h ? 1 : 0.55
    }));
    const pv0 = list[idx[h]];
    const pv = Object.assign({}, pv0, { tags: pv0.inc.slice(0, 3), pos: String(h + 1).padStart(2, '0'), of: String(idx.length).padStart(2, '0') });
    const tabs = C.map((k, i) => Object.assign({}, k, { countLabel: plural(countIn(k.id)), sel: i === ci, ti: i === ci ? 0 : -1, pick: () => pickCat(i), key: arrows(C.length, ci, (j) => pickCat(j), '#servicos [role=tab]'), op: i === ci ? 1 : 0.64, f: i < ci ? 1 : i === ci ? 'var(--tp2, 0)' : 0 }));
    const s = S[st.sel], sc = catOf(s.cat);
    const same = list.filter((c, i) => i !== st.sel && c.cat === s.cat);
    const rest = list.filter((c, i) => i !== st.sel && c.cat !== s.cat);
    const STEPS = window.ETAPAS;
    const goStep = (i) => this.goStep(i);
    return {
      isHome: st.view === 'home',
      isDetail: st.view === 'detail',
      loop, tabs, ck, rows, pv,
      total: N,
      catCount: C.length,
      totalLabel: plural(N),
      s, sc,
      incV: s.inc.map((x, i) => Object.assign({}, x, { n: String(i + 1).padStart(2, '0'), d0: (i * 90) + 'ms' })),
      others: same.concat(rest),
      othersTitle: same.length ? 'Mais em ' + sc.tab : 'Outros serviços',
      pz: st.paused ? 'pz' : '',
      goHome: () => { this.setState({ view: 'home', paused: false }); try { window.scrollTo({ top: 0, behavior: 'instant' }); } catch (e) {} },
      goCat: () => this.setState({ view: 'home', paused: false, cat: C.indexOf(sc), hov: Math.max(0, S.filter(x => x.cat === s.cat).indexOf(s)), jump: 'servicos' }),
      toTop: () => window.scrollTo({ top: 0, behavior: RM ? 'auto' : 'smooth' }),
      stepsV: STEPS.map((x, i) => Object.assign({}, x, { meta: x.dur ? x.n + ' · ' + x.dur : x.n, sel: i === st.step, ti: i === st.step ? 0 : -1, pick: () => goStep(i), key: arrows(4, st.step, goStep, '.g4 .tb'), op: i === st.step ? 1 : 0.6, f: i < st.step ? 1 : i === st.step ? 'var(--tp, 0)' : 0 })),
      cur: STEPS[st.step],
      prevStep: () => goStep(Math.max(0, st.step - 1)),
      nextStep: () => { if (st.step < 3) goStep(st.step + 1); else { const el = document.getElementById('servicos'); if (el) el.scrollIntoView({ behavior: RM ? 'auto' : 'smooth' }); } },
      faq: window.FAQ.map((f, i) => Object.assign({}, f, { d0: (i * 70) + 'ms' }))
    };
  }
}

mountDC(Component);
