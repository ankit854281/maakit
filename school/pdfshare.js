'use strict';
/* PdfShare — turn on-screen A4 pages into a real PDF, then download it or share it (owner, 2 Dec 2026).
   Uses vendor/html2canvas.min.js + vendor/jspdf.umd.min.js, loaded only when a PDF is asked for (no eval; fits the strict CSP).
   The page must give `body.cap .pg{width:794px}` (A4 at 96 dpi) so every phone draws the same layout.
     await PdfShare.make(nodeList)              → Blob (A4 portrait; a tall page continues on the next PDF page)
     PdfShare.download(blob, 'name.pdf')
     await PdfShare.share(blob, 'name.pdf', text, phone10) → 'shared' | 'aborted' | 'whatsapp' (computer: downloaded + chat opened) */
(function () {
  const base = document.currentScript ? new URL('.', document.currentScript.src).href : '';
  let ready = null;
  const loadJs = src => new Promise((ok, bad) => { const s = document.createElement('script'); s.src = base + src; s.onload = ok; s.onerror = () => bad(Error('The PDF tool could not load. Please check the internet and try again.')); document.head.appendChild(s); });
  async function libs() { if (!ready) ready = (async () => { if (!window.html2canvas) await loadJs('vendor/html2canvas.min.js'); if (!window.jspdf) await loadJs('vendor/jspdf.umd.min.js'); })(); try { await ready; } catch (e) { ready = null; throw e; } }
  async function make(nodes) {
    await libs();
    const pdf = new window.jspdf.jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait', compress: true }), W = 194, H = 281, M = 8; let first = true;
    document.body.classList.add('cap');
    try {
      for (const el of nodes) {
        const cv = await window.html2canvas(el, { scale: 2, backgroundColor: '#ffffff', windowWidth: 900, logging: false });
        const slice = Math.floor(cv.width * H / W);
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
  function download(blob, name) { const a = document.createElement('a'), u = URL.createObjectURL(blob); a.href = u; a.download = name; document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(u), 60000); }
  async function share(blob, name, text, phone) {
    const f = new File([blob], name, { type: 'application/pdf' });
    if (navigator.canShare && navigator.canShare({ files: [f] })) {
      try { await navigator.share({ files: [f], title: name.replace(/\.pdf$/, ''), text }); return 'shared'; }
      catch (e) { if (e && e.name === 'AbortError') return 'aborted'; throw e; }
    }
    download(blob, name);
    const a = document.createElement('a'); a.href = 'https://wa.me/' + (phone ? '91' + phone : '') + '?text=' + encodeURIComponent(text); a.target = '_blank'; a.rel = 'noopener'; a.click();
    return 'whatsapp';
  }
  window.PdfShare = { make, download, share };
})();
