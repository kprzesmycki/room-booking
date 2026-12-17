<?php

namespace App\Http\Controllers;

use App\Actions\CreateReservationAction;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Room;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(StoreReservationRequest $request, CreateReservationAction $createReservationAction)
    {
      $validated = $request->validated();

    $room = Room::findOrFail($validated['room_id']);
    $reservation = $createReservationAction->execute($request->user(), $room, $validated['starts_at'], $validated['ends_at']);

    return (new ReservationResource($reservation->load('room')))
        ->response()
        ->setStatusCode(201);
    }
}
