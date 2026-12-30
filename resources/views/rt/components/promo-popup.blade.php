{{--
    Timed promotional popup body matching store.js promoLater().
    Wrap inside <dialog id="modal" class="promo">.
    Accepts:
    - $image (string): artwork URL (square artwork recommended).
    - $link (string, optional): destination link (defaults to #deals).
    - $alt (string, optional): image alt text.
--}}
<button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
<a href="{{ $link ?? '#deals' }}" onclick="modal.close()">
    <img src="{{ $image }}" alt="{{ $alt ?? 'View promotion' }}">
</a>
