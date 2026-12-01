/* Fee Reports — Print setup (owner, 1 Dec 2026: "erp software me fee defaulter list print page setup karo").
   The report's Print button now opens a small setup first: which columns (a ready short list for defaulter lists),
   Landscape / Portrait, A4 / Legal, font size, one class per page with class totals, an empty "Remark / Sign" column.
   The page then prints with the school name, report, month, date, filters, repeating header rows and page numbers.
   Works on any one-header table report (table.lst); reports with two header rows print all columns as they are.
   Loaded after feereports.js; nothing is stored except the last choices in this browser (localStorage). */
'use strict';
(() => {
  const SHORT = ['Sno', 'Class', 'Section', 'Sec', 'Scholar No', 'Sch No', 'Name', "Father's Name", "Father's Mobile No", 'Mobile Number', 'Father Mobile No',
    'Old Due', 'PRV DUE', 'Cur Session Due Fee', 'Due Amount', 'Payable Due', 'Due Fees', 'Net Due Amount', 'Last Payment Date', 'Last Pay', 'Last Paid Amount'];
  const KEY = 'fr_print_v1';
  const load = () => { try { return JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) { return {}; } };
  const save = o => { try { localStorage.setItem(KEY, JSON.stringify(o)); } catch (e) {} };
  const E = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const num = s => { const t = String(s).replace(/[,₹\s]/g, ''); return /^-?\d+(\.\d+)?$/.test(t) ? Number(t) : null; };
  const fmt = n => Math.round(n).toLocaleString('en-IN');
  let OPT = null, COLS = [], ROWS = [], FOOT = null, TWO = false;

  function grab() {
    const t = document.querySelector('table.lst'); if (!t) return false;
    const rows = [...t.rows], h = rows[0];
    TWO = rows.length > 1 && [...h.cells].some(c => c.rowSpan > 1 || c.colSpan > 1);
    if (TWO) { COLS = []; ROWS = []; FOOT = null; return true; }
    COLS = [...h.cells].map(c => (c.innerText ?? c.textContent).trim());
    const body = rows.slice(1); FOOT = body.length && body[body.length - 1].classList.contains('tot') ? body.pop() : null;
    ROWS = body.map(r => [...r.cells].map(c => (c.innerText ?? c.textContent).trim()));
    FOOT = FOOT ? [...FOOT.cells].map(c => (c.innerText ?? c.textContent).trim()) : null;
    return true;
  }
  function defaults() {
    const o = load(), isDef = /Defaulter|Statement|Zero Due/i.test((REP[R] || {}).title || '');
    const short = COLS.filter(c => SHORT.includes(c));
    return { cols: o.colsFor && o.colsFor[R] ? o.colsFor[R].filter(c => COLS.includes(c)) : (isDef && short.length >= 4 ? short : COLS.slice()),
      orient: o.orient || (isDef ? 'landscape' : 'portrait'), paper: o.paper || 'A4', size: o.size || 10, group: COLS.includes('Class'),   // owner 1 Dec 2026: 'all print karne par har class ka alag page' — always, not remembered
      sign: o.sign != null ? o.sign : isDef };
  }
  window.frPrintSetup = function () {
    if (!grab()) return window.print();
    if (TWO) return window.print();
    OPT = defaults(); sheet();
  };
  function sheet() {
    let el = document.getElementById('frPS'); if (!el) { el = document.createElement('div'); el.id = 'frPS'; el.className = 'np'; document.body.appendChild(el); }
    const ck = (c) => `<label class="ps-c"><input type="checkbox" data-col="${E(c)}" ${OPT.cols.includes(c) ? 'checked' : ''}> ${E(c)}</label>`;
    el.innerHTML = `<div class="ps-bg"><div class="ps-box"><h3>🖨 Print setup — ${E((REP[R] || {}).title || 'Report')}</h3>
      <p class="ps-m">${ROWS.length} rows. Choose what to print, then press Print.</p>
      <div class="ps-row"><b>Columns</b> <button class="btn alt" data-p="short">Short list</button> <button class="btn alt" data-p="all">All</button> <button class="btn alt" data-p="none">None</button></div>
      <div class="ps-cols">${COLS.map(ck).join('')}</div>
      <div class="ps-row"><b>Page</b>
        <select id="psO"><option value="landscape" ${OPT.orient === 'landscape' ? 'selected' : ''}>Landscape (wide)</option><option value="portrait" ${OPT.orient === 'portrait' ? 'selected' : ''}>Portrait</option></select>
        <select id="psP"><option ${OPT.paper === 'A4' ? 'selected' : ''}>A4</option><option ${OPT.paper === 'Legal' ? 'selected' : ''}>Legal</option></select>
        <select id="psS">${[8, 9, 10, 11, 12].map(n => `<option value="${n}" ${+OPT.size === n ? 'selected' : ''}>Font ${n}</option>`).join('')}</select></div>
      <div class="ps-row">${COLS.includes('Class') ? `<span class="ps-m" style="margin:0">✔ Har class alag page par chhapegi, class total ke saath, aur aakhir me summary page.</span>` : ''}
        <label><input type="checkbox" id="psR" ${OPT.sign ? 'checked' : ''}> Khaali column "Remark / Sign" jodein</label></div>
      <div class="ps-row" style="justify-content:flex-end"><button class="btn alt" id="psX">Cancel</button> <button class="btn" id="psGo">🖨 Print</button></div></div></div>`;
    el.querySelectorAll('[data-col]').forEach(c => c.onchange = () => { const v = c.dataset.col; OPT.cols = c.checked ? COLS.filter(x => x === v || OPT.cols.includes(x)) : OPT.cols.filter(x => x !== v); });
    el.querySelectorAll('[data-p]').forEach(b => b.onclick = () => { const p = b.dataset.p; OPT.cols = p === 'all' ? COLS.slice() : p === 'none' ? [] : COLS.filter(c => SHORT.includes(c)); sheet(); });
    el.querySelector('#psX').onclick = () => { el.innerHTML = ''; };
    el.querySelector('#psGo').onclick = () => {
      OPT.orient = el.querySelector('#psO').value; OPT.paper = el.querySelector('#psP').value; OPT.size = +el.querySelector('#psS').value;
      OPT.group = COLS.includes('Class'); OPT.sign = el.querySelector('#psR').checked;
      if (!OPT.cols.length) return alertBox('Kam se kam ek column chuniye.');
      const o = load(); o.orient = OPT.orient; o.paper = OPT.paper; o.size = OPT.size; o.sign = OPT.sign; o.colsFor = Object.assign({}, o.colsFor, { [R]: OPT.cols }); save(o);
      el.innerHTML = ''; doPrint();
    };
  }
  function alertBox(m) { const b = document.querySelector('#frPS .ps-m'); if (b) { b.textContent = m; b.style.color = '#b30000'; } }
  function doPrint() {
    const idx = OPT.cols.map(c => COLS.indexOf(c)), ci = COLS.indexOf('Class'), si = COLS.indexOf('Sno');
    const NOSUM = /^Sno$|No\.?$|Mobile|Scholar|Adm|Date|Month|Section|^Sec$|Class|Phone|Roll|%/i;
    const numCol = idx.map((i, j) => !NOSUM.test(OPT.cols[j]) && i !== si && ROWS.length && ROWS.some(r => num(r[i]) !== null) && ROWS.every(r => r[i] === '' || num(r[i]) !== null));
    const head = `<tr>${OPT.cols.map(c => `<th>${E(c)}</th>`).join('')}${OPT.sign ? '<th class="sg">Remark / Sign</th>' : ''}</tr>`;
    const line = (r, k) => `<tr>${idx.map((i, j) => `<td class="${numCol[j] ? 'r' : ''}">${E(j === OPT.cols.indexOf('Sno') && k != null ? k : r[i])}</td>`).join('')}${OPT.sign ? '<td class="sg"></td>' : ''}</tr>`;
    const total = (L, label) => `<tr class="tot">${idx.map((i, j) => `<td class="${numCol[j] ? 'r' : ''}">${numCol[j] ? fmt(L.reduce((n, r) => n + (num(r[i]) || 0), 0)) : j === 0 ? E(label) : ''}</td>`).join('')}${OPT.sign ? '<td></td>' : ''}</tr>`;
    const school = (typeof D !== 'undefined' && D && D.school) || 'SN Mishra Singapore International School', title = (REP[R] || {}).title || 'Report';
    const filt = [F.dses && 'Session ' + F.dses, F.upto && 'Up to ' + F.upto, F.cls && F.cls !== 'All' && 'Class ' + F.cls, F.sec && F.sec !== 'All' && 'Section ' + F.sec].filter(Boolean).join(' · ');
    const top = (sub) => `<div class="ph"><b>${E(school)}</b><span>${E(title)}${sub ? ' — ' + E(sub) : ''}</span><small>${E(filt)}${filt ? ' · ' : ''}Printed ${new Date().toLocaleDateString('en-IN')} ${new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' })}</small></div>`;
    let html = '';
    if (OPT.group && ci >= 0) {
      const G = new Map(); ROWS.forEach(r => { const k = r[ci] || '—'; if (!G.has(k)) G.set(k, []); G.get(k).push(r); });
      [...G.entries()].forEach(([k, L], gi) => { html += `<section class="pg${gi ? ' brk' : ''}">${top('Class ' + k + ' (' + L.length + ')')}<table><thead>${head}</thead><tbody>${L.map((r, n) => line(r, n + 1)).join('')}${total(L, 'Class ' + k + ' total')}</tbody></table></section>`; });
      html += `<section class="pg brk">${top('Summary')}<table><thead><tr><th>Class</th><th>Children</th>${idx.map((i, j) => numCol[j] ? `<th>${E(OPT.cols[j])}</th>` : '').join('')}</tr></thead><tbody>
        ${[...G.entries()].map(([k, L]) => `<tr><td>${E(k)}</td><td class="r">${L.length}</td>${idx.map((i, j) => numCol[j] ? `<td class="r">${fmt(L.reduce((n, r) => n + (num(r[i]) || 0), 0))}</td>` : '').join('')}</tr>`).join('')}
        <tr class="tot"><td>Total</td><td class="r">${ROWS.length}</td>${idx.map((i, j) => numCol[j] ? `<td class="r">${fmt(ROWS.reduce((n, r) => n + (num(r[i]) || 0), 0))}</td>` : '').join('')}</tr></tbody></table></section>`;
    } else html = `<section class="pg">${top('')}<table><thead>${head}</thead><tbody>${ROWS.map((r, n) => line(r, n + 1)).join('')}${total(ROWS, 'Total (' + ROWS.length + ')')}</tbody></table></section>`;
    let pa = document.getElementById('frPA'); if (!pa) { pa = document.createElement('div'); pa.id = 'frPA'; document.body.appendChild(pa); }
    let st = document.getElementById('frPAst'); if (!st) { st = document.createElement('style'); st.id = 'frPAst'; document.head.appendChild(st); }
    st.textContent = `@media print{@page{size:${OPT.paper} ${OPT.orient};margin:8mm 7mm 10mm}body.frpa>*:not(#frPA){display:none!important}body.frpa #frPA{display:block}
      #frPA{font:${OPT.size}px Arial,Helvetica,sans-serif;color:#000}#frPA .brk{break-before:page;page-break-before:always}
      #frPA .ph{display:flex;flex-direction:column;align-items:center;margin-bottom:5px}#frPA .ph b{font-size:${OPT.size + 5}px}#frPA .ph span{font-size:${OPT.size + 2}px;font-weight:bold}#frPA .ph small{font-size:${OPT.size - 1}px}
      #frPA table{border-collapse:collapse;width:100%}#frPA thead{display:table-header-group}#frPA tr{break-inside:avoid;page-break-inside:avoid}
      #frPA th,#frPA td{border:1px solid #555;padding:2px 4px;text-align:left;vertical-align:top}#frPA th{background:#e8e8e8;-webkit-print-color-adjust:exact;print-color-adjust:exact}
      #frPA td.r{text-align:right;white-space:nowrap}#frPA .tot td{font-weight:bold;background:#f2f2f2;-webkit-print-color-adjust:exact;print-color-adjust:exact}#frPA .sg{min-width:110px}}
      #frPA{display:none}`;
    pa.innerHTML = html; document.body.classList.add('frpa');
    const done = () => { document.body.classList.remove('frpa'); window.removeEventListener('afterprint', done); };
    window.addEventListener('afterprint', done); setTimeout(() => window.print(), 50); setTimeout(done, 60000);
  }
  // The report's Print button opens the setup.
  const _render = render;
  render = function () { _render.apply(this, arguments);
    document.querySelectorAll('#frRoot button[onclick="window.print()"]').forEach(b => { b.setAttribute('onclick', 'frPrintSetup()'); b.textContent = '🖨 Print'; }); };
  const st = document.createElement('style'); st.textContent = `.ps-bg{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:50;display:flex;align-items:center;justify-content:center;padding:10px}
    .ps-box{background:#fff;border-radius:10px;padding:14px 16px;max-width:760px;width:100%;max-height:92vh;overflow:auto;font-size:13px}.ps-box h3{margin:0 0 4px}.ps-m{margin:0 0 8px;color:#555}
    .ps-row{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:8px 0}.ps-row select{padding:5px}.ps-cols{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:2px 10px;border:1px solid #ddd;border-radius:8px;padding:8px;max-height:260px;overflow:auto}
    .ps-c{display:flex;gap:5px;align-items:center;font-size:12.5px}@media print{#frPS{display:none!important}}`;
  document.head.appendChild(st);
})();
