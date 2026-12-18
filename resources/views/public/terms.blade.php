@extends('layouts.public')

@section('title', 'Terms & Conditions | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Terms &amp; Conditions</span>
                </div>
                <h1>Terms &amp; Conditions</h1>
                <p>Terms governing access to and use of the Anand Kashyap &amp; Associates website.</p>
            </div>
        </div>
    </section>

    <section class="aka-section aka-section--bg">
        <div class="aka-container">
            <article class="aka-legal-doc aka-reveal">
                <h2>General Terms</h2>
                <p>
                    By accessing this website of Anand Kashyap &amp; Associates, you acknowledge that the information provided is for general informational purposes only and does not constitute legal advice or establish an attorney-client relationship.
                </p>

                <h2>Bar Council of India Compliance</h2>
                <p>
                    As per the rules of the Bar Council of India, advocates and law firms are not permitted to solicit work or advertise. By continuing to use this website, you confirm that you are seeking information about Anand Kashyap &amp; Associates of your own accord and that no form of solicitation or personal communication has occurred.
                </p>

                <h2>Independent Legal Advice</h2>
                <p>
                    Any transmission, receipt, or use of information from this website does not create a lawyer-client relationship. Users facing specific legal issues should always seek independent legal advice from a qualified advocate.
                </p>
            </article>
        </div>
    </section>
@endsection
