{{--
    Create-account form matching store.js accountPage('signup').
    Add method="POST" action="..." and @csrf when wiring real authentication.
--}}
<div class="panel accountPanel">
    <h2>Create account</h2>
    <p class="muted">UI demo only. Do not enter real credentials.</p>

    <form onsubmit="event.preventDefault();sessionStorage.setItem('rtUser','Demo customer');location.hash='profile'">
        <label>Name<input type="text" name="name" class="field" required></label>
        <label>Email<input type="email" name="email" class="field" required></label>
        <label>Password<input type="password" name="password" class="field" required minlength="6"></label>
        <button class="btn w-full">Create demo account</button>
    </form>

    <a class="link" href="{{ $loginUrl ?? '#login' }}">Already registered? Sign in</a>
</div>
