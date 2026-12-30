{{-- Site header: brand logo, search bar with live suggestions, account/wishlist/cart, and navbar --}}
<header>
    <div class="wrap top flex items-center justify-between">
        <a href="#home" class="brand" aria-label="Ranathunga Technologies home"></a>

        <form id="search" class="flex items-center">
            <input
                class="min-w-0 flex-1"
                aria-label="Search products"
                type="search"
                autocomplete="off"
                aria-controls="suggest"
                placeholder="Search for products, brands and more..."
                required
                maxlength="90"
            >
            <button aria-label="Search"><i data-lucide="search"></i></button>
            <div id="suggest" hidden></div>
        </form>

        <div class="flex items-center actions">
            @auth
                <div class="cartHover">
                    <a id="account" href="{{ route('profile.edit') }}" aria-label="My account">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </a>
                    <div class="cartPreview" style="width:220px">
                        <div style="padding-bottom:10px;border-bottom:1px solid #e2e8f0;margin-bottom:8px">
                            <strong>{{ auth()->user()->name }}</strong>
                            <p class="muted" style="margin:2px 0 0;font-size:12px">{{ auth()->user()->email }}</p>
                        </div>
                        <a class="row" href="{{ route('profile.edit') }}" style="padding:8px 0;margin:0;border-left:0">
                            <i data-lucide="user"></i><span>My Profile</span>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a class="row" href="{{ url('/admin') }}" style="padding:8px 0;margin:0;border-left:0">
                                <i data-lucide="layout-dashboard"></i><span>Admin Dashboard</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px">
                            @csrf
                            <button type="submit" class="btn soft w-full" style="justify-content:center">
                                <i data-lucide="log-out"></i><span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a id="account" href="{{ route('login') }}"><i data-lucide="user"></i><span>Sign in / Register</span></a>
            @endauth
            <a href="#wishlist" aria-label="Wishlist"><i data-lucide="heart"></i><span>Wishlist</span></a>
            <div class="cartHover"><a href="#cart" aria-label="Cart"><i data-lucide="shopping-cart"></i><b id="count">0</b><span>Cart</span></a><div id="cartPreview" class="cartPreview"></div></div>
        </div>
    </div>

    @include('rt.partials.navbar')
</header>
