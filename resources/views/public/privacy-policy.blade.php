@extends('layouts.public')

@section('title', 'Privacy Policy | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/07_header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Privacy Policy</span>
                </div>
                <h1>Privacy Policy</h1>
                <p>How Anand Kashyap &amp; Associates collects, protects, and handles visitor information.</p>
            </div>
        </div>
    </section>

    <section class="aka-section aka-section--bg">
        <div class="aka-container">
            <article class="aka-legal-doc aka-reveal">
                <h2>Overview</h2>
                <p>
                    The terms "We" / "Us" / "Our" / "Association" individually and collectively refer to <strong>Anand Kashyap &amp; Associates</strong> and the terms "You" / "Your" / "Yourself" refer to the users of this website.
                </p>
                <p>
                    This Privacy Policy is an electronic record under the Information Technology Act, 2000 and the Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011. By visiting this website, you agree to the practices described in this Privacy Policy.
                </p>

                <h2>Purpose of This Policy</h2>
                <p>
                    We respect your privacy and take the protection of personal information seriously. This policy describes how we collect, store, use, and protect information that may be submitted through our website.
                </p>

                <h2>Information Collected &amp; Usage</h2>
                <p>
                    When you submit an inquiry or register for client portal access, we may collect your name, mobile number, email address, and matter-related details you voluntarily provide. This information is used solely to respond to your inquiries, provide legal services, and maintain client records.
                </p>

                <h2>Cookies &amp; Server Logs</h2>
                <p>
                    Our web servers may collect limited technical information such as your IP address and browser session cookies necessary to operate the website and secure client sessions.
                </p>

                <h2>Information Sharing &amp; Security</h2>
                <p>
                    We do not sell or disclose personal information to third parties except when required by law, court order, or governmental authority, or as necessary to deliver requested legal services under strict confidentiality. All information is stored behind secured servers with restricted access.
                </p>

                <h2>Grievance Redressal</h2>
                <p>
                    Any concerns or complaints regarding this policy may be addressed to:<br>
                    <strong>Adv. Anand Kashyap</strong> — Anand Kashyap &amp; Associates<br>
                    Chamber No. FF-21 &amp; 22, Mahatma Gandhi Building, Collectorate Meerut, Meerut, Uttar Pradesh 250001<br>
                    Email: anandkashyap_corporatelawyer@yahoo.com | Phone: +91 935-842-1591
                </p>
            </article>
        </div>
    </section>
@endsection
