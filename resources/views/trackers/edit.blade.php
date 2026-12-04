@extends('layouts.bootstrap')

@section('content')
<div class="col-lg-8 col-xl-6">

    <div class="page-header mb-4">
        <a href="{{ $tracker ? route('trackers.show', $tracker) : route('trackers.index') }}" class="page-back-link mb-2">
            <i class="fa-solid fa-arrow-left"></i> {{ $tracker ? $tracker->name : 'Trackers' }}
        </a>
        <h1 class="page-title">{{ $tracker ? 'Edit Tracker' : 'New Tracker' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($tracker)
    <form action="{{ route('trackers.update', $tracker) }}" method="POST">
        @method('PUT')
    @else
    <form action="{{ route('trackers.store') }}" method="POST">
    @endif
        @csrf

        <div class="content-card mb-3">

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <div class="field-group mb-0">
                        <label class="field-label" for="name">Name</label>
                        <input type="text"
                               class="field-input{{ $errors->has('name') ? ' is-invalid' : '' }}"
                               id="name" name="name"
                               value="{{ old('name', $tracker?->name) }}"
                               autofocus />
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="field-group mb-0">
                        <label class="field-label" for="icon">Icon <span class="field-optional">— optional</span></label>
                        <input type="text"
                               class="field-input{{ $errors->has('icon') ? ' is-invalid' : '' }}"
                               id="icon" name="icon"
                               value="{{ old('icon', $tracker?->icon) }}"
                               placeholder="e.g. 💧" />
                        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="field-group mb-0">
                        <label class="field-label" for="code">Code</label>
                        <input type="text"
                               class="field-input{{ $errors->has('code') ? ' is-invalid' : '' }}"
                               id="code" name="code"
                               value="{{ old('code', $tracker?->code) }}"
                               @disabled($tracker) />
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="field-group mb-0">
                        <label class="field-label" for="unit">Unit</label>
                        <select class="field-input{{ $errors->has('unit') ? ' is-invalid' : '' }}"
                                id="unit" name="unit">
                            @foreach($units as $type => $uns)
                                <optgroup label="{{ $type }}">
                                    @foreach($uns as $unit)
                                        <option value="{{ $unit->value }}" @selected(old('unit', $tracker?->unit?->value) === $unit->value)>{{ $unit->label() }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="field-group mt-3 mb-0">
                <label class="field-label" for="dashboard_display">Dashboard</label>
                <select class="field-input{{ $errors->has('dashboard_display') ? ' is-invalid' : '' }}"
                        id="dashboard_display" name="dashboard_display">
                    @foreach(\App\Enums\TrackerDisplay::cases() as $display)
                        <option value="{{ $display->value }}" @selected(old('dashboard_display', $tracker?->dashboard_display?->value ?? 'timeline') === $display->value)>{{ $display->label() }}</option>
                    @endforeach
                </select>
                @error('dashboard_display')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            @if($tracker)
            <div class="mt-4 pt-3" style="border-top: 1px solid var(--ww-border);">
                <a href="#"
                   class="delete-link"
                   onclick="event.preventDefault(); if(confirm('Delete this tracker and all its events?')) document.getElementById('delete-tracker-form').submit();">
                    <i class="fa-solid fa-trash-can me-1"></i> Delete this tracker
                </a>
            </div>
            @endif

        </div>

        <button type="submit" class="btn-submit-checkin" style="width: auto; padding: 0.65rem 2rem;">
            <i class="fa-solid fa-{{ $tracker ? 'floppy-disk' : 'plus' }}"></i>
            {{ $tracker ? 'Update Tracker' : 'Create Tracker' }}
        </button>

    </form>

    @if($tracker)
    <form id="delete-tracker-form" action="{{ route('trackers.destroy', $tracker) }}" method="POST" class="d-none">
        @method('DELETE')
        @csrf
    </form>
    @endif

</div>
@endsection
