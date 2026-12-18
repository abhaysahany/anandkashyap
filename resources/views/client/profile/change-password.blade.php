@extends('layouts.client')
@section('title', 'Change Password')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Change Password</h4></div></div></div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('client.password.update') }}">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Current Password *</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">New Password *</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Confirm New Password *</label>
                <input type="password" name="new_password_confirmation" class="form-control" required>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Update Password</button>
    </form>
</div></div>
@endsection
