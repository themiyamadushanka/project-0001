@if (is_numeric($image))
    <div class="photo" style="--x:{{ (int) $image % 4 }}; --y:{{ intdiv((int) $image, 4) }}"></div>
@else
    <img class="photo uploaded" alt="" src="{{ $image }}">
@endif
