@props([
    'eyebrow',
    'title',
    'lead' => null,
    'light' => false,
    'center' => false,
])

<div {{ $attributes->merge(['class' => 'aka-section-header aka-reveal ' . ($center ? 'aka-section-header--center' : '')]) }}>
    <div class="aka-eyebrow {{ $light ? 'aka-eyebrow--light' : '' }}">{{ $eyebrow }}</div>
    <h2 class="aka-section-title {{ $light ? 'aka-section-title--light' : '' }}">{{ $title }}</h2>
    @if($lead)
        <p class="aka-lead {{ $light ? 'aka-lead--light' : '' }}">{{ $lead }}</p>
    @endif
</div>
