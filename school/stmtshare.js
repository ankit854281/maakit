'use strict';
/* Fee Statement — Share list (owner, 2 Dec 2026: "ek bachche ka all session statement with sibling ERP me bhi, download, PDF share,
   aur jiska share karu uska pata rahe — kitne jan ka kar diya, kitne ka nahi").
   Families = children with the same mobile number (same rule as the Sibling Demand Bill and the statement itself).
   A family counts as Shared only when every child in it is marked. "📄 Statement" opens feestatement.php, whose PDF Download /
   Share PDF marks the whole family by itself; ✔ here marks by hand (e.g. given printed). Data: stmtshare_api.php. Fees never change. */
(function () {
  const $ = id => document.getElementById(id);
  const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const QS = new URLSearchParams(location.search), TK = QS.get('tk') === 'sal' ? 'sal_token' : 'sch_token';
  const tok = () => { try { return localStorage.getItem(TK) || localStorage.getItem('sch_token') || localStorage.getItem('sal_token') || ''; } catch (e) { return ''; } };
  const rs = p => '₹' + Math.round((+p || 0) / 100).toLocaleString('en-IN');
  const dmy = d => d ? String(d).slice(0, 10).split('-').reverse().join('-') : '';
  const CLS = ['PG', 'Nursery', 'LKG', 'UKG', '1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th', '9th', '10th', '11th', '12th'];
  const HOW = { 'pdf-share': 'PDF share', 'pdf-download': 'PDF download', print: 'Print', manual: 'Hand se mark' };
  function toast(t, ms) { const el = $('toast'); el.textContent = t; el.style.display = 'block'; clearTimeout(toast.t); toast.t = setTimeout(() => { el.style.display = 'none'; }, ms || 4500); }
  async function api(path, body) {
    const r = await fetch(path, { method: body ? 'POST' : 'GET', cache: 'no-store', headers: Object.assign({ 'X-School-Token': tok() }, body ? { 'Content-Type': 'application/json' } : {}), body: body ? JSON.stringify(body) : undefined });
    let j = null; try { j = await r.json(); } catch (e) {}
    if (!r.ok || !j || !j.ok) throw Error((j && j.error) || (r.status === 401 ? 'Please log in to the school ERP first, then open this page again.' : 'Server problem. Please try again.')); return j;
  }
  let D = null, F = { cls: '', st: 'no', q: '' };
  try { const s = JSON.parse(localStorage.getItem('stmtshare_f') || '{}'); if (s && typeof s === 'object') F = Object.assign(F, { cls: s.cls || '', st: s.st || 'no' }); } catch (e) {}
  const saveF = () => { try { localStorage.setItem('stmtshare_f', JSON.stringify({ cls: F.cls, st: F.st })); } catch (e) {} };

  // all families (whole school), each with its children; a class filter keeps families that have a child in that class
  function families() {
    const m = new Map();
    D.rows.forEach(r => { const k = r.fam ? 'p:' + r.fam : 's:' + r.sid; if (!m.has(k)) m.set(k, { key: k, kids: [] }); m.get(k).kids.push(r); });
    return [...m.values()].map(g => {
      g.kids.sort((a, b) => CLS.indexOf(a.cls) - CLS.indexOf(b.cls) || a.name.localeCompare(b.name));
      g.due = g.kids.reduce((n, r) => n + r.due, 0); g.shared = g.kids.every(r => r.shared);
      g.last = g.shared ? g.kids.map(r => r.shared).sort((a, b) => b.date.localeCompare(a.date))[0] : null;
      g.part = !g.shared && g.kids.some(r => r.shared);
      return g;
    });
  }
  function view() {
    const all = families(), q = F.q.trim().toLowerCase();
    const inCls = all.filter(g => !F.cls || g.kids.some(r => r.cls === F.cls));
    const shown = inCls.filter(g => (F.st === 'all' || (F.st === 'ok' ? g.shared : !g.shared)) && (!q || g.kids.some(r => [r.name, r.father, r.phone, r.adm].join(' ').toLowerCase().includes(q))))
      .sort((a, b) => F.st === 'ok' ? (b.last.date.localeCompare(a.last.date)) : (b.due - a.due));
    return { inCls, shown, ok: inCls.filter(g => g.shared).length };
  }
  function draw() {
    const V = view(), tot = V.inCls.length, pct = tot ? Math.round(V.ok * 100 / tot) : 0, classes = CLS.filter(c => D.classes.includes(c)).concat(D.classes.filter(c => !CLS.includes(c)));
    $('app').innerHTML = `<div class="top"><div><b>📄 Fee Statement — Share</b><small>Session ${esc(D.session)} · poora statement (saare session, bhai-behen ke saath) · PDF share ka hisaab</small></div>
        <div><button id="rf">↻ Refresh</button> <button id="pl">🖨 Print list</button></div></div>
      <div class="bar"><select id="fc" aria-label="Class"><option value="">All classes</option>${classes.map(c => `<option ${c === F.cls ? 'selected' : ''}>${esc(c)}</option>`).join('')}</select>
        ${[['no', '⏳ Not shared'], ['ok', '✅ Shared'], ['all', 'All']].map(([k, l]) => `<button class="q ${F.st === k ? 'on' : ''}" data-st="${k}">${l}</button>`).join('')}
        <input id="fq" type="search" placeholder="Search name, father, mobile, adm. no." value="${esc(F.q)}" autocomplete="off"></div>
      <div class="ph"><b>${esc(D.school)}</b><br>Fee Statement — Share list · ${esc(F.cls ? 'Class ' + F.cls : 'All classes')} · ${esc(F.st === 'ok' ? 'Shared' : F.st === 'no' ? 'Not shared' : 'All')} · ${dmy(D.today)}</div>
      <div class="kp"><div><span>Families${F.cls ? ' (class ' + esc(F.cls) + ')' : ''}</span><b>${tot}</b></div><div><span>✅ Shared</span><b style="color:#166534">${V.ok}</b></div>
        <div><span>⏳ Not shared</span><b style="color:#92400E">${tot - V.ok}</b></div><div><span>Done</span><b>${pct}%</b></div></div>
      <div class="prog" aria-hidden="true"><i style="width:${pct}%"></i></div>
      ${F.st !== 'ok' && V.shown.some(g => !g.shared) ? `<div style="padding:0 12px 10px"><button class="btn nx" id="nx">▶ Next not shared — statement kholiye</button></div>` : ''}
      <div class="wrap"><div class="card">${V.shown.length ? `<table class="fam"><tr><th>#</th><th>Bachche (family)</th><th>Father / Mobile</th><th style="text-align:right">Aaj tak baaki</th><th>Statement</th><th></th></tr>
        ${V.shown.map((g, i) => `<tr><td>${i + 1}</td><td>${g.kids.map(r => `<b>${esc(r.name)}</b> <span class="mut">${esc(r.cls)}${r.section ? '-' + esc(r.section) : ''}${r.adm ? ' · Adm ' + esc(r.adm) : ''}</span>`).join('<br>')}</td>
          <td class="fa">${esc(g.kids[0].father || '')}<div class="mut">${esc(g.kids[0].phone || '—')}</div></td>
          <td class="n ${g.due > 0 ? 'red' : ''}"><b>${rs(g.due)}</b>${g.kids.length > 1 ? `<div class="mut">${g.kids.map(r => rs(r.due)).join(' + ')}</div>` : ''}</td>
          <td class="st">${g.shared ? `<span class="pill ok">✅ Shared ${dmy(g.last.date)}</span><div class="mut">${esc(g.last.by)} · ${esc(HOW[g.last.how] || g.last.how)}</div>` : `<span class="pill no">⏳ Not shared</span>${g.part ? '<div class="mut">family ke kuch bachche baaki</div>' : ''}`}</td>
          <td class="ac"><div class="acts"><a class="btn go" href="${stmtUrl(g)}" target="_blank" rel="noopener">📄 Statement</a>${g.shared ? `<button class="btn" data-un="${esc(g.key)}">↩ Undo</button>` : `<button class="btn" data-mk="${esc(g.key)}">✔ Mark</button>`}</div></td></tr>`).join('')}</table>`
        : `<div class="empty">${F.st === 'no' && tot ? '🎉 Is list mein sabka statement share ho gaya.' : 'Is filter mein koi family nahi.'}</div>`}</div>
        <p class="mut">📄 Statement kholkar <b>📤 Share PDF</b> ya <b>⬇ PDF Download</b> dabate hi poori family apne aap ✅ Shared ho jaati hai. Print karke haath se diya ho to yahan ✔ Mark dabaiye. Wapas aane par list apne aap update ho jaati hai.</p></div>`;
  }
  const stmtUrl = g => 'feestatement.php?sid=' + encodeURIComponent(g.kids[0].sid) + (TK === 'sal_token' ? '&tk=sal' : '');
  const famBy = key => families().find(g => g.key === key);
  async function load(quiet) {
    try { D = await api('stmtshare_api.php?a=list'); draw(); if (quiet) toast('List update ho gayi.'); }
    catch (e) { $('app').innerHTML = `<div class="msg">${esc(e.message)}</div>`; }
  }
  document.addEventListener('click', async e => {
    const t = e.target.closest('button, a'); if (!t || !D) return;
    if (t.id === 'rf') return load(true);
    if (t.id === 'pl') return window.print();
    if (t.dataset.st) { F.st = t.dataset.st; saveF(); return draw(); }
    if (t.id === 'nx') { const g = view().shown.find(x => !x.shared); if (g) window.open(stmtUrl(g), '_blank', 'noopener'); return; }
    const mk = t.dataset.mk, un = t.dataset.un;
    if (mk || un) { const g = famBy(mk || un); if (!g) return; t.disabled = true;
      try { await api('stmtshare_api.php?a=' + (mk ? 'mark' : 'unmark'), mk ? { sids: g.kids.map(r => r.sid), how: 'manual' } : { sids: g.kids.map(r => r.sid) }); toast(mk ? 'Shared mark ho gaya ✅' : 'Shared mark hata diya.'); await load(); }
      catch (err) { t.disabled = false; toast(err.message, 7000); } }
  });
  document.addEventListener('change', e => { if (e.target.id === 'fc') { F.cls = e.target.value; saveF(); draw(); } });
  document.addEventListener('input', e => { if (e.target.id === 'fq') { F.q = e.target.value; clearTimeout(draw.t); draw.t = setTimeout(() => { draw(); const el = $('fq'); if (el) { el.focus(); el.setSelectionRange(F.q.length, F.q.length); } }, 250); } });
  // coming back from the statement tab (after sharing) → fresh ticks
  document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible' && D) load(); });
  load();
})();
