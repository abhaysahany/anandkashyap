@extends('layouts.admin')
@section('title', 'Police Stations')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Police Stations</h4></div></div></div>
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Add Police Station</h5>
            <form method="POST" action="{{ route('admin.masters.police-stations.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="station_name">Station Name *</label>
                    <input type="text" id="station_name" name="station_name" class="form-control" placeholder="Enter Police Station Name" value="{{ old('station_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="city">City *</label>
                    <input type="text" id="city" name="city" class="form-control" placeholder="Enter City Name" value="{{ old('city') }}" required>
                </div>
                <button class="btn btn-primary" type="submit">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h5 class="header-title mb-0">Police Stations List</h5>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead><tr><th>#</th><th>Station Name</th><th>City</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->station_name }}</td>
                                <td>{{ $item->city }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.masters.police-stations.destroy', $item) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No police stations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-admin.pagination-footer :paginator="$items" />
        </div></div>
    </div>
</div>
@endsection
