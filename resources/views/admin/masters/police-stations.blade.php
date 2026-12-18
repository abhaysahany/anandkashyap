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
            <table class="table table-bordered table-sm">
                <thead><tr><th>#</th><th>Station Name</th><th>City</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->station_name }}</td>
                            <td>{{ $item->city }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.masters.police-stations.destroy', $item) }}" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection
