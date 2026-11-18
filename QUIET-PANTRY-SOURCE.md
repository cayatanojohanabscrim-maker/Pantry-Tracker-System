# Quiet Pantry redesign source

Assumption: display existing dashboard data only when the current role can access it, and seed sample pantry data only into an empty pantry.

The redesign removes `public/css/harvest.css`. All styles now live in `public/css/app.css`.

## 1. Design tokens and app shell

- `public/css/app.css`
- `resources/views/layouts/harvest.blade.php`
- `resources/views/partials/sidebar.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/css/app.css

````css
:root {
    /* Tokens */
    --pine:#2f4a3c; --pine-dark:#243a2f; --pine-deep:#1e2f26;
    --sage-50:#f1f4f0; --sage-100:#e4ebe4; --sage-300:#b9c7bc;
    --bg:#f2f3ef; --surface:#fbfbf9; --border:#dde1da; --text:#25302a;
    --muted:#6b756e; --sidebar-text:#c9d4cc;
    --ochre:#b8893b; --ochre-soft:#f3ebd8; --ochre-text:#5c4318;
    --success:#5e8a6a; --warning:var(--ochre); --danger:#a94f4a; --info:#5b7a94;
    --success-soft:#e3eee6; --danger-soft:#f4e3e1; --info-soft:#e2eaf0;
    --admin:#6b5b7b; --assistant:#4f7a7e; --user:#6f7a73;
    --low:#faf5e8; --out:#f7ecea; --row-hover:#f6f8f5;
    --light:#fff; --shadow:0 1px 2px rgba(30,47,38,.06);
    --overlay-shadow:0 16px 50px rgba(30,47,38,.18);
    --serif:Fraunces, Georgia, serif;
    --bs-body-font-family:"DM Sans",system-ui,sans-serif;
    --bs-body-color:var(--text); --bs-body-bg:var(--bg);
    --bs-primary:var(--pine); --bs-primary-rgb:47,74,60;
    --bs-secondary-color:var(--muted); --bs-border-color:var(--border);
    --bs-link-color:var(--pine); --bs-link-hover-color:var(--pine-dark);
    --bs-danger-rgb:150,65,60; --bs-success-rgb:54,100,67; --bs-warning-rgb:92,67,24;
}

/* Base */
body { font-size:15px; line-height:1.6; scrollbar-color:var(--sage-300) var(--bg); }
h1, #page-title, .sidebar-brand, .auth-brand h1, .auth-form h2, .modal-title {
    font-family:var(--serif); font-weight:500; letter-spacing:-.025em;
}
h1.h3 { font-size:28px; }
a, button, input, select { transition:background-color 150ms, color 150ms, border-color 150ms; }
:focus-visible { outline:2px solid var(--sage-300)!important; outline-offset:2px; }
input[type=checkbox], input[type=radio] { accent-color:var(--pine); }
input[type=date] { color-scheme:light; font-variant-numeric:tabular-nums; min-width:0; }

/* Layout */
.harvest-sidebar {
    --bs-offcanvas-width:240px; --bs-offcanvas-bg:var(--pine-deep);
    background:var(--pine-deep)!important; color:var(--sidebar-text);
}
.harvest-sidebar nav { min-height:100%; display:flex; flex-direction:column; }
.sidebar-brand { color:var(--surface); font-size:20px; line-height:1.2; }
.harvest-link { display:block; border-left:2px solid transparent; color:inherit; text-decoration:none; padding:9px 11px; margin:2px 0; border-radius:7px; }
.harvest-link:hover { color:var(--light); background:rgba(255,255,255,.06); }
.harvest-link.active { color:var(--light); background:rgba(255,255,255,.10); border-left-color:var(--ochre); }
.sidebar-user { margin-top:auto; display:flex; align-items:center; gap:10px; padding:12px 8px 4px; border-top:1px solid rgba(255,255,255,.15); }
#low-stock-count { background:var(--ochre-soft); color:var(--ochre-text); border-radius:20px; }
.harvest-main { min-width:0; }
.harvest-topbar { min-height:64px; background:var(--surface); border-bottom:1px solid var(--border); }
#page-title { font-size:20px; }
#app-content { max-width:1200px; padding:32px!important; }
.page-heading { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
.page-heading p { margin:0; }
@media(min-width:992px) {
    .harvest-sidebar { position:fixed; inset:0 auto 0 0; width:240px; overflow:auto; }
    .harvest-main { margin-left:240px; }
    .sidebar-collapsed .harvest-sidebar { display:none; }
    .sidebar-collapsed .harvest-main { margin-left:0; }
}
@media(max-width:767px) { #app-content { padding:16px!important; } }

/* Components */
.btn, .form-control, .form-select { border-radius:10px; font-size:14px; }
.btn-primary { --bs-btn-bg:var(--pine); --bs-btn-border-color:var(--pine); --bs-btn-hover-bg:var(--pine-dark); --bs-btn-hover-border-color:var(--pine-dark); --bs-btn-active-bg:var(--pine-dark); --bs-btn-disabled-bg:var(--pine); --bs-btn-disabled-border-color:var(--pine); }
.btn-light, .btn-outline-primary, .btn-outline-secondary, .btn-success {
    --bs-btn-bg:var(--surface); --bs-btn-color:var(--pine-dark); --bs-btn-border-color:var(--border);
    --bs-btn-hover-bg:var(--sage-100); --bs-btn-hover-color:var(--pine-dark); --bs-btn-hover-border-color:var(--sage-300);
}
.btn-danger { --bs-btn-bg:var(--danger); --bs-btn-border-color:var(--danger); --bs-btn-hover-bg:var(--danger); --bs-btn-hover-border-color:var(--danger); }
.form-control, .form-select { min-height:40px; background-color:var(--surface); }
.form-control:focus, .form-select:focus { background-color:var(--surface); border-color:var(--pine); box-shadow:0 0 0 3px var(--sage-100); }
.form-control[aria-invalid=true], .form-select[aria-invalid=true], .form-control.is-invalid { border-color:var(--danger); }
.form-control::placeholder { color:var(--muted); }
.form-check-input:checked { background-color:var(--pine); border-color:var(--pine); }
.form-check-input:focus { border-color:var(--pine); box-shadow:0 0 0 3px var(--sage-100); }
.form-select { --bs-form-select-bg-img:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%232f4a3c' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m3 6 5 5 5-5'/%3E%3C/svg%3E"); }
.dropdown-menu { --bs-dropdown-bg:var(--surface); --bs-dropdown-link-hover-bg:var(--sage-100); box-shadow:var(--overlay-shadow); }
.avatar { display:inline-grid; place-items:center; width:36px; height:36px; border-radius:50%; background:var(--sage-100); color:var(--pine-dark); font-size:13px; font-weight:700; flex-shrink:0; }
.avatar.dropdown-toggle::after { display:none; }
.card, .filter-card { border:1px solid var(--border); border-radius:14px; background:var(--surface); box-shadow:var(--shadow); }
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
.table td, .table th { height:52px; padding:9px 14px; vertical-align:middle; }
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
.status-ok { background:var(--success-soft); color:var(--pine-dark); }
.status-low, .text-bg-warning { background:var(--ochre-soft)!important; color:var(--ochre-text)!important; }
.status-out { background:var(--danger-soft); color:#783a37; }
.badge[class*="status-"]::before { content:""; display:inline-block; width:6px; height:6px; margin-right:6px; border-radius:50%; background:currentColor; vertical-align:1px; }
.role-admin { background:#ece7ef; color:var(--admin); }
.role-assistant_admin { background:#e1ecec; color:#365c60; }
.role-user { background:var(--sage-100); color:#49554d; }
.pagination { margin:0; gap:4px; --bs-pagination-color:var(--pine); --bs-pagination-bg:var(--surface); --bs-pagination-active-bg:var(--pine); --bs-pagination-active-border-color:var(--pine); --bs-pagination-hover-bg:var(--sage-100); --bs-pagination-disabled-bg:var(--sage-50); }
.pagination .page-link { border-radius:8px!important; }
.card > nav { padding:12px; }
.empty-state { color:var(--muted)!important; text-align:center; padding:26px!important; }
.empty-state::before { content:"\f1c8"; font-family:bootstrap-icons; display:block; font-size:22px; }
#app-content[aria-busy=true] tbody td { color:transparent!important; }
#app-content[aria-busy=true] tbody td > * { visibility:hidden; }
#app-content[aria-busy=true] tbody td { background:var(--sage-100); border-color:var(--surface); }
#progress { position:fixed; z-index:1100; inset:0 0 auto; height:2px; background:var(--ochre); }

.harvest-dialog { color:var(--text); background:var(--surface); border:1px solid var(--border); padding:0; border-radius:18px; width:min(420px,calc(100% - 32px)); max-height:calc(100dvh - 32px); box-shadow:var(--overlay-shadow); }
.harvest-dialog::backdrop { background:rgba(30,47,38,.45); backdrop-filter:blur(2px); }
.harvest-dialog[open] { animation:dialog-open 150ms ease-out; }
@keyframes dialog-open { from { opacity:0; transform:scale(.98); } to { opacity:1; transform:scale(1); } }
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
#formModal { width:min(690px,calc(100% - 32px)); }
#formModal .modal-header { padding:16px 22px; }
#formModal .modal-body { padding:18px 22px; max-height:calc(100dvh - 160px); overflow:auto; }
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
.auth-shell { display:grid; grid-template-columns:55% 45%; min-height:100dvh; }
.auth-brand { background:linear-gradient(var(--pine-deep),var(--pine)); color:var(--surface); position:relative; isolation:isolate; overflow:hidden; display:flex; flex-direction:column; justify-content:center; padding:clamp(28px,7vw,100px); }
.auth-brand h1 { font-size:40px; }
.auth-brand p, .auth-purpose { color:var(--sidebar-text); }
.auth-purpose { position:absolute; bottom:24px; font-size:13px; }
.auth-pattern { position:absolute; inset:0; width:100%; height:100%; opacity:.075; z-index:-1; }
.auth-pane { background:var(--surface); display:grid; align-items:center; justify-items:center; padding:36px 24px; }
.auth-form { width:100%; max-width:400px; }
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
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/harvest.blade.php

````php
@if(request()->ajax())
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@else
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Community Pantry') · Community Pantry</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500&display=swap" rel="stylesheet">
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
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/sidebar.blade.php

````php
<aside id="sidebar" class="offcanvas-lg offcanvas-start harvest-sidebar" tabindex="-1" aria-label="Pantry navigation">
<div class="offcanvas-header"><strong class="sidebar-brand">Community Pantry</strong><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button></div>
<nav class="p-3">
<strong class="sidebar-brand d-none d-lg-block mb-4"><i class="bi bi-basket2 me-2"></i>Community Pantry</strong>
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
@if($allowed)<a class="harvest-link" data-nav href="{{ route($route) }}"><i class="bi bi-{{ $icon }} me-2"></i>{{ $label }} @if($route==='items.index')<span id="low-stock-count" class="badge float-end">{{ $navLowStockCount }}</span>@endif</a>@endif
@endforeach
<div class="sidebar-user">
    <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}</span>
    <div class="overflow-hidden"><div class="text-truncate">{{ auth()->user()->name }}</div><small>{{ auth()->user()->role->label() }}</small></div>
</div>
</nav>
</aside>
````

## 2. Dialogs

- `resources/views/partials/modals.blade.php`
- `public/js/app.js`
- `resources/views/items/_form.blade.php`
- `resources/views/donors/_form.blade.php`
- `resources/views/donations/_form.blade.php`
- `resources/views/users/form.blade.php`
- `resources/views/categories/form.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/modals.blade.php

