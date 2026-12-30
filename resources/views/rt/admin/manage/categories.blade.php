<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Categories · Ranathunga Technologies</title>
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}">
</head>
<body class="backoffice">
<div id="office">
    <aside>
        <a class="brand block" href="{{ url('/') }}"></a>
        <div class="sidebar">
            <a href="{{ route('admin.manage.products') }}"><i data-lucide="package"></i>Products</a>
            <a class="current" href="{{ route('admin.manage.categories') }}"><i data-lucide="layers"></i>Categories</a>
        </div>
        <a class="link" href="{{ url('/') }}">View store</a>
    </aside>

    <main>
        <div class="flex items-center justify-between gap-4 mb-6 flex-wrap">
            <div>
                <p class="muted">Ranathunga Technologies · SQLite Database</p>
                <h2>Categories</h2>
            </div>
        </div>

        @if (session('status'))
            <div class="panel mb-6" style="background:#e8f9f2;border-color:#c5ecdb;color:#00724a">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="panel mb-6" style="background:#fff1f0;border-color:#ffccc7;color:#cf1322">{{ $errors->first() }}</div>
        @endif

        <div class="panel mb-6">
            <h3 class="mb-4">Add Category</h3>
            <form method="POST" action="{{ route('admin.manage.categories.store') }}" class="flex flex-wrap gap-3 items-end">
                @csrf
                <label class="flex-1" style="min-width:200px">
                    Name
                    <input class="field" name="name" maxlength="26" required placeholder="e.g. Tablets">
                </label>
                <label style="width:140px">
                    Sprite index (0–15)
                    <input class="field" name="image" type="number" min="0" max="15" value="0">
                </label>
                <button type="submit" class="btn" style="margin-bottom:12px">Add Category</button>
            </form>
        </div>

        <div class="panel">
            @forelse ($categories as $category)
                <div class="row">
                    @if (is_numeric($category->image))
                        <div class="photo" style="--x:{{ ((int) $category->image) % 4 }};--y:{{ intdiv((int) $category->image, 4) }}"></div>
                    @else
                        <img class="photo uploaded" src="{{ $category->image }}" alt="">
                    @endif

                    <form method="POST" action="{{ route('admin.manage.categories.update', $category) }}" class="flex-1 flex flex-wrap gap-3 items-center" style="min-width:220px">
                        @csrf
                        @method('PUT')
                        <input class="field" name="name" value="{{ $category->name }}" maxlength="26" required style="margin:0;flex:1;min-width:140px">
                        <input class="field" name="image" type="number" min="0" max="15" value="{{ is_numeric($category->image) ? (int) $category->image : 0 }}" style="margin:0;width:80px">
                        <span class="muted">{{ $category->products_count }} products</span>
                        <button type="submit" class="btn soft">Save</button>
                    </form>

                    <form method="POST" action="{{ route('admin.manage.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Delete"><i data-lucide="trash-2"></i></button>
                    </form>
                </div>
            @empty
                <p class="muted py-5">No categories yet.</p>
            @endforelse
        </div>
    </main>
</div>
<script src="{{ asset('assets/lucide.min.js') }}"></script>
<script>lucide.createIcons();</script>
</body>
</html>
