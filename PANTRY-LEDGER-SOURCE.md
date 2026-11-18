# Pantry ledger redesign

Assumption: the recent ledger uses the controller’s existing five entries and preserves the current role checks.

## Design plan

Shelf, ink, mist, and paper form the base. Enamel denotes information, mustard denotes low stock, and brick denotes zero stock or destruction. Literata is used for the opening sentence, headings, and figures. Hanken Grotesk is used for UI labels and controls.

~~~text
Shell      [ jar + grouped navigation ] | [ page title / left-aligned content ]
Dashboard  [ inventory sentence / action ]
           [ restock gauges             | recently received ledger ]
Items      [ search / filters / Apply / Clear ]
           [ item + category / gauge / quantity / actions ]
Form       [ title / close ] [ two-column fields ] [ Cancel / Save ]
Sign-in    [ brand / illustrated shelves ] | [ sign-in form ]
~~~

Priority goes to stock level and quantity. Rules and alignment group information. State is readable in words. Permissions and request behavior stay in their existing paths. The design review replaced the KPI strip with a sentence, removed full-row stock tints, and moved dialog icons inline with the title. The dashboard’s decorative stat icons were removed.

## Phase 1 · Design plan, tokens, and fonts

- `public/css/app.css`
- `resources/views/layouts/harvest.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/css/app.css

~~~~css
:root {
    /* Tokens */
    --shelf:#0f2927; --ink:#173b38; --mist:#eef1ef; --paper:#fafbfa;
    --enamel:#43637e; --label:#b8923a; --label-dark:#755a20; --brick:#9b4a42;
    --text:#1e2b2a; --muted:#5f6e6b; --border:#d5dbd8; --strong-rule:#b9c3bf;
    --sidebar-text:#b9cbc8; --shelf-hover:rgba(255,255,255,.06); --shelf-active:rgba(255,255,255,.09);
    --received:#4f7f63; --stock-ink:#3e654d; --patina:#7d9a94;
    --track:#dde3e0; --skeleton:#e3e8e5; --row-hover:#f4f7f5; --input-border:#c5cec9;
    --focus-ring:rgba(23,59,56,.15); --backdrop:rgba(15,41,39,.5);
    --pine:var(--ink); --pine-dark:var(--shelf); --pine-deep:var(--shelf);
    --surface:var(--paper); --bg:var(--mist); --light:var(--paper);
    --sage-50:var(--row-hover); --sage-100:var(--skeleton); --sage-300:var(--strong-rule);
    --success:var(--received); --danger:var(--brick); --info:var(--enamel);
    --serif:Literata, Georgia, serif;
    --bs-body-font-family:"Hanken Grotesk",system-ui,sans-serif;
    --bs-body-color:var(--text); --bs-body-bg:var(--mist);
    --bs-primary:var(--ink); --bs-primary-rgb:23,59,56;
    --bs-secondary-color:var(--muted); --bs-border-color:var(--border);
    --bs-link-color:var(--ink); --bs-link-hover-color:var(--shelf);
    --bs-link-color-rgb:23,59,56; --bs-link-hover-color-rgb:15,41,39;
    --bs-danger-rgb:155,74,66; --bs-success-rgb:62,101,77;
}

/* Base */
body { font-size:14.5px; line-height:1.6; font-variant-numeric:tabular-nums; scrollbar-color:var(--sage-300) var(--bg); }
h1, #page-title, .sidebar-brand, .auth-brand h1, .auth-form h2, .modal-title {
    font-family:var(--serif); font-weight:500; letter-spacing:-.025em;
}
h1.h3 { font-size:28px; }
a, button, input, select { transition:background-color 150ms, color 150ms, border-color 150ms; }
:focus-visible { outline:2px solid var(--enamel)!important; outline-offset:2px; }
input[type=checkbox], input[type=radio] { accent-color:var(--pine); }
input[type=date] { color-scheme:light; font-variant-numeric:tabular-nums; min-width:0; }

/* Layout */
.harvest-sidebar {
    --bs-offcanvas-width:232px; --bs-offcanvas-bg:var(--pine-deep);
    background:var(--pine-deep)!important; color:var(--sidebar-text);
}
.harvest-sidebar nav { min-height:100%; display:flex; flex-direction:column; }
.sidebar-brand { color:var(--surface); font-size:20px; line-height:1.2; }
.harvest-link { display:block; border-left:2px solid transparent; color:inherit; text-decoration:none; padding:9px 11px; margin:2px 0; border-radius:7px; }
.harvest-link:hover { color:var(--light); background:rgba(255,255,255,.06); }
.harvest-link.active { color:var(--light); background:rgba(255,255,255,.10); border-left-color:var(--enamel); }
.sidebar-user { margin-top:auto; display:flex; align-items:center; gap:10px; padding:12px 8px 4px; border-top:1px solid rgba(255,255,255,.15); }
#low-stock-count { background:var(--skeleton); color:var(--label-dark); border-radius:20px; }
.harvest-main { min-width:0; }
.harvest-topbar { min-height:64px; background:var(--surface); border-bottom:1px solid var(--border); }
#page-title { font-size:20px; }
#app-content { max-width:1180px; padding:32px!important; }
.page-heading { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
.page-heading p { margin:0; }
@media(min-width:992px) {
    .harvest-sidebar { position:fixed; inset:0 auto 0 0; width:232px; overflow:auto; }
    .harvest-main { margin-left:232px; }
    .sidebar-collapsed .harvest-sidebar { display:none; }
    .sidebar-collapsed .harvest-main { margin-left:0; }
}
@media(max-width:767px) { #app-content { padding:16px!important; } }

/* Components */
.btn, .form-control, .form-select { border-radius:6px; font-size:14.5px; }
.btn-primary { --bs-btn-bg:var(--pine); --bs-btn-border-color:var(--pine); --bs-btn-hover-bg:var(--pine-dark); --bs-btn-hover-border-color:var(--pine-dark); --bs-btn-active-bg:var(--pine-dark); --bs-btn-disabled-bg:var(--pine); --bs-btn-disabled-border-color:var(--pine); }
.btn-light, .btn-outline-primary, .btn-outline-secondary, .btn-success {
    --bs-btn-bg:var(--surface); --bs-btn-color:var(--pine-dark); --bs-btn-border-color:var(--border);
    --bs-btn-hover-bg:var(--sage-100); --bs-btn-hover-color:var(--pine-dark); --bs-btn-hover-border-color:var(--sage-300);
}
.btn-danger { --bs-btn-bg:var(--danger); --bs-btn-border-color:var(--danger); --bs-btn-hover-bg:var(--danger); --bs-btn-hover-border-color:var(--danger); }
.form-control, .form-select { min-height:42px; background-color:var(--surface); border-color:var(--input-border); }
.form-control:focus, .form-select:focus { background-color:var(--surface); border-color:var(--pine); box-shadow:0 0 0 3px var(--sage-100); }
.form-control[aria-invalid=true], .form-select[aria-invalid=true], .form-control.is-invalid { border-color:var(--danger); }
.form-control::placeholder { color:var(--muted); }
.form-check-input:checked { background-color:var(--pine); border-color:var(--pine); }
.form-check-input:focus { border-color:var(--pine); box-shadow:0 0 0 3px var(--sage-100); }
.form-select { --bs-form-select-bg-img:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%232f4a3c' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m3 6 5 5 5-5'/%3E%3C/svg%3E"); }
.dropdown-menu { --bs-dropdown-bg:var(--surface); --bs-dropdown-link-hover-bg:var(--sage-100); box-shadow:none; }
.avatar { display:inline-grid; place-items:center; width:36px; height:36px; border-radius:50%; background:var(--sage-100); color:var(--pine-dark); font-size:13px; font-weight:700; flex-shrink:0; }
.avatar.dropdown-toggle::after { display:none; }
.card, .filter-card { border:1px solid var(--border); border-radius:8px; background:var(--surface); box-shadow:none; }
.card { overflow:hidden; }
.card-header, .card-footer, .list-group-item { background:var(--surface); border-color:var(--border); }
.list-group-item-action:hover { background:var(--row-hover); }
.filter-card { padding:12px; }
.filter-card.row { margin-inline:0; }
.filter-card .form-control, .filter-card .form-select { min-width:0; }
.filter-card.d-flex > :is(input,select) { flex:1 1 140px; width:auto; }
.filter-card.d-flex { flex-wrap:wrap; }
.table { --bs-table-bg:var(--surface); --bs-table-color:var(--text); --bs-table-border-color:var(--border); font-variant-numeric:tabular-nums; }
.table thead th { background:var(--sage-50); color:var(--muted); font-size:13px; font-weight:500; white-space:nowrap; }
.table td, .table th { height:56px; padding:9px 14px; vertical-align:middle; }
.table:has(th.numeric:nth-child(1)) td:nth-child(1):not([colspan]),
.table:has(th.numeric:nth-child(2)) td:nth-child(2):not([colspan]),
.table:has(th.numeric:nth-child(3)) td:nth-child(3):not([colspan]),
.table:has(th.numeric:nth-child(4)) td:nth-child(4):not([colspan]),
.table:has(th.numeric:nth-child(5)) td:nth-child(5):not([colspan]),
.table:has(th.numeric:nth-child(6)) td:nth-child(6):not([colspan]),
.table th.numeric { text-align:right; }
.table:not(:has(th.numeric)) th { text-align:start; }
.card-header form { align-items:center; }
.card-header form input[type=date] { width:auto; flex:1 1 130px; }
.table tbody tr:hover > * { background:var(--row-hover); }
.table .low-stock-row > * { background:var(--low); }
.table .low-stock-row:has(.status-out) > * { background:var(--out); }
.table .btn-light { background:transparent; border-color:transparent; }
.table .btn-light:hover { background:var(--sage-100); }
.table button[data-delete-url] { color:var(--muted)!important; }
.table button[data-delete-url]:hover { color:var(--danger)!important; }
.badge { font-weight:600; border-radius:999px; }
.status-ok { background:var(--skeleton); color:var(--pine-dark); }
.status-low, .text-bg-warning { background:var(--ochre-soft)!important; color:var(--ochre-text)!important; }
.status-out { background:var(--skeleton); color:var(--brick); }
.badge[class*="status-"]::before { content:""; display:inline-block; width:6px; height:6px; margin-right:6px; border-radius:50%; background:currentColor; vertical-align:1px; }
.role-admin { background:var(--skeleton); color:var(--ink); }
.role-assistant_admin { background:var(--skeleton); color:var(--enamel); }
.role-user { background:var(--sage-100); color:var(--muted); }
.pagination { margin:0; gap:4px; --bs-pagination-color:var(--pine); --bs-pagination-bg:var(--surface); --bs-pagination-active-bg:var(--pine); --bs-pagination-active-border-color:var(--pine); --bs-pagination-hover-bg:var(--sage-100); --bs-pagination-disabled-bg:var(--sage-50); }
.pagination .page-link { border-radius:8px!important; }
.card > nav { padding:12px; }
.empty-state { color:var(--muted)!important; text-align:center; padding:26px!important; }
.empty-state::before { content:"\f1c8"; font-family:bootstrap-icons; display:block; font-size:22px; }
#app-content[aria-busy=true] tbody td { color:transparent!important; }
#app-content[aria-busy=true] tbody td > * { visibility:hidden; }
#app-content[aria-busy=true] tbody td { background:var(--sage-100); border-color:var(--surface); }
#progress { position:fixed; z-index:1100; inset:0 0 auto; height:2px; background:var(--ochre); }

.harvest-dialog { color:var(--text); background:var(--surface); border:1px solid var(--border); padding:0; border-radius:14px; width:min(420px,calc(100% - 32px)); max-height:calc(100dvh - 32px); box-shadow:none; }
.harvest-dialog::backdrop { background:var(--backdrop); }
.harvest-dialog[open] { animation:dialog-open 140ms ease-out; }
@keyframes dialog-open { from { opacity:0; transform:scale(.985); } to { opacity:1; transform:scale(1); } }
body:has(.harvest-dialog[open]) { overflow:hidden; }
.harvest-dialog .modal-content { background:var(--surface); border:0; }
.modal-title { font-size:20px; margin:0; }
.harvest-dialog .modal-body { padding:0; }
.notice-dialog { text-align:center; }
.notice-dialog .modal-content { padding:28px; }
.notice-dialog .modal-title { margin:12px 20px 6px; overflow-wrap:anywhere; }
.notice-message { max-width:36ch; margin:0 auto; color:var(--muted); }
.notice-message:empty { display:none; }
.notice-dialog .modal-footer { border:0; margin-top:20px; padding:0; display:flex; gap:12px; }
.notice-dialog .modal-footer > * { margin:0; flex:1; }
.dialog-close { width:32px; height:32px; padding:0; color:var(--muted); border:0; }
.dialog-close:hover { background:var(--sage-100); }
.notice-dialog .dialog-close { position:absolute; top:10px; right:10px; }
.notice-icon { width:48px; height:48px; display:inline-grid; place-items:center; border-radius:50%; font-size:21px; }
.notice-info { background:var(--info-soft); color:#3b596f; }
.notice-success { background:var(--success-soft); color:var(--pine); }
.notice-warning { background:var(--ochre-soft); color:var(--ochre-text); }
.notice-danger { background:var(--danger-soft); color:#783a37; }
#formModal { width:min(560px,calc(100% - 32px)); }
#formModal .modal-header { padding:16px 22px; }
#formModal .modal-body { padding:18px 22px; max-height:calc(100dvh - 200px); overflow:auto; }
#formModal .modal-body > h1 { display:none; }
#formModal .modal-body > .card { border:0; box-shadow:none; overflow:visible; }
#formModal .modal-body > .card > .card-body { padding:0!important; }
#formModal .form-actions { position:sticky; bottom:-18px; display:flex; flex-direction:row-reverse; justify-content:flex-start; gap:8px; background:var(--surface); border-top:1px solid var(--border); padding:12px 0; }
#formModal .form-actions .btn { margin-top:0!important; }

/* Pages */
.pantry-summary { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); margin-bottom:22px; }
.pantry-summary > div { padding:16px 22px; }
.pantry-summary > div + div { border-left:1px solid var(--border); }
.stat-value { color:var(--pine); font:500 36px/1 var(--serif); font-variant-numeric:tabular-nums; }
.dashboard-grid { display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:18px; align-items:start; }
.dashboard-list { padding:0; margin:0; list-style:none; }
.dashboard-entry { padding:12px 18px; border-bottom:1px solid var(--border); }
.dashboard-entry:last-child { border-bottom:0; }
.stock-meter { display:block; width:100%; max-width:180px; height:5px; border:0; border-radius:8px; overflow:hidden; margin-top:7px; background:var(--sage-100); }
.stock-meter::-webkit-progress-bar { background:var(--sage-100); }
.stock-meter::-webkit-progress-value { background:var(--ochre); }
.stock-meter::-moz-progress-bar { background:var(--ochre); }
.timeline-entry { margin-left:24px; padding-left:16px; border-left:1px solid var(--sage-300); position:relative; }
.timeline-entry::before { content:""; width:7px; height:7px; border-radius:50%; background:var(--success); position:absolute; left:-4px; top:21px; }
.category-stat { background:var(--sage-50); padding:12px; border-radius:10px; }
.category-stat strong,.category-stat small { display:block; }
.auth-shell { display:grid; grid-template-columns:1fr 1fr; min-height:100dvh; }
.auth-brand { background:var(--shelf); color:var(--surface); position:relative; isolation:isolate; overflow:hidden; display:flex; flex-direction:column; justify-content:center; padding:clamp(28px,7vw,100px); }
.auth-brand h1 { font-size:44px; }
.auth-brand p, .auth-purpose { color:var(--sidebar-text); }
.auth-purpose { position:absolute; bottom:24px; font-size:13px; }
.auth-pattern { position:absolute; inset:0; width:100%; height:100%; opacity:.075; z-index:-1; }
.auth-pane { background:var(--surface); display:grid; align-items:center; justify-items:center; padding:36px 24px; }
.auth-form { width:100%; max-width:380px; }
.auth-form h2 { font-size:28px; }
.auth-form meter { accent-color:var(--success); }
@media(max-width:900px) { .dashboard-grid { grid-template-columns:1fr; } }
@media(max-width:767px) {
    .auth-shell { grid-template-columns:1fr; grid-template-rows:auto 1fr; }
    .auth-brand { padding:24px; }
    .auth-brand h1 { font-size:28px; }
    .auth-brand p { margin:0; }
    .auth-purpose { display:none; }
    .pantry-summary { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .pantry-summary > div:nth-child(3) { border-left:0; }
    .pantry-summary > div:nth-child(n+3) { border-top:1px solid var(--border); }
}

/* Utilities and print */
@media(prefers-reduced-motion:reduce) { *, *::before, *::after { transition:none!important; animation:none!important; } }
@media print {
    body { background:var(--light); }
    #sidebar,.harvest-topbar,.no-print,.harvest-dialog { display:none!important; }
    .harvest-main { margin:0; }
    #app-content { padding:0!important; max-width:none; }
    .card { box-shadow:none; }
    .table-responsive { overflow:visible; }
}

/* Ledger layout and components */
#app-content { margin-inline:0 auto; }
.brand-mark { width:24px; height:24px; margin-right:8px; vertical-align:middle; }
.harvest-link { border:0; min-height:40px; padding:7px 10px; border-radius:6px; }
.harvest-link .bi { font-size:18px; vertical-align:middle; }
.harvest-link:hover { background:var(--shelf-hover); }
.harvest-link.active { background:var(--shelf-active); }
.harvest-link:focus-visible { outline-color:var(--sidebar-text)!important; }
.rail-rule { border-color:var(--sidebar-text); margin:8px 0; }
.rail-account-actions button { width:100%; text-align:left; background:transparent; }
#low-stock-count { color:var(--label); background:none; padding:5px 0; }
.harvest-topbar { background:var(--mist); }
.ledger-table, .card:has(> .table-responsive), .card.table-responsive { border:0; border-radius:0; background:transparent; }
.table { --bs-table-bg:transparent; }
.table thead th { background:transparent; border-bottom-color:var(--strong-rule); }
.table .row-actions .btn { border-color:transparent; }
.ledger-pager { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:12px 0; color:var(--muted); }
.ledger-pager nav > div.d-sm-flex > div:first-child { display:none; }
.pagination .page-link { border-color:transparent; background:transparent; }
.pagination .active .page-link { background:var(--ink); }
.empty-state { text-align:left; }
.form-label { font-size:13px; font-weight:500; }
.notice-dialog { --notice-color:var(--enamel); text-align:left; border-top:3px solid var(--notice-color); }
.notice-dialog[data-notice=success] { --notice-color:var(--received); }
.notice-dialog[data-notice=danger] { --notice-color:var(--brick); }
.notice-dialog[data-notice=warning] { --notice-color:var(--label); }
.notice-dialog .modal-content { padding:24px; }
.notice-heading { display:flex; align-items:baseline; gap:10px; padding-right:34px; }
.notice-icon { color:var(--notice-color); font-size:16px; }
.notice-message { color:var(--muted); margin:10px 0 0; overflow-wrap:anywhere; }
.notice-dialog .dialog-close { position:absolute; right:10px; top:10px; }
.notice-dialog .modal-footer { padding:0; border:0; margin-top:16px; gap:8px; }
.notice-dialog .modal-footer > * { margin:0; }
#formModal .modal-body > .page-heading { margin-bottom:14px; }

/* Gauge */
.level { display:flex; align-items:center; gap:10px; min-width:110px; }
.level-track { position:relative; display:block; flex:1 1 90px; height:6px; border-radius:6px; background:var(--track); }
.level-fill { display:block; width:var(--level-fill); height:100%; border-radius:inherit; background:var(--received); }
.level-tick { position:absolute; left:clamp(0px,var(--level-tick),calc(100% - 2px)); top:-2px; width:2px; height:10px; background:var(--ink); }
.level-state { min-width:42px; font-size:13px; color:var(--stock-ink); }
.level-low .level-fill { background:var(--label); }
.level-low .level-state { color:var(--label-dark); }
.level-out .level-track::before { content:""; position:absolute; z-index:1; inset:0 auto 0 0; width:3px; border-radius:3px; background:var(--brick); }
.level-out .level-state { color:var(--brick); }
.level-quantity { white-space:nowrap; text-align:right; }
.donation-level .level { max-width:220px; }

/* Pages */
.shelf-heading { align-items:flex-start; }
.shelf-sentence { max-width:38ch; font-size:28px; line-height:1.42; margin-bottom:8px; }
.shelf-sentence a { color:var(--label-dark); text-underline-offset:4px; }
.dashboard-grid { grid-template-columns:minmax(0,62fr) minmax(0,38fr); gap:28px; }
.ledger-heading { font-size:16px; padding-bottom:10px; margin:0; border-bottom:1px solid var(--strong-rule); }
.restock-entry, .ledger-entry { display:grid; align-items:center; gap:10px; padding:10px 0; min-height:56px; border-bottom:1px solid var(--border); }
.restock-entry { grid-template-columns:minmax(0,1fr) minmax(110px,1fr) 7ch max-content; }
.ledger-entry { grid-template-columns:54px minmax(0,1fr) auto; }
.auth-pane { background:var(--mist); }
.auth-brand { justify-content:center; padding:clamp(28px,6vw,84px); }
.auth-brand h1 { line-height:1.24; }
.shelf-art { width:min(100%,510px); height:auto; margin-top:20px; }
.shelf-art .jar-level { transform-box:fill-box; transform-origin:bottom; animation:jar-fill 900ms ease-out both; }
@keyframes jar-fill { from { transform:scaleY(0); } to { transform:scaleY(1); } }

@media(max-width:1000px) {
    .dashboard-grid { grid-template-columns:1fr; }
}
@media(max-width:899px) {
    .auth-shell { grid-template-columns:1fr; grid-template-rows:160px 1fr; }
    .auth-brand { padding:22px; }
    .auth-brand h1 { font-size:28px; }
    .shelf-art { display:none; }
}
@media(max-width:639px) {
    #app-content { padding:16px!important; }
    .restock-entry { grid-template-columns:minmax(0,1fr) minmax(110px,1fr); }
    .restock-entry .level-quantity { text-align:left; }
    .stock-table thead { position:absolute; width:1px; height:1px; clip-path:inset(50%); overflow:hidden; }
    .stock-table tbody tr { display:grid; grid-template-columns:minmax(0,1fr) auto; padding:10px 0; border-bottom:1px solid var(--border); }
    .stock-table tbody td { height:auto; padding:4px 8px; border:0; }
    .stock-table tbody td:nth-child(2) { grid-column:1/-1; grid-row:2; }
    .stock-table tbody td:last-child:not([colspan]) { grid-column:1/-1; text-align:left!important; }
    .stock-table tbody td[colspan] { grid-column:1/-1; }
}
/* Report figures and small-screen controls */
.report-totals { display:flex; flex-wrap:wrap; margin-bottom:24px; border-block:1px solid var(--strong-rule); }
.report-totals > div { min-width:110px; padding:10px 18px; }
.report-totals dt { font-size:13px; color:var(--muted); font-weight:500; }
.report-totals dd { margin:6px 0 0; color:var(--ink); }
.btn { min-height:40px; align-content:center; }
.btn-sm { min-height:32px; }
.dialog-close { min-height:32px; }
.rail-account-actions .harvest-link { color:var(--sidebar-text); }
#app-content > [data-page-title] { animation:page-swap 120ms ease-out; }
@keyframes page-swap { from { opacity:.88; } to { opacity:1; } }
.auth-form [data-auth-form] > .btn { min-height:42px; }
.auth-form .input-group .btn { border-color:var(--input-border); }
.auth-form meter { height:10px; }
.auth-form meter::-webkit-meter-bar { border:0; border-radius:6px; background:var(--track); }
.auth-form meter::-webkit-meter-optimum-value,
.auth-form meter::-webkit-meter-suboptimum-value,
.auth-form meter::-webkit-meter-even-less-good-value { background:var(--patina); }
.stock-table td:nth-child(2) { width:33%; }
@media(hover:hover) and (min-width:640px) {
    .row-actions .btn { opacity:.72; }
    tr:hover .row-actions .btn, tr:focus-within .row-actions .btn { opacity:1; }
}
@media(max-width:639px) {
    .stock-table td:nth-child(2) { width:auto; }
    .shelf-sentence { font-size:25px; }
}
@media print {
    body { --bs-body-bg:#fff; background:#fff; }
    .ledger-pager { display:none; }
}
/* Filter layout and table entries */
.filter-card.row { display:flex; gap:8px; padding:12px; }
.filter-card.row > * { margin:0; padding:0; width:auto; flex:1 1 124px; }
.filter-card.row > :has(input[name=search]) { flex:2 1 190px; }
.filter-card.row > :has(button) { flex:0 0 auto; }
.filter-card.row .btn { white-space:nowrap; }
.shelf-sentence .out-link { color:var(--brick); }
@media(max-width:639px) {
    .entry-table thead { position:absolute; width:1px; height:1px; clip-path:inset(50%); overflow:hidden; }
    .entry-table tbody tr { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); border-bottom:1px solid var(--border); padding:8px 0; }
    .entry-table tbody td { height:auto; border:0; padding:4px 8px; overflow-wrap:anywhere; }
    .entry-table tbody td[data-column]:not([data-column=""])::before { content:attr(data-column); color:var(--muted); display:block; font-size:13px; font-weight:500; }
    .entry-table tbody td:last-child:not([data-column]), .entry-table tbody td[data-column=""], .entry-table tbody td[colspan] { grid-column:1/-1; text-align:left!important; }
    .table:has(th.numeric) td[data-column] { text-align:left; }
}
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/harvest.blade.php

~~~~php
@if(request()->ajax())
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@else
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Community Pantry') · Community Pantry</title>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&family=Literata:wght@500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script defer src="{{ asset('js/app.js') }}"></script>
</head><body data-login-url="{{ route('login') }}">
<div id="progress" hidden></div>
@include('partials.sidebar')
<div class="harvest-main">
@include('partials.topbar')
@php($resource = \Illuminate\Support\Str::before(request()->route()?->getName() ?? '', '.'))
<main id="app-content" class="container-fluid p-3 p-md-4" tabindex="-1">
@if(in_array($resource, ['items','categories','donations','donors','users']) && request()->routeIs('*.create','*.edit'))
<template id="initial-form" data-list="{{ route($resource.'.index') }}"><div data-page-title="@yield('title')">@yield('content')</div></template>
@else
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@endif
</main>
</div>
@include('partials.modals')
</body></html>
@endif
~~~~
## Phase 2 · Rail, topbar, and level gauge

- `resources/views/partials/sidebar.blade.php`
- `resources/views/partials/topbar.blade.php`
- `resources/views/partials/gauge.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/sidebar.blade.php

