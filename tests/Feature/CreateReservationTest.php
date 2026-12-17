<?php

use App\Models\Room;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;

function reservationPayload(Room $room, array $overrides = []): array
{
    return array_merge([
        'room_id' => $room->id,
        'starts_at' => now()->addDays(2)->setTime(10, 0)->toDateTimeString(),
        'ends_at' => now()->addDays(2)->setTime(12, 0)->toDateTimeString(),
    ], $overrides);
}

it('creates a new reservation', function () {
    $user = User::factory()->create();
    $room = Room::factory()->create();
    $payload = reservationPayload($room);

    Sanctum::actingAs($user);

    $this->postJson('/api/reservations', $payload)
        ->assertCreated()
        ->assertJsonPath('data.room_id', $room->id)
        ->assertJsonPath('data.user_id', $user->id)
        ->assertJsonStructure([
            'data' => [
                'id', 'room_id', 'user_id', 'starts_at', 'ends_at',
                'room' => ['id', 'name'],
                'created_at',
            ],
        ]);

    assertDatabaseHas('reservations', [
        'room_id' => $room->id,
        'user_id' => $user->id,
        'starts_at' => $payload['starts_at'],
        'ends_at' => $payload['ends_at'],
    ]);
});

it('uses the authenticated user and ignores user_id from the payload', function () {
    $user = User::factory()->create();
    $someoneElse = User::factory()->create();
    $room = Room::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/reservations', reservationPayload($room, [
        'user_id' => $someoneElse->id,
    ]))->assertCreated();

    assertDatabaseHas('reservations', [
        'room_id' => $room->id,
        'user_id' => $user->id,
    ]);
    assertDatabaseCount('reservations', 1);
});

it('rejects unauthenticated requests', function () {
    $room = Room::factory()->create();

    $this->postJson('/api/reservations', reservationPayload($room))
        ->assertUnauthorized();

    assertDatabaseCount('reservations', 0);
});

it('rejects invalid data', function (array $overrides, string $field) {
    $room = Room::factory()->create();

    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/reservations', reservationPayload($room, $overrides))
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);

    assertDatabaseCount('reservations', 0);
})->with([
    'missing room' => [['room_id' => null], 'room_id'],
    'missing start' => [['starts_at' => null], 'starts_at'],
    'missing end' => [['ends_at' => null], 'ends_at'],
    'room does not exist' => [['room_id' => 999999], 'room_id'],
    'start is not a date' => [['starts_at' => 'not-a-date'], 'starts_at'],
    'start in the past' => [['starts_at' => now()->subDay()->toDateTimeString()], 'starts_at'],
    'end before start' => [['ends_at' => now()->addDays(2)->setTime(9, 0)->toDateTimeString()], 'ends_at'],
    'end equal to start' => [['ends_at' => now()->addDays(2)->setTime(10, 0)->toDateTimeString()], 'ends_at'],
]);
