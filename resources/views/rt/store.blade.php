@extends('rt.layouts.app')

@section('title', 'Ranathunga Technologies | Computers & Accessories Sri Lanka')

@section('content')
    @include('rt.partials.header')

    <main class="wrap">
        {{-- Home view sections (hidden automatically by assets/store.js on other hash routes) --}}
        <section id="home">
            @include('rt.sections.hero-banner')
            @include('rt.sections.categories')
            @include('rt.sections.featured-products')
        </section>

        {{-- Dynamic SPA view container (listings, product details, cart, checkout, account, support) --}}
        <section id="content"></section>
    </main>

    @include('rt.partials.footer')
@endsection

@section('page_script')
    <script src="{{ asset('assets/store.js') }}"></script>
@endsection
