<?php

use App\Models\Trackers\Event;
use App\Models\Trackers\Tracker;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

beforeEach(function () {
    $this->user = User::factory()->create(['timezone' => 'America/New_York']);
    $this->tracker = Tracker::factory()->create(['user_id' => $this->user->id, 'code' => 'steps']);
});

test('logging an event stores the user and manual source', function () {
    $this->actingAs($this->user)
        ->post(route('trackers.events.store', $this->tracker), [
            'event_value' => 1200,
            'event_time' => '2026-12-01T08:30',
        ])
        ->assertRedirect();

    $event = $this->tracker->events()->sole();
    expect($event->user_id)->toBe($this->user->id)
        ->and($event->source)->toBe('manual')
        ->and($event->user->is($this->user))->toBeTrue();
});

test('tracker codes are unique per user', function () {
    Tracker::factory()->create(['user_id' => User::factory(), 'code' => 'steps']);

    expect(fn () => Tracker::factory()->create(['user_id' => $this->user->id, 'code' => 'steps']))
        ->toThrow(UniqueConstraintViolationException::class);
});

test('re-importing an event with the same external id updates it', function () {
    $row = [
        'tracker_id' => $this->tracker->id,
        'user_id' => $this->user->id,
        'source' => 'health_auto_export',
        'external_id' => 'abc-123',
        'event_time' => '2026-12-01 12:00:00',
        'event_value' => 1000,
    ];

    Event::upsert([$row], ['tracker_id', 'source', 'external_id'], ['event_value']);
    Event::upsert([[...$row, 'event_value' => 2500]], ['tracker_id', 'source', 'external_id'], ['event_value']);

    expect(Event::count())->toBe(1)
        ->and((float) Event::sole()->event_value)->toBe(2500.0);
});

test('manual events without an external id do not collide', function () {
    Event::factory(2)->create(['tracker_id' => $this->tracker->id, 'external_id' => null]);

    expect($this->tracker->events()->count())->toBe(2);
});

test('an event can only be deleted through its own tracker', function () {
    $other = Event::factory()->create();

    $this->actingAs($this->user)
        ->delete(route('trackers.events.destroy', [$this->tracker, $other]))
        ->assertNotFound();

    expect($other->fresh())->not->toBeNull();
});

test('a deleted event stays deleted when it is imported again', function () {
    $row = [
        'tracker_id' => $this->tracker->id,
        'user_id' => $this->user->id,
        'source' => 'health_auto_export',
        'external_id' => 'abc-123',
        'event_time' => '2026-12-01 12:00:00',
        'event_value' => 1000,
    ];
    $event = Event::factory()->create($row);

    $this->actingAs($this->user)
        ->delete(route('trackers.events.destroy', [$this->tracker, $event]))
        ->assertRedirect();

    Event::upsert([[...$row, 'event_value' => 2500]], ['tracker_id', 'source', 'external_id'], ['event_value']);

    expect(Event::count())->toBe(0)
        ->and(Event::withTrashed()->count())->toBe(1);
});

test('deleting a tracker keeps its events and frees its code', function () {
    Event::factory()->create(['tracker_id' => $this->tracker->id]);

    $this->actingAs($this->user)
        ->delete(route('trackers.destroy', $this->tracker))
        ->assertRedirect(route('trackers.index'));

    $this->assertSoftDeleted($this->tracker);
    expect(Event::where('tracker_id', $this->tracker->id)->count())->toBe(1);

    $this->actingAs($this->user)
        ->post(route('trackers.store'), [
            'name' => 'Steps',
            'code' => 'steps',
            'unit' => 'steps',
            'dashboard_display' => 'total',
        ])
        ->assertSessionHasNoErrors();

    expect(Tracker::whereBelongsTo($this->user)->sole()->code)->toBe('steps');
});

test('the tracker page shows event times in the user timezone', function () {
    // 01:30 UTC on the 2nd is 8:30 PM on the 1st in New York.
    Event::factory()->create([
        'tracker_id' => $this->tracker->id,
        'event_time' => '2026-12-02 01:30:00',
    ]);

    $this->actingAs($this->user)
        ->get(route('trackers.show', $this->tracker))
        ->assertOk()
        ->assertSee('Dec 1, 2026')
        ->assertSee('8:30 PM')
        ->assertDontSee('Dec 2, 2026');
});
