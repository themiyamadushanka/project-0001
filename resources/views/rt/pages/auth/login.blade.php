@extends('rt.layouts.auth')

@section('title', 'Welcome back')
@section('icon', 'log-in')
@section('intro', 'Sign in to your Ranathunga account.')

@section('form')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        @include('rt.components.field', [
            'name' => 'email', 'label' => 'Email address', 'type' => 'email',
            'icon' => 'mail', 'autocomplete' => 'username', 'placeholder' => 'you@example.com',
        ])
        @include('rt.components.field', [
            'name' => 'password', 'label' => 'Password', 'type' => 'password',
            'icon' => 'lock-keyhole', 'autocomplete' => 'current-password', 'placeholder' => 'Enter your password',
        ])

        <div class="options">
            <label><input type="checkbox" name="remember" @checked(old('remember'))> Remember me</label>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button type="submit">Sign in <i data-lucide="arrow-right"></i></button>
    </form>
@endsection

@section('switch')
    New here? <a href="{{ route('register') }}">Create an account</a>
@endsection
