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
