<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['name' => 'Deluxe Suite', 'price' => 200, 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Single Room', 'price' => 100, 'capacity' => 1, 'status' => 'available'],
            ['name' => 'Double Room', 'price' => 150, 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Family Suite', 'price' => 350, 'capacity' => 4, 'status' => 'available'],
            ['name' => 'Presidential Suite', 'price' => 600, 'capacity' => 3, 'status' => 'available'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}