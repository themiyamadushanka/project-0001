{{--
    Full 4-column storefront footer matching store.js updateHeader().
    (partials/footer.blade.php holds the minimal initial shell kept for store.blade.php.)
    Accepts:
    - $contact (array, optional): ['phone' => '', 'facebook' => '', 'instagram' => '', 'youtube' => '']
--}}
@php($contact = $contact ?? [])
<footer id="footer">
    <div class="wrap footerGrid">
        <div>
            <h3>Ranathunga Technologies</h3>
            <p>Technology for Every Generation</p>
        </div>
        <div>
            <h3>Shop</h3>
            <a href="#shop">All products</a>
            <a href="#deals">Hot deals</a>
        </div>
        <div>
            <h3>Customer care</h3>
            <a href="#support">Delivery &amp; support</a>
            <a href="#profile">My account</a>
        </div>
        <div>
            <h3>Contact us</h3>
            <p>{{ !empty($contact['phone']) ? $contact['phone'] : 'Phone number coming soon' }}</p>
            <div class="social">
                @foreach (['facebook', 'instagram', 'youtube'] as $network)
                    @if (!empty($contact[$network]) && preg_match('/^https?:\/\//i', $contact[$network]))
                        <a href="{{ $contact[$network] }}" aria-label="{{ $network }}">
                            <i data-lucide="{{ $network }}"></i>
                        </a>
                    @else
                        <i data-lucide="{{ $network }}"></i>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="wrap footerBottom">© Ranathunga Technologies · All rights reserved</div>
</footer>
