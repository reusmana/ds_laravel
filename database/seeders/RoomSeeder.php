<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'room_number' => '302',
                'name' => 'Ocean View Suite',
                'description' => 'South Wing, Bay View',
                'type' => 'Deluxe Luxury',
                'floor' => 'Level 3',
                'status' => 'Available',
            ],
            [
                'room_number' => '405',
                'name' => 'Presidential Suite',
                'description' => 'Top Floor, Panoramic',
                'type' => 'Elite King',
                'floor' => 'Level 4',
                'status' => 'Occupied',
            ],
            [
                'room_number' => '101',
                'name' => 'Garden Studio',
                'description' => 'Ground Floor, Accessible',
                'type' => 'Standard Queen',
                'floor' => 'Level 1',
                'status' => 'Maintenance',
            ],
            [
                'room_number' => '201',
                'name' => 'Sunrise Suite',
                'description' => 'East Wing, Morning Sun',
                'type' => 'Deluxe Luxury',
                'floor' => 'Level 2',
                'status' => 'Available',
            ],
            [
                'room_number' => '205',
                'name' => 'Sunset Suite',
                'description' => 'West Wing, Evening View',
                'type' => 'Elite King',
                'floor' => 'Level 2',
                'status' => 'Occupied',
            ],
            [
                'room_number' => '305',
                'name' => 'Penthouse Junior',
                'description' => 'North Wing, City View',
                'type' => 'Elite King',
                'floor' => 'Level 3',
                'status' => 'Available',
            ],
            [
                'room_number' => '102',
                'name' => 'Poolside Studio',
                'description' => 'Ground Floor, Near Pool',
                'type' => 'Standard Queen',
                'floor' => 'Level 1',
                'status' => 'Available',
            ],
            [
                'room_number' => '103',
                'name' => 'Zest Studio',
                'description' => 'Ground Floor, Garden Access',
                'type' => 'Standard Queen',
                'floor' => 'Level 1',
                'status' => 'Maintenance',
            ],
            [
                'room_number' => '202',
                'name' => 'Azure Suite',
                'description' => 'East Wing, Ocean Glimpse',
                'type' => 'Deluxe Luxury',
                'floor' => 'Level 2',
                'status' => 'Available',
            ],
            [
                'room_number' => '203',
                'name' => 'Cloud Room',
                'description' => 'East Wing, High Ceiling',
                'type' => 'Standard Queen',
                'floor' => 'Level 2',
                'status' => 'Occupied',
            ],
            [
                'room_number' => '301',
                'name' => 'Breeze Suite',
                'description' => 'South Wing, Open Balcony',
                'type' => 'Deluxe Luxury',
                'floor' => 'Level 3',
                'status' => 'Available',
            ],
            [
                'room_number' => '303',
                'name' => 'Mist Suite',
                'description' => 'South Wing, Forest View',
                'type' => 'Deluxe Luxury',
                'floor' => 'Level 3',
                'status' => 'Occupied',
            ],
        ];

        foreach ($rooms as $room) {
            \App\Models\Room::create($room);
        }
    }
}
