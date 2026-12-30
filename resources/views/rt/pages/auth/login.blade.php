@extends('rt.layouts.auth')

@section('title', 'Welcome back')
@section('form')
    <p>Sign in to your store account.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        @include('rt.components.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'username'])
        @include('rt.components.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password'])

        <div class="bar options">
            <label class="inline"><input type="checkbox" name="remember" @checked(old('remember'))>Remember me</label>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button class="primary" type="submit">Sign in <i data-lucide="arrow-right"></i></button>
    </form>
    <p class="switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
