@php($status = $item->stockStatus())
<span class="badge status-{{ $status }}">{{ ['out'=>'Out of stock','low'=>'Low stock','ok'=>'In stock'][$status] }}</span>
