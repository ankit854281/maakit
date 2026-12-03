'use strict';
/* Fee Payment Acknowledgement (sibling-wise) + Fee Collection Summary for the Chairman (owner, 2 Dec 2026).
   Data: demandbill_api.php — ?a=paid&date= (families with a receipt that day) and ?a=bill&sid= (one family). Same figures and
   sibling rule (same mobile number) as the Sibling Demand Bill; amounts in rupees. Read only — nothing is saved.
   Per child: amount received on the day (receipt nos., mode), total received this session, fees paid up to (last month from
   April with every head cleared), outstanding payable till the bill month (period + amount, previous-session dues included),
   instalments not yet due (rest of the session). Wording is formal English for parents and the Chairman.
   URL: ?date=YYYY-MM-DD (list of that day) · ?sid=…&date=… (that family directly) · &tk=sal (Manager / Salary app login). */
(function () {
  const $ = id => document.getElementById(id);
  const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const QS = new URLSearchParams(location.search), TK = QS.get('tk') === 'sal' ? 'sal_token' : 'sch_token';
  const tok = () => { try { return localStorage.getItem(TK) || localStorage.getItem('sch_token') || localStorage.getItem('sal_token') || ''; } catch (e) { return ''; } };
  const rs = n => '₹' + Math.round(+n || 0).toLocaleString('en-IN');
  const dmy = d => d ? String(d).slice(0, 10).split('-').reverse().join('-') : '';
  const today = () => { const d = new Date(); return new Date(d - d.getTimezoneOffset() * 6e4).toISOString().slice(0, 10); };
  const MONS = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'January', 'February', 'March'];
  const phone10 = p => { const d = String(p || '').replace(/\D/g, ''); return d.length >= 10 ? d.slice(-10) : ''; };
  const ADDR = 'Jagannathpur, Near Sikhdi Khandak, Bhadohi - 221403 (U.P.)';
  function toast(t, ms) { const el = $('toast'); el.textContent = t; el.style.display = 'block'; clearTimeout(toast.t); toast.t = setTimeout(() => { el.style.display = 'none'; }, ms || 5000); }
  async function get(path) {
    const r = await fetch(path, { cache: 'no-store', headers: { 'X-School-Token': tok() } }); let j = null; try { j = await r.json(); } catch (e) {}
    if (!r.ok || !j || !j.ok) throw Error((j && j.error) || (r.status === 401 ? 'Please log in to the school ERP first, then open this page again.' : 'Server problem. Please try again.')); return j;
  }

  let H = null, FAMS = [], DAY = QS.get('date') || today(), VIEW = 'list', CUR = -1, Q = '';
  const monY = m => { const i = MONS.indexOf(m), y = +String(H.ses).slice(0, 4); return m + ' ' + (i >= 9 ? y + 1 : y); };
  const range = L => !L.length ? '' : L.length === 1 ? monY(L[0]) : monY(L[0]) + ' – ' + monY(L[L.length - 1]);

  // ---------------- figures for one child ----------------
  function calc(k) {
    const byM = new Map(); k.heads.forEach(h => { if (h.amt > 0) { if (!byM.has(h.m)) byM.set(h.m, []); byM.get(h.m).push(h); } });
    const months = MONS.filter(m => byM.has(m)), owe = m => byM.get(m).reduce((n, h) => n + Math.max(0, h.due), 0), isNow = m => byM.get(m).some(h => h.now);
    let upTo = ''; if (!(k.total.oldDue > 0)) for (const m of months) { if (owe(m) > 0) break; upTo = m; }
    const dueNow = months.filter(m => isNow(m) && owe(m) > 0), dueLater = months.filter(m => !isNow(m) && owe(m) > 0);
    // receipts of the day from any session (k.day, from the API) — else this session's receipts of that date
    const rc = Array.isArray(k.day) ? k.day : k.receipts.filter(r => r.date === DAY).map(r => Object.assign({ session: H.ses }, r));
    return { upTo, dueNow, dueLater, nowAmt: k.total.now, laterAmt: Math.max(0, k.total.due - k.total.now), oldDue: k.total.oldDue,
      dayAmt: rc.reduce((n, r) => n + r.amt, 0), dayRc: rc, sesPaid: k.total.received, hasMonths: months.length > 0, months, byM };
  }
  const famTot = F => F.reduce((a, k) => { const c = calc(k); a.day += c.dayAmt; a.now += c.nowAmt; a.later += c.laterAmt; a.ses += c.sesPaid; return a; }, { day: 0, now: 0, later: 0, ses: 0 });

  // ---------------- pages ----------------
  const head = (title) => `<div class="hd"><img src="img/snmsis-logo.png" alt=""><div class="t"><h1>${esc(String(H.school).toUpperCase())}</h1><p>${ADDR}</p></div><img src="img/snmsis-logo.png" alt="" style="visibility:hidden"></div>
    <div class="ttl">${esc(title)}</div>`;
  const rcTxt = r => (r.date ? dmy(r.date) + ' · ' : '') + 'Receipt No. ' + esc(r.no) + (r.mode ? ', ' + esc(r.mode) : '') + (r.session && r.session !== H.ses ? ' — towards session ' + esc(r.session) + ' dues' : '');
  // owner, 2 Dec 2026 ("payment date to bhi dikhaye"): which receipt paid which month — from the receipt lines' months
  const M3 = MONS.map(m => m.slice(0, 3).toLowerCase());
  // "April", "Apr,May" and old-ERP ranges "Apr-Jun" / "April to June" → every month in between (3 Dec 2026)
  function monthsIn(t) {
    const out = new Set(), ix = w => M3.indexOf(String(w).slice(0, 3).toLowerCase());
    String(t || '').replace(/([A-Za-z]{3,})\s*(?:-|–|to)\s*([A-Za-z]{3,})/g, (all, a, b) => { let i = ix(a); const j = ix(b); if (i >= 0 && j >= 0) for (let n = 0; n < 12; n++) { out.add(MONS[i]); if (i === j) break; i = (i + 1) % 12; } return ' '; })
      .split(/[^A-Za-z]+/).forEach(w => { const i = w ? ix(w) : -1; if (i >= 0) out.add(MONS[i]); });
    return [...out];
  }
  function paidOn(k) {
    const o = {};
    k.receipts.forEach(r => (r.lines || []).forEach(l => monthsIn(l.months).forEach(m => {
      (o[m] = o[m] || []); if (!o[m].some(x => x.no === r.no)) o[m].push({ no: r.no, date: r.date }); })));
    Object.values(o).forEach(L => L.sort((a, b) => String(a.date).localeCompare(String(b.date))));
    return o;
  }
  function monthTable(k, c) {
    if (!c.hasMonths && !(c.oldDue > 0)) return '';
    const PO = paidOn(k), pon = m => (PO[m] || []).map(x => `${dmy(x.date)} <span class="mut">(${esc(x.no)})</span>`).join('<br>') || '—';
    let tF = 0, tP = 0, tC = 0, tB = 0;
    const rows = c.months.map(m => { const L = c.byM.get(m), f = L.reduce((n, h) => n + h.amt, 0), p = L.reduce((n, h) => n + h.paid, 0), cn = L.reduce((n, h) => n + h.conc, 0), b = L.reduce((n, h) => n + Math.max(0, h.due), 0), now = L.some(h => h.now);
      tF += f; tP += p; tC += cn; tB += b;
      const st = b <= 0 ? '<span class="st ok">Paid</span>' : !now ? '<span class="st up">Not yet due</span>' : (p + cn > 0 ? '<span class="st pt">Partly paid</span>' : '<span class="st du">Due</span>');
      return `<tr class="${b <= 0 ? '' : now ? 'due' : 'up'}"><td>${esc(monY(m))}</td><td class="n">${rs(f)}</td><td class="n">${p ? rs(p) : '—'}</td><td class="n">${cn ? rs(cn) : '—'}</td><td class="n ${b > 0 && now ? 'red' : ''}">${b ? rs(b) : '—'}</td><td class="pd">${pon(m)}</td><td>${st}</td></tr>`; }).join('');
    const old = c.oldDue > 0 ? `<tr class="due"><td>Previous session dues</td><td class="n">${rs(c.oldDue)}</td><td class="n">—</td><td class="n">—</td><td class="n red">${rs(c.oldDue)}</td><td class="pd">—</td><td><span class="st du">Due</span></td></tr>` : '';
    return `<table class="mt"><tr><th>Month</th><th class="n">Fee</th><th class="n">Paid</th><th class="n">Concession</th><th class="n">Balance</th><th>Paid on (Receipt)</th><th>Status</th></tr>${old}${rows}
      <tr class="tot"><td>Total</td><td class="n">${rs(tF + (c.oldDue > 0 ? c.oldDue : 0))}</td><td class="n">${rs(tP)}</td><td class="n">${tC ? rs(tC) : '—'}</td><td class="n">${rs(tB + (c.oldDue > 0 ? c.oldDue : 0))}</td><td></td><td></td></tr></table>`;
  }
  function kidBox(k) {
    const c = calc(k), upto = H.upto + ' ' + H.uptoYear;
    return `<div class="kid"><h3>${esc(k.name)} <span>· Class ${esc(k.cls)}${k.section ? '-' + esc(k.section) : ''}${k.adm ? ' · Adm. No. ' + esc(k.adm) : ''}</span></h3>
      <div class="kv"><div><span>Paid on ${dmy(DAY)}</span><b class="grn">${rs(c.dayAmt)}</b></div><div><span>Fees paid up to</span><b>${c.upTo ? esc(monY(c.upTo)) : c.oldDue > 0 ? 'Previous dues pending' : '—'}</b></div>
        <div><span>Outstanding till ${esc(upto)}</span><b class="${c.nowAmt > 0 ? 'red' : 'grn'}">${c.nowAmt > 0 ? rs(c.nowAmt) : 'Nil'}</b></div><div><span>Balance for full session</span><b>${rs(c.nowAmt + c.laterAmt)}</b></div></div>
      <p class="rcl">${c.dayRc.length ? c.dayRc.map(r => rs(r.amt) + ' — ' + rcTxt(r)).join('<br>') : 'No payment on this date.'}${c.sesPaid ? ` · Total paid in session ${esc(H.ses)}: <b>${rs(c.sesPaid)}</b>` : ''}</p>
      ${monthTable(k, c)}
      ${c.nowAmt > 0 ? `<p class="rcl"><b>Pending months:</b> ${esc(range(c.dueNow))}${c.oldDue > 0 ? (c.dueNow.length ? ' and ' : '') + 'previous session dues' : ''} — <b class="red">${rs(c.nowAmt)}</b> to be paid now.${c.laterAmt > 0 ? ` ${esc(range(c.dueLater))} (${rs(c.laterAmt)}) will fall due later.` : ''}</p>` : `<p class="rcl grn"><b>No dues till ${esc(upto)}.</b>${c.laterAmt > 0 ? ` ${esc(range(c.dueLater))} (${rs(c.laterAmt)}) will fall due later.` : ''}</p>`}</div>`;
  }
  function famPage(F) {
    const T = famTot(F), k0 = F[0], upto = H.upto + ' ' + H.uptoYear, many = F.length > 1;
    return `<div class="pg">${head('FEE PAYMENT ACKNOWLEDGEMENT' + (many ? ' (FAMILY)' : ''))}
      <div class="meta"><span>Session: <b>${esc(H.ses)}</b></span><span>Payment date: <b>${dmy(DAY)}</b></span><span>Issued on: <b>${esc(H.date)}</b></span></div>
      <div class="who"><div>Parent / Guardian: <b>${esc(k0.father || '—')}</b></div><div>Mobile: <b>${esc(k0.mobile || '—')}</b></div>${many ? `<div>Students: <b>${F.length}</b> (siblings)</div>` : ''}</div>
      <p style="margin:4px 0 6px">Dear Parent,<br>We gratefully acknowledge the fee payment received on <b>${dmy(DAY)}</b>. The position of the account after this payment is given below.</p>
      ${F.map(kidBox).join('')}
      ${many ? `<table class="sum"><tr><th>Family summary</th><th class="n">Received on ${dmy(DAY)}</th><th class="n">Outstanding till ${esc(upto)}</th><th class="n">Session balance</th></tr>
        ${F.map(k => { const c = calc(k); return `<tr><td>${esc(k.name)} <span class="mut">(${esc(k.cls)})</span></td><td class="n grn">${rs(c.dayAmt)}</td><td class="n ${c.nowAmt > 0 ? 'red' : ''}">${rs(c.nowAmt)}</td><td class="n">${rs(c.nowAmt + c.laterAmt)}</td></tr>`; }).join('')}
        <tr class="tot"><td>Total</td><td class="n grn">${rs(T.day)}</td><td class="n red">${rs(T.now)}</td><td class="n">${rs(T.now + T.later)}</td></tr></table>` : ''}
      ${T.now > 0 ? `<div class="note">After this payment, an amount of <b>${rs(T.now)}</b> remains outstanding up to <b>${esc(upto)}</b>. You are requested to clear the outstanding dues at the earliest. Kindly ignore this notice if the payment has already been made.</div>`
        : `<div class="note ok">Thank you. All fees payable up to <b>${esc(upto)}</b> have been cleared.${T.later > 0 ? ` Instalments of <b>${rs(T.later)}</b> for the remaining months of the session will fall due as per the school fee schedule.` : ''}</div>`}
      <div class="sign"><span>Accountant</span><span>Principal</span></div>
      <div class="foot">This is a computer-generated acknowledgement. Fee figures are as per the school records on ${esc(H.date)}.</div></div>`;
  }
  function sumPage() {
    const rows = FAMS.map(F => ({ F, T: famTot(F), rc: F.flatMap(k => calc(k).dayRc.map(r => r.no)) })), upto = H.upto + ' ' + H.uptoYear;
    const G = rows.reduce((a, r) => ({ day: a.day + r.T.day, now: a.now + r.T.now, kids: a.kids + r.F.filter(k => calc(k).dayAmt > 0).length }), { day: 0, now: 0, kids: 0 });
    return `<div class="pg">${head('FEE COLLECTION SUMMARY')}
      <div class="meta"><span>Session: <b>${esc(H.ses)}</b></span><span>Collection date: <b>${dmy(DAY)}</b></span><span>Prepared on: <b>${esc(H.date)}</b></span></div>
      <p style="margin:4px 0 6px">Respected Sir,<br>The fee collection for <b>${dmy(DAY)}</b> and the outstanding position of each family after the payment are submitted below.</p>
      <table class="sum"><tr><th>#</th><th>Student(s) / Class</th><th>Parent / Mobile</th><th>Receipt No.</th><th class="n">Amount received</th><th>Fees paid up to</th><th class="n">Outstanding till ${esc(upto)}</th></tr>
        ${rows.map((r, i) => `<tr><td>${i + 1}</td><td>${r.F.map(k => `<b>${esc(k.name)}</b> <span class="mut">${esc(k.cls)}</span>`).join('<br>')}</td><td>${esc(r.F[0].father || '')}<br><span class="mut">${esc(phone10(r.F[0].mobile))}</span></td>
          <td>${esc(r.rc.join(', '))}</td><td class="n grn"><b>${rs(r.T.day)}</b></td><td>${r.F.map(k => { const c = calc(k); return esc(c.upTo ? monY(c.upTo) : c.oldDue > 0 ? 'Prev. session due' : '—'); }).join('<br>')}</td><td class="n ${r.T.now > 0 ? 'red' : ''}">${rs(r.T.now)}</td></tr>`).join('')}
        <tr class="tot"><td colspan="4">Total — ${rows.length} famil${rows.length === 1 ? 'y' : 'ies'}, ${G.kids} student${G.kids === 1 ? '' : 's'}</td><td class="n grn">${rs(G.day)}</td><td></td><td class="n red">${rs(G.now)}</td></tr></table>
      ${(H.dayAll || []).some(x => !x.shown) ? `<p class="rcl">Also received on ${dmy(DAY)} from students without a ${esc(H.ses)} fee card: ${(H.dayAll || []).filter(x => !x.shown).map(x => esc(x.name) + ' (' + esc(x.cls) + ', Receipt ' + esc(x.no) + ') ' + rs(x.amt)).join('; ')}.</p>` : ''}
      <div class="note">Total collection on ${dmy(DAY)}: <b>${rs((H.dayAll || []).length ? (H.dayAll || []).reduce((n, x) => n + x.amt, 0) : G.day)}</b>. Outstanding of these families after today's payments (payable till ${esc(upto)}): <b>${rs(G.now)}</b>.</div>
      <div class="sign"><span>Accountant</span><span>Principal</span><span>Chairman</span></div>
      <div class="foot">Computer-generated summary from the Fee Receipt records. Cancelled receipts are excluded.</div></div>`;
  }

  // ---------------- screen ----------------
  function bar() {
    const pdfBtns = `<button class="y" data-a="print">🖨 Print</button><button data-a="dl">⬇ PDF Download</button><button class="g" data-a="share">📤 Share PDF</button>`;
    $('bar').innerHTML = VIEW === 'list'
      ? `<input type="date" id="dt" value="${esc(DAY)}" max="${today()}" aria-label="Payment date"><button data-a="sum" ${FAMS.length ? '' : 'disabled'}>📊 Chairman Summary</button><button class="l" data-a="all" ${FAMS.length ? '' : 'disabled'}>🧾 All Acknowledgements</button><input type="search" id="q" placeholder="Search name, father, mobile" value="${esc(Q)}">`
      : `<button class="l" data-a="back">← Back to list</button>${pdfBtns}`;
  }
  function drawList() {
    VIEW = 'list'; bar();
    const T = FAMS.reduce((a, F) => { const t = famTot(F); return { day: a.day + t.day, now: a.now + t.now }; }, { day: 0, now: 0 });
    const ALL = H.dayAll || [], miss = ALL.filter(x => !x.shown), allAmt = ALL.reduce((n, x) => n + x.amt, 0);
    $('kp').innerHTML = `<div><span>Receipts on ${dmy(DAY)}</span><b>${ALL.length}</b></div><div><span>Total collection</span><b class="grn">${rs(allAmt)}</b></div><div><span>Families</span><b>${FAMS.length}</b></div><div><span>Their outstanding now</span><b class="red">${rs(T.now)}</b></div>`;
    const q = Q.trim().toLowerCase(), L = FAMS.map((F, i) => ({ F, i })).filter(x => !q || x.F.some(k => [k.name, k.father, k.mobile, k.adm].join(' ').toLowerCase().includes(q)));
    $('fl').innerHTML = L.map(({ F, i }) => { const t = famTot(F); return `<div class="fi"><div><b>${F.map(k => esc(k.name) + ' <small style="display:inline">(' + esc(k.cls) + ')</small>').join(', ')}</b><small>${esc(F[0].father || '')} · ${esc(phone10(F[0].mobile))}</small></div>
      <div class="am"><b class="grn">${rs(t.day)}</b><small>Outstanding ${rs(t.now)}</small></div><button data-f="${i}">Open</button></div>`; }).join('')
      || `<div class="msg">No fee receipt found for ${dmy(DAY)}.</div>`;
    if (miss.length) $('fl').innerHTML += `<div class="fi" style="display:block;background:#FFF8E6"><b>Receipts of ${dmy(DAY)} without a ${esc(H.ses)} fee card (student left / inactive / no card) — not in the list above:</b>${miss.map(x => `<small>${esc(x.name)} (${esc(x.cls)}) · Receipt ${esc(x.no)} (${esc(x.session)}) · ${rs(x.amt)} ${esc(x.mode)}</small>`).join('')}</div>`;
    $('out').innerHTML = '';
  }
  function show(view, idx) {
    VIEW = view; CUR = idx; bar(); $('kp').innerHTML = ''; $('fl').innerHTML = '';
    $('out').innerHTML = view === 'fam' ? famPage(FAMS[idx]) : view === 'sum' ? sumPage() : FAMS.map(famPage).join('');
    window.scrollTo(0, 0);
  }
  function fileName() {
    if (VIEW === 'sum') return 'Fee-Collection-Summary-' + dmy(DAY) + '.pdf';
    if (VIEW === 'all') return 'Fee-Payment-Acknowledgements-' + dmy(DAY) + '.pdf';
    const k = FAMS[CUR][0]; return ('Fee-Payment-Acknowledgement-' + k.name + '-' + k.cls + '-' + dmy(DAY)).replace(/[^A-Za-z0-9\-]+/g, '-').replace(/-+/g, '-') + '.pdf';
  }
  function shareText() {
    if (VIEW !== 'fam') return H.school + ' — ' + (VIEW === 'sum' ? 'Fee Collection Summary' : 'Fee Payment Acknowledgements') + ', ' + dmy(DAY) + '.';
    const F = FAMS[CUR], t = famTot(F);
    return 'Dear Parent, ' + H.school + ' acknowledges with thanks the fee payment of ' + rs(t.day) + ' received on ' + dmy(DAY) + ' for ' + F.map(k => k.name).join(', ') + '. '
      + (t.now > 0 ? 'Outstanding amount payable till ' + H.upto + ' ' + H.uptoYear + ': ' + rs(t.now) + '.' : 'All dues payable till ' + H.upto + ' ' + H.uptoYear + ' are cleared.') + ' The acknowledgement is attached.';
  }
  async function busy(btn, fn) { const t = btn.textContent; btn.disabled = true; btn.textContent = '⏳ Preparing PDF…'; try { await fn(); } catch (e) { toast(e.message, 8000); } finally { btn.disabled = false; btn.textContent = t; } }
  async function loadDay() {
    $('out').innerHTML = '<div class="msg">Loading…</div>';
    try { const r = await get('demandbill_api.php?a=paid&date=' + encodeURIComponent(DAY)); H = r; FAMS = r.families; drawList(); }
    catch (e) { $('bar').innerHTML = ''; $('out').innerHTML = `<div class="msg">${esc(e.message)}</div>`; }
  }
  async function openSid(sid) {
    try { const r = await get('demandbill_api.php?a=bill&sid=' + encodeURIComponent(sid) + '&date=' + encodeURIComponent(DAY)); H = r; FAMS = [r.kids]; show('fam', 0); }
    catch (e) { $('out').innerHTML = `<div class="msg">${esc(e.message)}</div>`; }
  }
  document.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    if (b.dataset.f != null) return show('fam', +b.dataset.f);
    const a = b.dataset.a;
    if (a === 'sum') return show('sum');
    if (a === 'all') return show('all');
    if (a === 'back') { if (QS.get('sid') && FAMS.length === 1 && !H.families) { QS.delete('sid'); return loadDay(); } return drawList(); }
    if (a === 'print') return window.print();
    if (a === 'dl') return busy(b, async () => { PdfShare.download(await PdfShare.make(document.querySelectorAll('#out .pg')), fileName()); toast('PDF downloaded: ' + fileName()); });
    if (a === 'share') return busy(b, async () => {
      const blob = await PdfShare.make(document.querySelectorAll('#out .pg')), ph = VIEW === 'fam' ? phone10(FAMS[CUR][0].mobile) : '';
      const r = await PdfShare.share(blob, fileName(), shareText(), ph);
      toast(r === 'shared' ? 'Shared ✅' : r === 'aborted' ? 'Sharing was cancelled.' : 'PDF downloaded and WhatsApp opened — attach the PDF with 📎 and send.', 8000);
    });
  });
  document.addEventListener('change', e => { if (e.target.id === 'dt' && e.target.value) { DAY = e.target.value; loadDay(); } });
  document.addEventListener('input', e => { if (e.target.id === 'q') { Q = e.target.value; clearTimeout(drawList.t); drawList.t = setTimeout(() => { drawList(); const el = $('q'); if (el) { el.focus(); el.setSelectionRange(Q.length, Q.length); } }, 250); } });
  if (QS.get('sid')) openSid(QS.get('sid')); else loadDay();
})();
