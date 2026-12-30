{{-- Hero offer carousel populated by assets/store.js --}}
<div class="hero relative overflow-hidden">
    <div id="slide"></div>
    <div id="dots" class="flex gap-2 absolute"></div>
    <div class="absolute flex gap-2 controls">
        <button aria-label="Previous offer" onclick="banner(active-1)">
            <i data-lucide="chevron-left"></i>
        </button>
        <button aria-label="Next offer" onclick="banner(active+1)">
            <i data-lucide="chevron-right"></i>
        </button>
    </div>
</div>
