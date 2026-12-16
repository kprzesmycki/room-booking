<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Sala Warszawa',
                'capacity' => 30,
            ],
            [
                'name' => 'Sala Opole',
                'capacity' => 8,
            ],
            [
                'name' => 'Sala Wrocław',
                'capacity' => 20,
            ],
            [
                'name' => 'Sala Kraków',
                'capacity' => 10,
            ],
            [
                'name' => 'Sala Gdańsk',
                'capacity' => 10,
            ],
            [
                'name' => 'Sala Gdynia',
                'capacity' => 20,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
