<header class="site" data-login="{{ route('login') }}" data-signup="{{ route('register') }}" data-profile="{{ route('profile.edit') }}">
    <div class="wrap bar top">
        <a class="brand" href="#home" aria-label="Ranathunga Technologies home"></a>
        <form role="search" id="search">
            <input aria-label="Search products" type="search" placeholder="Search products and brands" autocomplete="off" maxlength="90">
            <button aria-label="Search"><i data-lucide="search"></i></button>
            <div id="suggest" class="flyout" hidden></div>
        </form>
        <div class="inline actions">
            @auth
                <details id="account">
                    <summary aria-label="Account menu">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</summary>
                    <div class="flyout">
                        <strong>{{ auth()->user()->name }}</strong>
                        <a href="{{ route('profile.edit') }}">My profile</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin') }}">Manage store</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Sign out</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="inline" href="{{ route('login') }}"><i data-lucide="user-round"></i> Sign in</a>
            @endauth
            <a href="#wishlist" aria-label="Wishlist"><i data-lucide="heart"></i></a>
            <div class="cart-link">
                <a class="inline" href="#cart" aria-label="Shopping cart"><i data-lucide="shopping-bag"></i><b id="count">0</b></a>
                <div class="flyout" id="preview"></div>
            </div>
        </div>
    </div>
    @include('rt.partials.navbar')
</header>
