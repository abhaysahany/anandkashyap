@extends('layouts.admin')
@section('title', 'Edit Client')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Edit Client</h4></div></div></div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.clients.update', $client) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Mobile *</label><input type="text" name="mobile" class="form-control" value="{{ old('mobile', $client->mobile) }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Relation</label><input type="text" name="relation" class="form-control" value="{{ old('relation', $client->relation) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Relation Name</label><input type="text" name="relation_name" class="form-control" value="{{ old('relation_name', $client->relation_name) }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label">New Password (leave blank to keep)</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Active" {{ $client->status === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Blocked" {{ $client->status === 'Blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </div>
            <div class="col-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ old('address', $client->address) }}</textarea></div>
        </div>
        <button class="btn btn-primary" type="submit">Update Client</button>
    </form>
</div></div>
@endsection