````php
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
                <div><i class="notice-icon notice-info bi bi-info-circle" data-notice-icon aria-hidden="true"></i></div>
                <h2 class="modal-title" id="{{ $id }}Title">{{ $heading }}</h2>
                <div class="modal-body" data-modal-body><p class="notice-message" id="{{ $id }}Message" aria-live="polite"></p></div>
                <footer class="modal-footer">
                    @if($id === 'confirmModal')<button type="button" class="btn btn-light" data-close-dialog autofocus>Cancel</button>@endif
                    <button type="button" class="btn btn-primary" data-modal-action>{{ $id === 'confirmModal' ? 'Confirm' : 'OK' }}</button>
                </footer>
            @endif
        </div>
    </dialog>
@endforeach
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/js/app.js

````js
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
        const icon = element.querySelector('[data-notice-icon]');
        const glyph = {success:'check-circle', danger:'exclamation-octagon', warning:'exclamation-triangle', info:'info-circle'}[type];
        icon.className = 'notice-icon notice-' + type + ' bi bi-' + glyph;
        element.querySelector('.notice-message').textContent = message || (title === 'Sign out of your account?' ? 'You can sign in again at any time.' : 'Confirm to continue.');
        const button = element.querySelector('[data-modal-action]');
        button.className = 'btn btn-' + (id === 'confirmModal' && type === 'danger' ? 'danger' : 'primary');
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
            data:{labels:JSON.parse(canvas.dataset.labels),datasets:[{label:'Units donated',data:JSON.parse(canvas.dataset.values),backgroundColor:getComputedStyle(canvas).getPropertyValue('--pine').trim()}]},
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
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/_form.blade.php

