<style nonce="{{ $cspNonce ?? '' }}">
.va-page, .atm-page { background:#F8EDD8; min-height:100vh; position:relative; overflow-x:clip; width:100%; max-width:100vw; }
.pay-header { background:rgba(248,237,216,0.97); border-bottom:1px solid rgba(0,0,0,0.08); padding:0.75rem 1rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; gap:0.75rem; transform:translateZ(0); will-change:transform; }
@media(min-width:768px) { .pay-header { padding:1rem 1.5rem; } }
.pay-logo { display:flex; align-items:center; gap:0.75rem; min-width:0; }
.pay-logo img { height:36px; object-fit:contain; flex-shrink:0; }
@media(min-width:768px) { .pay-logo img { height:42px; } }
.pay-header-title-desk { display:none; font-size:1.05rem; font-weight:800; color:#222; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:380px; }
@media(min-width:768px) {
    .pay-header-title-desk { display:block; }
    .pay-service-title { display:none!important; }
}
@media(min-width:1024px) {
    .pay-header-title-desk { font-size:1.15rem; max-width:520px; }
}
.pay-service-title { text-align:center; padding:0.75rem 1rem 0.25rem; }
.pay-service-title h1 { font-size:1.05rem; font-weight:800; color:#222; line-height:1.35; }
.pay-steps { display:flex; align-items:center; gap:0.4rem; font-size:0.8rem; font-weight:600; flex-shrink:0; }
@media(min-width:768px) { .pay-steps { gap:0.5rem; font-size:0.85rem; } }
.pay-steps .num { width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:700; color:#fff; }
@media(min-width:768px) { .pay-steps .num { width:24px; height:24px; } }
.pay-steps .num.done, .pay-steps .num.active { background:#3a523a; }
.pay-steps .line { width:25px; height:2px; background:#3a523a; }
@media(min-width:768px) { .pay-steps .line { width:40px; } }
.pay-back { display:inline-flex; align-items:center; gap:0.5rem; font-weight:700; font-size:0.95rem; cursor:pointer; color:#2b2722; min-height:44px; padding:0.25rem 0.25rem 0.25rem 0; margin:0.5rem 0 0.75rem; text-decoration:none; }
.pay-back:hover { color:#1e391c; }
.pay-back:focus-visible, .va-btn-primary:focus-visible, .va-btn-outline:focus-visible, .va-copy-btn:focus-visible, .qris-download-btn:focus-visible, .inst-header:focus-visible, .snap-embed-fallback a:focus-visible { outline:2px solid #2c402c; outline-offset:2px; border-radius:0.35rem; }
.pay-timer-bar { background:#3a523a; color:#ffffff; padding:0.65rem 1.15rem; border-radius:0.75rem; font-size:clamp(0.8rem, 2.5vw, 0.9rem); font-weight:600; line-height:1.4; margin-bottom:0.45rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; }
.pay-timer-bar .timer { background:#c0392b; color:#ffffff; padding:0.25rem 0.65rem; border-radius:0.4rem; font-weight:700; font-size:clamp(0.82rem, 2.6vw, 0.95rem); font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; letter-spacing:0.03em; font-variant-numeric:tabular-nums; flex-shrink:0; white-space:nowrap; }
.pay-email-caption { font-size:0.8rem; line-height:1.45; color:#4a453b; margin:0 0.25rem 1.25rem; word-break:break-word; }
.pay-email-caption strong { font-weight:700; color:#2b2722; }
.pay-error-bar { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:0.9rem 1.15rem; border-radius:0.5rem; font-size:0.86rem; margin-bottom:1.25rem; line-height:1.5; }
.va-card, .mm-card { background:#FAF2E4; border-radius:1rem; border:1px solid rgba(223,212,190,0.8); margin-bottom:1rem; padding:1.15rem 1rem; box-shadow:0 2px 10px rgba(0,0,0,0.04); }
@media(min-width:768px) { .va-card, .mm-card { padding:1.35rem 1.5rem; } }
.mm-card { padding:0!important; overflow:hidden; margin-bottom:1.5rem; }
.va-card-confirm, .mm-card-confirm { background:#FAF2E4; border-radius:1rem; border:1px solid rgba(223,212,190,0.8); margin-bottom:1.25rem; padding:1.15rem 1rem; box-shadow:0 2px 10px rgba(0,0,0,0.04); }
@media(min-width:768px) { .va-card-confirm, .mm-card-confirm { padding:1.25rem 1.5rem; margin-bottom:1.5rem; } }
.va-title { font-size:1.1rem; font-weight:800; color:#2b2722; margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(223,212,190,0.8); padding-bottom:0.95rem; gap:0.75rem; }
.va-cred-grid { display:grid; grid-template-columns:1.5fr 1fr; gap:1rem; }
.va-input-group { display:flex; flex-direction:column; gap:0.5rem; margin-bottom:0.5rem; }
.va-input-group label { font-size:0.85rem; font-weight:700; color:#3d382f; }
.va-input-wrapper { position:relative; display:flex; align-items:center; }
.va-input { width:100%; padding:0.8rem 3rem 0.8rem 1rem; border:1px solid rgba(223,212,190,0.9); border-radius:0.5rem; font-size:0.95rem; outline:none; background:#fff; font-weight:600; color:#2b2722; font-variant-numeric:tabular-nums; }
.va-input:focus-visible { border-color:#3a523a; box-shadow:0 0 0 2px rgba(58, 82, 58, 0.22); }
.va-input.no-copy { padding-right:1rem; }
.va-copy-btn { position:absolute; right:0.2rem; top:50%; transform:translateY(-50%); background:transparent; border:none; color:#3a523a; cursor:pointer; min-width:44px; min-height:44px; display:inline-flex; align-items:center; justify-content:center; transition:color 0.2s; }
.va-copy-btn:hover { color:#1e391c; }
.va-btn-primary { width:100%; min-height:46px; background:#3a523a; color:#fff; border:none; padding:0.8rem 1rem; border-radius:0.5rem; font-size:0.95rem; font-weight:700; cursor:pointer; transition:background-color 0.2s; text-align:center; display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; text-decoration:none; }
.va-btn-primary:hover { background:#2c402c; }
.va-btn-primary:disabled { opacity:0.65; cursor:not-allowed; }
.va-btn-outline { width:100%; min-height:46px; background:transparent; color:#2b4429; border:1.5px solid #334d2f; padding:0.75rem 1rem; border-radius:0.5rem; font-size:0.95rem; font-weight:700; cursor:pointer; transition:background-color 0.2s, color 0.2s; text-align:center; display:inline-flex; align-items:center; justify-content:center; }
.va-btn-outline:hover { background:#334d2f; color:#fff; }
.va-btn-outline:disabled { opacity:0.65; cursor:not-allowed; }
.inst-item { border-bottom:1px solid rgba(223,212,190,0.8); }
.inst-item:last-child { border-bottom:none; }
.inst-header { width:100%; background:transparent; border:none; text-align:left; display:flex; justify-content:space-between; align-items:center; min-height:48px; padding:0.9rem 0; cursor:pointer; font-weight:700; font-size:0.95rem; color:#2b2722; gap:0.75rem; }
.inst-header .chevron { transition:transform 0.3s; flex-shrink:0; }
.inst-item.open .chevron { transform:rotate(180deg); }
.inst-content { display:none; padding:0 0 1.2rem 0; font-size:0.85rem; color:#444; line-height:1.6; }
.inst-item.open .inst-content { display:block; }
.inst-content ol { padding-left:1.2rem; margin-bottom:0; }
.inst-content ol li { margin-bottom:0.4rem; }
.pay-grid { display:flex; gap:1.5rem; align-items:flex-start; width:100%; }
.pay-main-col { flex:1; min-width:0; width:100%; }
.pay-side-col { width:100%; min-width:0; }
@media(min-width:768px) {
    .pay-side-col { position:sticky; top:80px; width:340px; min-width:340px; flex-shrink:0; }
}
@media(min-width:1024px) {
    .pay-side-col { width:360px; min-width:360px; }
}
.sidebar-card-cream { background:#FAF2E4; border-radius:1rem; border:1px solid rgba(223,212,190,0.8); padding:0.85rem 1rem; margin-bottom:1rem; box-shadow:0 2px 10px rgba(0,0,0,0.04); overflow:hidden; }
@media(min-width:768px) { .sidebar-card-cream { padding:1.15rem 1.25rem; } }
.sidebar-card-cream h3 { font-size:1.05rem; font-weight:800; display:flex; align-items:center; gap:0.5rem; margin-top:0.5rem; margin-bottom:1rem; color:#333; white-space:nowrap; text-transform:capitalize; }
.sb-accom-title { font-size:0.95rem; font-weight:800; color:#1f2937; line-height:1.3; margin-bottom:0.65rem; word-break:break-word; }
.ov-checkin-highlight { background:#ffffff; border:none; border-radius:0; padding:0.75rem 0.65rem; margin-bottom:0.85rem; }
@media(min-width:768px) { .ov-checkin-highlight { padding:0.85rem 1rem; } }
.ov-checkin-row { display:flex; justify-content:space-between; align-items:center; position:relative; gap:0.25rem; }
.ov-checkin-row .ci-label { font-size:0.65rem; color:#e53e3e; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
.ov-checkin-row .ci-date { font-size:0.78rem; font-weight:700; color:#333; line-height:1.25; }
@media(min-width:768px) { .ov-checkin-row .ci-date { font-size:0.85rem; } }
.ov-checkin-row .ci-time { font-size:0.65rem; color:#999; margin-top:2px; }
.ov-checkin-row .ci-mid { text-align:center; font-size:0.75rem; color:#666; flex-shrink:0; padding:0 0.25rem; }
.ov-checkin-row .ci-mid .arrow { font-size:1.1rem; color:#999; line-height:1; }
.sb-bed { display:flex; align-items:center; gap:0.75rem; font-size:0.8rem; color:#444; border-bottom:1px solid rgba(223,212,190,0.8); padding-bottom:0.85rem; margin-bottom:0.85rem; font-weight:600; flex-wrap:wrap; }
.sb-bed .divider { width:1px; height:16px; background:#d6cbb5; }
.sb-bed div { display:flex; align-items:center; gap:0.4rem; }
.sb-fasilitas { display:grid; grid-template-columns:1.15fr 1fr; gap:0.75rem; font-size:0.75rem; color:#444; margin-bottom:1rem; }
.sb-fasilitas .col-title { font-weight:700; color:#333; margin-bottom:0.4rem; }
.sb-fasilitas ul { list-style-type:disc; margin-left:1rem; }
.sb-fasilitas ul li { margin-bottom:0.2rem; }
.sb-guest { display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; font-weight:600; color:#444; border-bottom:1px solid rgba(223,212,190,0.8); padding-bottom:1rem; margin-bottom:1rem; }
.sb-identity { display:flex; justify-content:space-between; font-size:0.8rem; color:#333; gap:0.75rem; }
.sb-identity .title { font-size:0.75rem; color:#666; margin-bottom:0.5rem; }
.sb-identity .row { display:flex; align-items:flex-start; gap:0.5rem; font-weight:500; }
.sb-identity .details { display:flex; flex-direction:column; gap:0.15rem; word-break:break-word; }
.copy-tooltip { position:fixed; bottom:20px; left:50%; transform:translateX(-50%); background:#2c402c; color:#fff; padding:0.6rem 1.2rem; border-radius:2rem; font-size:0.85rem; font-weight:600; box-shadow:0 4px 15px rgba(0,0,0,0.2); display:none; z-index:9999; }
.mm-card-header { display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem; border-bottom:1px solid rgba(223,212,190,0.8); }
.mm-card-header .mm-name { font-size:1.15rem; font-weight:800; color:#333; }
.mm-code-section { text-align:center; padding:1.2rem 1.5rem 0.5rem; }
.mm-code-label { font-size:0.82rem; font-weight:600; color:#666; margin-bottom:0.4rem; }
.mm-code-row { display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; flex-wrap:wrap; }
.mm-code-value { font-size:2rem; font-weight:800; color:#d32f2f; letter-spacing:0.1em; font-family:monospace; }
.mm-howto { padding:1rem 1.5rem 1.2rem; }
.mm-howto-title { font-size:0.92rem; font-weight:800; color:#333; margin-bottom:0.6rem; }
.mm-howto ol { padding-left:1.2rem; margin:0; }
.mm-howto ol li { font-size:0.85rem; color:#444; line-height:1.6; margin-bottom:0.35rem; }
.mm-divider { height:1px; background:rgba(223,212,190,0.8); margin:0; }
.mm-price-row { display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem; font-size:0.92rem; color:#444; gap:1rem; }
.mm-price-row .price-label { color:#555; }
.mm-price-row .price-val { font-weight:800; color:#333; font-size:1.15rem; }
.qris-wrapper { display:flex; flex-direction:column; align-items:center; }
.qris-img-frame { background:#fff; border-radius:0.65rem; border:1px solid rgba(223,212,190,0.8); padding:0.75rem; display:inline-flex; align-items:center; justify-content:center; margin:0.5rem 0 0.45rem; box-shadow:0 2px 10px rgba(45,36,22,0.05); }
.qris-img-frame img { width:200px; height:200px; object-fit:contain; display:block; }
.qris-download-btn { background:transparent; border:none; color:#135080; font-weight:700; font-size:0.9rem; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:0.4rem 0.75rem; gap:0.4rem; text-decoration:none; }
.qris-download-btn:hover { text-decoration:underline; }
.qris-amount-row { width:100%; display:flex; justify-content:space-between; align-items:center; border-top:1px solid rgba(223,212,190,0.8); padding-top:1rem; margin-top:1.15rem; gap:0.75rem; }
.qris-amount-label { color:#2f2c26; font-size:0.92rem; font-weight:500; }
.qris-amount-value { font-size:1.12rem; color:#1f1d19; font-weight:800; font-variant-numeric:tabular-nums; }
.how-to-box { width:100%; text-align:left; margin-top:0.85rem; }
.how-to-box strong { font-size:0.92rem; font-weight:800; color:#2b2722; display:block; margin-bottom:0.5rem; }
.how-to-box ol { padding-left:1.25rem; margin:0; font-size:0.86rem; color:#2f2c26; line-height:1.65; }
.how-to-box ol li { margin-bottom:0.35rem; }
.snap-embed-box { width:100%; background:#fff; border:1px solid rgba(223,212,190,0.8); border-radius:0.75rem; overflow:hidden; margin-bottom:0.25rem; }
.snap-embed-loading { padding:2rem 1rem; text-align:center; font-size:0.88rem; color:#4a453b; }
.snap-embed-target { width:100%; min-height:540px; }
.snap-embed-target iframe { width:100% !important; min-height:540px; border:0; display:block; }
.snap-embed-fallback { border-top:1px solid rgba(223,212,190,0.8); background:#FAF2E4; padding:0.65rem 1rem; text-align:center; font-size:0.82rem; color:#4a453b; display:flex; flex-wrap:wrap; align-items:center; justify-content:center; gap:0.35rem; }
.snap-embed-fallback a { color:#2b4429; text-decoration:underline; font-weight:700; min-height:36px; display:inline-flex; align-items:center; }
@media(max-width:768px) {
    .pay-grid { flex-direction:column!important; align-items:stretch!important; width:100%!important; gap:0!important; }
    .pay-main-col, .pay-side-col { width:100%!important; min-width:0!important; max-width:100%!important; position:static!important; }
    .va-cred-grid { grid-template-columns:1fr!important; }
    .mm-code-value { font-size:1.55rem; }
}
@media(max-width:480px) {
    .pay-timer-bar { padding:0.6rem 0.9rem; gap:0.5rem; flex-wrap:wrap; }
    .snap-embed-target, .snap-embed-target iframe { min-height:500px; }
}
@media(prefers-reduced-motion:reduce) {
    .inst-header .chevron, .va-btn-primary, .va-btn-outline, .va-copy-btn { transition:none!important; }
}
.pay-step-pill { display:flex; align-items:center; gap:0.35rem; }
.pay-sidebar-guest { text-align:right; }
.pay-sidebar-guest .row { justify-content:flex-end; align-items:center; gap:0.4rem; }
.pay-error-hint { margin-top:0.4rem; }
.pay-heading-lg { font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem; }
.pay-heading-md { font-size:1.1rem; font-weight:800; color:#2b2722; margin-bottom:0.8rem; }
.pay-heading-after { margin-top:1.5rem; }
.pay-logo-slot { height:36px; display:flex; align-items:center; gap:0.5rem; justify-content:flex-end; flex-shrink:0; max-width:128px; }
.pay-logo-slot--sm { height:32px; }
.pay-logo-slot--xs { height:28px; }
.pay-logo-img { width:auto; max-width:100%; object-fit:contain; }
.pay-logo-h22 { height:22px; }
.pay-logo-h24 { height:24px; }
.pay-logo-h26 { height:26px; }
.pay-logo-h32 { height:32px; }
.pay-logo-h34 { height:34px; }
.pay-empty-notice { background:#fff; border:1px solid #dfd4be; border-radius:0.5rem; padding:1rem; font-size:0.88rem; color:#666; }
.pay-empty-notice--center { width:100%; color:#4a453b; text-align:center; }
.pay-mm-empty { padding:1.25rem 1.5rem; font-size:0.88rem; color:#666; }
.pay-card-compact { padding:1.2rem 1.5rem; margin-bottom:1.5rem; }
.pay-card-inst { padding:0.5rem 1.5rem; }
.pay-amount-row { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.pay-amount-label { font-size:0.95rem; font-weight:700; color:#2b2722; margin:0; white-space:nowrap; }
.pay-amount-wrap { flex:1; min-width:200px; max-width:380px; }
.pay-amount-input { font-size:1.05rem; font-weight:700; color:#2b2722; }
.pay-confirm-desc { font-size:0.88rem; color:#3d382f; margin-bottom:1.25rem; line-height:1.5; }
.pay-va-name { min-width:0; flex:1; line-height:1.3; word-break:break-word; }
.pay-mt-sm { margin-top:0.5rem; }
.pay-ewallet-deeplink { max-width:340px; margin-top:0.5rem; }
.pay-mm-copy-btn { position:static; transform:none; background:#fff; border:1px solid #dfd4be; border-radius:0.4rem; }
.pay-qris-actions { display:flex; gap:0.5rem; justify-content:center; flex-wrap:wrap; }
</style>
