<?php
namespace Database\Seeders;
use App\Models\Waiter;
use Illuminate\Database\Seeder;

class WaiterSeeder extends Seeder
{
    public function run(): void
    {
        $waiters = [
            ['name' => 'Ravi Kumar',     'phone' => '9876543210', 'email' => 'ravi.kumar@restaurant.com',     'status' => 'active'],
            ['name' => 'Suresh Patel',   'phone' => '9876543211', 'email' => 'suresh.patel@restaurant.com',   'status' => 'active'],
            ['name' => 'Amit Sharma',    'phone' => '9876543212', 'email' => 'amit.sharma@restaurant.com',    'status' => 'active'],
            ['name' => 'Priya Singh',    'phone' => '9876543213', 'email' => 'priya.singh@restaurant.com',    'status' => 'active'],
            ['name' => 'Vikram Yadav',   'phone' => '9876543214', 'email' => 'vikram.yadav@restaurant.com',   'status' => 'active'],
            ['name' => 'Anjali Verma',   'phone' => '9876543215', 'email' => 'anjali.verma@restaurant.com',   'status' => 'active'],
            ['name' => 'Rahul Gupta',    'phone' => '9876543216', 'email' => 'rahul.gupta@restaurant.com',    'status' => 'active'],
            ['name' => 'Neha Joshi',     'phone' => '9876543217', 'email' => 'neha.joshi@restaurant.com',     'status' => 'active'],
            ['name' => 'Sanjay Mehta',   'phone' => '9876543218', 'email' => 'sanjay.mehta@restaurant.com',   'status' => 'active'],
            ['name' => 'Kavita Reddy',   'phone' => '9876543219', 'email' => 'kavita.reddy@restaurant.com',   'status' => 'inactive'],
            ['name' => 'Manoj Tiwari',   'phone' => '9876543220', 'email' => 'manoj.tiwari@restaurant.com',   'status' => 'active'],
            ['name' => 'Pooja Nair',     'phone' => '9876543221', 'email' => 'pooja.nair@restaurant.com',     'status' => 'active'],
        ];

        foreach ($waiters as $w) {
            Waiter::updateOrCreate(
                ['phone' => $w['phone']],   // unique key
                [
                    'name'   => $w['name'],
                    'email'  => $w['email'],
                    'status' => $w['status'],
                ]
            );
        }

        $this->command->info('✅ ' . count($waiters) . ' waiters seeded successfully!');
    }
}