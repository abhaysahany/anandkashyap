<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Anand Kashyap & Associates is a Meerut-based full-service law firm providing trusted legal counsel and strategic representation across diverse areas of law.">
    <meta name="keywords" content="@yield('meta_keywords', 'advocate, law firm, legal counsel, corporate law, criminal law, civil litigation, Meerut, Anand Kashyap & Associates')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Anand Kashyap & Associates | Advocates & Legal Consultants')</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/logo/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/images/logo/site.webmanifest') }}">
    <meta name="theme-color" content="#101827">

    <!-- Google Fonts: Playfair Display, Cormorant Garamond, Inter & Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap">

    <!-- Icons & Plugins -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lity.min.css') }}">

    <!-- Premium Design System -->
    <link rel="stylesheet" href="{{ asset('assets/css/aka-premium.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Scroll Progress Indicator -->
    <div class="aka-scroll-progress" id="aka-scroll-progress" aria-hidden="true"></div>

    <!-- Page Preloader -->
    <div class="aka-preloader" id="aka-preloader" aria-hidden="true">
        <div class="aka-preloader-inner">
            <div class="aka-preloader-mark"></div>
            <div class="aka-preloader-text">Anand Kashyap &amp; Associates</div>
        </div>
    </div>

    <!-- Section 1: Premium Navigation Header -->
    <header class="aka-header" id="aka-header">
        <!-- Top Information Bar -->
        <div class="aka-topbar">
            <div class="aka-container aka-topbar-inner">
                <div class="aka-topbar-contact">
                    <a href="mailto:anandkashyap_corporatelawyer@yahoo.com">
                        <i class="fas fa-envelope"></i>
                        <span>anandkashyap_corporatelawyer@yahoo.com</span>
                    </a>
                    <a href="tel:+919411445070">
                        <i class="fas fa-phone-alt"></i>
                        <span>+(91) 941-144-5070</span>
                    </a>
                </div>
                <div class="aka-topbar-actions">
                    <div class="aka-topbar-socials">
                        <a href="https://www.facebook.com/Anand-kashyapSecretary-Zila-Bar-AssociationMeerut-101124001424392" target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/KaahyapAnand" target="_blank" rel="noopener" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://in.linkedin.com/in/anand-kashyap-33332996" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                    <a href="{{ route('client.login') }}" class="aka-client-link">
                        <i class="fas fa-lock"></i>
                        <span>Client Login</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <nav class="aka-nav" aria-label="Primary Navigation">
            <div class="aka-container aka-nav-inner">
                <a href="{{ route('public.home') }}" class="aka-logo" aria-label="Anand Kashyap & Associates Home">
                    <img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" class="logo-light">
                    <img src="{{ asset('assets/images/logo/web_logo2.png') }}" alt="Anand Kashyap & Associates" class="logo-dark">
                </a>

                <ul class="aka-nav-menu">
                    <li><a href="{{ route('public.home') }}" class="{{ request()->routeIs('public.home') ? 'is-active' : '' }}">Home</a></li>
                    <li><a href="{{ route('public.about') }}" class="{{ request()->routeIs('public.about') ? 'is-active' : '' }}">About Us</a></li>
                    <li><a href="{{ route('public.team') }}" class="{{ request()->routeIs('public.team') ? 'is-active' : '' }}">Our Team</a></li>
                    <li><a href="{{ route('public.expertise') }}" class="{{ request()->routeIs('public.expertise') ? 'is-active' : '' }}">Practice Areas</a></li>
                    <li><a href="{{ route('public.home') }}#insights">Insights</a></li>
                    <li><a href="{{ route('public.careers') }}" class="{{ request()->routeIs('public.careers') ? 'is-active' : '' }}">Careers</a></li>
                    <li><a href="{{ route('public.contact') }}" class="{{ request()->routeIs('public.contact') ? 'is-active' : '' }}">Contact Us</a></li>
                </ul>

                <div class="aka-nav-cta">
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold aka-btn--sm">
                        Book a Consultation
                    </a>
                    <button type="button" class="aka-hamburger" id="aka-mobile-open" aria-label="Open navigation menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="aka-mobile-drawer" id="aka-mobile-drawer" aria-hidden="true">
        <div class="aka-mobile-backdrop" id="aka-mobile-backdrop"></div>
        <div class="aka-mobile-panel" role="dialog" aria-label="Mobile Navigation">
            <div>
                <div class="aka-mobile-header">
                    <img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" style="height: 36px;">
                    <button type="button" class="aka-mobile-close" id="aka-mobile-close" aria-label="Close navigation menu">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <nav class="aka-mobile-links" aria-label="Mobile Menu">
                    <a href="{{ route('public.home') }}" class="{{ request()->routeIs('public.home') ? 'is-active' : '' }}">Home</a>
                    <a href="{{ route('public.about') }}" class="{{ request()->routeIs('public.about') ? 'is-active' : '' }}">About Us</a>
                    <a href="{{ route('public.team') }}" class="{{ request()->routeIs('public.team') ? 'is-active' : '' }}">Our Team</a>
                    <a href="{{ route('public.expertise') }}" class="{{ request()->routeIs('public.expertise') ? 'is-active' : '' }}">Practice Areas</a>
                    <a href="{{ route('public.home') }}#insights">Insights</a>
                    <a href="{{ route('public.gallery') }}" class="{{ request()->routeIs('public.gallery') ? 'is-active' : '' }}">Gallery</a>
                    <a href="{{ route('public.careers') }}" class="{{ request()->routeIs('public.careers') ? 'is-active' : '' }}">Careers</a>
                    <a href="{{ route('public.contact') }}" class="{{ request()->routeIs('public.contact') ? 'is-active' : '' }}">Contact Us</a>
                </nav>
            </div>
            <div class="aka-mobile-footer">
                <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold" style="width: 100%;">Book a Consultation</a>
                <a href="{{ route('client.login') }}" class="aka-btn aka-btn--outline-light" style="width: 100%;">
                    <i class="fas fa-lock"></i> Client Login
                </a>
                <div class="aka-mobile-contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>+0121-433-7110 / +91-941-144-5070</span>
                </div>
                <div class="aka-mobile-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>anandkashyap_corporatelawyer@yahoo.com</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main id="page">
        @yield('content')
    </main>

    <!-- Section 13: Premium Footer -->
    <footer class="aka-footer">
        <div class="aka-container">
            <div class="aka-footer-grid">
                <!-- Column 1: Brand -->
                <div>
                    <div class="aka-footer-logo">
                        <img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates">
                    </div>
                    <p class="aka-footer-intro">
                        Anand Kashyap &amp; Associates is a Meerut-based full-service law firm providing dedicated legal counsel, litigation support, and advisory services across diverse areas of Indian and international law since 1999.
                    </p>
                    <div class="aka-footer-socials">
                        <a href="https://www.facebook.com/Anand-kashyapSecretary-Zila-Bar-AssociationMeerut-101124001424392" target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/KaahyapAnand" target="_blank" rel="noopener" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://in.linkedin.com/in/anand-kashyap-33332996" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h4 class="aka-footer-title">Quick Links</h4>
                    <ul class="aka-footer-links">
                        <li><a href="{{ route('public.home') }}">Home</a></li>
                        <li><a href="{{ route('public.about') }}">About Us</a></li>
                        <li><a href="{{ route('public.team') }}">Our Legal Team</a></li>
                        <li><a href="{{ route('public.expertise') }}">Practice Areas</a></li>
                        <li><a href="{{ route('public.gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('public.careers') }}">Careers</a></li>
                        <li><a href="{{ route('public.contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('client.login') }}">Client Login</a></li>
                    </ul>
                </div>

                <!-- Column 3: Practice Areas -->
                <div>
                    <h4 class="aka-footer-title">Practice Areas</h4>
                    <ul class="aka-footer-links">
                        <li><a href="{{ route('public.expertise') }}">Criminal Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Corporate Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Civil Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Family Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Banking &amp; Finance Laws</a></li>
                        <li><a href="{{ route('public.expertise') }}">Real Estate Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Intellectual Property Law</a></li>
                        <li><a href="{{ route('public.expertise') }}">Employment / Labour Laws</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Information -->
                <div>
                    <h4 class="aka-footer-title">Chambers &amp; Contact</h4>
                    <div class="aka-footer-contact">
                        <div class="aka-footer-contact-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Chamber No. FF-21 &amp; 22, Mahatma Gandhi Building, Collectorate Meerut, Meerut, Uttar Pradesh 250001</span>
                        </div>
                        <div class="aka-footer-contact-row">
                            <i class="fas fa-phone-alt"></i>
                            <span>
                                +0121-433-7110<br>
                                +91 941-144-5070<br>
                                +91 935-842-1591
                            </span>
                        </div>
                        <div class="aka-footer-contact-row">
                            <i class="fas fa-envelope"></i>
                            <span>
                                anandkashyap_corporatelawyer@yahoo.com<br>
                                akshyaps@gmail.com
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bar Council of India Disclaimer -->
            <div class="aka-bci-disclaimer">
                <strong>Legal Disclaimer:</strong> As per the rules of the Bar Council of India, we are not permitted to solicit work and advertise. The user acknowledges that there has been no advertisement and personal communication from Anand Kashyap &amp; Associates, any information obtained or material downloaded from this website is completely at the user's volition, and any transmission, receipt, or use of this site would not create any lawyer-client relationship. In cases where the user has any legal issues, he/she in all cases must seek independent legal advice.
            </div>

            <!-- Bottom Copyright -->
            <div class="aka-footer-bottom">
                <p style="margin: 0; color: inherit;">&copy; {{ date('Y') }} Anand Kashyap &amp; Associates. All Rights Reserved.</p>
                <div class="aka-footer-legal">
                    <a href="{{ route('public.privacy') }}">Privacy Policy</a>
                    <a href="{{ route('public.terms') }}">Terms &amp; Conditions</a>
                    <a href="{{ route('public.contact') }}">Disclaimer &amp; Inquiries</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Team Profile Modal -->
    <div class="aka-modal" id="aka-team-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="aka-modal-name">
        <div class="aka-modal-dialog">
            <button type="button" class="aka-modal-close" id="aka-modal-close" aria-label="Close profile modal">
                <i class="fas fa-times"></i>
            </button>
            <div class="aka-modal-img">
                <img id="aka-modal-img" src="" alt="">
            </div>
            <div class="aka-modal-body">
                <div class="aka-team-role" id="aka-modal-role"></div>
                <h3 id="aka-modal-name" style="font-size: 1.6rem; margin-bottom: 6px;"></h3>
                <p id="aka-modal-creds" style="font-size: 0.85rem; font-weight: 600; color: var(--aka-gold-dark); margin-bottom: 16px;"></p>
                <p id="aka-modal-bio" style="font-size: 0.94rem; line-height: 1.75; margin-bottom: 24px;"></p>
                <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--navy aka-btn--sm">
                    Schedule a Consultation <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Floating Consultation CTA & Back to Top -->
    <div class="aka-floating-cta">
        <button type="button" class="aka-back-to-top" id="aka-back-to-top" aria-label="Back to top">
            <i class="fas fa-arrow-up"></i>
        </button>
        <a href="{{ route('public.contact') }}" class="aka-float-consult" aria-label="Schedule a Consultation">
            <i class="fas fa-balance-scale"></i>
            <span>Book Consultation</span>
        </a>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/lity.min.js') }}"></script>
    <script src="{{ asset('assets/js/aka-premium.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    @if(session('success'))
        <script>
            swal('Thank You!', @json(session('success')), 'success');
        </script>
    @endif
    @if(session('error'))
        <script>
            swal('Oops!', @json(session('error')), 'error');
        </script>
    @endif

    @stack('scripts')
</body>
</html>
