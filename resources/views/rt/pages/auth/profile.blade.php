{{--
    Signed-in customer profile panel matching store.js accountPage('profile').
    Accepts:
    - $user (string): display name or email.
--}}
<div class="panel accountPanel">
    <h2>My profile</h2>
    <p>{{ $user }}</p>
    <button class="btn" onclick="sessionStorage.removeItem('rtUser');location.hash='login'">Sign out</button>
</div>
