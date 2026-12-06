<?php

namespace Database\Seeders;

use App\Models\UnitType;
use Illuminate\Database\Seeder;

class UnitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'type_name' => 'Cabin',
                'description' => 'Cozy wooden retreats and rustic cabins immersed in nature.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Beachfront',
                'description' => 'Direct beach access, ocean views, and relaxing sea breezes.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Villa',
                'description' => 'Luxurious private villas with swimming pools and spacious grounds.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Condominium',
                'description' => 'Modern high-rise condos with premium city amenities and gym access.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Apartment',
                'description' => 'Comfortable urban apartments located close to dining and transit.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Mountain Retreat',
                'description' => 'Tranquil alpine hideaways with panoramic mountain views and crisp air.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Resort Room',
                'description' => 'Full-service resort accommodations with housekeeping and spa access.',
                'is_active' => true,
            ],
            [
                'type_name' => 'Tiny House',
                'description' => 'Eco-friendly, thoughtfully designed compact living experiences.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            UnitType::firstOrCreate(
                ['type_name' => $cat['type_name']],
                [
                    'description' => $cat['description'],
                    'is_active' => $cat['is_active'],
                ]
            );
        }
    }
}
