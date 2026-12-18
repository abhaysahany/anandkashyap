@extends('layouts.admin')
@section('title', 'View Message')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Message from {{ $message->name }}</h4></div></div></div>
<div class="card"><div class="card-body">
    <p><strong>Date:</strong> {{ optional($message->date)->format('d-M-Y') }}</p>
    <p><strong>Mobile:</strong> {{ $message->mobile }}</p>
    <p><strong>Subject:</strong> {{ $message->subject }}</p>
    <p><strong>Practice Area:</strong> {{ $message->area }}</p>
    <hr>
    <p>{{ $message->msg }}</p>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary btn-sm">Back to Messages</a>
</div></div>
@endsection