~~~~php
<aside id="sidebar" class="offcanvas-lg offcanvas-start harvest-sidebar" tabindex="-1" aria-label="Pantry navigation">
<div class="offcanvas-header"><strong class="sidebar-brand">Community Pantry</strong><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button></div>
<nav class="p-3">
<strong class="sidebar-brand d-none d-lg-block mb-4"><svg class="brand-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 3h10v4l2 3v10H5V10l2-3zM7 7h10M5 14h14"/></svg>Community Pantry</strong>
@foreach([
    ['dashboard','Dashboard','speedometer2',true],
    ['items.index','Items','box-seam',true],
    ['categories.index','Categories','tags',true],
    ['donations.index','Donations','gift',true],
    ['donors.index','Donors','people',!auth()->user()->hasRole(\App\Enums\Role::User)],
    ['reports.index','Reports','bar-chart',!auth()->user()->hasRole(\App\Enums\Role::User)],
    ['users.index','Users','person-gear',auth()->user()->isAdmin()],
    ['activity.index','Activity log','clock-history',auth()->user()->isAdmin()],
] as [$route,$label,$icon,$allowed])
@if($allowed && in_array($route,['donations.index','users.index']))<hr class="rail-rule">@endif
@if($allowed)<a class="harvest-link" data-nav href="{{ route($route) }}"><i class="bi bi-{{ $icon }} me-2"></i>{{ $label }} @if($route==='items.index')<span id="low-stock-count" class="float-end">{{ $navLowStockCount }}</span>@endif</a>@endif
@endforeach
<div class="sidebar-user">
    <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}</span>
    <div class="overflow-hidden"><div class="text-truncate">{{ auth()->user()->name }}</div><small>{{ auth()->user()->role->label() }}</small></div>
