{{--
    Admin popup ad management tab matching admin.js rows() for promo.
    Accepts:
    - $promo (array): image, live (bool), seconds (int), link (string|null).
--}}
<div class="panel">
    <div id="records">
        <div class="row">
            <img class="thumb" src="{{ $promo['image'] }}" alt="">
            <div class="flex-1 min-w-0">
                <b>{{ $promo['title'] ?? 'Popup ad' }}</b>
                <p class="muted">
                    {{ !empty($promo['live']) ? 'Published' : 'Hidden' }}
                    @if (!empty($promo['seconds']))
                        · After {{ $promo['seconds'] }} seconds
                    @endif
                    @if (!empty($promo['link']))
                        · {{ $promo['link'] }}
                    @endif
                </p>
            </div>
            <button onclick="toggle(0)">{{ !empty($promo['live']) ? 'Hide' : 'Publish' }}</button>
            <button class="link" onclick="edit(0)">Edit</button>
        </div>
    </div>
</div>
