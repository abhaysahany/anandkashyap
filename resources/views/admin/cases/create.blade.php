@extends('layouts.admin')

@section('title', 'Add New Case')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Case Details</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary btn-sm">
                    <i class="uil-folder-open me-1"></i> All Cases
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-4" style="border-bottom: 1px solid var(--aka-border);">
            <div>
                <h4 class="header-title mb-1">Add New Case</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Enter case docket information, court assignment, and statutory details.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.cases.store') }}" autocomplete="off">
            @csrf
            <div class="row">
                <!-- Row 1: Case Title -->
                <div class="col-md-8 mb-3">
                    <label class="form-label" for="title">Case Title : *</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Enter Case Title" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-4 d-none d-md-block"></div>

                <!-- Row 2: Client Details + Add New Client + Office File No -->
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="client_mobile">Client Details : *</label>
                    <select id="client_mobile" name="client_mobile" class="form-select" required>
                        <option value="" {{ old('client_mobile') ? '' : 'selected' }} disabled>Select Client</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->mobile }}" {{ old('client_mobile') === $c->mobile ? 'selected' : '' }}>
                                {{ $c->name }} - {{ $c->mobile }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-info w-100 text-nowrap" style="padding: 10px 12px;">
                        <i class="uil-user-plus me-1"></i> Add New Client
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="file_no">Office File No : *</label>
                    <input type="text" id="file_no" name="file_no" class="form-control" placeholder="Enter Case File No" value="{{ old('file_no') }}" required>
                </div>

                <!-- Row 3: Case Open Date + Court Name + Court Case No -->
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="case_date">Case Open Date : *</label>
                    <input type="date" id="case_date" name="case_date" class="form-control" value="{{ old('case_date') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="court_name">Court Name : *</label>
                    <select id="court_name" name="court_name" class="form-select" required>
                        <option value="" {{ old('court_name') ? '' : 'selected' }} disabled>Select Court Name</option>
                        @foreach($courts as $ct)
                            <option value="{{ $ct->court_name }}" {{ old('court_name') === $ct->court_name ? 'selected' : '' }}>
                                {{ $ct->court_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="case_no">Court Case No : *</label>
                    <input type="text" id="case_no" name="case_no" class="form-control" placeholder="Enter Court Case No" value="{{ old('case_no') }}" required>
                </div>

                <!-- Row 4: Case Type + Case Stage + Case Status -->
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="case_type">Case Type : *</label>
                    <select id="case_type" name="case_type" class="form-select" required>
                        <option value="" {{ old('case_type') ? '' : 'selected' }} disabled>Select Case Type</option>
                        @foreach($caseTypes as $t)
                            <option value="{{ $t->case_type }}" {{ old('case_type') === $t->case_type ? 'selected' : '' }}>
                                {{ $t->case_type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="stage">Case Stage : *</label>
                    <select id="stage" name="stage" class="form-select" required>
                        <option value="" {{ old('stage') ? '' : 'selected' }} disabled>Select Case Stage</option>
                        @foreach($caseStages as $s)
                            <option value="{{ $s->case_stage }}" {{ old('stage') === $s->case_stage ? 'selected' : '' }}>
                                {{ $s->case_stage }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="case_status">Case Status : *</label>
                    <select id="case_status" name="case_status" class="form-select" required>
                        <option value="" {{ old('case_status') ? '' : 'selected' }} disabled>Select Case Status</option>
                        <option value="Open" {{ old('case_status') === 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="Closed" {{ old('case_status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <!-- Row 5: Police Station + Sections + Under Act -->
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="police_station">Police Station :</label>
                    <select id="police_station" name="police_station" class="form-select">
                        <option value="" {{ old('police_station') ? '' : 'selected' }}>Select Police Station</option>
                        @foreach($policeStations as $ps)
                            <option value="{{ $ps->station_name }}" {{ old('police_station') === $ps->station_name ? 'selected' : '' }}>
                                {{ $ps->station_name }} ({{ $ps->city }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="sections">Sections :</label>
                    <input type="text" id="sections" name="sections" class="form-control" placeholder="Enter case U/S" value="{{ old('sections') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="act">Under Act :</label>
                    <input type="text" id="act" name="act" class="form-control" placeholder="Enter Act" value="{{ old('act') }}">
                </div>

                <!-- Row 6: Case Description -->
                <div class="col-12 mb-3">
                    <label class="form-label" for="description">Case Description :</label>
                    <textarea id="description" name="description" class="form-control" rows="3" placeholder="Enter Case Description">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end pt-2">
                <button class="btn btn-primary" type="submit">
                    <i class="uil-plus me-1"></i> Add New Case
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
