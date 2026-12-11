/* Mini runtime: renders a Design Component template (x-dc) outside the canvas. */
(function () {
  var HOLE = /\{\{\s*([^}]+?)\s*\}\}/g, ONE = /^\s*\{\{\s*([^}]+?)\s*\}\}\s*$/;
  var inst, tpl, root, busy = false;

  function look(p, sc) {
    p = p.trim();
    if (p === 'true') return true;
    if (p === 'false') return false;
    if (p === 'null') return null;
    if (/^-?\d+(\.\d+)?$/.test(p)) return +p;
    if (/^'.*'$/.test(p)) return p.slice(1, -1);
    var v = sc, ks = p.split('.');
    for (var i = 0; i < ks.length; i++) { if (v == null) return undefined; v = v[ks[i]]; }
    return v;
  }
  function interp(s, sc) {
    return s.replace(HOLE, function (m, p) { var v = look(p, sc); return v == null ? '' : String(v); });
  }
  function setH(el, type, fn) {
    el.__h = el.__h || {};
    el.__h[type] = fn;
    el.__l = el.__l || {};
    if (!el.__l[type]) {
      el.__l[type] = 1;
      el.addEventListener(type, function (e) { var f = el.__h && el.__h[type]; if (f) f(e); });
    }
  }
  function render(nodes, sc, out) {
    for (var i = 0; i < nodes.length; i++) {
      var n = nodes[i];
      if (n.nodeType === 3) { out.push(document.createTextNode(interp(n.nodeValue, sc))); continue; }
      if (n.nodeType !== 1) continue;
      var tag = n.localName;
      if (tag === 'sc-for') {
        var lm = (n.getAttribute('list') || '').match(ONE);
        var list = (lm && look(lm[1], sc)) || [];
        var as = n.getAttribute('as') || 'item';
        for (var j = 0; j < list.length; j++) {
          var s2 = Object.create(sc); s2[as] = list[j]; s2.$index = j;
          render(n.childNodes, s2, out);
        }
        continue;
      }
      if (tag === 'sc-if') {
        var vm = (n.getAttribute('value') || '').match(ONE);
        if (vm && look(vm[1], sc)) render(n.childNodes, sc, out);
        continue;
      }
      var el = n.cloneNode(false), attrs = Array.prototype.slice.call(n.attributes);
      for (var k = 0; k < attrs.length; k++) {
        var name = attrs[k].name, val = attrs[k].value, m = val.match(ONE);
        if (name.indexOf('hint-') === 0) { el.removeAttribute(name); continue; }
        if (name.indexOf('on') === 0) {
          el.removeAttribute(name);
          if (m) { var f = look(m[1], sc); if (typeof f === 'function') setH(el, name.slice(2), f); }
          continue;
        }
        if (m) {
          var v = look(m[1], sc);
          if (v === undefined || v === null || (v === false && name.indexOf('aria-') !== 0)) el.removeAttribute(name);
          else el.setAttribute(name, String(v));
        } else if (val.indexOf('{{') >= 0) el.setAttribute(name, interp(val, sc));
      }
      var kids = [];
      render(n.childNodes, sc, kids);
      for (var q = 0; q < kids.length; q++) el.appendChild(kids[q]);
      out.push(el);
    }
  }
  function morph(o, n) {
    var nk = Array.prototype.slice.call(n.childNodes), ok = Array.prototype.slice.call(o.childNodes);
    for (var i = 0; i < nk.length; i++) {
      var nc = nk[i], oc = ok[i];
      if (!oc) { o.appendChild(nc); continue; }
      if (oc.nodeType !== nc.nodeType || (oc.nodeType === 1 && oc.localName !== nc.localName)) { o.replaceChild(nc, oc); continue; }
      if (oc.nodeType === 3) { if (oc.nodeValue !== nc.nodeValue) oc.nodeValue = nc.nodeValue; continue; }
      if (oc.nodeType !== 1) continue;
      var oa = Array.prototype.slice.call(oc.attributes);
      for (var a = 0; a < oa.length; a++) if (oa[a].name !== 'open' && oa[a].name.indexOf('data-x-') !== 0 && !nc.hasAttribute(oa[a].name)) oc.removeAttribute(oa[a].name);
      var na = Array.prototype.slice.call(nc.attributes);
      for (var b = 0; b < na.length; b++) if (oc.getAttribute(na[b].name) !== na[b].value) oc.setAttribute(na[b].name, na[b].value);
      oc.__h = {};
      if (nc.__h) for (var t in nc.__h) setH(oc, t, nc.__h[t]);
      morph(oc, nc);
    }
    while (o.childNodes.length > nk.length) o.removeChild(o.lastChild);
  }
  function rerender() {
    if (busy) return; busy = true;
    try {
      var out = [];
      render(tpl.content.childNodes, inst.renderVals(), out);
      var box = document.createElement('x-dc');
      for (var i = 0; i < out.length; i++) box.appendChild(out[i]);
      morph(root, box);
    } finally { busy = false; }
  }
  window.DCLogic = function DCLogic(props) { this.props = props || {}; this.state = {}; };
  DCLogic.prototype.setState = function (p) {
    var prev = this.state;
    this.state = Object.assign({}, prev, typeof p === 'function' ? p(prev, this.props) : p);
    rerender();
    if (this.componentDidUpdate) this.componentDidUpdate(this.props, prev);
  };
  DCLogic.prototype.forceUpdate = function () { rerender(); };
  window.mountDC = function (C) {
    tpl = document.getElementById('tpl'); root = document.getElementById('root');
    inst = new C({}); if (!inst.state) inst.state = {};
    rerender();
    if (inst.componentDidMount) inst.componentDidMount();
  };
})();
