{{-- Shop by Category grid rendered server-side from $categories using the 4x4 sprite sheet --}}
<div class="heading">
    <h2>Shop by Category</h2>
    <a href="#shop">View all</a>
</div>

<div class="categories grid grid-cols-4 md:grid-cols-8">
    @foreach($categories as $index => $category)
        <a href="#cat/{{ $index }}"><div class="photo" style="--x:{{ $index % 4 }};--y:{{ intdiv($index, 4) }}"></div>{{ $category }}</a>
    @endforeach
</div>
