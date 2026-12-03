<?php
namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            // ─── Ground Floor ───
            ['table_number' => 'T1',  'name' => 'Window Table',   'seating_capacity' => 2, 'location' => 'Ground Floor'],
            ['table_number' => 'T2',  'name' => 'Corner Table',   'seating_capacity' => 2, 'location' => 'Ground Floor'],
            ['table_number' => 'T3',  'name' => null,             'seating_capacity' => 4, 'location' => 'Ground Floor'],
            ['table_number' => 'T4',  'name' => null,             'seating_capacity' => 4, 'location' => 'Ground Floor'],
            ['table_number' => 'T5',  'name' => 'Family Table',   'seating_capacity' => 6, 'location' => 'Ground Floor'],
            ['table_number' => 'T6',  'name' => null,             'seating_capacity' => 6, 'location' => 'Ground Floor'],

            // ─── First Floor ───
            ['table_number' => 'F1',  'name' => 'Balcony View',   'seating_capacity' => 2, 'location' => 'First Floor'],
            ['table_number' => 'F2',  'name' => null,             'seating_capacity' => 4, 'location' => 'First Floor'],
            ['table_number' => 'F3',  'name' => null,             'seating_capacity' => 4, 'location' => 'First Floor'],
            ['table_number' => 'F4',  'name' => 'Private Booth',  'seating_capacity' => 6, 'location' => 'First Floor'],

            // ─── Terrace ───
            ['table_number' => 'TR1', 'name' => 'Open Air',       'seating_capacity' => 4, 'location' => 'Terrace'],
            ['table_number' => 'TR2', 'name' => 'Garden View',    'seating_capacity' => 4, 'location' => 'Terrace'],
            ['table_number' => 'TR3', 'name' => null,             'seating_capacity' => 8, 'location' => 'Terrace'],

            // ─── AC Hall ───
            ['table_number' => 'A1',  'name' => 'AC Cabin',       'seating_capacity' => 4, 'location' => 'AC Hall'],
            ['table_number' => 'A2',  'name' => 'AC Cabin',       'seating_capacity' => 6, 'location' => 'AC Hall'],
            ['table_number' => 'A3',  'name' => 'Large AC Table', 'seating_capacity' => 10, 'location' => 'AC Hall'],
        ];

        foreach ($tables as $index => $t) {
            RestaurantTable::updateOrCreate(
                ['table_number' => $t['table_number']],
                [
                    'name'             => $t['name'],
                    'seating_capacity' => $t['seating_capacity'],
                    'status'           => RestaurantTable::STATUS_AVAILABLE,
                    
                ]
            );
        }

        //$this->command->info('✅ ' . count($tables) . ' tables seeded successfully!');
    }
}