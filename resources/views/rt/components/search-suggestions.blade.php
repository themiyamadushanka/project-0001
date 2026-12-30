{{--
    Search autocomplete dropdown content matching store.js suggestions().
    Rendered inside #suggest.
    Accepts:
    - $query (string): current search query.
    - $results (array): matching products (each with id, name, category, price, image, url?).
    - $totalCount (int, optional): total match count (defaults to count($results)).
    - $searchUrl (string, optional): link for "See all results".
--}}
@php
    $totalCount = $totalCount ?? count($results);
    $searchUrl = $searchUrl ?? '#search/' . rawurlencode($query);
@endphp
@forelse (array_slice($results, 0, 5) as $item)
    <a href="{{ $item['url'] ?? '#product/' . $item['id'] }}">
        @include('rt.components.product-photo', ['image' => $item['image']])
        <div>
            {{ $item['name'] }}
            <p class="muted">{{ $item['category'] }}</p>
        </div>
        <strong>Rs. {{ number_format($item['price']) }}</strong>
    </a>
    @if ($loop->last)
        <a class="link" href="{{ $searchUrl }}">See all results ({{ $totalCount }})</a>
    @endif
@empty
    <p class="p-5">No matches. Try another brand or category.</p>
@endforelse
