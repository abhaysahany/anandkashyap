@props([
    'name',
    'role',
    'creds' => null,
    'img',
    'bio' => null,
])

<article class="aka-team-card aka-anim-zoom-settle"
    data-team-name="{{ $name }}"
    data-team-role="{{ $role }}"
    data-team-creds="{{ $creds }}"
    data-team-img="{{ asset('assets/images/advisors/' . $img) }}"
    data-team-bio="{{ $bio ?? ($name . ' serves with Anand Kashyap & Associates in Meerut, providing dedicated legal counsel and representation.') }}">
    <div class="aka-team-photo">
        <img src="{{ asset('assets/images/advisors/' . $img) }}" alt="{{ $name }}" loading="lazy">
        <div class="aka-team-frame"></div>
        <button type="button" class="aka-team-profile-btn" aria-label="View profile of {{ $name }}">
            <span>View Profile</span>
            <i class="fas fa-arrow-up-right-from-square"></i>
        </button>
    </div>
    <div class="aka-team-body">
        <div class="aka-team-role">{{ $role }}</div>
        <h3>{{ $name }}</h3>
        @if($creds)
            <p class="aka-team-creds">{{ $creds }}</p>
        @endif
    </div>
</article>
