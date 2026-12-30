@extends('rt.layouts.manage')

@section('title', 'Categories')
@section('content')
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
                @include('rt.components.product-photo', ['image' => $category->image])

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
@endsection
