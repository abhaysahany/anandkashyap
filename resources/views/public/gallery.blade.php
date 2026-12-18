@extends('layouts.public')

@section('title', 'Gallery | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Gallery</span>
                </div>
                <h1>Firm Gallery</h1>
                <p>Moments, events, and milestones from Anand Kashyap &amp; Associates.</p>
            </div>
        </div>
    </section>

    <section class="aka-section aka-section--bg">
        <div class="aka-container">
            <div class="aka-gallery-grid">
                @forelse($images as $item)
                    <article class="aka-gallery-card aka-reveal">
                        <a href="{{ asset('gallery_images/' . $item->image_name) }}" data-lity class="aka-gallery-img">
                            <img src="{{ asset('gallery_images/' . $item->image_name) }}" alt="{{ $item->title }}" loading="lazy">
                        </a>
                        @if($item->title)
                            <div class="aka-gallery-caption">{{ $item->title }}</div>
                        @endif
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 48px 0;">
                        <p class="aka-lead">No gallery images are available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
