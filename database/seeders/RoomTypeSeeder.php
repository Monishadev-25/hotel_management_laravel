<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $roomTypes = [
            [
                'name' => 'Deluxe King Room',
                'type' => 'Deluxe',
                'description' => 'Spacious deluxe king room with city view.',
                'price_per_night' => 4500,
                'occupancy_limit' => 2,
                'inventory' => 5,
                'amenities' => ['WiFi','TV','AC','Mini Bar'],
                'images' => ['deluxe1.jpg','deluxe2.jpg'],
            ],
            [
                'name' => 'Standard Double Room',
                'type' => 'Standard',
                'description' => 'Comfortable standard double room.',
                'price_per_night' => 2500,
                'occupancy_limit' => 2,
                'inventory' => 10,
                'amenities' => ['WiFi','TV'],
                'images' => ['standard1.jpg'],
            ],
            [
                'name' => 'Executive Suite',
                'type' => 'Suite',
                'description' => 'Luxury suite with living area and jacuzzi.',
                'price_per_night' => 7500,
                'occupancy_limit' => 4,
                'inventory' => 2,
                'amenities' => ['WiFi','TV','AC','Mini Bar','Jacuzzi'],
                'images' => ['suite1.jpg','suite2.jpg'],
            ],
            [
                'name' => 'Family Room',
                'type' => 'Family',
                'description' => 'Family room with sofa bed and balcony.',
                'price_per_night' => 5000,
                'occupancy_limit' => 5,
                'inventory' => 3,
                'amenities' => ['WiFi','TV','AC','Mini Fridge','Sofa Bed'],
                'images' => ['family1.jpg'],
            ],
            [
                'name' => 'Deluxe Twin Room',
                'type' => 'Deluxe',
                'description' => 'Twin bed deluxe room.',
                'price_per_night' => 4200,
                'occupancy_limit' => 2,
                'inventory' => 6,
                'amenities' => ['WiFi','TV','AC'],
                'images' => ['deluxe_twin1.jpg'],
            ],
            [
                'name' => 'Standard Single Room',
                'type' => 'Standard',
                'description' => 'Single bed budget friendly room.',
                'price_per_night' => 1800,
                'occupancy_limit' => 1,
                'inventory' => 8,
                'amenities' => ['WiFi','Fan'],
                'images' => ['standard_single1.jpg'],
            ],
            [
                'name' => 'Presidential Suite',
                'type' => 'Suite',
                'description' => 'Top-class presidential suite with butler service.',
                'price_per_night' => 12000,
                'occupancy_limit' => 6,
                'inventory' => 1,
                'amenities' => ['WiFi','TV','AC','Jacuzzi','Butler Service'],
                'images' => ['presidential1.jpg','presidential2.jpg'],
            ],
            [
                'name' => 'Economy Room',
                'type' => 'Standard',
                'description' => 'Budget economy room.',
                'price_per_night' => 1500,
                'occupancy_limit' => 2,
                'inventory' => 12,
                'amenities' => ['WiFi'],
                'images' => ['economy1.jpg'],
            ],
            [
                'name' => 'Superior Double Room',
                'type' => 'Superior',
                'description' => 'Spacious superior double room with balcony.',
                'price_per_night' => 3500,
                'occupancy_limit' => 2,
                'inventory' => 7,
                'amenities' => ['WiFi','TV','AC','Balcony'],
                'images' => ['superior1.jpg','superior2.jpg'],
            ],
            [
                'name' => 'Honeymoon Suite',
                'type' => 'Suite',
                'description' => 'Romantic suite with private balcony and jacuzzi.',
                'price_per_night' => 9000,
                'occupancy_limit' => 2,
                'inventory' => 2,
                'amenities' => ['WiFi','TV','AC','Jacuzzi','Private Balcony'],
                'images' => ['honeymoon1.jpg'],
            ],
            [
                'name' => 'Family Deluxe Room',
                'type' => 'Family',
                'description' => 'Large deluxe family room with kitchenette.',
                'price_per_night' => 5500,
                'occupancy_limit' => 5,
                'inventory' => 4,
                'amenities' => ['WiFi','TV','AC','Sofa Bed','Kitchenette'],
                'images' => ['family_deluxe1.jpg'],
            ],
            [
                'name' => 'Penthouse',
                'type' => 'Luxury',
                'description' => 'Exclusive penthouse with private pool and terrace.',
                'price_per_night' => 20000,
                'occupancy_limit' => 6,
                'inventory' => 1,
                'amenities' => ['WiFi','TV','AC','Jacuzzi','Private Pool','Terrace'],
                'images' => ['penthouse1.jpg','penthouse2.jpg'],
            ],
        ];

        foreach($roomTypes as $room){
            RoomType::create($room);
        }
    }
}
