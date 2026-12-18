@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Website Management</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="header-title mb-0">Contact Messages</h4>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <form method="GET" class="d-flex align-items-center gap-2" style="min-width: min(100%, 360px);">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search name, mobile, subject, message...">
                <button class="btn btn-secondary text-nowrap" type="submit">Search</button>
                @if($search !== '')
                    <a href="{{ route('admin.messages.index', (int) $perPage !== 10 ? ['per_page' => $perPage] : []) }}" class="btn btn-secondary text-nowrap">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Mobile No</th>
                        <th>Subject</th>
                        <th>Area</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr>
                            <td>{{ $messages->firstItem() + $loop->index }}</td>
                            <td class="text-nowrap">{{ $msg->date ? $msg->date->format('Y-m-d') : '-' }}</td>
                            <td class="fw-semibold">{{ $msg->name ?: '-' }}</td>
                            <td>{{ $msg->mobile ?: '-' }}</td>
                            <td>{{ $msg->subject ?: '-' }}</td>
                            <td>{{ $msg->area !== null && $msg->area !== '' ? $msg->area : '0' }}</td>
                            <td style="min-width: 240px; max-width: 360px;">{{ Str::limit($msg->msg, 140) ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $msg->status === 'New' ? 'bg-primary' : 'bg-secondary' }}">{{ $msg->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-primary btn-sm">View</a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-info btn-sm w-100" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination-footer :paginator="$messages" />
    </div>
</div>
@endsection
