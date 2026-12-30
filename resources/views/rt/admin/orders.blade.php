{{--
    Admin orders list matching admin.js orders() (also embedded inside overview.blade.php).
    Accepts:
    - $orders (array): each with id, items, method, payment, amount, status.
    - $wrapped (bool, optional): wrap in .panel/#records (defaults to true).
--}}
@php
    $wrapped = $wrapped ?? true;
    $statuses = ['Pending', 'Processing', 'Dispatched', 'Ready for pickup', 'Completed', 'Cancelled'];
@endphp
@if ($wrapped)
<div class="panel">
    <div id="records">
@endif
        @forelse ($orders as $index => $order)
            <div class="row">
                <b>#RT{{ $order['id'] }}</b>
                <div class="flex-1">
                    {{ $order['items'] }}
                    <p class="muted">{{ $order['method'] }} · {{ $order['payment'] }}</p>
                </div>
                Rs. {{ number_format($order['amount']) }}
                <select aria-label="Order status" onchange="data.orders[{{ $index }}].status=this.value;commit()">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($order['status'] === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        @empty
            <p class="muted py-6">Orders placed in this browser will appear here.</p>
        @endforelse
@if ($wrapped)
    </div>
</div>
@endif
