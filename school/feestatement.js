'use strict';
// Full fee statement (feestatement.php). Data: feecollect_api.php?a=state (search list) and ?a=statement&sid= (all sessions).
// 25 Nov 2026 (owner: "sibling nahi hai aur confusion ho raha hai, proper banaiye"): children with the same mobile number are
// brothers/sisters (same rule as the Sibling Demand Bill). Page 1 = family table; then one clear statement per child.
(function () {
  const $ = id => document.getElementById(id);
  const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const tok = () => { try { const q = new URLSearchParams(location.search); return localStorage.getItem(q.get('tk') === 'sal' ? 'sal_token' : 'sch_token') || localStorage.getItem('sch_token') || localStorage.getItem('sal_token') || ''; } catch (e) { return ''; } };
  const rs = p => '₹' + Math.round((+p || 0) / 100).toLocaleString('en-IN');
  const MN = { 4: 'April', 5: 'May', 6: 'June', 7: 'July', 8: 'August', 9: 'September', 10: 'October', 11: 'November', 12: 'December', 1: 'January', 2: 'February', 3: 'March' };
  const ord = m => (m + 8) % 12;   // April = 0 … March = 11
  const dmy = d => d ? String(d).slice(0, 10).split('-').reverse().join('-') : '';
  const phone10 = p => { const d = String(p || '').replace(/\D/g, ''); return d.length >= 10 ? d.slice(-10) : ''; };
  async function get(path) { const r = await fetch(path, { cache: 'no-store', headers: { 'X-School-Token': tok() } }); let j = null; try { j = await r.json(); } catch (e) {}
    if (!r.ok || !j || !j.ok) throw Error((j && j.error) || (r.status === 401 ? 'Please log in to the school app first, then open this page again.' : 'Server problem. Please try again.')); return j; }
  let STU = null;
  async function loadStu() { if (!STU) STU = (await get('feecollect_api.php?a=state')).students; return STU; }
  async function search(v) {
    v = v.trim().toLowerCase(); if (v.length < 2) { $('list').innerHTML = ''; return; }
    try { await loadStu(); } catch (e) { $('list').innerHTML = `<div class="msg">${esc(e.message)}</div>`; return; }
    const L = STU.filter(s => [s.name, s.cls, s.father, s.adm, s.phone].join(' ').toLowerCase().includes(v)).slice(0, 25);
    $('list').innerHTML = L.map(s => `<button data-sid="${esc(s.id)}"><b>${esc(s.name)}</b> <small>Class ${esc(s.cls)}${s.section ? '-' + esc(s.section) : ''} · ${esc(s.father || '')} · Adm ${esc(s.adm || '—')}</small></button>`).join('') || '<div class="msg">Nobody found.</div>';
  }
  // One session of one child: fee, concession, paid, balance (balance = fee − concession − paid). 3 Dec 2026 (owner: "samajhne me
  // confusion ho raha hai, payment date bhi add kariye"): formal English like the Payment Acknowledgement, a "Paid on (Receipt)"
  // column (receipts whose lines name that month) and a status per month.
  const M3 = Object.fromEntries(Object.entries(MN).map(([n, m]) => [m.slice(0, 3).toLowerCase(), +n]));
  // months named on a receipt line: "April", "Apr,May", and ranges like "Apr-Jun" / "April to June" (old ERP) → every month in between
  const ORDM = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3], mOf = w => M3[String(w).slice(0, 3).toLowerCase()];
  function monthsIn(t) {
    const out = new Set(); t = String(t || '');
    t.replace(/([A-Za-z]{3,})\s*(?:-|–|to)\s*([A-Za-z]{3,})/g, (all, a, b) => { const x = mOf(a), y = mOf(b); if (x && y) { let i = ORDM.indexOf(x); const j = ORDM.indexOf(y); for (let n = 0; n < 12; n++) { out.add(ORDM[i]); if (i === j) break; i = (i + 1) % 12; } } return ' '; })
      .split(/[^A-Za-z]+/).forEach(w => { const m = w && mOf(w); if (m) out.add(m); });
    return [...out];
  }
  function paidOn(R) {
    const o = {};
    R.forEach(r => (r.lines || []).forEach(l => monthsIn(Array.isArray(l) ? l[2] : l.months).forEach(m => {
      (o[m] = o[m] || []); if (!o[m].some(x => x.no === r.no)) o[m].push({ no: r.no, date: r.date }); })));
    Object.values(o).forEach(L => L.sort((x, y) => String(x.date).localeCompare(String(y.date))));
    return o;
  }
  const yOf = (ses, m) => +String(ses).slice(0, 4) + (m <= 3 ? 1 : 0);
  function sesBlock(S, cur, today) {
    if (S.none) return `<h3>Session ${esc(S.ses)}</h3><p class="note">No fee card for this session (not admitted yet, or no record).</p>`;
    const isCur = S.ses === cur, tm = +today.slice(5, 7), nowO = ord(tm), heads = S.heads.filter(h => !h.na), R = S.receipts || [], PO = paidOn(R);
    const byM = {}; heads.forEach(h => { (byM[h.m] = byM[h.m] || []).push(h); });
    const months = Object.keys(byM).map(Number).sort((a, b) => ord(a) - ord(b));
    let tF = 0, tD = 0, tP = 0, tB = 0;
    const rows = months.map(m => { const H = byM[m], f = H.reduce((a, h) => a + h.amt, 0), d = H.reduce((a, h) => a + h.disc, 0), p = H.reduce((a, h) => a + h.paid - h.disc, 0), b = f - d - p, up = isCur && ord(m) > nowO;
      tF += f; tD += d; tP += p; tB += b;
      const st = b <= 0 ? '<span class="st ok">Paid</span>' : up ? '<span class="st up">Not yet due</span>' : (p + d > 0 ? '<span class="st pt">Partly paid</span>' : '<span class="st du">Due</span>');
      const pon = (PO[m] || []).map(x => `${esc(dmy(x.date))} <small>(${esc(x.no)})</small>`).join('<br>') || '—';
      return `<tr class="${b > 0 && !up ? 'due' : up ? 'up' : ''}"><td><b>${MN[m]} ${yOf(S.ses, m)}</b><br><small>${H.map(h => esc(h.name) + ' ' + rs(h.amt)).join(', ')}</small></td><td class="n">${rs(f)}</td><td class="n">${d ? rs(d) : '—'}</td><td class="n grn">${p ? rs(p) : '—'}</td><td class="n ${b > 0 && !up ? 'red' : ''}">${b > 0 ? rs(b) : '—'}</td><td class="pd">${pon}</td><td>${st}</td></tr>`; }).join('');
    return `<h3>Session ${esc(S.ses)} · Class ${esc(S.cls)}${S.section ? '-' + esc(S.section) : ''}${S.scheme ? ' · ' + esc(S.scheme) : ''}${isCur ? ' · current session' : ''}</h3>
      ${S.src === 'card' ? `<p class="note">From the old ERP fee card${S.from ? ' (' + esc(S.from.replace('Old ERP fee card copied on ', 'copied on ')) + ')' : ''}.</p>` : ''}
      ${S.oldDue ? `<p class="note"><b>Dues brought forward from the previous session:</b> <span class="red">${rs(S.oldDue)}</span></p>` : ''}
      <table class="mt"><tr><th>Month</th><th class="n">Fee</th><th class="n">Concession</th><th class="n">Paid</th><th class="n">Balance</th><th>Paid on (Receipt)</th><th>Status</th></tr>${rows}
        <tr class="tot"><td>Session ${esc(S.ses)} total</td><td class="n">${rs(tF)}</td><td class="n">${tD ? rs(tD) : '—'}</td><td class="n">${rs(tP)}</td><td class="n ${tB > 0 ? 'red' : ''}">${rs(tB)}</td><td></td><td></td></tr></table>
      ${R.length ? `<p class="sub">Payments received in session ${esc(S.ses)}</p><table><tr><th>Date</th><th>Receipt No.</th><th>Towards (head and months)</th><th>Mode</th><th class="n">Amount</th></tr>${R.map(r => `<tr><td>${esc(dmy(r.date))}</td><td>${esc(r.no)}${r.old ? ' <small>(old ERP)</small>' : ''}</td><td>${esc((r.lines || []).map(l => l[1] + (l[2] ? ' (' + l[2] + ')' : '')).join(', '))}</td><td>${esc(r.mode)}</td><td class="n">${rs(r.total)}</td></tr>`).join('')}
        <tr class="tot"><td colspan="4">Total received</td><td class="n">${rs(R.reduce((a, r) => a + (+r.total || 0), 0))}</td></tr></table>` : '<p class="note">No receipt found for this session (new ERP or old ERP archive).</p>'}`;
  }
  // Numbers for one child. "Aaj tak ka baaki" = purana baaki + current session's months up to this month.
  function summ(D) {
    const cur = D.current, today = D.today, nowO = ord(+today.slice(5, 7)), SS = D.sessions;
    const C = SS.find(x => x.ses === cur && !x.none);
    let paid = 0; SS.forEach(x => { if (x.none) return; x.heads.filter(h => !h.na).forEach(h => { paid += h.paid - h.disc; }); });
    const oldNow = C ? C.oldDue : 0;
    let sessTillToday = 0, sessFull = 0;
    if (C) C.heads.filter(h => !h.na).forEach(h => { const due = h.amt - h.paid; sessFull += due; if (ord(h.m) <= nowO) sessTillToday += due; });
    return { paid, oldNow, dueToday: oldNow + sessTillToday, dueMarch: oldNow + sessFull };
  }
  const mthNow = today => MN[+today.slice(5, 7)] + ' ' + today.slice(0, 4);
  function bigBoxes(z, cur, today) {
    return `<div class="big"><div><span>Total paid (all sessions)</span><b class="grn">${rs(z.paid)}</b></div><div><span>Previous session dues</span><b class="${z.oldNow ? 'red' : ''}">${rs(z.oldNow)}</b></div><div><span>Outstanding till ${esc(mthNow(today))}</span><b class="${z.dueToday > 0 ? 'red' : 'grn'}">${z.dueToday > 0 ? rs(z.dueToday) : 'Nil'}</b></div><div><span>Balance till March ${esc('20' + cur.slice(5))}</span><b class="${z.dueMarch > 0 ? 'red' : 'grn'}">${rs(z.dueMarch)}</b></div></div>
      <p class="note"><b>Outstanding till ${esc(mthNow(today))}</b> = previous session dues + unpaid months of this session up to ${esc(MN[+today.slice(5, 7)])}. <b>Balance till March</b> also adds the months not yet due. Nothing is counted twice.</p>`;
  }
  function childPage(D, sibNames, idx, total, cur, today) {
    const s = D.student, z = summ(D), SS = D.sessions;
    const others = sibNames.filter(n => n !== s.name);
    return `<div class="pg ${idx ? 'pb' : ''}"><div class="hd"><h1>${esc((D.school || '').toUpperCase())}</h1><p>Jagannathpur, Near Sikhdi Khandak, Bhadohi - 221403 (U.P.)</p><h2>FEE STATEMENT · Session ${esc(SS[0].ses)} to ${esc(cur)}</h2>${total > 1 ? `<p class="note">Student ${idx + 1} of ${total} (same mobile number)</p>` : ''}</div>
      <div class="who"><div>Student: <b>${esc(s.name)}</b></div><div>Class: <b>${esc(s.cls)}${s.section ? '-' + esc(s.section) : ''}</b> · Adm. No. <b>${esc(s.adm || '—')}</b></div><div>Father: <b>${esc(s.father || '—')}</b></div><div>Mobile: <b>${esc(s.phone || '—')}</b> · Statement as on: <b>${esc(dmy(today))}</b></div>${others.length ? `<div>Siblings (same mobile): <b>${others.map(esc).join(', ')}</b></div>` : ''}</div>
      ${bigBoxes(z, cur, today)}
      ${(() => { const L = allRc(D); return L.length ? `<p class="note"><b>Last payment:</b> ${esc(dmy(L[0].date))} · ${rs(L[0].amt)} · Receipt ${esc(L[0].no)}${L[0].mode ? ' (' + esc(L[0].mode) + ')' : ''} · Session ${esc(L[0].ses)}. Month-wise payment dates are in the "Paid on (Receipt)" column below.</p>` : ''; })()}
      <p class="sub">Session-wise summary</p>
      <table><tr><th>Session</th><th class="n">Fee</th><th class="n">Concession</th><th class="n">Paid</th><th class="n">Balance</th></tr>${SS.map(x => { const q = sums(x, cur, today); return q ? `<tr><td>${esc(x.ses)}${x.ses === cur ? ' (current)' : ''}</td><td class="n">${rs(q.f)}</td><td class="n">${q.d ? rs(q.d) : '—'}</td><td class="n grn">${rs(q.p)}</td><td class="n ${q.b > 0 ? 'red' : ''}">${rs(q.b)}</td></tr>` : `<tr><td>${esc(x.ses)}</td><td colspan="4" class="note">no fee card</td></tr>`; }).join('')}</table>
      <p class="note">A session's balance is carried into the next session as "previous session dues", so in the boxes above it is counted only once.</p>
      ${SS.map(x => sesBlock(x, cur, today)).join('')}
      <div class="sign"><span>Accountant</span><span>Principal</span><span>Chairman</span></div>
      <p class="note" style="text-align:center">This is a computer-generated statement as per the school records on ${esc(dmy(today))}.</p></div>`;
  }
  function sums(S, cur, today) {
    if (S.none) return null; const isCur = S.ses === cur, nowO = ord(+today.slice(5, 7)), H = S.heads.filter(h => !h.na);
    const f = H.reduce((a, h) => a + h.amt, 0), d = H.reduce((a, h) => a + h.disc, 0), p = H.reduce((a, h) => a + h.paid - h.disc, 0);
    return { f, d, p, b: f - d - p };
  }
  // 3 Dec 2026 (owner: "isme payment date add karo" on the family page): every receipt of the child, all sessions, newest first
  const allRc = D => D.sessions.filter(x => !x.none).flatMap(x => (x.receipts || []).map(r => ({ ses: x.ses, no: r.no, date: r.date, mode: r.mode, amt: +r.total || 0,
    what: (r.lines || []).map(l => l[1] + (l[2] ? ' (' + l[2] + ')' : '')).join(', ') }))).sort((a, b) => String(b.date).localeCompare(String(a.date)) || String(b.no).localeCompare(String(a.no)));
  const lastPay = D => { const r = allRc(D)[0]; return r ? `${esc(dmy(r.date))}<br><small>${rs(r.amt)} · Rcpt ${esc(r.no)}</small>` : '<small>No receipt</small>'; };
  function familyPage(list, cur) {
    const today = list[0].D.today;
    const rowsH = list.map(x => { const z = x.z; return `<tr><td><b>${esc(x.D.student.name)}</b><br><small>Class ${esc(x.D.student.cls)}${x.D.student.section ? '-' + esc(x.D.student.section) : ''} · Adm. No. ${esc(x.D.student.adm || '—')}</small></td><td class="n grn">${rs(z.paid)}</td><td class="n">${lastPay(x.D)}</td><td class="n ${z.oldNow ? 'red' : ''}">${rs(z.oldNow)}</td><td class="n red"><b>${rs(z.dueToday)}</b></td><td class="n red">${rs(z.dueMarch)}</td></tr>`; }).join('');
    const PH = list.flatMap(x => allRc(x.D).map(r => Object.assign({ name: x.D.student.name }, r))).sort((a, b) => String(b.date).localeCompare(String(a.date)) || String(b.no).localeCompare(String(a.no)));
    const T = list.reduce((a, x) => ({ paid: a.paid + x.z.paid, oldNow: a.oldNow + x.z.oldNow, dueToday: a.dueToday + x.z.dueToday, dueMarch: a.dueMarch + x.z.dueMarch }), { paid: 0, oldNow: 0, dueToday: 0, dueMarch: 0 });
    return `<div class="pg"><div class="hd"><h1>${esc((list[0].D.school || '').toUpperCase())}</h1><p>Jagannathpur, Near Sikhdi Khandak, Bhadohi - 221403 (U.P.)</p><h2>FAMILY FEE SUMMARY · Mobile ${esc(list[0].D.student.phone || '—')}</h2></div>
      <p class="note">${list.length} students are registered on this mobile number. A detailed statement of each student follows on the next pages.</p>
      <table><tr><th>Student</th><th class="n">Total paid</th><th class="n">Last payment</th><th class="n">Previous session dues</th><th class="n">Outstanding till ${esc(mthNow(today))}</th><th class="n">Balance till March</th></tr>${rowsH}
        <tr class="tot"><td>Family total</td><td class="n grn">${rs(T.paid)}</td><td></td><td class="n">${rs(T.oldNow)}</td><td class="n red">${rs(T.dueToday)}</td><td class="n red">${rs(T.dueMarch)}</td></tr></table>
      ${PH.length ? `<p class="sub">Payment history of the family (all sessions, latest first)</p><table><tr><th>Date</th><th>Student</th><th>Session</th><th>Receipt No.</th><th>Towards (head and months)</th><th>Mode</th><th class="n">Amount</th></tr>
        ${PH.map(r => `<tr><td>${esc(dmy(r.date))}</td><td>${esc(r.name)}</td><td>${esc(r.ses)}</td><td>${esc(r.no)}</td><td><small>${esc(r.what)}</small></td><td>${esc(r.mode)}</td><td class="n">${rs(r.amt)}</td></tr>`).join('')}
        <tr class="tot"><td colspan="6">Total received (receipts listed)</td><td class="n">${rs(PH.reduce((a, r) => a + r.amt, 0))}</td></tr></table>` : ''}
      <p class="note">${T.dueToday > 0 ? `The family's outstanding amount payable till ${esc(mthNow(today))} is <b>${rs(T.dueToday)}</b>. You are requested to clear it at the earliest. Kindly ignore this if already paid.` : `Thank you. All dues payable till ${esc(mthNow(today))} are cleared.`}</p>
      <div class="sign"><span>Accountant</span><span>Principal</span><span>Chairman</span></div></div>`;
  }
  async function open(sid) {
    $('list').innerHTML = ''; $('out').innerHTML = '<div class="msg">Statement ban raha hai…</div>';
    let D;
    try { D = await get('feecollect_api.php?a=statement&sid=' + encodeURIComponent(sid)); } catch (e) { $('out').innerHTML = `<div class="msg">${esc(e.message)}</div>`; return; }
    // Same mobile number = brothers/sisters (same rule as Sibling Demand Bill).
    let sibs = [];
    try { await loadStu(); const p = phone10(D.student.phone); if (p) sibs = STU.filter(x => phone10(x.phone) === p && x.ledger !== false); } catch (e) { sibs = []; }
    if (!sibs.some(x => x.id === sid)) sibs.unshift({ id: sid });
    let list;
    try { list = await Promise.all(sibs.map(x => x.id === sid ? Promise.resolve(D) : get('feecollect_api.php?a=statement&sid=' + encodeURIComponent(x.id)))); } catch (e) { list = [D]; }
    list = list.map(x => ({ D: x, z: summ(x) }));
    const cur = D.current, today = D.today;
    const names = list.map(x => x.D.student.name);
    const pages = (list.length > 1 ? [familyPage(list, cur)] : []).concat(list.map((x, i) => childPage(x.D, names, i, list.length, cur, today)));
    $('out').innerHTML = pages.join('');
    ['pr', 'dl', 'sh', 'mk'].forEach(k => { $(k).style.display = ''; });
    document.title = 'Fee Statement — ' + D.student.name + ' (' + D.student.cls + ')' + (list.length > 1 ? ' + ' + (list.length - 1) + ' bhai/behen' : '');
    CUR = { sids: list.map(x => x.D.student.id), names: names, phone: phone10(D.student.phone), due: list.reduce((a, x) => a + x.z.dueToday, 0),
      school: D.school || '', file: ('Fee-Statement-' + D.student.name + '-' + D.student.cls).replace(/[^A-Za-z0-9\-]+/g, '-').replace(/-+/g, '-') + '.pdf' };
    shareState(); loadShared();
  }

  // ---------------- PDF download / share + "shared" mark (owner, 2 Dec 2026) ----------------
  // The PDF is drawn from the same pages that print (A4 width), so it looks the same on every phone. Libraries load only here.
  let CUR = null, PDFLIB = null;
  function toast(t, ms) { const el = $('toast'); el.textContent = t; el.style.display = 'block'; clearTimeout(toast.t); toast.t = setTimeout(() => { el.style.display = 'none'; }, ms || 5000); }
  async function post(path, body) { const r = await fetch(path, { method: 'POST', cache: 'no-store', headers: { 'Content-Type': 'application/json', 'X-School-Token': tok() }, body: JSON.stringify(body) }); let j = null; try { j = await r.json(); } catch (e) {}
    if (!r.ok || !j || !j.ok) throw Error((j && j.error) || 'Server problem. Please try again.'); return j; }
  const loadJs = src => new Promise((ok, bad) => { const s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = () => bad(Error('PDF tool load nahi hua. Internet check karke dobara dabaiye.')); document.head.appendChild(s); });
  async function libs() { if (!PDFLIB) PDFLIB = (async () => { await loadJs('vendor/html2canvas.min.js'); await loadJs('vendor/jspdf.umd.min.js'); })(); try { await PDFLIB; } catch (e) { PDFLIB = null; throw e; } }
  async function makePdf() {
    await libs();
    const { jsPDF } = window.jspdf, pdf = new jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait', compress: true });
    const W = 194, H = 281, M = 8; let first = true;
    document.body.classList.add('cap');
    try {
      for (const el of document.querySelectorAll('#out .pg')) {
        const cv = await window.html2canvas(el, { scale: 2, backgroundColor: '#ffffff', windowWidth: 900, logging: false });
        const slice = Math.floor(cv.width * H / W);                 // canvas pixels that fit on one A4 page
        for (let y = 0; y < cv.height; y += slice) {
          const h = Math.min(slice, cv.height - y), part = document.createElement('canvas'); part.width = cv.width; part.height = h;
          part.getContext('2d').drawImage(cv, 0, y, cv.width, h, 0, 0, cv.width, h);
          if (!first) pdf.addPage(); first = false;
          pdf.addImage(part.toDataURL('image/jpeg', 0.9), 'JPEG', M, M, W, h * W / cv.width);
        }
      }
    } finally { document.body.classList.remove('cap'); }
    return pdf.output('blob');
  }
  function download(blob) { const a = document.createElement('a'), u = URL.createObjectURL(blob); a.href = u; a.download = CUR.file; document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(u), 60000); }
  async function mark(how) {
    try { const r = await post('stmtshare_api.php?a=mark', { sids: CUR.sids, how }); CUR.shared = { date: r.date, by: r.by, how }; shareState(); }
    catch (e) { toast('PDF ho gaya, par "shared" mark nahi hua: ' + e.message, 8000); }
  }
  const HOW = { 'pdf-share': 'PDF share', 'pdf-download': 'PDF download', print: 'print', manual: 'mark kiya' };
  function shareState() {
    const el = $('shst'); if (!CUR) return; el.style.display = '';
    if (CUR.shared) { el.className = 'shst ok'; el.textContent = '✅ Shared ' + dmy(CUR.shared.date) + ' · ' + (CUR.shared.by || '') + ' · ' + (HOW[CUR.shared.how] || '') + (CUR.sids.length > 1 ? ' · poori family (' + CUR.sids.length + ' bachche)' : ''); $('mk').textContent = '↩ Undo shared'; }
    else { el.className = 'shst'; el.textContent = '⏳ Is family ko statement abhi share nahi hua.' + (CUR.sids.length > 1 ? ' (' + CUR.sids.length + ' bachche ek hi PDF mein)' : ''); $('mk').textContent = '✔ Mark shared'; }
  }
  async function loadShared() {   // what the share list already knows about this family
    try { const r = await get('stmtshare_api.php?a=status&sids=' + encodeURIComponent(CUR.sids.join(','))); const mine = r.rows;
      CUR.shared = mine.length && mine.every(x => x.shared) ? mine.map(x => x.shared).sort((a, b) => b.date.localeCompare(a.date))[0] : null; shareState(); } catch (e) { /* list is optional here */ }
  }
  async function busy(btn, fn) { const t = btn.textContent; btn.disabled = true; btn.textContent = '⏳ PDF ban raha hai…'; try { await fn(); } catch (e) { toast(e.message, 8000); } finally { btn.disabled = false; btn.textContent = t; } }
  $('dl').addEventListener('click', () => busy($('dl'), async () => { const b = await makePdf(); download(b); toast('PDF download ho gaya: ' + CUR.file); await mark('pdf-download'); }));
  $('sh').addEventListener('click', () => busy($('sh'), async () => {
    const b = await makePdf(), f = new File([b], CUR.file, { type: 'application/pdf' });
    const text = 'Namaste 🙏 ' + CUR.school + ' se ' + CUR.names.join(', ') + ' ka fee statement (PDF). Aaj tak ka baaki: ' + rs(CUR.due) + '.';
    if (navigator.canShare && navigator.canShare({ files: [f] })) {
      try { await navigator.share({ files: [f], title: document.title, text }); } catch (e) { if (e && e.name === 'AbortError') return toast('Share band kar diya — mark nahi hua.'); throw e; }
      await mark('pdf-share'); toast('Share ho gaya ✅');
    } else {   // computer browser without file share: download, then open the parent's WhatsApp chat to attach it
      download(b);
      const a = document.createElement('a'); a.href = 'https://wa.me/' + (CUR.phone ? '91' + CUR.phone : '') + '?text=' + encodeURIComponent(text); a.target = '_blank'; a.rel = 'noopener'; a.click();
      await mark('pdf-share'); toast('PDF download ho gaya aur WhatsApp chat khul gayi — 📎 se PDF attach karke bhej dijiye.', 9000);
    }
  }));
  $('mk').addEventListener('click', async () => {
    try { if (CUR.shared) { await post('stmtshare_api.php?a=unmark', { sids: CUR.sids }); CUR.shared = null; shareState(); toast('Shared mark hata diya.'); }
      else { await mark('manual'); toast('Shared mark ho gaya ✅'); } } catch (e) { toast(e.message, 8000); }
  });
  window.addEventListener('afterprint', () => { if (CUR && !CUR.shared) toast('Print / PDF save kiya? Parent ko diya ho to "✔ Mark shared" dabaiye.', 8000); });
  $('q').addEventListener('input', e => search(e.target.value));
  $('list').addEventListener('click', e => { const b = e.target.closest('button[data-sid]'); if (b) { history.replaceState(null, '', '?sid=' + encodeURIComponent(b.dataset.sid) + (/[?&]tk=sal/.test(location.search) ? '&tk=sal' : '')); open(b.dataset.sid); } });
  $('pr').addEventListener('click', () => window.print());
  const sid = new URLSearchParams(location.search).get('sid'); if (sid) open(sid);
})();
