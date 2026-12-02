<?php
// Fee Payment Acknowledgement (sibling-wise) + Chairman's Fee Collection Summary — owner, 2 Dec 2026: "jaise sibling ka demand
// bill banaya hai, vaise — jo payment kiye unko de pau aur Chairman Sir ko bhi: itna paid hua, aur ab yahan se yahan tak pending;
// professional words". For a date (default today): every family that paid, one acknowledgement per family (all brothers/sisters),
// and one summary for the Chairman. Print, PDF download, PDF share. Data: demandbill_api.php (?a=paid, ?a=bill). Read only.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; connect-src 'self'; frame-ancestors 'self'; base-uri 'none'; object-src 'none'");
$v = (string)@filemtime(__DIR__ . '/payack.js'); $v2 = (string)@filemtime(__DIR__ . '/pdfshare.js');
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Fee Payment Acknowledgement · SN Mishra SIS</title>
<style>
@page{size:A4 portrait;margin:9mm}*{box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#eef1f5;color:#14243a;font-size:12.5px}
.bar{max-width:840px;margin:0 auto;padding:10px;display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.bar input{padding:9px 10px;border:1px solid #c9d2dc;border-radius:10px;font-size:14px;min-height:42px}.bar input[type=search]{flex:1;min-width:180px}
.bar button{border:0;border-radius:99px;padding:10px 15px;font-weight:700;font-size:13.5px;cursor:pointer;background:#17324D;color:#fff;min-height:42px}
.bar button.y{background:#F2C14E;color:#1d1d1d}.bar button.g{background:#1D6B2F}.bar button.l{background:#E2E8F0;color:#17202a}.bar button:disabled{opacity:.6;cursor:wait}
.kp{max-width:840px;margin:0 auto 8px;padding:0 10px;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px}
.kp div{background:#fff;border-radius:10px;padding:10px 12px;box-shadow:0 1px 2px rgba(0,0,0,.06)}.kp span{display:block;font-size:12px;color:#556}.kp b{font-size:19px}
.fl{max-width:840px;margin:0 auto 12px;padding:0 10px}.fi{background:#fff;border-radius:10px;padding:10px 12px;margin-bottom:6px;display:flex;gap:10px;align-items:center;justify-content:space-between;box-shadow:0 1px 2px rgba(0,0,0,.06)}
.fi small{color:#667;display:block}.fi .am{text-align:right;white-space:nowrap}.fi button{border:0;border-radius:8px;padding:9px 12px;font-weight:700;background:#17324D;color:#fff;cursor:pointer;min-height:40px}
.pg{max-width:840px;margin:0 auto 12px;background:#fff;padding:16px 18px;box-shadow:0 2px 10px rgba(0,0,0,.08)}
.hd{display:flex;align-items:center;gap:12px;border-bottom:3px solid #17324D;padding-bottom:8px}.hd img{width:58px;height:58px;object-fit:contain}
.hd .t{flex:1;text-align:center}.hd h1{margin:0;font-size:19px;color:#17324D;letter-spacing:.4px}.hd p{margin:2px 0 0;color:#455;font-size:11.5px}
.ttl{margin:10px 0 2px;text-align:center;font-size:15px;font-weight:700;color:#fff;background:#17324D;padding:5px;border-radius:4px;letter-spacing:.6px}
.meta{display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px 14px;margin:6px 0 8px;font-size:12px;color:#334}
.who{display:grid;grid-template-columns:1fr 1fr;gap:2px 16px;margin:6px 0 10px;font-size:12.5px}.who b{color:#17324D}
.kid{border:1px solid #dfe5ec;border-radius:8px;margin:8px 0;overflow:hidden;break-inside:avoid}
.kid h3{margin:0;padding:6px 10px;background:#F4F7FB;border-bottom:1px solid #dfe5ec;font-size:13.5px;color:#17324D}.kid h3 span{font-weight:400;color:#556;font-size:12px}
.kid table{width:100%;border-collapse:collapse}.kid td{padding:5px 10px;border-bottom:1px solid #eef1f5;vertical-align:top}.kid td:first-child{width:46%;color:#455}.kid tr:last-child td{border-bottom:0}
.amt{font-weight:700;white-space:nowrap}.grn{color:#1D6B2F}.red{color:#B30000}.mut{color:#667}
table.sum{width:100%;border-collapse:collapse;margin:6px 0}table.sum th{background:#17324D;color:#fff;padding:5px 6px;font-size:11.5px;text-align:left}table.sum td{padding:5px 6px;border-bottom:1px solid #e3e8ef;vertical-align:top}
table.sum td.n,table.sum th.n{text-align:right;white-space:nowrap}table.sum tr.tot td{font-weight:700;background:#F5F8FB;border-top:2px solid #17324D}
.kv{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px;padding:8px 10px}.kv div{border:1px solid #e3e8ef;border-radius:6px;padding:5px 7px}.kv span{display:block;font-size:10.5px;color:#556}.kv b{font-size:14px}
.rcl{margin:0;padding:4px 10px 6px;font-size:12px;line-height:1.5}
table.mt{width:calc(100% - 20px);margin:2px 10px 6px;border-collapse:collapse}table.mt th{background:#E9EFF6;color:#17324D;padding:4px 6px;font-size:11px;text-align:left}table.mt td{padding:3px 6px;border-bottom:1px solid #eef1f5;font-size:11.5px}
table.mt td.n,table.mt th.n{text-align:right;white-space:nowrap}table.mt td.pd{font-size:10.5px;white-space:nowrap}table.mt tr.due td{background:#FFF5F5}table.mt tr.up td{color:#7a8594}table.mt tr.tot td{font-weight:700;border-top:2px solid #17324D;background:#F5F8FB}
.st{display:inline-block;padding:1px 7px;border-radius:99px;font-size:10.5px;font-weight:700;white-space:nowrap}.st.ok{background:#DCFCE7;color:#166534}.st.du{background:#FDE2E2;color:#B30000}.st.pt{background:#FEF3C7;color:#92400E}.st.up{background:#EEF1F5;color:#5b6b7b}
.note{margin:10px 0 0;padding:8px 10px;background:#FFF8E6;border-left:4px solid #E0A100;font-size:12px;line-height:1.5}.note.ok{background:#EEF8F0;border-left-color:#1D6B2F}
.sign{display:flex;justify-content:space-between;margin-top:30px;font-size:12px}.sign span{border-top:1px solid #333;padding-top:3px;min-width:150px;text-align:center}
.foot{margin-top:8px;font-size:10.5px;color:#778;text-align:center}
.msg{max-width:840px;margin:20px auto;text-align:center;color:#455}
#toast{position:fixed;left:50%;bottom:18px;transform:translateX(-50%);background:#17202a;color:#fff;padding:10px 14px;border-radius:10px;font-size:13px;display:none;z-index:9;max-width:92vw}
@media(max-width:560px){.kv{grid-template-columns:1fr 1fr}.who{grid-template-columns:1fr}.kid td:first-child{width:50%}.hd img{width:44px;height:44px}}
body.cap{overflow-x:auto}body.cap .bar,body.cap .kp,body.cap .fl{display:none}body.cap #out{width:794px}body.cap .pg{width:794px;max-width:none;margin:0 0 10px;box-shadow:none}
body.cap .who{grid-template-columns:1fr 1fr}body.cap .kv{grid-template-columns:repeat(4,minmax(0,1fr))}
@media print{body{background:#fff}.bar,.kp,.fl,#toast{display:none!important}.pg{box-shadow:none;margin:0;padding:0;max-width:none}.pg+.pg{break-before:page}tr{break-inside:avoid}}
</style></head><body>
<div class="bar" id="bar"></div><div id="kp" class="kp"></div><div id="fl" class="fl"></div>
<div id="out"><div class="msg">Opening…</div></div><div id="toast"></div>
<script src="pdfshare.js?v=<?= htmlspecialchars($v2) ?>"></script>
<script src="payack.js?v=<?= htmlspecialchars($v) ?>"></script>
</body></html>