````php
<div class="row g-3"><div class="col-md-7"><label class="form-label" for="items-name">Item name *</label><input name="name" id="items-name" value="{{ old('name',$item->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-5"><label class="form-label" for="items-category_id">Category</label><select name="category_id" id="items-category_id" class="form-select"><option value="">Uncategorized</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label" for="items-description">Description</label><textarea name="description" id="items-description" rows="3" class="form-control">{{ old('description',$item->description) }}</textarea></div><div class="col-md-4"><label class="form-label" for="items-unit">Unit *</label><input name="unit" id="items-unit" value="{{ old('unit',$item->unit) }}" placeholder="pcs, kg, cans" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="items-quantity">{{ $item->exists?'Current':'Initial' }} quantity *</label><input type="number" min="0" name="quantity" id="items-quantity" value="{{ old('quantity',$item->quantity??0) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="items-low_stock_threshold">Low-stock threshold *</label><input type="number" min="0" name="low_stock_threshold" id="items-low_stock_threshold" value="{{ old('low_stock_threshold',$item->low_stock_threshold??10) }}" class="form-control" required></div></div>
<div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $item->exists?'Save Changes':'Create Item' }}</button><a class="btn btn-light" href="{{ route('items.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/_form.blade.php

````php
<div class="row g-3"><div class="col-md-8"><label class="form-label" for="donors-name">Name *</label><input name="name" id="donors-name" value="{{ old('name',$donor->name) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="donors-type">Type *</label><select name="type" id="donors-type" class="form-select">@foreach(['individual'=>'Individual','organization'=>'Organization','anonymous'=>'Anonymous'] as $v=>$l)<option value="{{ $v }}" @selected(old('type',$donor->type??'individual')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label" for="donors-contact_number">Contact number</label><input name="contact_number" id="donors-contact_number" value="{{ old('contact_number',$donor->contact_number) }}" class="form-control"></div><div class="col-md-6"><label class="form-label" for="donors-email">Email</label><input type="email" name="email" id="donors-email" value="{{ old('email',$donor->email) }}" class="form-control"></div><div class="col-12"><label class="form-label" for="donors-address">Address</label><textarea name="address" id="donors-address" class="form-control" rows="3">{{ old('address',$donor->address) }}</textarea></div></div><div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donor->exists?'Save Changes':'Add Donor' }}</button> <a class="btn btn-light" href="{{ route('donors.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/_form.blade.php

````php
<div class="row g-3"><div class="col-md-6"><label class="form-label" for="donations-donor_id">Donor *</label><select name="donor_id" id="donations-donor_id" class="form-select" required><option value="">Choose donor</option>@foreach($donors as $donor)<option value="{{ $donor->id }}" @selected(old('donor_id',$donation->donor_id)==$donor->id)>{{ $donor->name }}</option>@endforeach</select><small><a href="{{ route('donors.create') }}">Add a new donor</a></small></div><div class="col-md-6"><label class="form-label" for="donations-item_id">Item *</label><select name="item_id" id="donations-item_id" class="form-select" required><option value="">Choose item</option>@foreach($items as $item)<option value="{{ $item->id }}" @selected(old('item_id',$donation->item_id)==$item->id)>{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})</option>@endforeach</select></div><div class="col-md-6"><label class="form-label" for="donations-quantity">Quantity *</label><input type="number" min="1" name="quantity" id="donations-quantity" value="{{ old('quantity',$donation->quantity??1) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Date received *</label><input type="date" max="{{ today()->format('Y-m-d') }}" name="date_received" value="{{ old('date_received',optional($donation->date_received)->format('Y-m-d')??today()->format('Y-m-d')) }}" class="form-control" required></div><div class="col-12"><label class="form-label" for="donations-notes">Notes</label><textarea name="notes" id="donations-notes" rows="3" class="form-control">{{ old('notes',$donation->notes) }}</textarea></div></div><div class="form-actions mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donation->exists?'Save Changes':'Record Donation' }}</button> <a class="btn btn-light" href="{{ route('donations.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/users/form.blade.php

