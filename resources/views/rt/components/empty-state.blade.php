{{--
    Reusable centered empty-state panel matching store.js empty().
    Accepts:
    - $message (string): heading text.
    - $actionUrl (string, optional): CTA link URL (defaults to #shop).
    - $actionLabel (string, optional): CTA button label (defaults to "Browse products").
--}}
<div class="panel text-center py-12">
    <h3>{{ $message }}</h3>
    <a class="btn mt-5" href="{{ $actionUrl ?? '#shop' }}">{{ $actionLabel ?? 'Browse products' }}</a>
</div>
