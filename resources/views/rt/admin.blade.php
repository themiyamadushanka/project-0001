@extends('rt.layouts.app')

@section('title', 'Store management · Ranathunga Technologies')
@section('body_class', 'backoffice')
@section('shop_url', url('/store'))

@section('content')
    {{-- Admin backoffice UI rendered by assets/admin.js --}}
    <div id="office"></div>
@endsection

@section('page_script')
    <script src="{{ asset('assets/admin.js') }}"></script>
@endsection
