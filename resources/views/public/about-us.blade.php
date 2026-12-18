@extends('layouts.public')

@section('title', 'About Us | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/06_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>About Us</span>
                </div>
                <h1>About Our Firm</h1>
                <p>Founded in 1999 in Meerut, Anand Kashyap &amp; Associates delivers principled legal counsel and representation across diverse fields of law.</p>
            </div>
        </div>
    </section>

    <!-- Firm Story -->
    <section class="aka-section aka-section--ivory">
        <div class="aka-container">
            <div class="aka-about-grid">
                <div class="aka-image-frame aka-reveal">
                    <div class="aka-image-frame-inner">
                        <img src="{{ asset('assets/images/about/01_about.jpg') }}" alt="Anand Kashyap & Associates Chambers">
                    </div>
                    <div class="aka-legacy-badge">
                        <strong>22+ Years</strong>
                        <span>Legal Experience</span>
                    </div>
                </div>

                <div class="aka-reveal">
                    <div class="aka-eyebrow">Our History &amp; Philosophy</div>
                    <h2 class="aka-section-title">Every Person Has a Right to Get Justice.</h2>
                    <p class="aka-lead" style="margin-bottom: 18px;">
                        Anand Kashyap &amp; Associates is a Meerut-based Indian law firm providing legal services across nearly every legal specialty to Indian and international clients.
                    </p>
                    <p style="margin-bottom: 14px;">
                        Starting in 1999 as a primary litigation practice by Mr. Anand Kashyap, the firm gradually expanded its services and expertise across legal disciplines. Today, Anand Kashyap &amp; Associates is recognized as one of the leading law firms in Meerut.
                    </p>
                    <p style="margin-bottom: 24px;">
                        We distinguish our practice by the quality of our legal services and advice. We have always been dedicated to providing valuable, reliable, and practical legal solutions to help our clients achieve their objectives.
                    </p>
                    <div class="aka-pillars-grid">
                        <div class="aka-pillar-item">
                            <i class="fas fa-landmark"></i>
                            <span>Established in 1999</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-balance-scale"></i>
                            <span>Fair Trial Advocacy</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-briefcase"></i>
                            <span>14 Practice Areas</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-user-shield"></i>
                            <span>Client Confidentiality</span>
                        </div>
                    </div>
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--navy">
                        Schedule a Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Founder Spotlight -->
    <section class="aka-section aka-section--white">
        <div class="aka-container">
            <div class="aka-about-grid">
                <div class="aka-reveal">
                    <div class="aka-eyebrow">Leadership</div>
                    <h2 class="aka-section-title">Adv. Anand Kashyap</h2>
                    <p style="font-weight: 600; color: var(--aka-gold-dark); letter-spacing: 0.08em; text-transform: uppercase; font-size: 0.85rem; margin-bottom: 18px;">
                        B.Com, L.L.B, L.L.M, PGDBA &middot; Founder &amp; Managing Advocate
                    </p>
                    <p class="aka-lead" style="margin-bottom: 16px;">
                        Mr. Anand Kashyap is the founder and owner of Anand Kashyap &amp; Associates, leading a multidisciplinary team of advocates and legal consultants in Meerut.
                    </p>
                    <p style="margin-bottom: 28px;">
                        With over 22 years of legal experience, his practice emphasizes thorough factual investigation, disciplined courtroom representation, and practical legal solutions for both individual and corporate clients.
                    </p>
                    <a href="{{ route('public.team') }}" class="aka-btn aka-btn--outline-navy">
                        Meet Our Full Legal Team <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="aka-image-frame aka-reveal">
                    <div class="aka-image-frame-inner">
                        <img src="{{ asset('assets/images/about/04_about.jpg') }}" alt="Advocate Anand Kashyap">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Consultation CTA -->
    <section class="aka-cta-band">
        <div class="aka-container">
            <div class="aka-cta-inner aka-reveal">
                <div class="aka-eyebrow aka-eyebrow--light" style="justify-content: center;">Get In Touch</div>
                <h2>Need Dependable Legal Counsel?</h2>
                <p>Connect with our chambers in Meerut to discuss your legal requirements with our team.</p>
                <div class="aka-cta-actions">
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold">
                        Request a Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
