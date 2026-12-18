@props([
    'perPage' => 10,
    'options' => [10, 25, 50],
    'name' => 'per_page',
    'pageName' => 'page',
])

@php
    $selectId = $attributes->get('id') ?: uniqid('aka-per-page-');
@endphp

<form method="GET" class="d-inline-flex align-items-center gap-2 aka-per-page-form">
    @foreach(request()->except([$name, $pageName]) as $key => $value)
        @if(is_scalar($value))
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
    <label for="{{ $selectId }}" class="text-muted small mb-0 text-nowrap">Show</label>
    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        class="form-select form-select-sm aka-per-page-select"
        aria-label="Entries per page"
        onchange="this.form.submit()"
    >
        @foreach($options as $option)
            <option value="{{ $option }}" {{ (int) $perPage === (int) $option ? 'selected' : '' }}>
                {{ $option }}
            </option>
        @endforeach
    </select>
    <span class="text-muted small text-nowrap">entries</span>
</form>
