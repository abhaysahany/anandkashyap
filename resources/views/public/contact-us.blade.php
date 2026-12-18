@extends('layouts.public')

@section('title', 'Contact Us | Anand Kashyap & Associates')
@section('meta_keywords', 'contact us, contact anand kashyap, Meerut law firm, legal consultation')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Contact Us</span>
                </div>
                <h1>Contact Our Chambers</h1>
                <p>Schedule a consultation or send us an inquiry. Our team in Meerut will respond promptly.</p>
            </div>
        </div>
    </section>

    <section class="aka-section aka-section--bg">
        <div class="aka-container">
            <div class="aka-contact-grid">
                <!-- Left: Chambers Information -->
                <aside class="aka-contact-info-card aka-reveal">
                    <div class="aka-eyebrow aka-eyebrow--light">Chambers Address</div>
                    <h2>Anand Kashyap &amp; Associates</h2>
                    <p class="sub">Full-service legal chambers in Meerut serving individual and corporate clients.</p>

                    <div class="aka-contact-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Office Location</h4>
                            <p>Chamber No. FF-21 &amp; 22, Mahatma Gandhi Building,<br>Collectorate Meerut,<br>Meerut, Uttar Pradesh 250001</p>
                        </div>
                    </div>

                    <div class="aka-contact-detail">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Telephone</h4>
                            <a href="tel:+01214337110">+0121-433-7110</a>
                            <a href="tel:+919358421591">+91-935-842-1591</a>
                            <a href="tel:+919411445070">+91-941-144-5070</a>
                            <a href="tel:+917017555785">+91-701-755-5785</a>
                        </div>
                    </div>

                    <div class="aka-contact-detail">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <a href="mailto:anandkashyap_corporatelawyer@yahoo.com">anandkashyap_corporatelawyer@yahoo.com</a>
                            <a href="mailto:akshyaps@gmail.com">akshyaps@gmail.com</a>
                        </div>
                    </div>
                </aside>

                <!-- Right: Consultation & Inquiry Form -->
                <div class="aka-form-card aka-reveal">
                    <div class="aka-eyebrow">Request a Consultation</div>
                    <h2 class="aka-section-title" style="font-size: 1.95rem; margin-bottom: 10px;">Send Us a Message</h2>
                    <p style="margin-bottom: 26px;">
                        Share your contact details and a brief overview of your legal matter. Submitting this form does not create a lawyer-client relationship.
                    </p>

                    @if($errors->any())
                        <div class="aka-alert-error">
                            <ul style="margin: 0; padding-left: 18px; list-style: disc;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('public.contact.store') }}" method="POST">
                        @csrf
                        <div class="aka-form-grid">
                            <div class="aka-field">
                                <label for="contact-name">Full Name *</label>
                                <input id="contact-name" class="aka-input" type="text" name="name" placeholder="Your full name" value="{{ old('name') }}" required>
                            </div>

                            <div class="aka-field">
                                <label for="contact-mobile">Mobile Number *</label>
                                <input id="contact-mobile" class="aka-input" type="text" name="mobile" placeholder="10 to 15 digit number" maxlength="15" minlength="10" value="{{ old('mobile') }}" required>
                            </div>

                            <div class="aka-field">
                                <label for="contact-subject">Subject</label>
                                <input id="contact-subject" class="aka-input" type="text" name="subject" placeholder="Brief subject" value="{{ old('subject') }}">
                            </div>

                            <div class="aka-field">
                                <label for="contact-area">Practice Area</label>
                                <select id="contact-area" class="aka-select" name="area">
                                    <option value="0">Select Practice Area</option>
                                    @foreach([
                                        'Corporate Law',
                                        'Family Law',
                                        'Real Estate Law',
                                        'Media and Entertainment Law',
                                        'Criminal Law',
                                        'Personal Injury',
                                        'Environmental Law',
                                        'Intellectual Property Law',
                                        'Employment or Labour Laws',
                                        'Taxation Laws',
                                        'Foreign Direct Investment',
                                        'Banking and Finance Laws',
                                    ] as $practiceArea)
                                        <option value="{{ $practiceArea }}" {{ old('area') === $practiceArea ? 'selected' : '' }}>
                                            {{ $practiceArea }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="aka-field aka-form-full">
                                <label for="contact-msg">Message</label>
                                <textarea id="contact-msg" class="aka-textarea" name="msg" placeholder="Leave your message here...">{{ old('msg') }}</textarea>
                            </div>

                            <div class="aka-form-full">
                                <button class="aka-btn aka-btn--gold" type="submit">
                                    Send Message <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
