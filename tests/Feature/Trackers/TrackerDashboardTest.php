<?php

use App\Enums\TrackerDisplay;
use App\Enums\TrackerUnit;
use App\Models\Trackers\Event;
use App\Models\Trackers\Tracker;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create(['timezone' => 'America/Chicago']);
});

function trackerWithEvents(User $user, TrackerDisplay $display, array $values, array $attributes = []): Tracker
{
    $tracker = Tracker::factory()->create([
        'user_id' => $user->id,
        'name' => 'Water',
        'icon' => '💧',
        'unit' => TrackerUnit::BOTTLES,
        'dashboard_display' => $display,
        ...$attributes,
    ]);

    // 2026-12-01 in America/Chicago is 06:00 UTC on the 1st to 06:00 UTC on the 2nd.
    foreach ($values as $i => $value) {
        Event::factory()->create([
            'tracker_id' => $tracker->id,
            'user_id' => $user->id,
            'event_value' => $value,
            'event_time' => '2026-12-01 '.(14 + $i).':00:00',
            'all_day' => false,
        ]);
    }

    return $tracker;
}

test('timeline trackers list each event', function () {
    $tracker = trackerWithEvents($this->user, TrackerDisplay::TIMELINE, [1, 2]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/dashboard/events/2026-12-01')
        ->assertOk();

    expect($response->json('items'))->toBe([])
        ->and($response->json('events'))->toHaveCount(2)
        ->and($response->json('events.0.subTitle'))->toBe('1 Bottle')
        ->and($response->json('events.1.subTitle'))->toBe('2 Bottles')
        ->and($response->json('events.0.titleLink'))->toBe(route('trackers.show', $tracker));
});

test('total trackers show one summed stat', function () {
    trackerWithEvents($this->user, TrackerDisplay::TOTAL, [1, 2.5]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/dashboard/events/2026-12-01')
        ->assertOk();

    expect($response->json('events'))->toBe([])
        ->and($response->json('items'))->toBe([
            ['name' => 'Water', 'icon' => '💧', 'value' => '3.5 Bottles'],
        ]);
});

test('average trackers show one averaged stat', function () {
    trackerWithEvents($this->user, TrackerDisplay::AVERAGE, [1, 2, 4]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/dashboard/events/2026-12-01')
        ->assertOk();

    expect($response->json('items.0.value'))->toBe('2.33 Bottles');
});

test('hidden trackers are left off the dashboard', function () {
    trackerWithEvents($this->user, TrackerDisplay::HIDDEN, [1, 2]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/dashboard/events/2026-12-01')
        ->assertOk();

    expect($response->json('events'))->toBe([])
        ->and($response->json('items'))->toBe([]);
});

test('an event at the next local midnight belongs to the next day', function () {
    $tracker = trackerWithEvents($this->user, TrackerDisplay::TOTAL, [1]);
    Event::factory()->create([
        'tracker_id' => $tracker->id,
        'user_id' => $this->user->id,
        'event_value' => 10,
        'event_time' => '2026-12-02 06:00:00',
    ]);

    $this->actingAs($this->user)
        ->getJson('/api/dashboard/events/2026-12-01')
        ->assertJsonPath('items.0.value', '1 Bottle');
});

test('the dashboard setting is saved and validated', function () {
    $this->actingAs($this->user)
        ->post(route('trackers.store'), [
            'name' => 'Water',
            'code' => 'water',
            'unit' => TrackerUnit::BOTTLES->value,
            'dashboard_display' => 'total',
        ])
        ->assertRedirect();

    $tracker = Tracker::whereBelongsTo($this->user)->sole();
    expect($tracker->dashboard_display)->toBe(TrackerDisplay::TOTAL);

    $this->actingAs($this->user)
        ->put(route('trackers.update', $tracker), [
            'name' => 'Water',
            'unit' => TrackerUnit::BOTTLES->value,
            'dashboard_display' => 'sideways',
        ])
        ->assertSessionHasErrors('dashboard_display');

    expect($tracker->fresh()->dashboard_display)->toBe(TrackerDisplay::TOTAL);
});