````php
@extends('layouts.app')
@section('title',$user->exists ? 'Edit user' : 'Add user')
@section('content')
<form method="post" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}">
@csrf @if($user->exists) @method('PUT') @endif
@foreach(['name'=>'Name','email'=>'Email','password'=>'Password','password_confirmation'=>'Confirm password'] as $field=>$label)
<label class="form-label mt-2" for="account-{{ $field }}">{{ $label }}</label>
<input class="form-control" name="{{ $field }}" id="account-{{ $field }}" type="{{ $field==='email' ? 'email' : ($field==='name' ? 'text' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
@endforeach
<label class="form-label mt-2" for="account-role">Role</label>
<select class="form-select" name="role" id="account-role">@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected($user->role===$role)>{{ $role->label() }}</option>@endforeach</select>
<label class="form-label mt-2" for="account-active">Status</label>
<select class="form-select" name="is_active" id="account-active"><option value="1" @selected($user->is_active)>Active</option><option value="0" @selected(!$user->is_active)>Inactive</option></select>
<div class="form-actions mt-3"><button class="btn btn-primary mt-3">Save user</button> <button type="button" class="btn btn-light" data-close-dialog>Cancel</button></div>
</form>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/categories/form.blade.php

````php
@extends('layouts.app')
@section('title',$category->exists ? 'Edit category' : 'Add category')
@section('content')
<form method="post" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}">
@csrf @if($category->exists) @method('PUT') @endif
<label for="category-name" class="form-label">Category name</label>
<input class="form-control" id="category-name" name="name" value="{{ $category->name }}" required maxlength="255">
<div class="form-actions mt-3"><button class="btn btn-primary mt-3">Save category</button> <button type="button" class="btn btn-light" data-close-dialog>Cancel</button></div>
</form>
@endsection
````

## 3. Tables, badges and filters

- `resources/views/partials/status.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/status.blade.php

````php
@php($status = $item->stockStatus())
<span class="badge status-{{ $status }}">{{ ['out'=>'Out of stock','low'=>'Low stock','ok'=>'In stock'][$status] }}</span>
````

## 4. Dashboard and pantry pages

- `resources/views/dashboard.blade.php`
- `resources/views/items/index.blade.php`
- `resources/views/categories/list.blade.php`
- `resources/views/donors/index.blade.php`
- `resources/views/donations/index.blade.php`
- `resources/views/users/index.blade.php`
- `resources/views/activity/index.blade.php`
- `resources/views/reports/index.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/dashboard.blade.php

