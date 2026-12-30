{{--
    Sign-in form powered by Laravel Breeze (POST /login).
--}}
<div class="panel accountPanel">
    <h2>Sign in</h2>

    @if ($errors->any())
        <p style="color:#ef4227;font-size:14px;margin-top:8px">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" class="field" required autofocus></label>
        <label>Password<input type="password" name="password" class="field" required></label>
        <button type="submit" class="btn w-full">Sign in</button>
    </form>

    <a class="link" href="{{ route('register') }}">New customer? Create account</a>
</div>
