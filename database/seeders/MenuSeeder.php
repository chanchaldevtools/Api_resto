<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // ────────────────────────────────────────
        // Category slugs se categories fetch karo
        // (CategorySeeder ke baad chalao)
        // ────────────────────────────────────────
        $categories = Category::all()->keyBy('name');

        if ($categories->isEmpty()) {
            $this->command->error('❌ Categories nahi mile. Pehle CategorySeeder chalao.');
            return;
        }

        // ────────────────────────────────────────
        // Menu data — variants + addons ke saath
        // ────────────────────────────────────────
        $menus = [

            // ═══════════════════════════════════════
            // 🍕 PIZZA (VEG)
            // ═══════════════════════════════════════
            [
                'category'   => 'Pizza',
                'name'       => 'Margherita Pizza',
                'price'      => 200,
                'type'       => 'VEG',
                'image'      => null,
                'description'=> 'Classic cheese pizza with tomato sauce',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 200, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 350],
                ],
                'addons'     => [
                    ['name' => 'Extra Cheese', 'price' => 40],
                    ['name' => 'Extra Sauce',  'price' => 20],
                    ['name' => 'Extra Chili',  'price' => 30],
                ],
            ],
            [
                'category'   => 'Pizza',
                'name'       => 'Farmhouse Pizza',
                'price'      => 280,
                'type'       => 'VEG',
                'description'=> 'Loaded with onion, capsicum, tomato, mushroom',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 280, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 480],
                ],
                'addons'     => [
                    ['name' => 'Extra Cheese', 'price' => 40],
                    ['name' => 'Extra Mayo',   'price' => 60],
                ],
            ],
            [
                'category'   => 'Pizza',
                'name'       => 'Paneer Tikka Pizza',
                'price'      => 320,
                'type'       => 'VEG',
                'description'=> 'Spicy paneer tikka on cheese base',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 320, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 550],
                ],
                'addons'     => [
                    ['name' => 'Extra Cheese', 'price' => 40],
                    ['name' => 'Extra Paneer', 'price' => 50],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍗 CHICKEN BIRYANI (NONVEG)
            // ═══════════════════════════════════════
            [
                'category'   => 'Chicken Biryani',
                'name'       => 'Chicken Dum Biryani',
                'price'      => 250,
                'type'       => 'NONVEG',
                'description'=> 'Hyderabadi style dum biryani',
                'variants'   => [
                    ['name' => 'Half Plate',  'price' => 200, 'is_default' => true],
                    ['name' => 'Full Plate',  'price' => 350],
                    ['name' => 'Family Pack', 'price' => 700],
                ],
                'addons'     => [
                    ['name' => 'Extra Raita',   'price' => 30],
                    ['name' => 'Extra Gravy',   'price' => 50],
                    ['name' => 'Extra Chicken', 'price' => 100],
                ],
            ],
            [
                'category'   => 'Chicken Biryani',
                'name'       => 'Chicken Fried Rice Biryani',
                'price'      => 230,
                'type'       => 'NONVEG',
                'description'=> 'Biryani with fried rice base',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 230, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 400],
                ],
                'addons'     => [
                    ['name' => 'Extra Raita',   'price' => 30],
                    ['name' => 'Extra Gravy',   'price' => 50],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍔 BURGERS (VEG + NONVEG)
            // ═══════════════════════════════════════
            [
                'category'   => 'Burgers',
                'name'       => 'Veg Aloo Tikki Burger',
                'price'      => 80,
                'type'       => 'VEG',
                'description'=> 'Crispy aloo tikki patty',
                'variants'   => [
                    ['name' => 'Regular', 'price' => 80,  'is_default' => true],
                    ['name' => 'Large',   'price' => 120],
                ],
                'addons'     => [
                    ['name' => 'Extra Cheese', 'price' => 25],
                    ['name' => 'Extra Patty',  'price' => 40],
                ],
            ],
            [
                'category'   => 'Burgers',
                'name'       => 'Chicken Crispy Burger',
                'price'      => 120,
                'type'       => 'NONVEG',
                'description'=> 'Crispy chicken patty with mayo',
                'variants'   => [
                    ['name' => 'Regular', 'price' => 120, 'is_default' => true],
                    ['name' => 'Large',   'price' => 170],
                ],
                'addons'     => [
                    ['name' => 'Extra Cheese',  'price' => 25],
                    ['name' => 'Extra Chicken', 'price' => 50],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍜 CHINESE VEG
            // ═══════════════════════════════════════
            [
                'category'   => 'Chinese Veg',
                'name'       => 'Veg Hakka Noodles',
                'price'      => 150,
                'type'       => 'VEG',
                'description'=> 'Stir-fried noodles with veggies',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 150, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 250],
                ],
                'addons'     => [
                    ['name' => 'Extra Veggies', 'price' => 30],
                    ['name' => 'Extra Schezwan', 'price' => 20],
                ],
            ],
            [
                'category'   => 'Chinese Veg',
                'name'       => 'Veg Manchurian Gravy',
                'price'      => 180,
                'type'       => 'VEG',
                'description'=> 'Manchurian balls in spicy gravy',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 180, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 300],
                ],
                'addons'     => [
                    ['name' => 'Extra Gravy',   'price' => 30],
                    ['name' => 'Extra Schezwan','price' => 20],
                ],
            ],

            // ═══════════════════════════════════════
            // 🥗 STARTERS (VEG)
            // ═══════════════════════════════════════
            [
                'category'   => 'Starters',
                'name'       => 'Paneer Tikka',
                'price'      => 220,
                'type'       => 'VEG',
                'description'=> 'Grilled paneer with spices',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 220, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 400],
                ],
                'addons'     => [
                    ['name' => 'Extra Chutney', 'price' => 15],
                    ['name' => 'Extra Paneer',  'price' => 60],
                ],
            ],
            [
                'category'   => 'Starters',
                'name'       => 'Veg Spring Roll',
                'price'      => 140,
                'type'       => 'VEG',
                'description'=> 'Crispy veg spring rolls',
                'variants'   => [
                    ['name' => '4 Pieces', 'price' => 140, 'is_default' => true],
                    ['name' => '8 Pieces', 'price' => 260],
                ],
                'addons'     => [
                    ['name' => 'Extra Sauce', 'price' => 20],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍗 CHICKEN STARTERS (NONVEG)
            // ═══════════════════════════════════════
            [
                'category'   => 'Chicken Starters',
                'name'       => 'Chicken 65',
                'price'      => 250,
                'type'       => 'NONVEG',
                'description'=> 'Spicy deep-fried chicken',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 250, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 450],
                ],
                'addons'     => [
                    ['name' => 'Extra Chutney', 'price' => 15],
                    ['name' => 'Extra Chicken', 'price' => 100],
                ],
            ],
            [
                'category'   => 'Chicken Starters',
                'name'       => 'Chicken Lollipop',
                'price'      => 280,
                'type'       => 'NONVEG',
                'description'=> 'Crispy chicken lollipops',
                'variants'   => [
                    ['name' => '6 Pieces',  'price' => 280, 'is_default' => true],
                    ['name' => '12 Pieces', 'price' => 520],
                ],
                'addons'     => [
                    ['name' => 'Extra Sauce',   'price' => 20],
                    ['name' => 'Extra Chicken', 'price' => 100],
                ],
            ],

            // ═══════════════════════════════════════
            // 🥤 BEVERAGES
            // ═══════════════════════════════════════
            [
                'category'   => 'Beverages',
                'name'       => 'Masala Chai',
                'price'      => 30,
                'type'       => 'VEG',
                'description'=> 'Indian spiced tea',
                'variants'   => [
                    ['name' => 'Small', 'price' => 30, 'is_default' => true],
                    ['name' => 'Large', 'price' => 50],
                ],
                'addons'     => [
                    ['name' => 'Extra Sugar', 'price' => 5],
                ],
            ],
            [
                'category'   => 'Beverages',
                'name'       => 'Cold Coffee',
                'price'      => 80,
                'type'       => 'VEG',
                'description'=> 'Chilled coffee with ice cream',
                'variants'   => [
                    ['name' => 'Regular', 'price' => 80,  'is_default' => true],
                    ['name' => 'Large',   'price' => 120],
                ],
                'addons'     => [
                    ['name' => 'Extra Ice Cream', 'price' => 30],
                    ['name' => 'Extra Chocolate', 'price' => 20],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍰 DESSERTS
            // ═══════════════════════════════════════
            [
                'category'   => 'Desserts',
                'name'       => 'Chocolate Brownie',
                'price'      => 120,
                'type'       => 'VEG',
                'description'=> 'Warm chocolate brownie with ice cream',
                'variants'   => [
                    ['name' => 'Single', 'price' => 120, 'is_default' => true],
                    ['name' => 'Double', 'price' => 200],
                ],
                'addons'     => [
                    ['name' => 'Extra Ice Cream', 'price' => 30],
                    ['name' => 'Extra Chocolate Sauce', 'price' => 20],
                ],
            ],
            [
                'category'   => 'Desserts',
                'name'       => 'Gulab Jamun',
                'price'      => 80,
                'type'       => 'VEG',
                'description'=> 'Soft milk dumplings in sugar syrup',
                'variants'   => [
                    ['name' => '2 Pieces', 'price' => 80,  'is_default' => true],
                    ['name' => '4 Pieces', 'price' => 150],
                ],
                'addons'     => [],
            ],

            // ═══════════════════════════════════════
            // 🍜 CHINESE NONVEG
            // ═══════════════════════════════════════
            [
                'category'   => 'Chinese NonVeg',
                'name'       => 'Chicken Hakka Noodles',
                'price'      => 200,
                'type'       => 'NONVEG',
                'description'=> 'Stir-fried noodles with chicken',
                'variants'   => [
                    ['name' => 'Half Plate', 'price' => 200, 'is_default' => true],
                    ['name' => 'Full Plate', 'price' => 340],
                ],
                'addons'     => [
                    ['name' => 'Extra Chicken', 'price' => 80],
                    ['name' => 'Extra Schezwan', 'price' => 20],
                ],
            ],

            // ═══════════════════════════════════════
            // 🍖 TANDOORI
            // ═══════════════════════════════════════
            [
                'category'   => 'Tandoori',
                'name'       => 'Tandoori Chicken',
                'price'      => 350,
                'type'       => 'NONVEG',
                'description'=> 'Whole tandoori chicken',
                'variants'   => [
                    ['name' => 'Half', 'price' => 350, 'is_default' => true],
                    ['name' => 'Full', 'price' => 650],
                ],
                'addons'     => [
                    ['name' => 'Extra Chutney', 'price' => 15],
                    ['name' => 'Extra Onion',   'price' => 10],
                ],
            ],
        ];

        // ────────────────────────────────────────
        // Insert loop
        // ────────────────────────────────────────
        $created = 0;

        foreach ($menus as $index => $data) {
            // Category resolve
            $category = $categories->get($data['category']);

            if (!$category) {
                $this->command->warn("⚠️  Category '{$data['category']}' nahi mili — '{$data['name']}' skip");
                continue;
            }

            // Menu create/update
            $menu = Menu::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name'        => $data['name'],
                ],
                [
                    
                    'image'        => $data['image'] ?? null,
                    'price'        => $data['price'],
                    'type'         => $data['type'],
                    'is_available' => true,
                    
                    
                ]
            );

            // ─── Variants sync ───
            $menu->variants()->delete();
            foreach ($data['variants'] ?? [] as $vIdx => $v) {
                $menu->variants()->create([
                    'name'       => $v['name'],
                    'price'      => $v['price'],
                   
                    'is_active'  => true,
                    
                ]);
            }

            // ─── Addons sync ───
            $menu->addons()->delete();
            foreach ($data['addons'] ?? [] as $aIdx => $a) {
                $menu->addons()->create([
                    'name'       => $a['name'],
                    'price'      => $a['price'],
                    'is_active'  => true,
                   
                ]);
            }

            $created++;
        }

        $this->command->info("✅ {$created} menus seeded successfully with variants & addons!");
    }
}