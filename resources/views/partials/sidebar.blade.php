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
