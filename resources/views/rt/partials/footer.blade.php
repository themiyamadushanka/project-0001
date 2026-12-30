<footer>
    <div class="wrap bar">
        <strong>© Ranathunga Technologies</strong>
        <a href="#shop">All products</a>
        <a href="#support">Delivery &amp; support</a>
        @auth
            <a href="{{ route('profile.edit') }}">My profile</a>
        @else
            <a href="{{ route('register') }}">Create an account</a>
        @endauth
    </div>
</footer>