</div>
<div class="rail-account-actions">
    <a class="harvest-link" href="{{ route('profile.edit') }}">Profile</a>
    <form method="post" action="{{ route('logout') }}" data-logout data-confirm-title="Sign out of your account?">
        @csrf
        <button class="harvest-link" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sign out</button>
    </form>
</div>
</nav>
</aside>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/topbar.blade.php

~~~~php
<header class="harvest-topbar d-flex align-items-center gap-3 px-3 px-md-4">
<button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu"><i class="bi bi-list"></i></button>
<button class="btn btn-light d-none d-lg-block" data-sidebar-toggle aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
<strong id="page-title">@yield('title','Community Pantry')</strong>
</header>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/gauge.blade.php

~~~~php
@php
    $quantity = (int) $item->quantity;
    $threshold = (int) $item->low_stock_threshold;
    $scale = max(1, $quantity, $threshold * 2);
    $state = $item->stockStatus();
    $levelLabel = "{$quantity} {$item->unit}, low stock threshold {$threshold}";
@endphp
<div class="level level-{{ $state }}" style="--level-fill:{{ 100 * $quantity / $scale }}%;--level-tick:{{ 100 * $threshold / $scale }}%">
    <span class="level-track" role="img" aria-label="{{ $levelLabel }}" title="{{ $levelLabel }}"><span class="level-fill"></span><span class="level-tick"></span></span>
    <span class="level-state">{{ ['ok'=>'In stock','low'=>'Low','out'=>'Out'][$state] }}</span>
