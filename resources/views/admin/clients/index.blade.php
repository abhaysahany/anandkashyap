@extends('layouts.admin')

@section('title', 'Clients')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Client Details</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm">
                    <i class="uil-user-plus me-1"></i> Add New Client
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="header-title mb-0">Clients Table</h4>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <form method="GET" class="d-flex align-items-center gap-2" style="min-width: min(100%, 360px);">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search name, mobile, email...">
                <button class="btn btn-secondary text-nowrap" type="submit">Search</button>
                @if($search !== '')
                    <a href="{{ route('admin.clients.index', (int) $perPage !== 10 ? ['per_page' => $perPage] : []) }}" class="btn btn-secondary text-nowrap">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Relation</th>
                        <th>Relation Name</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        @php
                            $imageFile = trim((string) $client->image);
                            $imagePath = ($imageFile !== '' && file_exists(public_path('assets/client_images/' . $imageFile)))
                                ? asset('assets/client_images/' . $imageFile)
                                : asset('assets/client_images/default-user.png');
                        @endphp
                        <tr>
                            <td>{{ $clients->firstItem() + $loop->index }}</td>
                            <td class="text-center">
                                <img
                                    src="{{ $imagePath }}"
                                    alt="{{ $client->name }}"
                                    width="48"
                                    height="48"
                                    style="object-fit: cover; border-radius: 6px; border: 1px solid rgba(197, 161, 108, 0.45);"
                                    loading="lazy"
                                >
                            </td>
                            <td class="fw-semibold">{{ $client->name }}</td>
                            <td>{{ $client->relation ?: '-' }}</td>
                            <td>{{ $client->relation_name ?: '-' }}</td>
                            <td>{{ $client->mobile }}</td>
                            <td style="max-width: 260px;">{{ $client->address ?: '-' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.clients.login-as', $client) }}" target="_blank" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-info btn-sm">View</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No clients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination-footer :paginator="$clients" />
    </div>
</div>
@endsection
