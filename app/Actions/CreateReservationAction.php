<?php

namespace App\Actions;

use App\Exceptions\RoomUnavailableException;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

class CreateReservationAction
{
    public function execute(User $user, Room $room, $startsAt, $endsAt): Reservation
    {
        $hasConflict = Reservation::query()
            ->where('room_id', $room->id)
            ->where('starts_at', '<=', $startsAt)
            ->where('ends_at', '>=', $endsAt)
            ->exists();

        if ($hasConflict) {
            throw new RoomUnavailableException();
        }

        return Reservation::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);
    }
}