</div>
~~~~
## Phase 3 · Form, confirmation, and alert dialogs

- `resources/views/partials/modals.blade.php`
- `public/js/app.js`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/modals.blade.php

~~~~php
@foreach(['formModal'=>'Details','confirmModal'=>'Confirm','alertModal'=>'Notice'] as $id=>$heading)
    @php($isForm = $id === 'formModal')
    <dialog class="harvest-dialog {{ $isForm ? 'form-dialog' : 'notice-dialog' }}" id="{{ $id }}" aria-labelledby="{{ $id }}Title" @unless($isForm) aria-describedby="{{ $id }}Message" @endunless>
        <div class="modal-content">
            @if($isForm)
                <header class="modal-header">
                    <h2 class="modal-title" id="{{ $id }}Title">{{ $heading }}</h2>
                    <button type="button" class="btn dialog-close" data-close-dialog aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </header>
                <div class="modal-body" data-modal-body></div>
            @else
                <button type="button" class="btn dialog-close" data-close-dialog aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                <div class="notice-heading">
                    <i class="notice-icon notice-info bi bi-info-circle" data-notice-icon aria-hidden="true"></i>
                    <h2 class="modal-title" id="{{ $id }}Title">{{ $heading }}</h2>
                </div>
                <div class="modal-body" data-modal-body><p class="notice-message" id="{{ $id }}Message" aria-live="polite"></p></div>
                <footer class="modal-footer">
                    @if($id === 'confirmModal')<button type="button" class="btn btn-light" data-close-dialog autofocus>Cancel</button>@endif
                    <button type="button" class="btn btn-primary" data-modal-action>{{ $id === 'confirmModal' ? 'Confirm' : 'OK' }}</button>
                </footer>
            @endif
        </div>
    </dialog>
@endforeach
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/js/app.js

~~~~js
'use strict';

document.addEventListener('click', event => {
    const button = event.target.closest('[data-password-toggle]');
    if (!button) return;
    const input = document.getElementById(button.dataset.passwordToggle);
    input.type = input.type === 'password' ? 'text' : 'password';
    const hidden = input.type === 'password';
    button.setAttribute('aria-label', hidden ? 'Show password' : 'Hide password');
    button.setAttribute('aria-pressed', String(!hidden));
    button.querySelector('i')?.classList.toggle('bi-eye-slash', !hidden);
    button.querySelector('i')?.classList.toggle('bi-eye', hidden);
});

document.addEventListener('input', event => {
    const meter = document.querySelector('[data-strength]');
    if (!meter || event.target.name !== 'password') return;
    const value = event.target.value;
    meter.value = [value.length >= 8, /[a-z]/.test(value), /[A-Z]/.test(value), /[0-9]/.test(value)].filter(Boolean).length;
});

document.addEventListener('submit', async event => {
    const form = event.target.closest('[data-auth-form]');
    if (!form) return;
    event.preventDefault();
    const button = form.querySelector('button[type=submit], button:not([type])');
    const message = form.querySelector('[data-form-message]');
    const label = button.textContent;
    const spinner = document.createElement('span');
    spinner.className = 'spinner-border spinner-border-sm';
    spinner.setAttribute('aria-label', 'Submitting');
    button.disabled = true;
    button.replaceChildren(spinner);
    message.textContent = '';
    form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
            body: new FormData(form),
        });
        const result = await response.json();
        if (response.ok) {
            location.assign(result.data.url);
            return;
        }
        for (const [name, errors] of Object.entries(result.errors || {})) {
            const input = form.elements.namedItem(name);
            if (!input) continue;
            const node = document.createElement('small');
            node.dataset.fieldError = '';
            node.className = 'text-danger d-block';
            node.textContent = errors[0];
            (input.closest('.input-group') || input).after(node);
        }
        if (!result.errors) message.textContent = result.message || 'The request failed.';
    } catch {
        message.textContent = 'Unable to contact the server. Try again.';
    } finally {
        button.textContent = label;
        button.disabled = false;
    }
});

