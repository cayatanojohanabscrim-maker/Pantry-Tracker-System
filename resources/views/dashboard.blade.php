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
