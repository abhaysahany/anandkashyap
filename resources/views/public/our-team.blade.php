@extends('layouts.public')

@section('title', 'Our Team | Anand Kashyap & Associates')

@section('content')
    <!-- Page Hero -->
    <section class="aka-page-hero" style="background-image: url('{{ asset('assets/images/header/066-header.jpg') }}');">
        <div class="aka-page-hero-overlay"></div>
        <div class="aka-container">
            <div class="aka-page-hero-inner aka-reveal">
                <div class="aka-breadcrumb">
                    <a href="{{ route('public.home') }}">Home</a>
                    <span>/</span>
                    <span>Our Team</span>
                </div>
                <h1>Meet Our Legal Team</h1>
                <p>Anand Kashyap &amp; Associates is a team of professional advocates and legal consultants across diverse specialties of law.</p>
            </div>
        </div>
    </section>

    @php
        $advocates = [
            ['name' => 'Adv. Anand Kashyap', 'role' => 'Founder & Managing Advocate', 'creds' => 'B.Com, L.L.B, L.L.M, PGDBA', 'img' => 'Image-19.jpg', 'bio' => 'Founder of Anand Kashyap & Associates (established in 1999 in Meerut), leading the firm\'s litigation and corporate advisory practice with over 22 years of legal experience.'],
            ['name' => 'Adv. Subhi Subhani', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M, NET, PhD', 'img' => 'Image-16.jpg'],
            ['name' => 'Adv. Manoj Gupta', 'role' => 'Advocate', 'creds' => 'B.Com, M.Com, L.L.B, I.T.I', 'img' => 'Image-2.jpg'],
            ['name' => 'Adv. Mohit Mehta', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M', 'img' => 'Image-4.jpg'],
            ['name' => 'Adv. Karun Sagar', 'role' => 'Advocate', 'creds' => 'B.A, M.A, L.L.B', 'img' => 'Image-8.jpg'],
            ['name' => 'Adv. Nitin Kumar', 'role' => 'Advocate', 'creds' => 'B.Com, L.L.B, M.B.A', 'img' => 'Image-17.jpg'],
            ['name' => 'Adv. Mohit Sharma', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B', 'img' => 'Image-14.jpg'],
            ['name' => 'Adv. Shubham Tyagi', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M', 'img' => 'Image-18.jpg'],
            ['name' => 'Adv. Monika Diwakar', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M, PhD', 'img' => 'Image-13.jpg'],
            ['name' => 'Adv. Ankit Premi', 'role' => 'Advocate', 'creds' => 'B.Com, L.L.B', 'img' => 'Image-3.jpg'],
            ['name' => 'Adv. Ashish Kehrana', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B', 'img' => 'Image-12.jpg'],
            ['name' => 'Adv. Ankush Tyagi', 'role' => 'Advocate', 'creds' => 'B.C.A, L.L.B', 'img' => 'Image-7.jpg'],
            ['name' => 'Adv. Avdhesh Kumar Rana', 'role' => 'Advocate', 'creds' => 'B.A, B.Com, M.B.A, L.L.B', 'img' => 'Image-1.jpg'],
            ['name' => 'Adv. Ashish Shanker', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B', 'img' => 'Image-5.jpg'],
            ['name' => 'Adv. Abhishek Panwar', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M', 'img' => 'Image-6.jpg'],
            ['name' => 'Adv. Yogesh Kashyap', 'role' => 'Advocate', 'creds' => 'B.A, L.L.B, L.L.M', 'img' => 'Image-9.jpg'],
        ];

        $supportStaff = [
            ['name' => 'Ram Kumar Bhati', 'role' => 'Office Assistant', 'img' => 'Image-15.jpg'],
            ['name' => 'Ankur Sahany', 'role' => 'Office Assistant', 'img' => 'Image-10.jpg'],
            ['name' => 'Anuj Kaushik', 'role' => 'Office Assistant', 'img' => 'Image-11.jpg'],
        ];
    @endphp

    <!-- Advocates Grid -->
    <section class="aka-section aka-section--team-ivory">
        <div class="aka-container">
            <x-public.section-heading
                eyebrow="Advocates & Counsel"
                title="Our Legal Professionals"
                lead="Qualified advocates committed to thorough research, courtroom advocacy, and client service. Click any profile to view credentials."
            />

            <div class="aka-team-grid">
                @foreach($advocates as $member)
                    <x-public.team-card
                        :name="$member['name']"
                        :role="$member['role']"
                        :creds="$member['creds']"
                        :img="$member['img']"
                        :bio="$member['bio'] ?? null"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Support Staff -->
    <section class="aka-section aka-section--white">
        <div class="aka-container">
            <x-public.section-heading
                eyebrow="Chambers Administration"
                title="Support & Office Staff"
            />

            <div class="aka-team-grid">
                @foreach($supportStaff as $staff)
                    <x-public.team-card
                        :name="$staff['name']"
                        :role="$staff['role']"
                        :img="$staff['img']"
                        :bio="$staff['name'] . ' supports chamber administration and client coordination at Anand Kashyap & Associates in Meerut.'"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endsection
