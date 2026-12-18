@extends('layouts.admin')

@section('title', 'Add New Client')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Client Details</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary btn-sm">
                    <i class="uil-users-alt me-1"></i> All Clients
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="pb-3 mb-4" style="border-bottom: 1px solid var(--aka-border);">
            <h4 class="header-title mb-1">Add Client Details</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                A 6-digit login password is generated automatically and sent to the client's mobile by SMS.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.clients.store') }}" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row">
                <!-- Left: Client Information -->
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label" for="name">Client Name *</label>
                        <div class="row g-2">
                            <div class="col-4 col-md-3">
                                <select name="name_prefix" class="form-select" required>
                                    @foreach(['Mr.', 'Ms.', 'Mrs.'] as $prefix)
                                        <option value="{{ $prefix }}" {{ old('name_prefix', 'Mr.') === $prefix ? 'selected' : '' }}>{{ $prefix }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-8 col-md-9">
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter Client Name" value="{{ old('name') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="relation_name">Father / Husband Name *</label>
                        <div class="row g-2">
                            <div class="col-4 col-md-3">
                                <select name="relation" id="relation" class="form-select" required>
                                    @foreach(['Father', 'Husband'] as $rel)
                                        <option value="{{ $rel }}" {{ old('relation', 'Father') === $rel ? 'selected' : '' }}>{{ $rel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-8 col-md-9">
                                <input type="text" id="relation_name" name="relation_name" class="form-control" placeholder="Enter Father Name" value="{{ old('relation_name') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter Client Email" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mobile">Mobile *</label>
                            <input type="text" id="mobile" name="mobile" class="form-control" placeholder="Enter 10-digit Client Mobile"
                                   value="{{ old('mobile') }}" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" minlength="10" required>
                            <div id="mobile-feedback" class="small mt-1"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3" placeholder="Enter Address">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Right: Client Photo -->
                <div class="col-lg-4">
                    <label class="form-label" for="image">Client Image</label>
                    <div class="p-3 text-center rounded" style="background: var(--aka-ivory); border: 1px dashed rgba(197, 161, 108, 0.6);">
                        <img id="image-preview" src="{{ asset('admin-assets/images/users/avatar-1.jpg') }}" alt="Client photo preview"
                             onerror="this.style.display='none'"
                             style="width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 3px solid var(--aka-gold); margin: 6px auto 14px; display: block; background: #fff;">
                        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted d-block mt-2">JPG, PNG, GIF or WEBP &middot; max 4 MB</small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 mt-2" style="border-top: 1px solid var(--aka-border);">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" id="submit-client" class="btn btn-primary">
                    <i class="uil-user-plus me-1"></i> Add Client
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // Live image preview
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    imageInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });

    // Placeholder follows Father / Husband selection
    const relation = document.getElementById('relation');
    const relationName = document.getElementById('relation_name');
    relation?.addEventListener('change', function () {
        relationName.placeholder = 'Enter ' + this.value + ' Name';
    });

    // Live duplicate mobile check (same as legacy mobile_search)
    const mobile = document.getElementById('mobile');
    const feedback = document.getElementById('mobile-feedback');
    const submitBtn = document.getElementById('submit-client');
    let timer = null;

    mobile?.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        clearTimeout(timer);
        feedback.textContent = '';
        feedback.className = 'small mt-1';
        submitBtn.disabled = false;

        if (this.value.length !== 10) return;

        const value = this.value;
        timer = setTimeout(function () {
            fetch('{{ route('admin.clients.check-mobile') }}?mobile=' + encodeURIComponent(value), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then((r) => r.json())
            .then((data) => {
                if (data.exists) {
                    feedback.textContent = data.message;
                    feedback.className = 'small mt-1 text-danger fw-semibold';
                    submitBtn.disabled = true;
                } else {
                    feedback.textContent = 'Mobile number is available.';
                    feedback.className = 'small mt-1 text-success';
                }
            })
            .catch(() => {});
        }, 300);
    });
})();
</script>
@endpush
