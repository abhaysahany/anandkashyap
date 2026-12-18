@extends('layouts.public')

@section('title', 'Anand Kashyap & Associates | Advocates & Legal Consultants')

@section('content')
    <!-- SECTION 02: CINEMATIC HERO EXPERIENCE WITH BACKGROUND VIDEO -->
    <section class="aka-hero">
        <video class="aka-hero-video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('assets/images/header/13_header.jpg') }}" aria-hidden="true">
            <source src="{{ asset('assets/video/hero-bg.mp4') }}" type="video/mp4">
        </video>
        <div class="aka-hero-overlay"></div>
        <div class="aka-hero-lines" aria-hidden="true"></div>
        <div class="aka-hero-glow" aria-hidden="true"></div>
        <div class="aka-hero-side-label" aria-hidden="true">ANAND KASHYAP &amp; ASSOCIATES &nbsp;|&nbsp; ADVOCATES &amp; LEGAL CONSULTANTS</div>

        <div class="aka-container">
            <div class="aka-hero-content">
                <div class="aka-hero-rule"></div>
                <div class="aka-hero-kicker aka-word-reveal" style="animation-delay: 0.1s;">
                    Est. 1999 &middot; Meerut, India
                </div>
                <h1 class="aka-hero-title">
                    @foreach(['Excellence', 'in', 'Legal', 'Counsel.', 'Integrity', 'in', 'Every', 'Action.'] as $idx => $word)
                        <span class="aka-word-reveal" style="animation-delay: {{ 0.15 + ($idx * 0.06) }}s;">{{ $word }}</span>
                    @endforeach
                </h1>
                <p class="aka-hero-desc aka-word-reveal" style="animation-delay: 0.55s;">
                    Trusted legal guidance, strategic representation, and dedicated professional support for individuals and businesses.
                </p>
                <div class="aka-hero-actions aka-word-reveal" style="animation-delay: 0.7s;">
                    <a href="{{ route('public.expertise') }}" class="aka-btn aka-btn--gold">
                        Discover Our Expertise <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--outline-light">
                        Book a Consultation
                    </a>
                </div>
            </div>
        </div>
        <a href="#highlights" class="aka-scroll-indicator" aria-label="Scroll to highlights">
            <span>Scroll</span>
            <span class="line"></span>
        </a>
    </section>

    <!-- SECTION 03: TRUST & EXPERTISE HIGHLIGHTS -->
    <section class="aka-stats-band aka-stats-band--grid aka-sec-bg-img" id="highlights" aria-label="Firm Highlights">
        <div class="aka-sec-pattern" style="background-image: url('{{ asset('assets/images/01_pattern.png') }}');" aria-hidden="true"></div>
        <div class="aka-container" style="position: relative; z-index: 1;">
            <div class="aka-stats-grid">
                <div class="aka-stat-item aka-anim-stat">
                    <div class="aka-stat-icon"><i class="flaticon-sheriff"></i></div>
                    <div class="aka-stat-number"><span data-count="22">22</span><span class="accent">+</span></div>
                    <div class="aka-stat-label">Years of Legal Experience</div>
                    <div class="aka-stat-sub">Serving clients since 1999</div>
                </div>
                <div class="aka-stat-item aka-anim-stat">
                    <div class="aka-stat-icon"><i class="flaticon-books"></i></div>
                    <div class="aka-stat-number"><span data-count="14">14</span></div>
                    <div class="aka-stat-label">Practice Areas</div>
                    <div class="aka-stat-sub">Comprehensive legal specialties</div>
                </div>
                <div class="aka-stat-item aka-anim-stat">
                    <div class="aka-stat-icon"><i class="flaticon-lawyer"></i></div>
                    <div class="aka-stat-number"><span data-count="1500">1,500</span><span class="accent">+</span></div>
                    <div class="aka-stat-label">Trusted Clients</div>
                    <div class="aka-stat-sub">Individuals &amp; corporate entities</div>
                </div>
                <div class="aka-stat-item aka-anim-stat">
                    <div class="aka-stat-icon"><i class="flaticon-gavel"></i></div>
                    <div class="aka-stat-number"><span data-count="1000">1,000</span><span class="accent">+</span></div>
                    <div class="aka-stat-label">Solved Cases</div>
                    <div class="aka-stat-sub">Dedicated courtroom representation</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 04: ABOUT THE FIRM -->
    <section class="aka-section aka-section--about-art aka-sec-bg-img" id="about-firm">
        <div class="aka-sec-bg-layer aka-sec-bg-layer--light" style="background-image: url('{{ asset('assets/images/history/01_history.jpg') }}');" aria-hidden="true"></div>
        <div class="aka-gold-orbit" aria-hidden="true"></div>
        <div class="aka-deco-letterform" aria-hidden="true">AKA</div>

        <div class="aka-container" style="position: relative; z-index: 1;">
            <div class="aka-about-grid">
                <div class="aka-image-frame aka-about-photo-wrap">
                    <div class="aka-image-frame-inner">
                        <img src="{{ asset('assets/images/about/01_about.jpg') }}" alt="Anand Kashyap & Associates Law Chambers">
                    </div>
                    <div class="aka-legacy-badge">
                        <strong>Est. 1999</strong>
                        <span>Meerut Chambers</span>
                    </div>
                </div>

                <div class="aka-anim-from-right">
                    <div class="aka-eyebrow">About Our Firm</div>
                    <h2 class="aka-section-title">Every Person Has a Right to Get Justice.</h2>
                    <p class="aka-lead" style="margin-bottom: 18px;">
                        Anand Kashyap &amp; Associates is a Meerut-based Indian law firm providing legal services across nearly every legal specialty to Indian and international clients.
                    </p>
                    <p style="margin-bottom: 14px;">
                        Starting in 1999 as a primary litigation practice by Adv. Anand Kashyap (B.Com, L.L.B, L.L.M, PGDBA), the firm steadily expanded its counsel and capabilities. Today, Anand Kashyap &amp; Associates stands among the leading law firms in Meerut, distinguished by the rigor of its legal advice and courtroom advocacy.
                    </p>
                    <p style="margin-bottom: 22px;">
                        We remain dedicated to delivering clear, reliable, and practical legal solutions tailored to help our clients protect their rights and achieve their objectives.
                    </p>

                    <div class="aka-founder-strip">
                        <img src="{{ asset('assets/images/about/04_about.jpg') }}" alt="Adv. Anand Kashyap">
                        <div>
                            <div style="font-family: var(--font-serif); font-weight: 700; color: var(--aka-navy); font-size: 1.05rem;">Adv. Anand Kashyap</div>
                            <div style="font-size: 0.78rem; color: var(--aka-gold-dark); font-weight: 600; letter-spacing: 0.04em;">B.Com, L.L.B, L.L.M, PGDBA &middot; Founder</div>
                        </div>
                    </div>

                    <div class="aka-pillars-grid">
                        <div class="aka-pillar-item">
                            <i class="fas fa-landmark"></i>
                            <span>Proven Experience</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-balance-scale"></i>
                            <span>Unwavering Integrity</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-award"></i>
                            <span>Professional Excellence</span>
                        </div>
                        <div class="aka-pillar-item">
                            <i class="fas fa-user-shield"></i>
                            <span>Client-Centric Approach</span>
                        </div>
                    </div>

                    <a href="{{ route('public.about') }}" class="aka-btn aka-btn--navy">
                        Read Our Story <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 05: PRACTICE AREAS / LEGAL EXPERTISE (DEEP NAVY ASYMMETRIC SHOWCASE) -->
    <section class="aka-section aka-section--practice-navy aka-sec-bg-img" id="practice-areas">
        <div class="aka-sec-bg-layer" style="background-image: url('{{ asset('assets/images/header/08_header.jpg') }}');" aria-hidden="true"></div>
        <div class="aka-container" style="position: relative; z-index: 2;">
            <div class="aka-section-header-row aka-reveal">
                <x-public.section-heading
                    eyebrow="Areas of Practice"
                    title="Focused Legal Representation Across Core Disciplines"
                    lead="Explore our primary practice areas across litigation, corporate governance, regulatory compliance, and personal legal matters."
                    :light="true"
                    style="margin-bottom: 0;"
                />
                <a href="{{ route('public.expertise') }}" class="aka-btn aka-btn--gold">
                    View All 14 Practice Areas <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Category Filter -->
            <div class="aka-filter-bar aka-reveal" data-filter-group="#home-practice-grid .aka-practice-card" role="tablist" aria-label="Filter practice areas">
                <button type="button" class="aka-filter-btn is-active" data-filter="all">All Disciplines</button>
                <button type="button" class="aka-filter-btn" data-filter="litigation">Litigation</button>
                <button type="button" class="aka-filter-btn" data-filter="corporate">Corporate &amp; Finance</button>
                <button type="button" class="aka-filter-btn" data-filter="personal">Family &amp; Property</button>
            </div>

            <div class="aka-practice-showcase" id="home-practice-grid">
                <x-public.practice-card
                    num="01"
                    icon="flaticon-criminal"
                    title="Criminal Law"
                    desc="Comprehensive criminal defense and fair trial representation, covering fact investigation, bail proceedings, and trial advocacy before courts."
                    category="litigation"
                    :featured="true"
                />
                <x-public.practice-card
                    num="02"
                    icon="flaticon-portfolio"
                    title="Corporate Law"
                    desc="Counsel governing commercial entities, corporate transactions, regulatory compliance, and business advisory."
                    category="corporate"
                />
                <x-public.practice-card
                    num="03"
                    icon="flaticon-folder"
                    title="Civil Law"
                    desc="Representation in civil disputes, contractual claims, property rights, and private party litigation."
                    category="litigation"
                />
                <x-public.practice-card
                    num="04"
                    icon="flaticon-lawyer-1"
                    title="Family Law"
                    desc="Sensitive and structured legal assistance in matters relating to marriage, divorce, custody, and family settlements."
                    category="personal"
                />
                <x-public.practice-card
                    num="05"
                    icon="flaticon-home"
                    title="Banking & Finance Laws"
                    desc="Advisory and litigation covering financial transactions, lending regulations, and investment instruments."
                    category="corporate"
                />
                <x-public.practice-card
                    num="06"
                    icon="flaticon-law-book"
                    title="Intellectual Property Law"
                    desc="Protection and enforcement of rights for creators and businesses covering trademarks, copyrights, and innovations."
                    category="corporate"
                />
                <x-public.practice-card
                    num="07"
                    icon="flaticon-home"
                    title="Real Estate Law"
                    desc="Legal scrutiny for land transfers, leasing, rent agreements, buying, and selling of immovable property."
                    category="personal"
                />
            </div>
        </div>
    </section>

    <!-- SECTION 06: WHY CHOOSE OUR FIRM (INTERACTIVE FEATURE TABS) -->
    <section class="aka-section aka-section--why-charcoal aka-sec-bg-img" id="why-choose-us">
        <div class="aka-why-bg-art" aria-hidden="true"></div>
        <div class="aka-container" style="position: relative; z-index: 2;">
            <x-public.section-heading
                eyebrow="Why Choose Us"
                title="A Standard of Counsel Built on Discipline & Trust"
                lead="Select any pillar below to explore how Anand Kashyap & Associates approaches client representation."
                :light="true"
                :center="true"
            />

            @php
                $whyTabs = [
                    [
                        'id' => 'tab-expertise',
                        'icon' => 'fas fa-gavel',
                        'title' => 'Professional Expertise',
                        'desc' => 'With over 22 years of active practice since 1999, our chambers bring seasoned courtroom advocacy and multidisciplinary legal knowledge across 14 specialized areas of law.',
                    ],
                    [
                        'id' => 'tab-client',
                        'icon' => 'fas fa-user-check',
                        'title' => 'Client-Focused Approach',
                        'desc' => 'Every legal matter is personal or business-critical. We listen carefully to your circumstances and tailor our representation around your specific objectives and rights.',
                    ],
                    [
                        'id' => 'tab-strategy',
                        'icon' => 'fas fa-chess-knight',
                        'title' => 'Legal Strategy',
                        'desc' => 'We emphasize thorough factual research, statutory analysis, and disciplined procedural planning before stepping into any negotiation or courtroom.',
                    ],
                    [
                        'id' => 'tab-confidentiality',
                        'icon' => 'fas fa-user-lock',
                        'title' => 'Confidentiality',
                        'desc' => 'Client trust depends on absolute discretion. All consultations, documents, and case communications are safeguarded under strict professional confidentiality.',
                    ],
                    [
                        'id' => 'tab-communication',
                        'icon' => 'fas fa-comments',
                        'title' => 'Transparent Communication',
                        'desc' => 'We provide clear, candid assessments of legal options and keep registered clients informed through direct updates and our online Client Portal.',
                    ],
                    [
                        'id' => 'tab-support',
                        'icon' => 'fas fa-hands-helping',
                        'title' => 'Dedicated Support',
                        'desc' => 'From initial consultation and documentation to hearings and post-order follow-through, our advocates and support staff stand beside you at every stage.',
                    ],
                ];
            @endphp

            <div class="aka-why-tabs-layout aka-reveal">
                <div class="aka-why-tab-list" role="tablist" aria-label="Firm Strengths">
                    @foreach($whyTabs as $index => $tab)
                        <button type="button"
                            class="aka-why-tab-btn {{ $index === 0 ? 'is-active' : '' }}"
                            data-tab="{{ $tab['id'] }}"
                            role="tab"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                            <span class="left">
                                <i class="{{ $tab['icon'] }} icon"></i>
                                <span>{{ $tab['title'] }}</span>
                            </span>
                            <i class="fas fa-chevron-right" style="font-size: 0.78rem; opacity: 0.65;"></i>
                        </button>
                    @endforeach
                </div>

                <div class="aka-why-detail-box">
                    @foreach($whyTabs as $index => $tab)
                        <div class="aka-why-tab-panel {{ $index === 0 ? 'is-active' : '' }}" id="{{ $tab['id'] }}" role="tabpanel">
                            <div class="aka-eyebrow aka-eyebrow--light">Core Pillar 0{{ $index + 1 }}</div>
                            <h3>{{ $tab['title'] }}</h3>
                            <p>{{ $tab['desc'] }}</p>
                            <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold aka-btn--sm">
                                Schedule a Consultation <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 07: OUR LEGAL TEAM -->
    <section class="aka-section aka-section--team-ivory aka-sec-bg-img" id="legal-team">
        <div class="aka-sec-pattern" style="background-image: url('{{ asset('assets/images/01_pattern.png') }}');" aria-hidden="true"></div>
        <div class="aka-container" style="position: relative; z-index: 1;">
            <div class="aka-section-header-row aka-reveal">
                <x-public.section-heading
                    eyebrow="Our Legal Team"
                    title="Dedicated Advocates & Legal Consultants"
                    lead="Click any profile to view academic credentials and chamber role."
                    style="margin-bottom: 0;"
                />
                <a href="{{ route('public.team') }}" class="aka-btn aka-btn--outline-navy">
                    View Full Team (16 Advocates) <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="aka-team-grid">
                <x-public.team-card
                    name="Adv. Anand Kashyap"
                    role="Founder & Managing Advocate"
                    creds="B.Com, L.L.B, L.L.M, PGDBA"
                    img="Image-19.jpg"
                    bio="Founder of Anand Kashyap & Associates (established in 1999 in Meerut), leading the firm's litigation and corporate advisory practice with over 22 years of legal experience."
                />
                <x-public.team-card
                    name="Adv. Subhi Subhani"
                    role="Advocate"
                    creds="B.A, L.L.B, L.L.M, NET, PhD"
                    img="Image-16.jpg"
                />
                <x-public.team-card
                    name="Adv. Manoj Gupta"
                    role="Advocate"
                    creds="B.Com, M.Com, L.L.B, I.T.I"
                    img="Image-2.jpg"
                />
                <x-public.team-card
                    name="Adv. Mohit Mehta"
                    role="Advocate"
                    creds="B.A, L.L.B, L.L.M"
                    img="Image-4.jpg"
                />
            </div>
        </div>
    </section>

    <!-- SECTION 08: OUR LEGAL APPROACH / 5-STEP INTERACTIVE TIMELINE -->
    <section class="aka-section aka-section--timeline aka-sec-bg-img" id="approach">
        <canvas id="aka-approach-canvas" class="aka-approach-canvas" aria-hidden="true"></canvas>
        <div class="aka-container" style="position: relative; z-index: 2;">
            <x-public.section-heading
                eyebrow="Our Legal Approach"
                title="A Structured Process From Consultation to Resolution"
                lead="Click any stage to highlight how our chambers guide each legal matter."
                :light="true"
                :center="true"
            />

            <div class="aka-timeline-track">
                <div class="aka-timeline-line" aria-hidden="true"></div>

                <div class="aka-timeline-step is-active aka-reveal">
                    <div class="aka-timeline-badge">01</div>
                    <div>
                        <h3>Understand Your Requirements</h3>
                        <p>Listening closely to the facts, reviewing notices or records, and clarifying your legal goals.</p>
                    </div>
                </div>
                <div class="aka-timeline-step aka-reveal">
                    <div class="aka-timeline-badge">02</div>
                    <div>
                        <h3>Legal Assessment</h3>
                        <p>Evaluating applicable statutes, evidentiary strength, jurisdiction, and procedural timelines.</p>
                    </div>
                </div>
                <div class="aka-timeline-step aka-reveal">
                    <div class="aka-timeline-badge">03</div>
                    <div>
                        <h3>Strategic Planning</h3>
                        <p>Structuring pleadings, legal notices, commercial agreements, or defense strategy.</p>
                    </div>
                </div>
                <div class="aka-timeline-step aka-reveal">
                    <div class="aka-timeline-badge">04</div>
                    <div>
                        <h3>Professional Representation</h3>
                        <p>Diligent advocacy before courts, tribunals, and regulatory authorities.</p>
                    </div>
                </div>
                <div class="aka-timeline-step aka-reveal">
                    <div class="aka-timeline-badge">05</div>
                    <div>
                        <h3>Continued Legal Support</h3>
                        <p>Timely hearing updates, compliance follow-through, and ongoing advisory via our Client Portal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 09: LEGAL INSIGHTS & KNOWLEDGE HUB -->
    <section class="aka-section aka-section--bg" id="insights" style="position: relative; overflow: hidden;">
        <div class="aka-insights-watermark" aria-hidden="true">LEGAL INSIGHTS</div>
        <div class="aka-container" style="position: relative; z-index: 1;">
            <div class="aka-section-header-row aka-reveal">
                <x-public.section-heading
                    eyebrow="Knowledge Hub"
                    title="Practice Guides & Legal Resources"
                    lead="Informational overviews across our core practice disciplines to help clients understand key legal processes."
                    style="margin-bottom: 0;"
                />
                <a href="{{ route('public.expertise') }}" class="aka-btn aka-btn--outline-navy">
                    All Practice Areas <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="aka-filter-bar aka-filter-bar--light aka-reveal" data-filter-group="#insights-grid .aka-insight-card">
                <button type="button" class="aka-filter-btn is-active" data-filter="all">All Guides</button>
                <button type="button" class="aka-filter-btn" data-filter="litigation">Litigation</button>
                <button type="button" class="aka-filter-btn" data-filter="corporate">Corporate</button>
                <button type="button" class="aka-filter-btn" data-filter="property">Property</button>
            </div>

            <div class="aka-insights-grid" id="insights-grid">
                <article class="aka-insight-card aka-reveal" data-category="litigation">
                    <div class="aka-insight-img">
                        <span class="aka-insight-pill">Litigation</span>
                        <img src="{{ asset('assets/images/header/12_header.jpg') }}" alt="Criminal Defense and Fair Trial Rights" loading="lazy">
                    </div>
                    <div class="aka-insight-body">
                        <div class="aka-insight-meta">
                            <span>Criminal Law</span>
                            <span>&middot;</span>
                            <span>Practice Guide</span>
                        </div>
                        <h3>Understanding Fair Trial Protections &amp; Fact Investigation</h3>
                        <p>How structured factual investigation, timely bail advocacy, and procedural diligence protect the rights of individuals facing criminal proceedings.</p>
                        <a href="{{ route('public.expertise') }}" class="aka-card-link">
                            Read Practice Overview <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="aka-insight-card aka-reveal" data-category="corporate">
                    <div class="aka-insight-img">
                        <span class="aka-insight-pill">Corporate</span>
                        <img src="{{ asset('assets/images/header/11_header.jpg') }}" alt="Corporate and Commercial Governance" loading="lazy">
                    </div>
                    <div class="aka-insight-body">
                        <div class="aka-insight-meta">
                            <span>Corporate Law</span>
                            <span>&middot;</span>
                            <span>Advisory</span>
                        </div>
                        <h3>Commercial Compliance, Contracts &amp; Regulatory Risk</h3>
                        <p>Key legal considerations for commercial entities navigating business agreements, labour compliance, taxation, and corporate governance in India.</p>
                        <a href="{{ route('public.expertise') }}" class="aka-card-link">
                            Read Practice Overview <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="aka-insight-card aka-reveal" data-category="property">
                    <div class="aka-insight-img">
                        <span class="aka-insight-pill">Property</span>
                        <img src="{{ asset('assets/images/history/01_history.jpg') }}" alt="Real Estate and Civil Property Matters" loading="lazy">
                    </div>
                    <div class="aka-insight-body">
                        <div class="aka-insight-meta">
                            <span>Real Estate &amp; Civil</span>
                            <span>&middot;</span>
                            <span>Due Diligence</span>
                        </div>
                        <h3>Property Transfers, Title Verification &amp; Civil Remedies</h3>
                        <p>Why thorough legal scrutiny of land transfers, lease agreements, and civil rights is essential before executing property transactions.</p>
                        <a href="{{ route('public.expertise') }}" class="aka-card-link">
                            Read Practice Overview <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 10: CLIENT COMMITMENT & STANDARDS CAROUSEL -->
    <section class="aka-section aka-section--standards-navy aka-sec-bg-img" id="client-standards">
        <div class="aka-sec-bg-layer" style="background-image: url('{{ asset('assets/images/header/10_header.jpg') }}');" aria-hidden="true"></div>
        <div class="aka-quote-watermark" aria-hidden="true">&ldquo;</div>
        <div class="aka-container" style="position: relative; z-index: 2;">
            <x-public.section-heading
                eyebrow="Client Commitment"
                title="Our Standards of Practice & Client Care"
                lead="In accordance with Bar Council of India rules, we do not publish solicited testimonials; instead, we uphold clear service commitments."
                :light="true"
                :center="true"
            />

            <div id="aka-standards-carousel">
                <div class="aka-carousel-slide is-active">
                    <div class="aka-carousel-card">
                        <div class="aka-standard-quote"><i class="fas fa-user-lock"></i></div>
                        <h3>Strict Client Confidentiality</h3>
                        <p>Every consultation, document, and case detail shared with our chambers is handled with strict professional discretion and attorney-client confidentiality.</p>
                        <div class="aka-standard-footer" style="color: var(--aka-gold);">Ethical Practice &amp; Discretion</div>
                    </div>
                </div>

                <div class="aka-carousel-slide">
                    <div class="aka-carousel-card">
                        <div class="aka-standard-quote"><i class="fas fa-laptop-house"></i></div>
                        <h3>Dedicated Online Client Portal</h3>
                        <p>Registered clients can securely sign in to our Client Portal to review case summaries, hearing dates, assigned tasks, and fee records anytime.</p>
                        <div class="aka-standard-footer">
                            <a href="{{ route('client.login') }}" class="aka-btn aka-btn--gold aka-btn--sm">Access Client Login</a>
                        </div>
                    </div>
                </div>

                <div class="aka-carousel-slide">
                    <div class="aka-carousel-card">
                        <div class="aka-standard-quote"><i class="fas fa-clock"></i></div>
                        <h3>Time-Bound Deliverables &amp; Clarity</h3>
                        <p>We are committed to providing clear, concise, and practical legal advice with structured timelines and transparent communication throughout your case.</p>
                        <div class="aka-standard-footer" style="color: var(--aka-gold);">Meerut Chambers &middot; Since 1999</div>
                    </div>
                </div>

                <div class="aka-carousel-controls">
                    <button type="button" class="aka-carousel-btn" data-carousel-prev aria-label="Previous standard">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <div class="aka-carousel-dots">
                        <button type="button" class="aka-carousel-dot is-active" aria-label="Slide 1"></button>
                        <button type="button" class="aka-carousel-dot" aria-label="Slide 2"></button>
                        <button type="button" class="aka-carousel-dot" aria-label="Slide 3"></button>
                    </div>
                    <button type="button" class="aka-carousel-btn" data-carousel-next aria-label="Next standard">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 11: FREQUENTLY ASKED QUESTIONS -->
    <section class="aka-section aka-section--white aka-sec-bg-img" id="faq">
        <div class="aka-sec-pattern" style="background-image: url('{{ asset('assets/images/01_pattern.png') }}');" aria-hidden="true"></div>
        <div class="aka-container" style="position: relative; z-index: 1;">
            <div class="aka-faq-layout">
                <div class="aka-anim-from-left">
                    <div class="aka-eyebrow">Frequently Asked Questions</div>
                    <h2 class="aka-section-title">Clarity Before Your Consultation</h2>
                    <p class="aka-lead" style="margin-bottom: 24px;">
                        Answers to common questions about scheduling an appointment, preparing your case documents, and working with our legal team in Meerut.
                    </p>
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--navy">
                        Ask a Question <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="aka-faq-list aka-anim-from-right">
                    <div class="aka-faq-item is-open">
                        <button type="button" class="aka-faq-trigger" aria-expanded="true">
                            <span>How can I schedule a legal consultation?</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="aka-faq-panel">
                            <div class="aka-faq-panel-inner">
                                You can request a consultation by submitting the inquiry form on our Contact Us page, or by calling our chambers directly at +0121-433-7110 or +91 941-144-5070 during office hours.
                            </div>
                        </div>
                    </div>

                    <div class="aka-faq-item">
                        <button type="button" class="aka-faq-trigger" aria-expanded="false">
                            <span>What information should I bring to a consultation?</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="aka-faq-panel">
                            <div class="aka-faq-panel-inner">
                                Please bring copies of any relevant notices, agreements, court orders, FIRs or pleadings, identity proof, and a brief chronological summary of events so our advocates can evaluate your matter accurately.
                            </div>
                        </div>
                    </div>

                    <div class="aka-faq-item">
                        <button type="button" class="aka-faq-trigger" aria-expanded="false">
                            <span>Which legal services does the firm provide?</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="aka-faq-panel">
                            <div class="aka-faq-panel-inner">
                                Anand Kashyap &amp; Associates practices across 14 areas of law, including Criminal Law, Corporate Law, Civil Law, Family Law, Real Estate Law, Banking &amp; Finance, Intellectual Property, Employment/Labour, Taxation, Environmental Law, Personal Injury, Media &amp; Entertainment, International Law, and Foreign Direct Investment.
                            </div>
                        </div>
                    </div>

                    <div class="aka-faq-item">
                        <button type="button" class="aka-faq-trigger" aria-expanded="false">
                            <span>How can I contact the legal team?</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="aka-faq-panel">
                            <div class="aka-faq-panel-inner">
                                Our chambers are located at Chamber No. FF-21 &amp; 22, Mahatma Gandhi Building, Collectorate Meerut, Uttar Pradesh 250001. You may also reach us via email at anandkashyap_corporatelawyer@yahoo.com or akshyaps@gmail.com.
                            </div>
                        </div>
                    </div>

                    <div class="aka-faq-item">
                        <button type="button" class="aka-faq-trigger" aria-expanded="false">
                            <span>How does the consultation process work?</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="aka-faq-panel">
                            <div class="aka-faq-panel-inner">
                                During your initial consultation, an advocate reviews the facts and documents of your matter, explains the applicable legal position and procedural options, and outlines the next steps before any formal engagement begins.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 12: PREMIUM CONSULTATION CTA -->
    <section class="aka-cta-band aka-cta-band--cinematic">
        <video class="aka-hero-video" autoplay muted loop playsinline preload="none" poster="{{ asset('assets/images/contact/01_contact.jpg') }}" aria-hidden="true">
            <source src="{{ asset('assets/video/hero-bg.mp4') }}" type="video/mp4">
        </video>
        <div class="aka-container">
            <div class="aka-cta-inner aka-reveal">
                <div class="aka-eyebrow aka-eyebrow--light" style="justify-content: center;">Confidential Legal Consultation</div>
                <h2>Your Legal Matters Deserve Experienced Attention.</h2>
                <p>
                    Connect with Anand Kashyap &amp; Associates to discuss your legal requirements and explore professional legal assistance.
                </p>
                <div class="aka-cta-actions">
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold">
                        Request a Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="tel:+919411445070" class="aka-btn aka-btn--outline-light">
                        <i class="fas fa-phone-alt"></i> Contact Our Team
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