(() => {
    document.addEventListener('change', event => {
        if (event.target.id !== 'donations-item_id') return;
        for (const level of event.target.form.querySelectorAll('[data-level-for]')) {
            level.hidden = level.dataset.levelFor !== event.target.value;
        }
    });
    const content = document.getElementById('app-content');
    if (!content) return;

    const progress = document.getElementById('progress');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const modal = id => document.getElementById(id);
    let navigation;
    let searchTimer;
    let chart;
    let parentForm;

    function show(element) {
        if (!element.open) element.showModal();
    }

    function hide(element) {
        if (element.open) element.close();
    }

    function dialog(id, title, message, type) {
        const element = modal(id);
        element.querySelector('.modal-title').textContent = title;
        element.dataset.notice = type;
        const icon = element.querySelector('[data-notice-icon]');
        const glyph = {success:'check-circle', danger:'exclamation-octagon', warning:'exclamation-triangle', info:'info-circle'}[type];
        icon.className = 'notice-icon notice-' + type + ' bi bi-' + glyph;
        element.querySelector('.notice-message').textContent = message || (title === 'Sign out of your account?' ? 'You can sign in again at any time.' : 'Confirm to continue.');
        const button = element.querySelector('[data-modal-action]');
        button.className = 'btn btn-' + (id === 'confirmModal' && type === 'danger' ? 'danger' : 'primary');
        button.textContent = id === 'alertModal' ? 'OK' : type === 'danger' ? 'Delete' : title.startsWith('Sign out') ? 'Sign out' : 'Continue';
        return new Promise(resolve => {
            let accepted = false;
            button.onclick = () => { accepted = true; element.close(); };
            element.addEventListener('close', () => { button.onclick = null; resolve(accepted); }, {once:true});
            show(element);
        });
    }

    const App = window.App = {
        async confirm(title, message, danger = false) {
            return dialog('confirmModal', title, message, danger ? 'danger' : 'info');
        },
        async alert(title, message, type = 'danger') {
            return dialog('alertModal', title, message, type);
        },
        async http(url, options = {}) {
            const mutation = options.method && options.method !== 'GET';
            let response;
            try {
                response = await fetch(url, {
                    ...options,
                    headers: {
                        'X-Requested-With':'XMLHttpRequest',
                        'Accept': mutation ? 'application/json' : 'text/html, application/json;q=0.9',
                        ...(mutation ? {'X-CSRF-TOKEN':token} : {}),
                    },
                });
            } catch (error) {
                if (error.name !== 'AbortError') await App.alert('Connection error', 'Could not reach the pantry server.');
                return;
            }

            if (response.ok || response.status === 422) return response;
            const data = response.headers.get('Content-Type')?.includes('json') ? await response.json() : {};
            if (response.status === 401 || new URL(response.url).pathname === '/login') {
                await App.alert('Sign in again', data.message || 'Your session has expired.', 'warning');
                location.assign(document.body.dataset.loginUrl);
            } else if (response.status === 419) {
                const refresh = await App.confirm('Session token expired', 'Confirm to refresh this page.');
                if (refresh) location.reload();
            } else {
                await App.alert(
                    response.status === 403 ? 'Permission denied' : response.status === 429 ? 'Try again shortly' : 'Request failed',
                    data.message || 'The request could not be completed.',
                );
            }
        },
        async openForm(url, title) {
            const element = modal('formModal');
            const body = element.querySelector('[data-modal-body]');
            element.querySelector('.modal-title').textContent = title;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border';
            spinner.setAttribute('role','status');
            body.replaceChildren(spinner);
            show(element);
            const response = await App.http(url);
            if (!response?.ok) { await hide(element); return; }
            const page = parse(await response.text());
            const fragment = page.querySelector('[data-page-title]');
            if (!fragment || !element.open) { await hide(element); return; }
            const form = fragment.querySelector('form');
            if (form) {
                const cancel = [...form.querySelectorAll('a')].find(a => a.textContent.trim() === 'Cancel');
                if (cancel) {
                    const cancelButton = document.createElement('button');
                    cancelButton.type = 'button';
                    cancelButton.className = cancel.className;
                    cancelButton.textContent = cancel.textContent;
                    cancelButton.dataset.closeDialog = '';
                    cancel.replaceWith(cancelButton);
                }
            }
            body.replaceChildren(...fragment.childNodes);
            body.querySelector('input:not([type=hidden]), select, textarea')?.focus();
        },
    };

    function parse(html) {
        return new DOMParser().parseFromString(html, 'text/html');
    }

    function markNavigation(url) {
        const path = new URL(url, location.href).pathname;
        document.querySelectorAll('[data-nav]').forEach(link => {
            const active = new URL(link.href).pathname === path;
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current','page');
            else link.removeAttribute('aria-current');
        });
    }

    async function navigate(url, {historyMode='push', preserveScroll=false} = {}) {
        navigation?.abort();
        const controller = new AbortController();
        navigation = controller;
        progress.hidden = false;
        content.setAttribute('aria-busy','true');
        try {
            const response = await App.http(url, {signal:controller.signal});
            if (!response?.ok || controller.signal.aborted) return;
            const fragment = parse(await response.text()).querySelector('[data-page-title]');
            if (!fragment || controller.signal.aborted) return;
            const target = new URL(url, location.href);
            const lastPage = Number(response.headers.get('X-Last-Page'));
            if (lastPage >= 1 && Number(target.searchParams.get('page')) > lastPage) {
                if (lastPage === 1) target.searchParams.delete('page');
                else target.searchParams.set('page', lastPage);
                await navigate(target.href, {historyMode:'replace', preserveScroll});
                return;
            }
            const search = document.activeElement?.matches('#app-content input[name=search]') ? document.activeElement : null;
            const caret = search?.selectionStart;
            chart?.destroy();
            chart = null;
            content.replaceChildren(fragment);
            if (search) {
                const replacement = content.querySelector('input[name=search]');
                replacement?.focus({preventScroll:true});
                if (caret !== null && caret !== undefined) replacement?.setSelectionRange(caret, caret);
            }
            const title = fragment.dataset.pageTitle;
            document.title = title + ' · Community Pantry';
            document.getElementById('page-title').textContent = title;
            const count = response.headers.get('X-Low-Stock');
            if (count !== null) document.getElementById('low-stock-count').textContent = count;
            if (historyMode === 'push' && target.href !== location.href) history.pushState(null,'',target);
            if (historyMode === 'replace') history.replaceState(null,'',target);
            markNavigation(target);
            if (!preserveScroll) window.scrollTo(0,0);
            document.dispatchEvent(new Event('app:loaded'));
        } finally {
            if (navigation === controller) {
                content.removeAttribute('aria-busy');
                progress.hidden = true;
            }
        }
    }

    function filter(form) {
        const url = new URL(form.action || location.href);
        url.search = new URLSearchParams(new FormData(form));
        navigate(url.href);
    }

    function validation(form, errors) {
        form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
        form.querySelectorAll('[aria-invalid]').forEach(node => node.removeAttribute('aria-invalid'));
        let first;
        for (const [name, messages] of Object.entries(errors)) {
            const field = form.elements.namedItem(name);
            if (!(field instanceof HTMLElement)) continue;
            first ||= field;
            field.setAttribute('aria-invalid','true');
            const error = document.createElement('small');
            error.className = 'd-block text-danger';
            error.dataset.fieldError = '';
            error.textContent = messages[0];
            field.after(error);
        }
        first?.focus();
    }

    async function mutate(url, method, body, form) {
        const response = await App.http(url, {method, body});
        if (!response) return;
        const data = await response.json();
        if (response.status === 422) {
            if (form && data.errors) validation(form, data.errors);
            else await App.alert('Check the form', data.message);
            return;
        }
        if (form?.matches('[data-logout]')) { location.assign(data.data.url); return; }
        if (parentForm && data.data?.donor) {
            const saved = parentForm;
            parentForm = null;
            restoreParent(saved);
            const donor = data.data.donor;
            saved.body.querySelector('[name=donor_id]').add(new Option(donor.name, donor.id, true, true));
            await App.alert('Success', data.message, 'success');
            return;
        }
        await hide(modal('formModal'));
        const notice = App.alert('Success', data.message, 'success');
        await navigate(location.href, {historyMode:'none',preserveScroll:true});
        await notice;
    }

    function restoreParent(saved) {
        const element = modal('formModal');
        element.querySelector('.modal-title').textContent = saved.title;
        saved.body.replaceChildren(...saved.nodes);
        show(element);
        saved.body.querySelector('[name=donor_id]')?.focus();
    }

    modal('formModal').addEventListener('close', () => {
        if (!parentForm) return;
        const saved = parentForm;
        parentForm = null;
        restoreParent(saved);
    });

    document.addEventListener('click', async event => {
        const close = event.target.closest('[data-close-dialog]');
        if (close) {
            close.closest('dialog').close();
            return;
        }
        if (event.target.closest('[data-sidebar-toggle]')) document.body.classList.toggle('sidebar-collapsed');
        const remove = event.target.closest('[data-delete-url]');
        if (remove) {
            event.preventDefault();
            if (await App.confirm(remove.dataset.confirmTitle || 'Delete this record?', remove.dataset.confirmMessage || 'This permanently removes the record from the list.', true)) {
                await mutate(remove.dataset.deleteUrl,'DELETE');
            }
            return;
        }
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download') || link.hasAttribute('data-no-ajax')) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin || url.hash || !/^https?:$/.test(url.protocol)) return;
        event.preventDefault();

        if (url.pathname.endsWith('/reports/export')) {
            const response = await App.http(url);
            if (!response?.ok) return;
            const download = document.createElement('a');
            download.href = URL.createObjectURL(await response.blob());
            download.download = 'donation-history.csv';
            download.click();
            setTimeout(() => URL.revokeObjectURL(download.href), 1000);
        } else if (link.dataset.modalUrl || /\/(items|categories|donors|donations|users)\/(create|\d+(\/edit)?)$/.test(url.pathname)) {
            if (link.closest('#formModal') && url.pathname.endsWith('/donors/create')) {
                const element = modal('formModal');
                const body = element.querySelector('[data-modal-body]');
                parentForm = {body, nodes:[...body.childNodes], title:element.querySelector('.modal-title').textContent};
            }
            await App.openForm(link.dataset.modalUrl || url.href, link.getAttribute('aria-label') || link.textContent.trim() || 'Record details');
        } else {
            bootstrap.Offcanvas.getInstance(document.getElementById('sidebar'))?.hide();
            navigate(url.href);
        }
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (form.matches('[data-auth-form]')) return;
        event.preventDefault();
        if (form.method.toUpperCase() === 'GET') { filter(form); return; }
        if (form.dataset.pending || !form.reportValidity()) return;
        form.dataset.pending = 'true';
        const button = event.submitter;
        if (button) button.disabled = true;
        try {
            const data = new FormData(form);
            const title = form.dataset.confirmTitle || (data.get('_method') ? 'Save these changes?' : 'Add this record?');
            if (!await App.confirm(title, form.dataset.confirmMessage)) return;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm ms-2';
            button?.append(spinner);
            try { await mutate(form.action,'POST',data,form); } finally { spinner.remove(); }
        } finally {
            delete form.dataset.pending;
            if (button) button.disabled = false;
        }
    });
    document.addEventListener('input', event => {
        if (!event.target.matches('#app-content form input[name=search]')) return;
        const form = event.target.form;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => { if (form.isConnected) filter(form); }, 300);
    });
    window.addEventListener('popstate', () => navigate(location.href, {historyMode:'none'}));
    document.addEventListener('app:loaded', () => {
        const canvas = content.querySelector('#monthlyChart[data-labels]');
        if (!canvas || !window.Chart) return;
        chart = new Chart(canvas, {
            type:'bar',
            data:{labels:JSON.parse(canvas.dataset.labels),datasets:[{label:'Units donated',data:JSON.parse(canvas.dataset.values),backgroundColor:getComputedStyle(canvas).getPropertyValue('--ink').trim()}]},
            options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}},
        });
    });
    markNavigation(location.href);
    document.dispatchEvent(new Event('app:loaded'));
    const initial = document.getElementById('initial-form');
    if (initial) {
        const formUrl = location.href;
        const title = initial.content.firstElementChild.dataset.pageTitle;
        navigate(initial.dataset.list, {historyMode:'replace'}).then(() => App.openForm(formUrl,title));
    }
})();
~~~~
## Phase 4 · Items, donations, filters, and pagination

