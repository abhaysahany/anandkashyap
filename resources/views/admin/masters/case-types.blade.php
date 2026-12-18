@extends('layouts.admin')
@section('title', 'Case Types')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case Types</h4></div></div></div>
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Add Case Type</h5>
            <form method="POST" action="{{ route('admin.masters.case-types.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="case_type">Case Type *</label>
                    <input type="text" id="case_type" name="case_type" class="form-control" placeholder="Enter Case Type" value="{{ old('case_type') }}" required>
                </div>
                <button class="btn btn-primary" type="submit">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <table class="table table-bordered table-sm">
                <thead><tr><th>#</th><th>Case Type</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->case_type }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.masters.case-types.destroy', $item) }}" onsubmit="return confirm('Delete?')">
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
