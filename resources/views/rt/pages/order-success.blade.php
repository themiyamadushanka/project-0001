{{--
    Order confirmation view matching store.js render() for #success.
    Accepts:
    - $orderId (int|string): order reference number (e.g. 1001).
--}}
<a href="#home" class="link">Home</a> <span class="muted"> / Store</span>

@include('rt.components.empty-state', ['message' => "Demo order #RT{$orderId} placed"])
<p class="text-center mt-4">No payment was taken.</p>
