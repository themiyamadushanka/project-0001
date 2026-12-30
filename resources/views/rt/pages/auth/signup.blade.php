@extends('rt.layouts.auth')

@section('title', 'Create an account')
@section('icon', 'user-plus')
@section('intro', 'Enter your details to get started.')

@section('form')
    <form method="POST" action="{{ route('register') }}">
        @csrf
        @include('rt.components.field', [
            'name' => 'name', 'label' => 'Full name', 'type' => 'text',
            'icon' => 'user-round', 'autocomplete' => 'name', 'placeholder' => 'Your full name',
        ])
        @include('rt.components.field', [
            'name' => 'email', 'label' => 'Email address', 'type' => 'email',
            'icon' => 'mail', 'autocomplete' => 'username', 'placeholder' => 'you@example.com',
        ])
        @include('rt.components.field', [
            'name' => 'password', 'label' => 'Password', 'type' => 'password',
            'icon' => 'lock-keyhole', 'autocomplete' => 'new-password', 'placeholder' => 'At least 8 characters',
        ])
        @include('rt.components.field', [
            'name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password',
            'icon' => 'lock-keyhole', 'autocomplete' => 'new-password', 'placeholder' => 'Re-enter your password',
        ])

        <button type="submit">Create account <i data-lucide="arrow-right"></i></button>
    </form>
@endsection

@section('switch')
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
@endsection
