<div class="hero" aria-label="Featured collections" aria-roledescription="carousel">
    @foreach (['hero.png' => 'Gaming laptops', 'desktop.png' => 'Gaming desktops', 'audio.png' => 'Premium audio'] as $image => $label)
        <div class="slide" @if (!$loop->first) hidden @endif>
            <img src="{{ asset('assets/'.$image) }}" alt="">
            <div>
                <span class="eyebrow">Featured collection</span>
                <h1>{{ $label }}</h1>
                <a href="#shop" class="primary">Shop now <i data-lucide="arrow-right"></i></a>
            </div>
        </div>
    @endforeach
    <div class="inline controls">
        <button id="previous" aria-label="Previous slide"><i data-lucide="chevron-left"></i></button>
        <button id="pause" aria-label="Pause slideshow"><i data-lucide="pause"></i></button>
        <button id="next" aria-label="Next slide"><i data-lucide="chevron-right"></i></button>
    </div>
</div>
