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
    const rc = k.receipts.filter(r => r.date === DAY);
    return { upTo, dueNow, dueLater, nowAmt: k.total.now, laterAmt: Math.max(0, k.total.due - k.total.now), oldDue: k.total.oldDue,
      dayAmt: rc.reduce((n, r) => n + r.amt, 0), dayRc: rc, sesPaid: k.total.received, hasMonths: months.length > 0 };
  }
  const famTot = F => F.reduce((a, k) => { const c = calc(k); a.day += c.dayAmt; a.now += c.nowAmt; a.later += c.laterAmt; a.ses += c.sesPaid; return a; }, { day: 0, now: 0, later: 0, ses: 0 });

  // ---------------- pages ----------------
  const head = (title) => `<div class="hd"><img src="img/snmsis-logo.png" alt=""><div class="t"><h1>${esc(String(H.school).toUpperCase())}</h1><p>${ADDR}</p></div><img src="img/snmsis-logo.png" alt="" style="visibility:hidden"></div>
    <div class="ttl">${esc(title)}</div>`;
  function kidBox(k) {
    const c = calc(k), upto = H.upto + ' ' + H.uptoYear;
    return `<div class="kid"><h3>${esc(k.name)} <span>· Class ${esc(k.cls)}${k.section ? '-' + esc(k.section) : ''}${k.adm ? ' · Adm. No. ' + esc(k.adm) : ''}</span></h3><table>
      <tr><td>Amount received on ${dmy(DAY)}</td><td><span class="amt grn">${rs(c.dayAmt)}</span>${c.dayRc.length ? ` <span class="mut">(Receipt No. ${c.dayRc.map(r => esc(r.no) + (r.mode ? ', ' + esc(r.mode) : '')).join('; ')})</span>` : ' <span class="mut">(no payment on this date)</span>'}</td></tr>
      <tr><td>Total received in session ${esc(H.ses)}</td><td class="amt">${rs(c.sesPaid)}</td></tr>
      <tr><td>Fees paid up to</td><td class="amt">${c.upTo ? esc(monY(c.upTo)) : c.oldDue > 0 ? '<span class="red">Previous session dues pending</span>' : '<span class="mut">—</span>'}</td></tr>
      ${c.oldDue > 0 ? `<tr><td>Previous session dues outstanding</td><td class="amt red">${rs(c.oldDue)}</td></tr>` : ''}
      <tr><td>Outstanding (payable till ${esc(upto)})</td><td>${c.nowAmt > 0 ? `<span class="amt red">${rs(c.nowAmt)}</span>${c.dueNow.length ? ' <span class="mut">for ' + esc(range(c.dueNow)) + (c.oldDue > 0 ? ' and previous session' : '') + '</span>' : c.oldDue > 0 ? ' <span class="mut">previous session</span>' : ''}` : '<span class="amt grn">Nil — all dues cleared till ' + esc(upto) + '</span>'}</td></tr>
      ${c.laterAmt > 0 ? `<tr><td>Instalments not yet due</td><td><span class="amt">${rs(c.laterAmt)}</span> <span class="mut">for ${esc(range(c.dueLater))}</span></td></tr>` : ''}
      <tr><td>Total balance for the session</td><td class="amt ${c.nowAmt + c.laterAmt > 0 ? 'red' : 'grn'}">${rs(c.nowAmt + c.laterAmt)}</td></tr></table></div>`;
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
      <div class="note">Total collection on ${dmy(DAY)}: <b>${rs(G.day)}</b>. Outstanding of these families after today's payments (payable till ${esc(upto)}): <b>${rs(G.now)}</b>.</div>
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
    $('kp').innerHTML = `<div><span>Families paid on ${dmy(DAY)}</span><b>${FAMS.length}</b></div><div><span>Amount received</span><b class="grn">${rs(T.day)}</b></div><div><span>Their outstanding now</span><b class="red">${rs(T.now)}</b></div>`;
    const q = Q.trim().toLowerCase(), L = FAMS.map((F, i) => ({ F, i })).filter(x => !q || x.F.some(k => [k.name, k.father, k.mobile, k.adm].join(' ').toLowerCase().includes(q)));
    $('fl').innerHTML = L.map(({ F, i }) => { const t = famTot(F); return `<div class="fi"><div><b>${F.map(k => esc(k.name) + ' <small style="display:inline">(' + esc(k.cls) + ')</small>').join(', ')}</b><small>${esc(F[0].father || '')} · ${esc(phone10(F[0].mobile))}</small></div>
      <div class="am"><b class="grn">${rs(t.day)}</b><small>Outstanding ${rs(t.now)}</small></div><button data-f="${i}">Open</button></div>`; }).join('')
      || `<div class="msg">No fee receipt found for ${dmy(DAY)}.</div>`;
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
    try { const r = await get('demandbill_api.php?a=bill&sid=' + encodeURIComponent(sid)); H = r; FAMS = [r.kids]; show('fam', 0); }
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
