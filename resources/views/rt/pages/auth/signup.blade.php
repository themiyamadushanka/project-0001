@extends('rt.layouts.auth')

@section('title', 'Create an account')
@section('form')
    <form method="POST" action="{{ route('register') }}">
        @csrf
        @include('rt.components.field', ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name'])
        @include('rt.components.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'username'])
        @include('rt.components.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password'])
        <small>Use at least 8 characters.</small>
        @include('rt.components.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'autocomplete' => 'new-password'])

        <button class="primary" type="submit">Create account <i data-lucide="arrow-right"></i></button>
    </form>
    <p class="switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
