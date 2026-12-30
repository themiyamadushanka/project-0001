{{--
    Sign-up form powered by Laravel Breeze (POST /register).
--}}
<div class="panel accountPanel">
    <h2>Create account</h2>

    @if ($errors->any())
        <p style="color:#ef4227;font-size:14px;margin-top:8px">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Name<input type="text" name="name" value="{{ old('name') }}" class="field" required autofocus></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" class="field" required></label>
        <label>Password<input type="password" name="password" class="field" required minlength="8"></label>
        <label>Confirm password<input type="password" name="password_confirmation" class="field" required minlength="8"></label>
        <button type="submit" class="btn w-full">Create account</button>
    </form>

    <a class="link" href="{{ route('login') }}">Already registered? Sign in</a>
</div>