````php
@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<header class="page-heading">
    <div><h1 class="h3 mb-1">Pantry dashboard</h1><p class="text-muted">See current stock and recent pantry activity.</p></div>
    <div class="d-flex flex-wrap gap-2">
        @can('create', \App\Models\Item::class)<a class="btn btn-light" href="{{ route('items.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add item</a>@endcan
        @can('create', \App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create') }}"><i class="bi bi-gift" aria-hidden="true"></i> Record donation</a>@endcan
    </div>
</header>
<section class="card pantry-summary" aria-label="Pantry summary">
    @foreach(['Item types'=>$itemCount,'Units in stock'=>$totalStock,'Donations'=>$donationCount,'Donors'=>$donorCount] as $label=>$value)
        <div><div class="stat-value">{{ number_format($value) }}</div><div class="small text-muted mt-2">{{ $label }}</div></div>
    @endforeach
</section>
<div class="{{ auth()->user()->can('viewAny', \App\Models\Donor::class) ? 'dashboard-grid' : '' }}">
    <section class="card">
        <header class="card-header d-flex justify-content-between align-items-center"><h2 class="h6 mb-0">Low stock</h2><span class="badge text-bg-warning">{{ $lowStockItems->count() }}</span></header>
        <ul class="dashboard-list">
            @forelse($lowStockItems as $item)
                <li class="dashboard-entry d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="flex-grow-1">
                        <strong>{{ $item->name }}</strong>
                        <div class="small text-muted">{{ $item->quantity }} / {{ $item->low_stock_threshold }} {{ $item->unit }}</div>
                        <progress class="stock-meter" aria-label="{{ $item->name }} stock against threshold" value="{{ $item->quantity }}" max="{{ max(1, $item->low_stock_threshold) }}"></progress>
                    </div>
                    @include('partials.status')
                    @can('create', \App\Models\Donation::class)<a class="btn btn-sm btn-light" href="{{ route('donations.create',['item_id'=>$item]) }}" title="Record donation for {{ $item->name }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Donate</a>@endcan
                </li>
            @empty
                <li class="empty-state">All items are well stocked.</li>
            @endforelse
        </ul>
    </section>
    @can('viewAny', \App\Models\Donor::class)
        <section class="card">
            <header class="card-header"><h2 class="h6 mb-0">Recent donations</h2></header>
            <ol class="dashboard-list">
                @forelse($recentDonations as $donation)
                    <li class="dashboard-entry timeline-entry">
                        <a class="d-flex justify-content-between gap-2 text-decoration-none" href="{{ route('donations.show',$donation) }}"><strong>{{ $donation->item->name }}</strong><span class="text-success fw-semibold">+{{ $donation->quantity }}</span></a>
                        <small class="text-muted">{{ $donation->donor->name }} · {{ $donation->date_received->format('M j, Y') }}</small>
                    </li>
                @empty
                    <li class="empty-state">No donations have been recorded yet.</li>
                @endforelse
            </ol>
        </section>
    @endcan
</div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/index.blade.php

````php
@extends('layouts.app') @section('title','Items') @section('content')
<div class="page-heading"><div><h1 class="h3">Items</h1><p class="text-muted">Manage pantry inventory and stock levels.</p></div>@can('create',\App\Models\Item::class)<a class="btn btn-primary" href="{{ route('items.create') }}"><i class="bi bi-plus-lg"></i> Add item</a>@endcan</div>
<form class="filter-card row g-2 mb-4"><div class="col-lg-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search items..."></div><div class="col-6 col-lg-2"><select class="form-select" name="category_id"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="stock_status" class="form-select">@foreach([''=>'All stock','ok'=>'OK','low'=>'Low','out'=>'Out'] as $v=>$l)<option value="{{ $v }}" @selected(request('stock_status')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="sort" class="form-select"><option value="name">Sort: Name</option><option value="quantity" @selected(request('sort')==='quantity')>Sort: Quantity</option></select></div><div class="col-6 col-lg-2 d-flex gap-1"><button class="btn btn-primary flex-grow-1" title="Apply filters" aria-label="Apply filters"><i class="bi bi-funnel" aria-hidden="true"></i></button><a href="{{ route('items.index') }}" class="btn btn-light">Reset</a></div></form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th scope="col">Item</th><th scope="col">Category</th><th scope="col" class="numeric">Stock</th><th scope="col" class="numeric">Threshold</th><th scope="col">Status</th><th></th></tr></thead><tbody>@forelse($items as $item)<tr class="{{ $item->isLowStock()?'low-stock-row':'' }}"><td><a class="fw-semibold text-decoration-none" href="{{ route('items.show',$item) }}">{{ $item->name }}</a><small class="d-block text-muted">{{ Str::limit($item->description,45) }}</small></td><td>{{ $item->category?->name??'—' }}</td><td><strong>{{ $item->quantity }}</strong> {{ $item->unit }}</td><td>{{ $item->low_stock_threshold }}</td><td>@include('partials.status')</td><td class="text-end text-nowrap">@can('update',$item)<a class="btn btn-sm btn-light" href="{{ route('items.edit',$item) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$item)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $item->name ?? ('donation #'.$item->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('items.destroy',$item) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="6" class="empty-state">No items found.</td></tr>@endforelse</tbody></table></div>@if($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif</div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/categories/list.blade.php

````php
@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="page-heading"><h1 class="h3">Categories</h1>
@can('create', \App\Models\Category::class)<a class="btn btn-primary" href="{{ route('categories.create') }}"><i class="bi bi-plus-lg"></i> Add category</a>@endcan
</div>
<div class="card table-responsive"><table class="table align-middle mb-0">
<thead><tr><th scope="col">Name</th><th scope="col" class="numeric">Items</th><th scope="col">Actions</th></tr></thead><tbody>
@forelse($categories as $category)
<tr><td>{{ $category->name }}</td><td>{{ $category->items_count }}</td><td>
@can('update',$category)<a class="btn btn-sm btn-light" href="{{ route('categories.edit',$category) }}">Edit</a>@endcan
@can('delete',$category)<button aria-label="Delete" title="Delete" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete" data-delete-url="{{ route('categories.destroy',$category) }}" data-confirm-title="Delete {{ $category->name }}?">Delete</button>@endcan
</td></tr>
@empty<tr><td colspan="3" class="empty-state">No categories found.</td></tr>@endforelse
</tbody></table></div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/index.blade.php

````php
@extends('layouts.app') @section('title','Donors') @section('content')<div class="page-heading"><div><h1 class="h3">Donors</h1><p class="text-muted">People and organizations supporting the pantry.</p></div>@can('create',\App\Models\Donor::class)<a class="btn btn-primary" href="{{ route('donors.create') }}"><i class="bi bi-person-plus"></i> Add donor</a>@endcan</div><form class="filter-card d-flex gap-2 mb-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, or contact..."><button class="btn btn-primary" title="Apply filters" aria-label="Apply filters"><i class="bi bi-search" aria-hidden="true"></i></button><a href="{{ route('donors.index') }}" class="btn btn-light">Reset</a></form><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Contact</th><th scope="col" class="numeric">Donations</th><th></th></tr></thead><tbody>@forelse($donors as $donor)<tr><td><a class="fw-semibold text-decoration-none" href="{{ route('donors.show',$donor) }}">{{ $donor->name }}</a><small class="d-block text-muted">{{ $donor->email }}</small></td><td><span class="badge bg-light text-dark">{{ ucfirst($donor->type) }}</span></td><td>{{ $donor->contact_number??'—' }}</td><td>{{ $donor->donations_count }}</td><td class="text-end">@can('update',$donor)<a class="btn btn-sm btn-light" href="{{ route('donors.edit',$donor) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$donor)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $donor->name ?? ('donation #'.$donor->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('donors.destroy',$donor) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="5" class="empty-state">No donors found.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donors->links() }}</div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/index.blade.php

````php
@extends('layouts.app') @section('title','Donations') @section('content')<div class="page-heading"><div><h1 class="h3">Donations</h1><p class="text-muted">Track everything received by the pantry.</p></div>@can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create') }}"><i class="bi bi-gift"></i> Record donation</a>@endcan</div><form class="filter-card row g-2 mb-4"><div class="col-lg-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Donor or item..."></div><div class="col-6 col-lg-2"><select name="item_id" class="form-select"><option value="">All items</option>@foreach($items as $i)<option value="{{ $i->id }}" @selected(request('item_id')==$i->id)>{{ $i->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="donor_id" class="form-select"><option value="">All donors</option>@foreach($donors as $d)<option value="{{ $d->id }}" @selected(request('donor_id')==$d->id)>{{ $d->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control" title="From"></div><div class="col-6 col-lg-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control" title="To"></div><div class="col-lg-1 d-flex gap-1"><button class="btn btn-primary" title="Apply filters" aria-label="Apply filters"><i class="bi bi-funnel" aria-hidden="true"></i></button><a href="{{ route('donations.index') }}" class="btn btn-light"><i class="bi bi-x-lg"></i></a></div></form><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th scope="col">Date</th><th scope="col">Donor</th><th scope="col">Item</th><th scope="col" class="numeric">Quantity</th><th scope="col">Notes</th><th></th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>{{ $d->item->name }}</td><td class="text-success fw-semibold">+{{ $d->quantity }} {{ $d->item->unit }}</td><td>{{ Str::limit($d->notes,30) }}</td><td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('donations.show',$d) }}"><i class="bi bi-eye"></i></a> @can('update',$d)<a aria-label="Edit" title="Edit" class="btn btn-sm btn-light" href="{{ route('donations.edit',$d) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$d)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $d->name ?? ('donation #'.$d->id) }}?" title="Delete" aria-label="Delete" data-delete-url="{{ route('donations.destroy',$d) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="6" class="empty-state">No donations found.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donations->links() }}</div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/users/index.blade.php

````php
@extends('layouts.app')
@section('title','User management')
@section('content')
<div class="page-heading"><h1 class="h3">User management</h1><a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus"></i> Add user</a></div>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or email">
<select class="form-select" name="role"><option value="">All roles</option>@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected(request('role')===$role->value)>{{ $role->label() }}</option>@endforeach</select>
<select class="form-select" name="status"><option value="">All statuses</option>@foreach(['active','inactive'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('users.index') }}">Reset</a></form>
<div class="card table-responsive"><table class="table"><thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead><tbody>
@forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td><td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
<td><a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-light">Edit</a> @unless(auth()->user()->is($user))<button aria-label="Delete" title="Delete" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete" data-delete-url="{{ route('users.destroy',$user) }}" data-confirm-title="Delete {{ $user->name }}?">Delete</button>@endunless</td></tr>
@empty<tr><td class="empty-state" colspan="5">No users found.</td></tr>@endforelse
</tbody></table>{{ $users->links() }}</div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/activity/index.blade.php

````php
@extends('layouts.app')
@section('title','Activity log')
@section('content')
<h1 class="h3">Activity log</h1>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" placeholder="Search activity" value="{{ request('search') }}">
<select class="form-select" name="user_id"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>@endforeach</select>
<select class="form-select" name="action"><option value="">All actions</option>@foreach(['create','update','delete','login','logout'] as $action)<option @selected(request('action') === $action)>{{ $action }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('activity.index') }}">Reset</a>
</form>
<div class="card table-responsive"><table class="table"><thead><tr><th scope="col">When</th><th scope="col">User</th><th scope="col">Action</th><th scope="col">Details</th><th scope="col">IP</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td>{{ $log->created_at }}</td><td>{{ $log->user?->name ?? 'Guest' }}</td><td>{{ $log->action }}</td><td>{{ $log->description }}</td><td>{{ $log->ip_address }}</td></tr>@empty<tr><td colspan="5">No activity found.</td></tr>@endforelse
</tbody></table>{{ $logs->links() }}</div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/reports/index.blade.php

````php
@extends('layouts.app') @section('title','Reports') @section('content')<div class="page-heading no-print"><div><h1 class="h3">Reports & History</h1><p class="text-muted">Inventory trends and donation activity.</p></div><button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Print</button></div><div class="row g-3 mb-4">@foreach([['Item Types',$itemCount],['Units in Stock',number_format($totalStock)],['Donations',$donationCount],['Donors',$donorCount],['Low Stock',$lowStockCount]] as [$label,$value])<div class="col-6 col-lg"><div class="card stat-card"><div class="card-body"><div class="stat-value">{{ $value }}</div><div class="text-muted small">{{ $label }}</div></div></div></div>@endforeach</div>
<div class="row g-4 mb-4"><div class="col-lg-8"><div class="card h-100"><div class="card-header"><strong>Donations per Month</strong></div><div class="card-body"><canvas id="monthlyChart" data-labels="{{ $monthLabels->toJson() }}" data-values="{{ $monthValues->toJson() }}" height="110"></canvas></div></div></div><div class="col-lg-4"><div class="card h-100"><div class="card-header"><strong>Top Donors</strong></div><ol class="list-group list-group-numbered list-group-flush">@foreach($topDonors as $donor)<li class="list-group-item d-flex justify-content-between"><span>{{ $donor->name }}</span><strong>{{ number_format($donor->donations_sum_quantity??0) }}</strong></li>@endforeach</ol></div></div></div>
<div class="card mb-4"><div class="card-header"><strong>Inventory by Category</strong></div><div class="card-body"><div class="row g-3">@foreach($categorySummary as $c)<div class="col-6 col-md-4 col-lg-2"><div class="category-stat"><strong>{{ number_format($c->total) }}</strong><small>{{ $c->name }}</small></div></div>@endforeach</div></div></div>
<div class="card"><div class="card-header d-flex flex-wrap justify-content-between gap-2"><strong>Donation History</strong><form class="d-flex flex-wrap gap-2 no-print"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"><button class="btn btn-sm btn-primary">Filter</button><a href="{{ route('reports.index') }}" class="btn btn-sm btn-light">Reset</a><a href="{{ route('reports.export',request()->only('from','to')) }}" class="btn btn-sm btn-success"><i class="bi bi-download"></i> CSV</a></form></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th scope="col">Date</th><th scope="col">Donor</th><th scope="col">Item</th><th scope="col" class="numeric">Quantity</th><th scope="col">Notes</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>{{ $d->item->name }}</td><td>{{ $d->quantity }} {{ $d->item->unit }}</td><td>{{ $d->notes }}</td></tr>@empty<tr><td colspan="5" class="empty-state">No donations in this period.</td></tr>@endforelse</tbody></table></div><div class="card-footer no-print">{{ $donations->links() }}</div></div>@endsection
````

## 5. Authentication, profile and errors

- `resources/views/layouts/guest.blade.php`
- `resources/views/auth/form.blade.php`
- `resources/views/profile/edit.blade.php`
- `resources/views/errors/403.blade.php`
- `resources/views/errors/404.blade.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/guest.blade.php

````php
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Community Pantry</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<main class="auth-shell">
    <aside class="auth-brand">
        <svg class="auth-pattern" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs><pattern id="pantry-pattern" width="260" height="210" patternUnits="userSpaceOnUse">
                <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M29 37h37v10H29z M31 47v12l-6 8v45a6 6 0 0 0 6 6h33a6 6 0 0 0 6-6V67l-6-8V47 M26 80h44v23H26"/>
                    <path d="M145 69h70l-9 30h-52z M151 69l14-23 M209 69l-14-23 M170 79l3 12 M190 79l-3 12"/>
                    <path d="M102 181l23-52 M110 163q-17 0-10-14 13 2 10 14z M114 153q17 1 18-14-14-2-18 14z M121 139q-10-10 0-20 11 7 0 20z"/>
                    <path d="M208 150v40c0 10 35 10 35 0v-40 M208 164c0 8 35 8 35 0 M208 183c0 8 35 8 35 0"/><ellipse cx="225.5" cy="150" rx="17.5" ry="6"/>
                </g>
            </pattern></defs>
            <rect width="100%" height="100%" fill="url(#pantry-pattern)"/>
        </svg>
        <i class="bi bi-basket2 fs-3 mb-2" aria-hidden="true"></i>
        <h1>Community Pantry</h1>
        <p>Keep track of what’s on the shelf and what’s needed next.</p>
        <span class="auth-purpose">A shared pantry for the neighborhood.</span>
    </aside>
    <section class="auth-pane"><div class="auth-form">@yield('content')</div></section>
</main>
</body>
</html>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/auth/form.blade.php

````php
@extends('layouts.guest')
@section('title', $register ? 'Register' : 'Sign in')
@section('content')
<h2>{{ $register ? 'Create an account' : 'Sign in' }}</h2>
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
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/profile/edit.blade.php

````php
@extends('layouts.app')
@section('title','Profile')
@section('content')
<h1 class="h3">Profile</h1>
<form method="post" action="{{ route('profile.update') }}" class="card p-4">
    @csrf @method('PUT')
    @foreach(['name'=>'Name','email'=>'Email','current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $field=>$label)
    <label class="form-label mt-2" for="profile-{{ $field }}">{{ $label }}</label>
    <input class="form-control" id="profile-{{ $field }}" name="{{ $field }}" type="{{ $field === 'name' ? 'text' : ($field === 'email' ? 'email' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
    @endforeach
    <button class="btn btn-primary mt-3 align-self-start">Save changes</button>
</form>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/errors/403.blade.php

````php
@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title','Access denied')
@section('content')
<section class="card p-4">
    <h1 class="h3">Access denied</h1>
    <p class="text-muted">Your account does not have permission to access this page.</p>
    <div><a href="{{ route(auth()->check() ? 'dashboard' : 'login') }}" class="btn btn-primary">Go back to the pantry</a></div>
</section>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/errors/404.blade.php

````php
@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title','Page not found')
@section('content')
<section class="card p-4">
    <h1 class="h3">Page not found</h1>
    <p class="text-muted">This page may have moved or the record may have been removed.</p>
    <div><a class="btn btn-primary" data-no-ajax href="{{ route(auth()->check() ? 'dashboard' : 'login') }}">Go back to the pantry</a></div>
</section>
@endsection
````

## 6. Seeders and setup

- `.env.example`
- `README.md`
- `database/seeders/AdminSeeder.php`
- `database/seeders/AssistantAdminSeeder.php`
- `database/seeders/UserSeeder.php`
- `database/seeders/DatabaseSeeder.php`

### C:/ProjectTrackerSystem/pantryTrackerSystem/.env.example

````example
APP_NAME="Community Pantry"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=community_pantry
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

# Optional passwords used by the demo account seeders.
# SEED_ADMIN_PASSWORD=Admin@12345
# SEED_ASSISTANT_PASSWORD=Assistant@12345
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/README.md

````md
# Community Pantry Inventory and Donation Tracker

A Laravel 12 / PHP 8.2 application with session login, three roles, and AJAX navigation. The interface uses Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js, Fraunces, and DM Sans from CDNs. No asset build is required.

| Role | Demo email | Password |
| --- | --- | --- |
| Admin | admin@pantry.test | Admin@12345 |
| Assistant Admin | assistant@pantry.test | Assistant@12345 |
| User | user@pantry.test | User@12345 |

Change the demo passwords outside local development. On an existing pantry database, run `php artisan migrate` and then `php artisan db:seed` to seed accounts. Pantry samples are inserted only when the pantry is empty.

```powershell
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=AssistantAdminSeeder
php artisan migrate:fresh --seed
```

The two account seeders reset their respective demo passwords and reactivate those accounts. Set the optional `SEED_ADMIN_PASSWORD` and `SEED_ASSISTANT_PASSWORD` values before running them if you want custom passwords. `migrate:fresh` drops all tables in the configured database.

## XAMPP setup

1. Start **Apache** and **MySQL** in XAMPP.
2. In phpMyAdmin, create a database named `community_pantry` with collation `utf8mb4_unicode_ci`, or run:

   ```sql
   CREATE DATABASE community_pantry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. For a fresh installation, create the Laravel project and enter it:

   ```powershell
   composer create-project laravel/laravel community-pantry
   cd community-pantry
   ```

   This repository is already created, so from the current workspace use:

   ```powershell
   cd C:\ProjectTrackerSystem\pantryTrackerSystem
   composer install
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
       php artisan key:generate
   }
   ```

4. Use these database settings in `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=community_pantry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Build and seed the database:

   ```powershell
   php artisan migrate --seed
   ```

6. Start the app:

   ```powershell
   php artisan serve
   ```

7. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

For a complete reset of local data, run `php artisan migrate:fresh --seed`.

## Required PHP extensions

Enable `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, and `filter` in XAMPP's `php.ini`. The tests use `pdo_sqlite` and an in-memory database.

## Application files

```text
app/
├── Http/
│   ├── Controllers/{Dashboard,Category,Item,Donor,Donation,Report}Controller.php
│   └── Requests/{Store,Update}{Category,Item,Donor,Donation}Request.php
├── Models/{Category,Item,Donor,Donation}.php
├── Providers/AppServiceProvider.php
└── Services/InventoryService.php
database/
├── migrations/2026_11_18_00000{1..4}_create_*_table.php
└── seeders/DatabaseSeeder.php
public/css/app.css
resources/views/
├── layouts/app.blade.php
├── partials/{flash,status}.blade.php
├── dashboard.blade.php
├── categories/index.blade.php
├── items/{index,create,edit,show,_form}.blade.php
├── donors/{index,create,edit,show,_form}.blade.php
├── donations/{index,create,edit,show,_form}.blade.php
└── reports/index.blade.php
routes/web.php
tests/Feature/InventoryServiceTest.php
```

## Verification

```powershell
php artisan test
php artisan route:list --except-vendor
php artisan view:cache
```
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/AdminSeeder.php

````php
<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => 'admin@pantry.test']);
        $user->forceFill([
            'name' => 'Pantry Administrator',
            'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'Admin@12345') ?: 'Admin@12345'),
            'role' => Role::Admin,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'deleted_at' => null,
        ])->save();

        $this->command?->warn('Change these default passwords before deploying.');
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/AssistantAdminSeeder.php

