<nav class="wrap" aria-label="Shop">
    <a href="#shop" class="inline"><i data-lucide="layout-grid"></i> All products</a>
    <a href="#deals" class="inline"><i data-lucide="flame"></i> Hot deals</a>
    @foreach ($categories as $index => $category)
        <a href="#cat/{{ $index }}">{{ $category }}</a>
    @endforeach
</nav>
