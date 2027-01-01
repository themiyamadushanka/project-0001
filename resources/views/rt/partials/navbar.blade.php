<nav class="wrap" aria-label="Shop">
    <a href="#shop" class="inline"><i data-lucide="layout-grid"></i> All products</a>
    <a href="#deals" class="inline"><i data-lucide="flame"></i> Hot deals</a>
    @foreach ($categories as $category)
        <a href="#categories/{{ $category->id }}">{{ $category->name }}</a>
    @endforeach
</nav>
