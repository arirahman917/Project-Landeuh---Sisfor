<style>
.va-page, .atm-page { background:#F8EDD8; min-height:100vh; position:relative; overflow-x:clip; width:100%; }
.pay-header { background:rgba(255,255,255,0.75); backdrop-filter:blur(10px); border-bottom:1px solid rgba(0,0,0,0.08); padding:0.75rem 1.5rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; gap:0.75rem; }
.pay-logo { display:flex; align-items:center; gap:0.85rem; min-width:0; }
.pay-logo img { height:38px; flex-shrink:0; }
.pay-logo .divider { width:1px; height:28px; background:#ccc; flex-shrink:0; }
.pay-logo h2 { font-size:0.95rem; font-weight:700; color:#333; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.pay-steps { display:flex; align-items:center; gap:0.5rem; font-size:0.85rem; font-weight:600; flex-shrink:0; }
.pay-steps .num { width:24px; height:24px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:700; color:#fff; }
.pay-steps .num.done, .pay-steps .num.active { background:#3a523a; }
.pay-steps .line { width:36px; height:2px; background:#3a523a; }
.pay-back { display:inline-flex; align-items:center; gap:0.5rem; font-weight:700; font-size:0.95rem; cursor:pointer; color:#333; margin:1.25rem 0 1rem; text-decoration:none; }
.pay-back:hover { color:#1f381f; }
.pay-timer-bar { background:#4a7736; color:#fff; padding:0.75rem 1.25rem; border-radius:0.5rem; font-size:0.92rem; font-weight:600; margin-bottom:0.85rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; }
.pay-timer-bar .timer { background:transparent; color:#c6f16d; padding:0; border-radius:0; font-weight:800; font-size:1.15rem; font-family:inherit; letter-spacing:0.04em; flex-shrink:0; }
.pay-alert-bar { background:#ea9e37; color:#fff; padding:0.75rem 1.2rem; border-radius:0.5rem; font-size:0.88rem; margin-bottom:1.25rem; font-weight:500; word-break:break-word; }
.pay-error-bar { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:0.9rem 1.15rem; border-radius:0.5rem; font-size:0.86rem; margin-bottom:1.25rem; line-height:1.5; }
.va-card, .mm-card { background:#f1e5cc; border-radius:0.75rem; border:1px solid #dfd4be; margin-bottom:1rem; padding:1.5rem; }
.mm-card { padding:0; overflow:hidden; margin-bottom:1.5rem; }
.va-card-confirm, .mm-card-confirm { background:#f1e5cc; border-radius:0.75rem; border:1px solid #dfd4be; margin-bottom:1.5rem; padding:1.5rem; }
.va-title { font-size:1.15rem; font-weight:800; color:#333; margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #dfd4be; padding-bottom:1rem; gap:0.75rem; }
.va-cred-grid { display:grid; grid-template-columns:1.5fr 1fr; gap:1rem; }
.va-input-group { display:flex; flex-direction:column; gap:0.5rem; margin-bottom:0.5rem; }
.va-input-group label { font-size:0.85rem; font-weight:700; color:#444; }
.va-input-wrapper { position:relative; display:flex; align-items:center; }
.va-input { width:100%; padding:0.8rem 2.75rem 0.8rem 1rem; border:1px solid #dfd4be; border-radius:0.5rem; font-size:0.95rem; outline:none; background:#fff; font-weight:600; color:#333; }
.va-input.no-copy { padding-right:1rem; }
.va-copy-btn { position:absolute; right:0.4rem; top:50%; transform:translateY(-50%); background:transparent; border:none; color:#3a523a; cursor:pointer; padding:0.45rem; display:flex; align-items:center; justify-content:center; transition:color 0.2s; }
.va-copy-btn:hover { color:#1e391c; }
.va-btn-primary { width:100%; background:#3a523a; color:#fff; border:none; padding:0.85rem 1rem; border-radius:0.45rem; font-size:0.95rem; font-weight:700; cursor:pointer; transition:0.2s; text-align:center; display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; text-decoration:none; }
.va-btn-primary:hover { background:#2c402c; }
.va-btn-primary:disabled { opacity:0.65; cursor:not-allowed; }
.va-btn-outline { width:100%; background:transparent; color:#334d2f; border:1.5px solid #334d2f; padding:0.75rem; border-radius:0.4rem; font-size:0.95rem; font-weight:700; cursor:pointer; transition:0.2s; text-align:center; }
.va-btn-outline:hover { background:#334d2f; color:#fff; }
.inst-item { border-bottom:1px solid #dfd4be; }
.inst-item:last-child { border-bottom:none; }
.inst-header { display:flex; justify-content:space-between; align-items:center; padding:1.1rem 0; cursor:pointer; font-weight:700; font-size:0.95rem; color:#333; gap:0.75rem; }
.inst-header .chevron { transition:transform 0.3s; flex-shrink:0; }
.inst-item.open .chevron { transform:rotate(180deg); }
.inst-content { display:none; padding:0 0 1.2rem 0; font-size:0.85rem; color:#444; line-height:1.6; }
.inst-item.open .inst-content { display:block; }
.inst-content ol { padding-left:1.2rem; margin-bottom:0; }
.inst-content ol li { margin-bottom:0.4rem; }
.pay-grid { display:flex; gap:1.5rem; align-items:flex-start; }
.pay-main-col { flex:1.4; min-width:0; width:100%; }
.pay-side-col { flex:0.8; min-width:300px; width:100%; position:sticky; top:80px; }
.sidebar-card-cream { background:#f1e5cc; border-radius:1rem; border:1px solid #dfd4be; padding:1.5rem; margin-bottom:1rem; box-shadow:0 10px 25px rgba(0,0,0,0.05); overflow:hidden; }
.sidebar-card-cream h3 { font-size:1.15rem; font-weight:800; display:flex; align-items:center; gap:0.5rem; margin-bottom:1.2rem; color:#222; }
.sb-checkin { display:flex; justify-content:space-between; align-items:center; background:rgba(255,255,255,0.4); backdrop-filter:blur(5px); margin:0 -1.5rem 1rem -1.5rem; padding:1rem 1.5rem; border-bottom:1px solid #dfd4be; border-top:1px solid #dfd4be; gap:0.5rem; }
.sb-checkin .label { font-size:0.75rem; font-weight:700; margin-bottom:0.2rem; }
.sb-checkin .label.green { color:#27ae60; }
.sb-checkin .label.red { color:#c0392b; }
.sb-checkin .date { font-weight:700; font-size:0.9rem; color:#333; }
.sb-checkin .time { color:#888; font-size:0.65rem; margin-top:0.2rem; }
.sb-bed { display:flex; align-items:center; gap:0.8rem; font-size:0.8rem; color:#444; border-bottom:1px solid #dfd4be; padding-bottom:1rem; margin-bottom:1rem; font-weight:600; flex-wrap:wrap; }
.sb-bed .divider { width:1px; height:16px; background:#c2b59b; }
.sb-bed div { display:flex; align-items:center; gap:0.4rem; }
.sb-fasilitas { display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.5rem; font-size:0.75rem; color:#444; margin-bottom:1rem; }
.sb-fasilitas .col-title { font-weight:700; color:#333; margin-bottom:0.4rem; }
.sb-fasilitas ul { list-style-type:disc; margin-left:1rem; }
.sb-fasilitas ul li { margin-bottom:0.2rem; }
.sb-guest { display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; font-weight:600; color:#444; border-bottom:1px solid #dfd4be; padding-bottom:1rem; margin-bottom:1rem; }
.sb-identity { display:flex; justify-content:space-between; font-size:0.8rem; color:#333; gap:0.75rem; }
.sb-identity .title { font-size:0.75rem; color:#666; margin-bottom:0.5rem; }
.sb-identity .row { display:flex; align-items:flex-start; gap:0.5rem; font-weight:500; }
.sb-identity .details { display:flex; flex-direction:column; gap:0.15rem; word-break:break-word; }
.copy-tooltip { position:fixed; bottom:20px; left:50%; transform:translateX(-50%); background:#2c402c; color:#fff; padding:0.6rem 1.2rem; border-radius:2rem; font-size:0.85rem; font-weight:600; box-shadow:0 4px 15px rgba(0,0,0,0.2); display:none; z-index:9999; }
.mm-card-header { display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem; border-bottom:1px solid #dfd4be; }
.mm-card-header .mm-name { font-size:1.15rem; font-weight:800; color:#333; }
.mm-code-section { text-align:center; padding:1.2rem 1.5rem 0.5rem; }
.mm-code-label { font-size:0.82rem; font-weight:600; color:#666; margin-bottom:0.4rem; }
.mm-code-row { display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; flex-wrap:wrap; }
.mm-code-value { font-size:2rem; font-weight:800; color:#d32f2f; letter-spacing:0.1em; font-family:monospace; }
.mm-howto { padding:1rem 1.5rem 1.2rem; }
.mm-howto-title { font-size:0.92rem; font-weight:800; color:#333; margin-bottom:0.6rem; }
.mm-howto ol { padding-left:1.2rem; margin:0; }
.mm-howto ol li { font-size:0.85rem; color:#444; line-height:1.6; margin-bottom:0.35rem; }
.mm-divider { height:1px; background:#dfd4be; margin:0; }
.mm-price-row { display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem; font-size:0.92rem; color:#444; gap:1rem; }
.mm-price-row .price-label { color:#555; }
.mm-price-row .price-val { font-weight:800; color:#333; font-size:1.15rem; }
.qris-wrapper { display:flex; flex-direction:column; align-items:center; }
.qris-img-frame { background:#fff; border-radius:0.75rem; border:1.5px solid #dfd4be; padding:0.8rem; display:inline-flex; align-items:center; justify-content:center; margin-bottom:0.75rem; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
.qris-img-frame img { width:200px; height:200px; object-fit:contain; display:block; }
.qris-download-btn { background:transparent; border:none; color:#1e6091; font-weight:700; font-size:0.9rem; cursor:pointer; display:inline-flex; align-items:center; gap:0.4rem; text-decoration:none; }
.qris-download-btn:hover { text-decoration:underline; }
.qris-amount-row { width:100%; display:flex; justify-content:space-between; align-items:center; border-top:1px solid #dfd4be; padding-top:1rem; margin-top:1rem; gap:0.75rem; }
.qris-amount-label { color:#333; font-size:0.92rem; font-weight:500; }
.qris-amount-value { font-size:1.15rem; color:#333; font-weight:800; }
.how-to-box { width:100%; text-align:left; margin-top:0.75rem; }
.how-to-box strong { font-size:0.92rem; font-weight:800; color:#333; display:block; margin-bottom:0.5rem; }
.how-to-box ol { padding-left:1.2rem; margin:0; font-size:0.85rem; color:#444; line-height:1.6; }
.how-to-box ol li { margin-bottom:0.3rem; }
.snap-embed-box { width:100%; background:#fff; border:1px solid #dfd4be; border-radius:0.65rem; overflow:hidden; margin-bottom:0.5rem; }
.snap-embed-loading { padding:2rem 1rem; text-align:center; font-size:0.88rem; color:#666; }
.snap-embed-target { width:100%; min-height:460px; }
.snap-embed-target iframe { width:100% !important; min-height:480px; border:0; display:block; }
.snap-embed-fallback { border-top:1px solid #efe7d6; background:#fcfaf5; padding:0.7rem 1rem; text-align:center; font-size:0.8rem; color:#666; display:flex; flex-wrap:wrap; justify-content:center; gap:0.35rem; }
.snap-embed-fallback a { color:#3a523a; text-decoration:underline; font-weight:600; }
@media(max-width:768px) {
    .pay-header { padding:0.75rem 1rem; }
    .pay-logo .divider, .pay-logo h2 { display:none; }
    .pay-grid { flex-direction:column!important; }
    .pay-side-col { min-width:0!important; position:static!important; }
    .va-cred-grid { grid-template-columns:1fr!important; }
    .sb-fasilitas { grid-template-columns:1fr 1fr; }
    .mm-code-value { font-size:1.55rem; }
}
</style>
