{{--
    Renders the formatted price block with optional strikethrough previous price.
    Accepts:
    - $price (int|float): current selling price.
    - $oldPrice (int|float, optional): previous price (shown only if greater than $price).
--}}
@php($oldPrice = $oldPrice ?? 0)
<div class="price">
    Rs. {{ number_format($price) }}
    @if ($oldPrice > $price)
        <del>Rs. {{ number_format($oldPrice) }}</del>
    @endif
</div>
