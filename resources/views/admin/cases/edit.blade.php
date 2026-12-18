@extends('layouts.admin')
@section('title', 'Edit Case')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Edit Case</h4></div></div></div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.cases.update', $case) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">File No *</label><input type="text" name="file_no" class="form-control" value="{{ $case->file_no }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Case No *</label><input type="text" name="case_no" class="form-control" value="{{ $case->case_no }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Case Date *</label><input type="date" name="case_date" class="form-control" value="{{ optional($case->case_date)->format('Y-m-d') }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Case Title *</label><input type="text" name="title" class="form-control" value="{{ $case->title }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Client *</label>
                <select name="client_mobile" class="form-select" required>
                    @foreach($clients as $c)<option value="{{ $c->mobile }}" {{ $case->client_mobile === $c->mobile ? 'selected' : '' }}>{{ $c->name }} - {{ $c->mobile }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Court *</label>
                <select name="court_name" class="form-select" required>
                    @foreach($courts as $ct)<option value="{{ $ct->court_name }}" {{ $case->court_name === $ct->court_name ? 'selected' : '' }}>{{ $ct->court_name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Case Type *</label>
                <select name="case_type" class="form-select" required>
                    @foreach($caseTypes as $t)<option value="{{ $t->case_type }}" {{ $case->case_type === $t->case_type ? 'selected' : '' }}>{{ $t->case_type }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Stage *</label>
                <select name="stage" class="form-select" required>
                    @foreach($caseStages as $s)<option value="{{ $s->case_stage }}" {{ $case->stage === $s->case_stage ? 'selected' : '' }}>{{ $s->case_stage }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Police Station</label>
                <select name="police_station" class="form-select">
                    <option value="">None</option>
                    @foreach($policeStations as $ps)<option value="{{ $ps->station_name }}" {{ $case->police_station === $ps->station_name ? 'selected' : '' }}>{{ $ps->station_name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Sections</label><input type="text" name="sections" class="form-control" value="{{ $case->sections }}"></div>
            <div class="col-md-4 mb-3"><label class="form-label">Act</label><input type="text" name="act" class="form-control" value="{{ $case->act }}"></div>
            <div class="col-md-4 mb-3"><label class="form-label">Status *</label>
                <select name="case_status" class="form-select">
                    <option value="Open" {{ $case->case_status === 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="Closed" {{ $case->case_status === 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-12 mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control">{{ $case->description }}</textarea></div>
        </div>
        <button class="btn btn-primary" type="submit">Update Case</button>
    </form>
</div></div>
@endsection
