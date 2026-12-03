<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // ─── VEG ───
            ['name' => 'Starters',          'type' => 'VEG',    'image' => null],
            ['name' => 'Pizza',             'type' => 'VEG',    'image' => null],
            ['name' => 'Pasta',             'type' => 'VEG',    'image' => null],
            ['name' => 'Burgers',           'type' => 'VEG',    'image' => null],
            ['name' => 'Sandwiches',        'type' => 'VEG',    'image' => null],
            ['name' => 'South Indian',      'type' => 'VEG',    'image' => null],
            ['name' => 'North Indian',      'type' => 'VEG',    'image' => null],
            ['name' => 'Chinese Veg',       'type' => 'VEG',    'image' => null],
            ['name' => 'Salads',            'type' => 'VEG',    'image' => null],
            ['name' => 'Desserts',          'type' => 'VEG',    'image' => null],
            ['name' => 'Beverages',         'type' => 'VEG',    'image' => null],
            ['name' => 'Mocktails',         'type' => 'VEG',    'image' => null],

            // ─── NONVEG ───
            ['name' => 'Chicken Starters',  'type' => 'NONVEG', 'image' => null],
            ['name' => 'Chicken Biryani',   'type' => 'NONVEG', 'image' => null],
            ['name' => 'Mutton Biryani',    'type' => 'NONVEG', 'image' => null],
            ['name' => 'Chicken Curry',     'type' => 'NONVEG', 'image' => null],
            ['name' => 'Mutton Curry',      'type' => 'NONVEG', 'image' => null],
            ['name' => 'Fish',              'type' => 'NONVEG', 'image' => null],
            ['name' => 'Prawns',            'type' => 'NONVEG', 'image' => null],
            ['name' => 'Egg Dishes',        'type' => 'NONVEG', 'image' => null],
            ['name' => 'Kebabs',            'type' => 'NONVEG', 'image' => null],
            ['name' => 'Chinese NonVeg',    'type' => 'NONVEG', 'image' => null],
            ['name' => 'Tandoori',          'type' => 'NONVEG', 'image' => null],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],   // unique key
                [
                    'type'      => $cat['type'],
                    'image'     => $cat['image'],
                    'is_active' => true,
                ]
            );
        }

        // $this->command->info('✅ ' . count($categories) . ' categories seeded successfully!');
    }
}