- `resources/views/items/index.blade.php`
- `resources/views/items/show.blade.php`
- `resources/views/items/_form.blade.php`
- `resources/views/donations/index.blade.php`
- `resources/views/donations/_form.blade.php`
- `resources/views/partials/ledger-pager.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/index.blade.php

~~~~php
@extends('layouts.app') @section('title','Items') @section('content')
<div class="page-heading"><div><h1 class="h3">Items</h1><p class="text-muted">Manage pantry inventory and stock levels.</p></div>@can('create',\App\Models\Item::class)<a class="btn btn-primary" href="{{ route('items.create') }}"><i class="bi bi-plus-lg"></i> Add item</a>@endcan</div>
<form class="filter-card row g-2 mb-4"><div class="col-lg-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search items..."></div><div class="col-6 col-lg-2"><select class="form-select" name="category_id"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="stock_status" class="form-select">@foreach([''=>'All stock','ok'=>'OK','low'=>'Low','out'=>'Out'] as $v=>$l)<option value="{{ $v }}" @selected(request('stock_status')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="sort" class="form-select"><option value="name">Sort: Name</option><option value="quantity" @selected(request('sort')==='quantity')>Sort: Quantity</option></select></div><div class="col-6 col-lg-2 d-flex gap-1"><button class="btn btn-primary flex-grow-1" >Apply</button><a href="{{ route('items.index') }}" class="btn btn-light">Clear</a></div></form>
<div class="ledger-table"><div class="table-responsive"><table class="table stock-table align-middle mb-0"><thead><tr><th scope="col">Item</th><th scope="col">Stock level</th><th scope="col" class="numeric">Quantity</th><th></th></tr></thead><tbody>@forelse($items as $item)<tr><td><a class="fw-semibold text-decoration-none" data-modal-url="{{ route('items.show',$item) }}" href="{{ route('items.show',$item) }}">{{ $item->name }}</a><small class="d-block text-muted">{{ $item->category?->name ?? 'Uncategorized' }}</small></td><td>@include('partials.gauge')</td><td>{{ $item->quantity }} {{ $item->unit }}</td><td class="text-end text-nowrap row-actions">@can('update',$item)<a class="btn btn-sm btn-light" href="{{ route('items.edit',$item) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</a>@endcan @can('delete',$item)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $item->name ?? ('donation #'.$item->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('items.destroy',$item) }}"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>@endcan</td></tr>@empty<tr><td colspan="4" class="empty-state">No items match these filters. <a href="{{ route('items.index') }}">Clear filters</a>.</td></tr>@endforelse</tbody></table></div>@include('partials.ledger-pager',['page'=>$items])</div>@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/show.blade.php

~~~~php
@extends('layouts.app') @section('title',$item->name) @section('content')<div class="page-heading"><div><a href="{{ route('items.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Items</a><h1 class="h3 mt-2">{{ $item->name }}</h1></div><div>@can('update',$item)<a class="btn btn-outline-primary" href="{{ route('items.edit',$item) }}"><i class="bi bi-pencil"></i> Edit</a>@endcan @can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create',['item_id'=>$item]) }}"><i class="bi bi-gift"></i> Record donation</a>@endcan</div></div><div class="row g-4"><div class="col-md-5"><div class="card"><div class="card-body"><dl class="row mb-0"><dt class="col-5">Current stock</dt><dd class="col-7 fs-4 fw-bold text-primary">{{ $item->quantity }} {{ $item->unit }}</dd><dd class="col-12 mb-3">@include('partials.gauge')</dd><dt class="col-5">Category</dt><dd class="col-7">{{ $item->category?->name??'Uncategorized' }}</dd><dt class="col-5">Threshold</dt><dd class="col-7">{{ $item->low_stock_threshold }} {{ $item->unit }}</dd><dt class="col-5">Description</dt><dd class="col-7">{{ $item->description??'—' }}</dd></dl></div></div></div><div class="col-md-7"><div class="card"><div class="card-header"><strong>Donation history</strong></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Donor</th><th>Quantity</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>+{{ $d->quantity }}</td></tr>@empty<tr><td colspan="3" class="empty-state">No donation history.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donations->links() }}</div></div></div></div>@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/_form.blade.php

~~~~php
<div class="row g-3"><div class="col-md-7"><label class="form-label" for="items-name">Item name *</label><input name="name" id="items-name" value="{{ old('name',$item->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-5"><label class="form-label" for="items-category_id">Category</label><select name="category_id" id="items-category_id" class="form-select"><option value="">Uncategorized</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label" for="items-description">Description</label><textarea name="description" id="items-description" rows="3" class="form-control">{{ old('description',$item->description) }}</textarea></div><div class="col-md-4"><label class="form-label" for="items-unit">Unit *</label><input name="unit" id="items-unit" value="{{ old('unit',$item->unit) }}" placeholder="pcs, kg, cans" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="items-quantity">{{ $item->exists?'Current':'Initial' }} quantity *</label><input type="number" min="0" name="quantity" id="items-quantity" value="{{ old('quantity',$item->quantity??0) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="items-low_stock_threshold">Low-stock threshold *</label><input type="number" min="0" name="low_stock_threshold" id="items-low_stock_threshold" value="{{ old('low_stock_threshold',$item->low_stock_threshold??10) }}" class="form-control" required></div></div>
<div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $item->exists?'Save changes':'Add item' }}</button><a class="btn btn-light" href="{{ route('items.index') }}">Cancel</a></div>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/index.blade.php

~~~~php
@extends('layouts.app') @section('title','Donations') @section('content')<div class="page-heading"><div><h1 class="h3">Donations</h1><p class="text-muted">Track everything received by the pantry.</p></div>@can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create') }}"><i class="bi bi-gift"></i> Record donation</a>@endcan</div><form class="filter-card row g-2 mb-4"><div class="col-lg-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Donor or item..."></div><div class="col-6 col-lg-2"><select name="item_id" class="form-select"><option value="">All items</option>@foreach($items as $i)<option value="{{ $i->id }}" @selected(request('item_id')==$i->id)>{{ $i->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="donor_id" class="form-select"><option value="">All donors</option>@foreach($donors as $d)<option value="{{ $d->id }}" @selected(request('donor_id')==$d->id)>{{ $d->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control" title="From"></div><div class="col-6 col-lg-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control" title="To"></div><div class="col-lg-1 d-flex gap-1"><button class="btn btn-primary" >Apply</button><a href="{{ route('donations.index') }}" class="btn btn-light">Clear</a></div></form><div class="card"><div class="table-responsive"><table class="table entry-table align-middle mb-0"><thead><tr><th scope="col">Date</th><th scope="col">Donor</th><th scope="col">Item</th><th scope="col" class="numeric">Quantity</th><th scope="col">Notes</th><th></th></tr></thead><tbody>@forelse($donations as $d)<tr><td data-column="Date">{{ $d->date_received->format('M j, Y') }}</td><td data-column="Donor">{{ $d->donor->name }}</td><td data-column="Item">{{ $d->item->name }}</td><td data-column="Quantity" class="text-success fw-semibold">+{{ $d->quantity }} {{ $d->item->unit }}</td><td data-column="Notes">{{ Str::limit($d->notes,30) }}</td><td data-column="" class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('donations.show',$d) }}"><i class="bi bi-eye" aria-hidden="true"></i> View</a> @can('update',$d)<a aria-label="Edit" title="Edit" class="btn btn-sm btn-light" href="{{ route('donations.edit',$d) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</a>@endcan @can('delete',$d)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $d->name ?? ('donation #'.$d->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('donations.destroy',$d) }}"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>@endcan</td></tr>@empty<tr><td colspan="6" class="empty-state">No donations found.</td></tr>@endforelse</tbody></table></div>@include('partials.ledger-pager',['page'=>$donations])</div>@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/_form.blade.php

~~~~php
<div class="row g-3"><div class="col-md-6"><label class="form-label" for="donations-donor_id">Donor *</label><select name="donor_id" id="donations-donor_id" class="form-select" required><option value="">Choose donor</option>@foreach($donors as $donor)<option value="{{ $donor->id }}" @selected(old('donor_id',$donation->donor_id)==$donor->id)>{{ $donor->name }}</option>@endforeach</select><small><a href="{{ route('donors.create') }}">Add a new donor</a></small></div><div class="col-md-6"><label class="form-label" for="donations-item_id">Item *</label><select name="item_id" id="donations-item_id" class="form-select" required><option value="">Choose item</option>@foreach($items as $item)<option value="{{ $item->id }}" @selected(old('item_id',$donation->item_id)==$item->id)>{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})</option>@endforeach</select>
    <div class="donation-level mt-2" data-donation-level aria-live="polite">
        @foreach($items as $stockItem)
            <div data-level-for="{{ $stockItem->id }}" @if(old('item_id',$donation->item_id)!=$stockItem->id) hidden @endif>
                <small class="text-muted">{{ $stockItem->quantity }} {{ $stockItem->unit }} on the shelf</small>
                @include('partials.gauge', ['item'=>$stockItem])
            </div>
        @endforeach
    </div>
</div><div class="col-md-6"><label class="form-label" for="donations-quantity">Quantity *</label><input type="number" min="1" name="quantity" id="donations-quantity" value="{{ old('quantity',$donation->quantity??1) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Date received *</label><input type="date" max="{{ today()->format('Y-m-d') }}" name="date_received" value="{{ old('date_received',optional($donation->date_received)->format('Y-m-d')??today()->format('Y-m-d')) }}" class="form-control" required></div><div class="col-12"><label class="form-label" for="donations-notes">Notes</label><textarea name="notes" id="donations-notes" rows="3" class="form-control">{{ old('notes',$donation->notes) }}</textarea></div></div><div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donation->exists?'Save changes':'Record donation' }}</button> <a class="btn btn-light" href="{{ route('donations.index') }}">Cancel</a></div>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/ledger-pager.blade.php

~~~~php
<div class="ledger-pager">
    @if($page->total())
        <span>Showing {{ $page->firstItem() ?? 0 }} to {{ $page->lastItem() ?? 0 }} of {{ $page->total() }}</span>
    @endif
    {{ $page->links('pagination::bootstrap-5') }}
</div>
~~~~
## Phase 5 · Dashboard, records, and reports

- `resources/views/dashboard.blade.php`
- `resources/views/donors/index.blade.php`
- `resources/views/donors/_form.blade.php`
- `resources/views/users/index.blade.php`
- `resources/views/activity/index.blade.php`
- `resources/views/reports/index.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/dashboard.blade.php

