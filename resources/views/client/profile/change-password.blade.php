@extends('layouts.client')
@section('title', 'Change Password')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Change Password</h4></div></div></div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('client.password.update') }}" autocomplete="off">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label" for="current_password">Current Password *</label>
                <div class="aka-pwd-wrap">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        placeholder="Enter current password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="aka-pwd-toggle" data-target="current_password" aria-label="Show password" aria-pressed="false">
                        <i class="uil-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="new_password">New Password *</label>
                <div class="aka-pwd-wrap">
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        class="form-control @error('new_password') is-invalid @enderror"
                        placeholder="Minimum 6 characters"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="aka-pwd-toggle" data-target="new_password" aria-label="Show password" aria-pressed="false">
                        <i class="uil-eye"></i>
                    </button>
                </div>
                @error('new_password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="new_password_confirmation">Confirm New Password *</label>
                <div class="aka-pwd-wrap">
                    <input
                        type="password"
                        id="new_password_confirmation"
                        name="new_password_confirmation"
                        class="form-control @error('new_password_confirmation') is-invalid @enderror"
                        placeholder="Re-enter new password"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="aka-pwd-toggle" data-target="new_password_confirmation" aria-label="Show password" aria-pressed="false">
                        <i class="uil-eye"></i>
                    </button>
                </div>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Update Password</button>
    </form>
</div></div>
@endsection

@push('scripts')
<script>
(function () {
    document.querySelectorAll('.aka-pwd-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            if (!input) {
                return;
            }
            const show = input.getAttribute('type') === 'password';
            input.setAttribute('type', show ? 'text' : 'password');
            this.setAttribute('aria-pressed', show ? 'true' : 'false');
            this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            const icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('uil-eye', !show);
                icon.classList.toggle('uil-eye-slash', show);
            }
        });
    });
})();
</script>
@endpush
