<?php
// Fee Statement — Share list (owner, 2 Dec 2026): class → every family (same mobile = brothers/sisters) with "aaj tak baaki" and
// whether the full fee statement was shared (✅ / ⏳), counts, and one tap to open the statement (feestatement.php: PDF download /
// share, which marks the family as shared by itself). Data: stmtshare_api.php. ERP: Fee Report › Fee Statement — Share.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; frame-ancestors 'self'; base-uri 'none'; object-src 'none'");
$v = (string)@filemtime(__DIR__ . '/stmtshare.js');
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Fee Statement — Share · SN Mishra SIS</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#17202a;background:#EEF2F5}
.top{background:#17324D;color:#fff;padding:12px 14px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between}.top b{font-size:17px}.top small{display:block;opacity:.8;font-size:12px}
.top button{color:#fff;background:rgba(255,255,255,.15);border:0;border-radius:8px;padding:8px 12px;font-size:13px;cursor:pointer;min-height:38px}
.bar{display:flex;flex-wrap:wrap;gap:6px;align-items:center;padding:10px 12px;background:#fff;border-bottom:1px solid #dde3ea}
.bar input,.bar select{padding:9px 10px;border:1px solid #c9d2dc;border-radius:8px;font-size:14px;background:#fff;max-width:100%;min-height:40px}.bar input{flex:1;min-width:180px}
.q{border:1px solid #c9d2dc;background:#fff;border-radius:999px;padding:8px 12px;font-size:13px;cursor:pointer;min-height:38px}.q.on{background:#17324D;color:#fff;border-color:#17324D}
.kp{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:8px;padding:12px}
.kp div{background:#fff;border-radius:10px;padding:10px 12px;box-shadow:0 1px 2px rgba(0,0,0,.06)}.kp span{display:block;font-size:12px;color:#5b6b7b}.kp b{font-size:20px}
.prog{height:8px;background:#E2E8F0;border-radius:99px;margin:0 12px 10px;overflow:hidden}.prog i{display:block;height:100%;background:#1D6B2F;border-radius:99px}
.wrap{padding:0 12px 24px}.card{background:#fff;border-radius:10px;box-shadow:0 1px 2px rgba(0,0,0,.06);overflow:auto}
table{border-collapse:collapse;width:100%;min-width:720px}th,td{padding:8px;border-bottom:1px solid #e6ebf0;text-align:left;vertical-align:top;font-size:13px}
th{background:#F4F6F8;font-size:12px;color:#3d4b59;white-space:nowrap}td.n{white-space:nowrap;text-align:right}.mut{color:#6b7a89;font-size:12px}.red{color:#B30000}
.pill{display:inline-block;padding:3px 9px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}.ok{background:#DCFCE7;color:#166534}.no{background:#FEF3C7;color:#92400E}
.btn{border:0;border-radius:8px;padding:8px 11px;font-size:13px;font-weight:600;cursor:pointer;background:#E2E8F0;color:#17202a;min-height:36px;white-space:nowrap;text-decoration:none;display:inline-block}
.btn.go{background:#17324D;color:#fff}.btn.nx{background:#E8A317;color:#1d1d1d}
.acts{display:flex;gap:6px;flex-wrap:wrap}
.empty{padding:24px;text-align:center;color:#6b7a89}.msg{padding:30px 16px;text-align:center}
#toast{position:fixed;left:50%;bottom:18px;transform:translateX(-50%);background:#17202a;color:#fff;padding:10px 14px;border-radius:10px;font-size:13px;display:none;z-index:9;max-width:92vw}
.ph{display:none}
@media(max-width:640px){table.fam{min-width:0}table.fam tr:first-child{display:none}table.fam tr{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 10px;padding:10px;border-bottom:1px solid #e6ebf0}table.fam td{border:0;padding:0}table.fam td:first-child{display:none}table.fam td.n{text-align:right;order:1}table.fam td.fa{order:2;grid-column:1/-1;color:#3d4b59}table.fam td.st{order:3}table.fam td.ac{order:4}table.fam td.st{grid-column:1/-1;margin-top:4px}table.fam td.ac{grid-column:1/-1;margin-top:6px}}
@media print{body{background:#fff}.top,.bar,.acts,.prog,#toast{display:none!important}.ph{display:block;text-align:center;margin:0 0 6px}.kp{padding:0 0 8px}.wrap{padding:0}.card{box-shadow:none}table{min-width:0}th,td{font-size:11px;padding:4px}@page{size:A4;margin:8mm}}
</style></head><body>
<main id="app"><div class="msg">Opening Fee Statement — Share…</div></main><div id="toast"></div>
<script src="stmtshare.js?v=<?= htmlspecialchars($v) ?>"></script>
</body></html>