~~~~php
@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@php($outCount = $lowStockItems->where('quantity', 0)->count())
<header class="page-heading shelf-heading">
    <div>
        <h1 class="shelf-sentence"><strong>{{ number_format($itemCount) }}</strong> {{ Str::plural('item', $itemCount) }} on the shelf, <strong>{{ number_format($totalStock) }}</strong> {{ Str::plural('unit', $totalStock) }} in stock, and <a href="{{ route('items.index',['stock_status'=>'low']) }}">{{ $lowStockItems->count() - $outCount }} running low</a>@if($outCount), with <a class="out-link" href="{{ route('items.index',['stock_status'=>'out']) }}">{{ $outCount }} out of stock</a>@endif.</h1>
        <time class="text-muted" datetime="{{ now()->toDateString() }}">{{ now()->format('l, F j, Y') }}</time>
    </div>
    @can('create', \App\Models\Donation::class)
        <a class="btn btn-primary" href="{{ route('donations.create') }}">Record donation</a>
    @endcan
</header>
<div class="{{ auth()->user()->can('viewAny', \App\Models\Donor::class) ? 'dashboard-grid' : '' }}">
    <section>
        <h2 class="ledger-heading">Needs restocking</h2>
        <ul class="dashboard-list">
            @forelse($lowStockItems as $item)
                <li class="restock-entry">
                    <a class="fw-semibold" data-modal-url="{{ route('items.show',$item) }}" href="{{ route('items.show',$item) }}">{{ $item->name }}</a>
                    @include('partials.gauge', ['item'=>$item])
                    <span class="level-quantity">{{ $item->quantity }} {{ $item->unit }}</span>
                    @can('create', \App\Models\Donation::class)
                        <a class="btn btn-sm btn-light" href="{{ route('donations.create',['item_id'=>$item]) }}">Record donation</a>
                    @endcan
                </li>
            @empty
                <li class="empty-state">Every item is above its threshold.</li>
            @endforelse
        </ul>
    </section>
    @can('viewAny', \App\Models\Donor::class)
        <section>
            <h2 class="ledger-heading">Recently received</h2>
            <ol class="dashboard-list">
                @forelse($recentDonations as $donation)
                    <li class="ledger-entry">
                        <time class="text-muted" datetime="{{ $donation->date_received->toDateString() }}">{{ $donation->date_received->format('M j') }}</time>
                        <div><a class="fw-semibold" href="{{ route('donations.show',$donation) }}">{{ $donation->item->name }}</a><small class="d-block text-muted">{{ $donation->donor->name }}</small></div>
                        <span class="level-quantity">+{{ $donation->quantity }} {{ $donation->item->unit }}</span>
                    </li>
                @empty
                    <li class="empty-state">No donations have been recorded yet.</li>
                @endforelse
            </ol>
        </section>
    @endcan
</div>
@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/index.blade.php

~~~~php
@extends('layouts.app') @section('title','Donors') @section('content')<div class="page-heading"><div><h1 class="h3">Donors</h1><p class="text-muted">People and organizations supporting the pantry.</p></div>@can('create',\App\Models\Donor::class)<a class="btn btn-primary" href="{{ route('donors.create') }}"><i class="bi bi-person-plus"></i> Add donor</a>@endcan</div><form class="filter-card d-flex gap-2 mb-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, or contact..."><button class="btn btn-primary" >Apply</button><a href="{{ route('donors.index') }}" class="btn btn-light">Clear</a></form><div class="card"><div class="table-responsive"><table class="table entry-table align-middle mb-0"><thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Contact</th><th scope="col" class="numeric">Donations</th><th></th></tr></thead><tbody>@forelse($donors as $donor)<tr><td data-column="Name"><a class="fw-semibold text-decoration-none" href="{{ route('donors.show',$donor) }}">{{ $donor->name }}</a><small class="d-block text-muted">{{ $donor->email }}</small></td><td data-column="Type"><span class="badge bg-light text-dark">{{ ucfirst($donor->type) }}</span></td><td data-column="Contact">{{ $donor->contact_number??'—' }}</td><td data-column="Donations">{{ $donor->donations_count }}</td><td data-column="" class="text-end">@can('update',$donor)<a class="btn btn-sm btn-light" href="{{ route('donors.edit',$donor) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</a>@endcan @can('delete',$donor)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $donor->name ?? ('donation #'.$donor->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('donors.destroy',$donor) }}"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>@endcan</td></tr>@empty<tr><td colspan="5" class="empty-state">No donors found.</td></tr>@endforelse</tbody></table></div>@include('partials.ledger-pager',['page'=>$donors])</div>@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/_form.blade.php

~~~~php
<div class="row g-3"><div class="col-md-8"><label class="form-label" for="donors-name">Name *</label><input name="name" id="donors-name" value="{{ old('name',$donor->name) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="donors-type">Type *</label><select name="type" id="donors-type" class="form-select">@foreach(['individual'=>'Individual','organization'=>'Organization','anonymous'=>'Anonymous'] as $v=>$l)<option value="{{ $v }}" @selected(old('type',$donor->type??'individual')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label" for="donors-contact_number">Contact number</label><input name="contact_number" id="donors-contact_number" value="{{ old('contact_number',$donor->contact_number) }}" class="form-control"></div><div class="col-md-6"><label class="form-label" for="donors-email">Email</label><input type="email" name="email" id="donors-email" value="{{ old('email',$donor->email) }}" class="form-control"></div><div class="col-12"><label class="form-label" for="donors-address">Address</label><textarea name="address" id="donors-address" class="form-control" rows="3">{{ old('address',$donor->address) }}</textarea></div></div><div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donor->exists?'Save changes':'Add donor' }}</button> <a class="btn btn-light" href="{{ route('donors.index') }}">Cancel</a></div>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/users/index.blade.php

