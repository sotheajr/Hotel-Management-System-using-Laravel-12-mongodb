<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run()
    {
        $roomTypes = [
            ['room_name' => 'Single'],
            ['room_name' => 'Double'],
            ['room_name' => 'Quad'],
            ['room_name' => 'King'],
            ['room_name' => 'Suite'],
            ['room_name' => 'Villa'],
        ];

        foreach ($roomTypes as $type) {
            RoomType::firstOrCreate($type); // ធានា​មិនមាន duplicate
        }

        $this->command->info('Room types seeded successfully!');
    }
}
