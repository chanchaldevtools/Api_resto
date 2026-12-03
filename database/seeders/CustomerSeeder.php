<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Amit Sharma',      'phone' => '9999000001'],
            ['name' => 'Priya Verma',      'phone' => '9999000002'],
            ['name' => 'Rahul Gupta',      'phone' => '9999000003'],
            ['name' => 'Sneha Patel',      'phone' => '9999000004'],
            ['name' => 'Vikram Singh',     'phone' => '9999000005'],
            ['name' => 'Anjali Mehta',     'phone' => '9999000006'],
            ['name' => 'Rohit Kumar',      'phone' => '9999000007'],
            ['name' => 'Neha Joshi',       'phone' => '9999000008'],
            ['name' => 'Suresh Reddy',     'phone' => '9999000009'],
            ['name' => 'Kavita Nair',      'phone' => '9999000010'],
            ['name' => 'Manoj Tiwari',     'phone' => '9999000011'],
            ['name' => 'Pooja Desai',      'phone' => '9999000012'],
            ['name' => 'Arjun Malhotra',   'phone' => '9999000013'],
            ['name' => 'Divya Kapoor',     'phone' => '9999000014'],
            ['name' => 'Sanjay Bansal',    'phone' => '9999000015'],
        ];

        foreach ($customers as $c) {
            Customer::updateOrCreate(
                ['phone' => $c['phone']],   // unique key
                ['name'  => $c['name']]
            );
        }

        $this->command->info('✅ ' . count($customers) . ' customers seeded successfully!');
    }
}