~~~~php
@extends('layouts.app')
@section('title','User management')
@section('content')
<div class="page-heading"><h1 class="h3">User management</h1><a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus"></i> Add user</a></div>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or email">
<select class="form-select" name="role"><option value="">All roles</option>@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected(request('role')===$role->value)>{{ $role->label() }}</option>@endforeach</select>
<select class="form-select" name="status"><option value="">All statuses</option>@foreach(['active','inactive'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('users.index') }}">Clear</a></form>
<div class="card table-responsive"><table class="table entry-table"><thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead><tbody>
@forelse($users as $user)<tr><td data-column="Name">{{ $user->name }}</td><td data-column="Email">{{ $user->email }}</td><td data-column="Role"><span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td><td data-column="Status">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
<td data-column="Actions"><a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-light">Edit</a> @unless(auth()->user()->is($user))<button aria-label="Delete" title="Delete" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete" data-delete-url="{{ route('users.destroy',$user) }}" data-confirm-title="Delete {{ $user->name }}?">Delete</button>@endunless</td></tr>
@empty<tr><td class="empty-state" colspan="5">No users found.</td></tr>@endforelse
</tbody></table>{{ $users->links() }}</div>
@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/activity/index.blade.php

~~~~php
@extends('layouts.app')
@section('title','Activity log')
@section('content')
<h1 class="h3">Activity log</h1>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" placeholder="Search activity" value="{{ request('search') }}">
<select class="form-select" name="user_id"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>@endforeach</select>
<select class="form-select" name="action"><option value="">All actions</option>@foreach(['create','update','delete','login','logout'] as $action)<option @selected(request('action') === $action)>{{ $action }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('activity.index') }}">Clear</a>
</form>
<div class="card table-responsive"><table class="table entry-table"><thead><tr><th scope="col">When</th><th scope="col">User</th><th scope="col">Action</th><th scope="col">Details</th><th scope="col">IP</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td data-column="When">{{ $log->created_at }}</td><td data-column="User">{{ $log->user?->name ?? 'Guest' }}</td><td data-column="Action">{{ $log->action }}</td><td data-column="Details">{{ $log->description }}</td><td data-column="IP">{{ $log->ip_address }}</td></tr>@empty<tr><td colspan="5">No activity found.</td></tr>@endforelse
</tbody></table>{{ $logs->links() }}</div>
@endsection
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/reports/index.blade.php

~~~~php
@extends('layouts.app') @section('title','Reports') @section('content')<div class="page-heading no-print"><div><h1 class="h3">Reports and history</h1><p class="text-muted">Inventory trends and donation activity.</p></div><div class="d-flex gap-2"><a href="{{ route('reports.export',request()->only('from','to')) }}" class="btn btn-outline-primary"><i class="bi bi-download"></i> Export CSV</a> <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Print</button></div></div><dl class="report-totals">@foreach([['Item types',$itemCount],['Units in stock',number_format($totalStock)],['Donations',$donationCount],['Donors',$donorCount],['Low stock',$lowStockCount]] as [$label,$value])<div><dt>{{ $label }}</dt><dd class="stat-value">{{ $value }}</dd></div>@endforeach</dl>
<div class="row g-4 mb-4"><div class="col-lg-8"><div class="card h-100"><div class="card-header"><strong>Donations per month</strong></div><div class="card-body"><canvas id="monthlyChart" data-labels="{{ $monthLabels->toJson() }}" data-values="{{ $monthValues->toJson() }}" height="110"></canvas></div></div></div><div class="col-lg-4"><div class="card h-100"><div class="card-header"><strong>Top donors</strong></div><ol class="list-group list-group-numbered list-group-flush">@foreach($topDonors as $donor)<li class="list-group-item d-flex justify-content-between"><span>{{ $donor->name }}</span><strong>{{ number_format($donor->donations_sum_quantity??0) }}</strong></li>@endforeach</ol></div></div></div>
<div class="card mb-4"><div class="card-header"><strong>Inventory by category</strong></div><div class="card-body"><div class="row g-3">@foreach($categorySummary as $c)<div class="col-6 col-md-4 col-lg-2"><div class="category-stat"><strong>{{ number_format($c->total) }}</strong><small>{{ $c->name }}</small></div></div>@endforeach</div></div></div>
<div class="card"><div class="card-header d-flex flex-wrap justify-content-between gap-2"><strong>Donation history</strong><form class="d-flex flex-wrap gap-2 no-print"><input type="date" name="from" aria-label="From date" value="{{ request('from') }}" class="form-control form-control-sm"><input type="date" name="to" aria-label="To date" value="{{ request('to') }}" class="form-control form-control-sm"><button class="btn btn-sm btn-primary">Apply</button><a href="{{ route('reports.index') }}" class="btn btn-sm btn-light">Clear</a></form></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th scope="col">Date</th><th scope="col">Donor</th><th scope="col">Item</th><th scope="col" class="numeric">Quantity</th><th scope="col">Notes</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>{{ $d->item->name }}</td><td>{{ $d->quantity }} {{ $d->item->unit }}</td><td>{{ $d->notes }}</td></tr>@empty<tr><td colspan="5" class="empty-state">No donations in this period.</td></tr>@endforelse</tbody></table></div>@include('partials.ledger-pager',['page'=>$donations])</div>@endsection
~~~~
## Phase 6 · Sign-in and registration

- `resources/views/layouts/guest.blade.php`
- `resources/views/partials/shelf-art.blade.php`
- `resources/views/auth/form.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/guest.blade.php

~~~~php
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Community Pantry</title>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&family=Literata:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<main class="auth-shell">
    <aside class="auth-brand">
        <h1>Community Pantry</h1>
        <p>Know what’s on the shelf, and what’s needed next.</p>
        @include('partials.shelf-art')
    </aside>
    <section class="auth-pane"><div class="auth-form">@yield('content')</div></section>
</main>
</body>
</html>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/shelf-art.blade.php

~~~~php
<svg class="shelf-art" viewBox="0 0 500 320" role="img" aria-labelledby="shelf-art-title" xmlns="http://www.w3.org/2000/svg">
    <title id="shelf-art-title">Three pantry shelves with jars at different fill levels, tins, a rice sack, and a basket</title>
    <g fill="none" stroke="var(--patina)" stroke-width="2">
        <path d="M32 24v274M468 24v274M32 104h436M32 195h436M32 286h436"/>
        <path d="M62 41h61v62H62zM62 49h61M148 29h65v74h-65zM148 38h65M239 53h53v50h-53zM239 61h53"/>
        <path d="M68 145h66v49H68zM68 155h66M157 131h65v63h-65zM157 141h65M248 151h48v43h-48zM248 160h48"/>
        <path d="M67 244h122l-9 41H76zM90 244q0-25 19-25h37q19 0 19 25M96 255l3 19m16-19 1 19m18-19v19m19-19-2 19m20-19-4 19"/>
        <path d="M320 100h103l-13-54-14-17h-45l-16 19zM336 72h73M344 41h59M347 46h54"/>
        <path d="M337 146h77v48h-77zM337 154h77M345 163h61v18h-61zM232 239h61v46h-61zM232 250h61M324 220h70v65h-70zM324 228h70"/>
    </g>
    <g class="jar-level" fill="var(--patina)">
        <path d="M66 71h53v28H66zM152 63h57v36h-57zM243 85h45v14h-45z"/>
        <path d="M72 177h58v13H72zM161 157h57v33h-57zM252 177h40v13h-40z"/>
        <path d="M328 253h62v28h-62z"/>
    </g>
    <g fill="none" stroke="var(--paper)" stroke-width="2">
        <path d="M86 66v10m94-19v10m84 12v10M99 172v10m90-21v10m82 1v10m88 65v10"/>
    </g>
</svg>
~~~~

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/auth/form.blade.php

~~~~php
@extends('layouts.guest')
@section('title', $register ? 'Register' : 'Sign in')
@section('content')
<h2>{{ $register ? 'Create an account' : 'Sign in' }}</h2>
<p class="text-muted">{{ $register ? 'Create an account to help keep the pantry up to date.' : 'Check stock or record a donation.' }}</p>
@if(session('error'))<p class="text-danger">{{ session('error') }}</p>@endif
<form method="post" data-auth-form action="{{ route($register ? 'register.store' : 'login.store') }}">
    @csrf
    @if($register)<label class="form-label mt-3" for="name">Name</label><input class="form-control" id="name" name="name" required maxlength="255" autocomplete="name">@endif
    <label class="form-label mt-3" for="email">Email</label>
    <input class="form-control" type="email" id="email" name="email" required autocomplete="email">
    <label class="form-label mt-3" for="password">Password</label>
    <div class="input-group"><input class="form-control" type="password" id="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}"><button class="btn btn-outline-secondary" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button></div>
    @if($register)
    <meter class="w-100" min="0" max="4" value="0" data-strength aria-label="Password strength"></meter>
    <label class="form-label mt-3" for="password_confirmation">Confirm password</label>
    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
    @else
    <label class="mt-3"><input type="checkbox" name="remember" value="1"> Remember me</label>
    @endif
    <p class="text-danger mt-2" role="alert" aria-live="polite" data-form-message></p>
    <button class="btn btn-primary w-100">{{ $register ? 'Register' : 'Sign in' }}</button>
</form>
<a class="mt-3" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Already registered? Sign in' : 'Create an account' }}</a>
@endsection
~~~~

## Phase 7 · Critique and QA

This phase uses browser and automated checks. It introduces no application source files.
