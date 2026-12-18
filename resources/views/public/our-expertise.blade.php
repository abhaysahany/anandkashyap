@extends('layouts.public')

@section('title', 'Practice Areas | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Practice Areas</span>
                </div>
                <h1>Our Expertise</h1>
                <p>All of our team members are specialized in specific areas of law to provide dependable legal solutions and representation.</p>
            </div>
        </div>
    </section>

    @php
        $practiceAreas = [
            ['icon' => 'flaticon-criminal', 'title' => 'Criminal Law', 'cat' => 'litigation', 'featured' => true, 'desc' => 'The body of law that defines criminal offences, regulates apprehension, charges, and trial representation of the accused.'],
            ['icon' => 'flaticon-portfolio', 'title' => 'Corporate Law', 'cat' => 'corporate', 'desc' => 'Corporate law governing commercial matters, regulation of commercial entities, governance, and business transactions.'],
            ['icon' => 'flaticon-lawyer-1', 'title' => 'Family Law', 'cat' => 'personal', 'desc' => 'The body of law relating to family relationships, including marriage, divorce, and parental rights.'],
            ['icon' => 'flaticon-folder', 'title' => 'Civil Law', 'cat' => 'litigation', 'desc' => 'Civil law dealing with disputes and injuries to individuals or private parties, such as contractual and property claims.'],
            ['icon' => 'flaticon-globe', 'title' => 'International Law', 'cat' => 'corporate', 'desc' => 'Rules, principles, norms, and standards governing cross-border relations and international legal dealings.'],
            ['icon' => 'flaticon-home', 'title' => 'Real Estate Law', 'cat' => 'personal', 'desc' => 'Legalities of land transfer, leasing, rent agreements, buying, and selling of immovable property.'],
            ['icon' => 'flaticon-act', 'title' => 'Media & Entertainment Law', 'cat' => 'corporate', 'desc' => 'Legal services for the entertainment and media industry, intersecting closely with intellectual property rights.'],
            ['icon' => 'flaticon-witness', 'title' => 'Personal Injury', 'cat' => 'litigation', 'desc' => 'Legal claims arising from physical injury or mental anguish caused by the actions or negligence of another party.'],
            ['icon' => 'flaticon-siren', 'title' => 'Environmental Law', 'cat' => 'regulatory', 'desc' => 'Laws, regulations, and agreements governing environmental compliance and human interaction with the environment.'],
            ['icon' => 'flaticon-law-book', 'title' => 'Intellectual Property Law', 'cat' => 'corporate', 'desc' => 'Laws protecting and enforcing the rights of creators and owners of inventions, writings, designs, and creative works.'],
            ['icon' => 'flaticon-student', 'title' => 'Employment / Labour Laws', 'cat' => 'regulatory', 'desc' => 'Laws mediating the relationship between workers, employing entities, trade unions, and government authorities.'],
            ['icon' => 'flaticon-money-bag', 'title' => 'Taxation Laws', 'cat' => 'regulatory', 'desc' => 'Statutory rules governing tax obligations, assessments, compliance, and representation before tax authorities.'],
            ['icon' => 'flaticon-globe', 'title' => 'Foreign Direct Investment', 'cat' => 'corporate', 'desc' => 'Advisory on Foreign Direct Investment policy and regulatory frameworks for cross-border business ownership.'],
            ['icon' => 'flaticon-home', 'title' => 'Banking & Finance Laws', 'cat' => 'corporate', 'desc' => 'Statutes, policies, and regulations governing financial transactions, lending, securities, and investment matters.'],
        ];
    @endphp

    <section class="aka-section aka-section--practice-navy">
        <div class="aka-container" style="position: relative; z-index: 2;">
            <x-public.section-heading
                eyebrow="14 Practice Areas"
                title="What We Cover"
                lead="Filter by category or explore our full range of legal specializations."
                :light="true"
            />

            <div class="aka-filter-bar aka-reveal" data-filter-group="#expertise-grid .aka-practice-card">
                <button type="button" class="aka-filter-btn is-active" data-filter="all">All (14)</button>
                <button type="button" class="aka-filter-btn" data-filter="litigation">Litigation</button>
                <button type="button" class="aka-filter-btn" data-filter="corporate">Corporate &amp; Finance</button>
                <button type="button" class="aka-filter-btn" data-filter="regulatory">Regulatory &amp; Tax</button>
                <button type="button" class="aka-filter-btn" data-filter="personal">Family &amp; Real Estate</button>
            </div>

            <div class="aka-practice-showcase" id="expertise-grid">
                @foreach($practiceAreas as $area)
                    <x-public.practice-card
                        :icon="$area['icon']"
                        :title="$area['title']"
                        :desc="$area['desc']"
                        :category="$area['cat']"
                        :featured="$area['featured'] ?? false"
                        :href="route('public.contact')"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="aka-cta-band aka-cta-band--cinematic" style="background-image: url('{{ asset('assets/images/contact/01_contact.jpg') }}');">
        <div class="aka-container">
            <div class="aka-cta-inner aka-reveal">
                <div class="aka-eyebrow aka-eyebrow--light" style="justify-content: center;">Legal Consultation</div>
                <h2>Discuss Your Legal Matter With Our Chambers</h2>
                <p>Reach out to schedule an appointment with an advocate experienced in your area of concern.</p>
                <div class="aka-cta-actions">
                    <a href="{{ route('public.contact') }}" class="aka-btn aka-btn--gold">
                        Schedule a Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
