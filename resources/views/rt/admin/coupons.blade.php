{{--
    Admin coupons management tab matching admin.js render() for coupons.
    Add method="POST" action="..." and @csrf when connecting backend routes.
    Accepts:
    - $coupons (array): each with code (string) and percent (int).
--}}
<div class="panel">
    <div id="records">
        @foreach ($coupons as $index => $coupon)
            <div class="row">
                {{ $coupon['code'] }} · {{ $coupon['percent'] }}%
                <button onclick="data.coupons.splice({{ $index }},1);commit()">Delete</button>
            </div>
        @endforeach

        <form id="couponForm">
            <label>
                Code
                <input class="field" name="code" required maxlength="90">
            </label>
            <label>
                Discount %
                <input class="field" name="percent" type="number" min="1" max="100" required>
            </label>
            <button class="btn">Add coupon</button>
        </form>
    </div>
</div>
