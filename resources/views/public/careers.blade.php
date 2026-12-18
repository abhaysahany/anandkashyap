@extends('layouts.public')

@section('title', 'Careers | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Careers</span>
                </div>
                <h1>Careers With Us</h1>
                <p>Thank you for your interest in joining the legal team at Anand Kashyap &amp; Associates.</p>
            </div>
        </div>
    </section>

    <section class="aka-section aka-section--bg">
        <div class="aka-container">
            <div class="aka-legal-doc aka-reveal">
                <div class="aka-eyebrow">Recruitment &amp; Internships</div>
                <h2 style="margin-top: 0; border-bottom: none;">Career With Anand Kashyap &amp; Associates</h2>
                <p>
                    Anand Kashyap &amp; Associates is a full legal services law firm committed to providing clear, concise, and practical advice with time-bound deliverables to support our clients' objectives. We offer comprehensive counsel across Family Law, Corporate Law, Real Estate, Criminal Law, Civil Law, Employment and Labour, Licensing, and Registrations.
                </p>
                <p>
                    Currently, we are not hiring for any open positions. However, we maintain a database of applications for future reference.
                </p>

                <div style="background: var(--aka-ivory); border-left: 3px solid var(--aka-gold); padding: 24px 28px; margin: 28px 0; border-radius: var(--radius-sm);">
                    <p style="margin-bottom: 8px; font-weight: 600; color: var(--aka-navy);">Kindly send your CV to:</p>
                    <a href="mailto:careers@anandkashyapassociate.com" style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--aka-gold-dark); font-weight: 600;">
                        careers@anandkashyapassociate.com
                    </a>
                </div>

                <p style="margin-bottom: 0; font-size: 0.9rem; color: var(--aka-muted);">
                    Please note that only applications received at the above email address will be considered. Applications sent in any other manner will not be considered for recruitment.
                </p>
            </div>
        </div>
    </section>

    <section class="aka-cta-band">
        <div class="aka-container">
            <div class="aka-cta-inner aka-reveal">
                <div class="aka-eyebrow aka-eyebrow--light" style="justify-content: center;">Chambers Inquiry</div>
                <h2>Want to Connect With Our Association?</h2>
                <p>Reach our office desk in Meerut during working hours.</p>
                <div class="aka-cta-actions">
                    <a href="tel:+01214337110" class="aka-btn aka-btn--gold">
                        <i class="fas fa-phone-alt"></i> +0121-433-7110
                    </a>
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--outline-light">
                        Contact Page
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