````php
<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AssistantAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => 'assistant@pantry.test']);
        $user->forceFill([
            'name' => 'Pantry Assistant',
            'password' => Hash::make(env('SEED_ASSISTANT_PASSWORD', 'Assistant@12345') ?: 'Assistant@12345'),
            'role' => Role::AssistantAdmin,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'deleted_at' => null,
        ])->save();

        $this->command?->warn('Change these default passwords before deploying.');
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/UserSeeder.php

````php
<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::withTrashed()->firstOrCreate(
            ['email' => 'user@pantry.test'],
            ['name' => Role::User->label(), 'password' => 'User@12345'],
        );
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/DatabaseSeeder.php

````php
<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Donor;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([AdminSeeder::class, AssistantAdminSeeder::class, UserSeeder::class]);
        $this->command?->warn('Change these default passwords before deploying.');

        // Seed the sample inventory only into an empty pantry.
        DB::transaction(function () {
            if (Category::exists() || Item::withTrashed()->exists() || Donor::exists()) {
                return;
            }

            $this->seedPantry();
        });
    }

    private function seedPantry(): void
    {
        $categories=collect(['Canned Goods','Grains and Rice','Noodles','Beverages','Hygiene','Fresh Produce'])->mapWithKeys(fn($name)=>[$name=>Category::create(compact('name'))]);
        $specs=[['Rice','Grains and Rice','kg',8,15],['Sardines','Canned Goods','cans',24,12],['Corned Beef','Canned Goods','cans',6,10],['Instant Noodles','Noodles','packs',30,15],['Cooking Oil','Grains and Rice','bottles',5,8],['Coffee','Beverages','packs',18,10],['Bottled Water','Beverages','bottles',40,20],['Bath Soap','Hygiene','bars',7,10],['Toothpaste','Hygiene','tubes',12,8],['Shampoo','Hygiene','sachets',25,15],['Mung Beans','Grains and Rice','kg',4,8],['Evaporated Milk','Canned Goods','cans',14,10],['Fresh Eggs','Fresh Produce','trays',3,5],['Vegetables','Fresh Produce','kg',9,10],['Sugar','Grains and Rice','kg',0,10]];
        $items=collect($specs)->mapWithKeys(function($s)use($categories){[$name,$cat,$unit,$target,$threshold]=$s;return[$name=>Item::create(['name'=>$name,'category_id'=>$categories[$cat]->id,'description'=>'Community pantry '.$name,'unit'=>$unit,'quantity'=>0,'low_stock_threshold'=>$threshold])];});
        $donorData=[['Maria Santos','individual'],['Bayanihan Youth Group','organization'],['Juan Dela Cruz','individual'],['Barangay San Isidro Council','organization'],['Ana Reyes','individual'],['Helping Hands Foundation','organization'],['Anonymous Neighbor','anonymous'],['Roberto Garcia','individual']];
        $donors=collect($donorData)->map(fn($d)=>Donor::create(['name'=>$d[0],'type'=>$d[1],'contact_number'=>$d[1]==='anonymous'?null:'0917'.random_int(1000000,9999999),'email'=>$d[1]==='anonymous'?null:strtolower(str_replace(' ','',$d[0])).'@example.test','address'=>$d[1]==='anonymous'?null:'Quezon City, Metro Manila']));
        $entries=[];foreach($specs as [$name,$cat,$unit,$target]){if($target===0)continue;$first=max(1,intdiv($target,2));$entries[]=[$name,$first];$entries[]=[$name,$target-$first];}
        while(count($entries)<30){foreach($entries as $k=>$entry){if(count($entries)>=30)break;if($entry[1]>1){$split=max(1,intdiv($entry[1],2));$entries[$k][1]-=$split;$entries[]=[$entry[0],$split];}}}
        $service=app(InventoryService::class);foreach($entries as $index=>$entry){$service->createDonation(['donor_id'=>$donors[$index%8]->id,'item_id'=>$items[$entry[0]]->id,'quantity'=>$entry[1],'date_received'=>now()->subDays(($index*6)%180)->toDateString(),'notes'=>$index%4===0?'Bayanihan community drive':null]);}
    }
}
````
