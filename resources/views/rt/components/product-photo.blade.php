{{--
    Renders a product/category image.
    Accepts:
    - $image (int|string): integer 0-15 for the 4x4 products.png sprite sheet, or image URL / data URI.
    - $alt (string, optional): alt text for uploaded/external images.
--}}
@if (is_int($image))
    <div class="photo" style="--x:{{ $image % 4 }};--y:{{ intdiv($image, 4) }}"></div>
@else
    <img class="photo uploaded" alt="{{ $alt ?? '' }}" src="{{ $image }}">
@endif
