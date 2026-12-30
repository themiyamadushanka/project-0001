<nav class="bg-white border-b border-gray-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-wrap items-center gap-5 py-4 text-sm">
        <a class="font-semibold text-blue-700" href="{{ route('home') }}">Ranathunga Technologies</a>
        <a href="{{ route('store') }}">Shop</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin') }}">Manage store</a>
        @endif
        <form class="ml-auto" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="font-medium text-gray-700" type="submit">Sign out</button>
        </form>
    </div>
</nav>
