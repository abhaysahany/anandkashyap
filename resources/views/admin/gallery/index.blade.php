@extends('layouts.admin')

@section('title', 'Gallery Images')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Website Management</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="header-title mb-3">Add New Image</h5>
                <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="gallery-title">Title *</label>
                        <input type="text" id="gallery-title" name="title" class="form-control" placeholder="Enter Image Title" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="gallery-image">Image (JPG/PNG/WEBP, max 2MB) *</label>
                        <input type="file" id="gallery-image" name="image" class="form-control @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                        <div id="gallery-image-error" class="text-danger small mt-1 {{ $errors->has('image') ? '' : 'd-none' }}">
                            @error('image'){{ $message }}@enderror
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="uil-upload me-1"></i> Upload Image
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h4 class="header-title mb-0">Gallery Images</h4>
                    <x-admin.per-page :per-page="$perPage" />
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($images as $img)
                                <tr>
                                    <td>{{ $images->firstItem() + $loop->index }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset('gallery_images/' . $img->image_name) }}" height="50" width="68" style="object-fit: cover; border-radius: 6px; border: 1px solid rgba(197, 161, 108, 0.4);" alt="{{ $img->title }}" loading="lazy">
                                    </td>
                                    <td class="fw-semibold">{{ $img->title }}</td>
                                    <td>
                                        <span class="badge {{ $img->status === 'Live' ? 'bg-success' : 'bg-secondary' }}">{{ $img->status }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <form method="POST" action="{{ route('admin.gallery.toggle', $img) }}">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm btn-info" type="submit">Toggle</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.gallery.destroy', $img) }}" onsubmit="return confirm('Delete this image?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No gallery images found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin.pagination-footer :paginator="$images" />
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const input = document.getElementById('gallery-image');
    const errorBox = document.getElementById('gallery-image-error');
    if (!input || !errorBox) {
        return;
    }

    const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    const allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

    input.addEventListener('change', function () {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
        input.classList.remove('is-invalid');

        const file = this.files && this.files[0];
        if (!file) {
            return;
        }

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const validExt = allowedExtensions.includes(ext);
        const validMime = !file.type || allowedMimeTypes.includes(file.type.toLowerCase());

        if (!validExt || !validMime) {
            this.value = '';
            input.classList.add('is-invalid');
            errorBox.textContent = 'Only JPG, JPEG, PNG, and WebP images are allowed.';
            errorBox.classList.remove('d-none');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            this.value = '';
            input.classList.add('is-invalid');
            errorBox.textContent = 'Image size must not exceed 2MB.';
            errorBox.classList.remove('d-none');
        }
    });
})();
</script>
@endpush
