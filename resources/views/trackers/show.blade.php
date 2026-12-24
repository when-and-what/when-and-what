@extends('layouts.bootstrap')

@push('styles')
<style>
.event-delete-btn { font-size: 0.78rem; color: var(--ww-border); cursor: pointer; transition: color 0.15s; }
.event-delete-btn:hover { color: #dc3545; }
</style>
@endpush

@section('content')
<div class="col-12">

    <div class="location-show-header">
        <a href="{{ route('trackers.index') }}" class="page-back-link mb-2">
            <i class="fa-solid fa-arrow-left"></i> Trackers
        </a>
        <div class="location-show-title-row">
            <div class="location-show-title-group">
                @if($tracker->icon)
                    <span class="location-show-categories">{{ $tracker->icon }}</span>
                @endif
                <h1 class="location-show-name">{{ $tracker->name }}</h1>
            </div>
            <div class="location-show-actions">
                <a href="{{ route('trackers.edit', $tracker) }}" class="btn-location-action btn-location-secondary">
                    <i class="fa-solid fa-pen"></i> Edit
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div class="location-show-meta">
                <span class="location-show-stat">
                    <i class="fa-solid fa-hashtag"></i> {{ $tracker->code }}
                </span>
                <span class="location-show-stat-sep">·</span>
                <span class="location-show-stat">
                    {{ $tracker->unit->type()->emoji() }} {{ $tracker->unit->plural() }}
                </span>
            </div>

            <form action="{{ route('trackers.events.store', $tracker) }}" method="POST"
                  class="d-flex gap-2 align-items-center flex-wrap">
                @csrf
                <input type="number" name="event_value" step="any"
                       class="field-input{{ $errors->has('event_value') ? ' is-invalid' : '' }}"
                       placeholder="{{ $tracker->unit->symbol() ?: $tracker->unit->plural() }}"
                       value="{{ old('event_value') }}"
                       style="width: 120px;"
                       required>

                <input type="datetime-local" name="event_time"
                       class="field-input{{ $errors->has('event_time') ? ' is-invalid' : '' }}"
                       value="{{ old('event_time', now()->tz(auth()->user()->timezone)->format('Y-m-d\TH:i')) }}"
                       style="width: auto;"
                       required>

                <button type="submit" class="btn-sm-action">
                    <i class="fa-solid fa-plus"></i> Log
                </button>
            </form>
        </div>

        @if($errors->hasAny(['event_value', 'event_time']))
            <div class="text-danger small mt-2 text-end">
                {{ $errors->first('event_value') ?: $errors->first('event_time') }}
            </div>
        @endif
    </div>

    <div class="location-checkins-card">
        <div class="location-checkins-card-header">
            <span class="location-checkins-card-title">Events</span>
            <span class="location-checkins-showing">{{ $events->total() }} total</span>
        </div>
        <div class="location-checkin-list">
            @forelse($events as $event)
                <div class="checkin-row">
                    <div class="checkin-row-icon">
                        {{ $tracker->icon ?: $tracker->unit->type()->emoji() }}
                    </div>
                    <div class="checkin-row-body">
                        <span class="checkin-row-location">
                            {{ (float) $event->event_value }}
                            @if($tracker->unit->symbol())
                                {{ $tracker->unit->symbol() }}
                            @else
                                @if($event->event_value > 1)
                                    {{ $tracker->unit->plural() }}
                                @else
                                    {{ $tracker->unit->label() }}
                                @endif
                            @endif
                        </span>
                        @if($event->notes)
                            <span class="checkin-row-note">{{ $event->notes }}</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <form action="{{ route('trackers.events.destroy', [$tracker, $event]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="event-delete-btn border-0 bg-transparent p-0"
                                    onclick="return confirm('Delete this event?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        <span class="checkin-row-time">
                            {{ $event->event_time->tz(auth()->user()->timezone)->format('M j, Y') }}<br>
                            @unless($event->all_day)
                                {{ $event->event_time->tz(auth()->user()->timezone)->format('g:i A') }}
                            @endunless
                        </span>
                    </div>
                </div>
            @empty
                <div class="checkin-empty">
                    <i class="fa-regular fa-chart-bar"></i>
                    <p>No events logged yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if($events->hasPages())
        <div class="checkin-pagination">
            {{ $events->links() }}
        </div>
    @endif

</div>
@endsection
