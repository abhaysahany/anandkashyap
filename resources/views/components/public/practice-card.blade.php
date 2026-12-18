@props([
    'icon',
    'title',
    'desc',
    'category' => 'all',
    'featured' => false,
    'href' => null,
    'num' => null,
])

<article class="aka-practice-card aka-tilt-card aka-anim-flip {{ $featured ? 'aka-practice-card--featured' : '' }}" data-category="{{ $category }}">
    <div>
        <div class="aka-practice-card-top">
            <div class="aka-practice-icon" style="margin-bottom: 0;">
                <i class="{{ $icon }}"></i>
            </div>
            @if($num)
                <span class="aka-practice-num">{{ $num }}</span>
            @endif
        </div>
        <h3>{{ $title }}</h3>
        <p>{{ $desc }}</p>
    </div>
    <a href="{{ $href ?? route('public.expertise') }}" class="aka-card-link">
        Explore Practice Area <i class="fas fa-arrow-right"></i>
    </a>
</article>
