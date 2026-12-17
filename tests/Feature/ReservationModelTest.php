<?php

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

it('belongs to a room and a user', function () {
    $reservation = Reservation::factory()->create();

    expect($reservation->room)->toBeInstanceOf(Room::class)
        ->and($reservation->user)->toBeInstanceOf(User::class);
});

it('stores the given start and end time', function () {
    $startsAt = now()->addDays(3)->setTime(10, 0);
    $endsAt = now()->addDays(3)->setTime(14, 0);

    $reservation = Reservation::factory()->between($startsAt, $endsAt)->create();
    $reservation->refresh();

    expect($reservation->starts_at->equalTo($startsAt))->toBeTrue()
        ->and($reservation->ends_at->equalTo($endsAt))->toBeTrue();
});
