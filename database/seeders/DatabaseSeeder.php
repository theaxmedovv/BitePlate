<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Patterns\Factory\StarterFactory;
use App\Patterns\Factory\MainCourseFactory;
use App\Patterns\Factory\DessertFactory;
use App\Patterns\Factory\BeverageFactory;
use App\Patterns\Factory\ComboFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── Tables ────────────────────────────────────────────────────────────
        $tableData = [
            ['number' => 1, 'capacity' => 2],
            ['number' => 2, 'capacity' => 2],
            ['number' => 3, 'capacity' => 4],
            ['number' => 4, 'capacity' => 4],
            ['number' => 5, 'capacity' => 6],
            ['number' => 6, 'capacity' => 6],
            ['number' => 7, 'capacity' => 8],
            ['number' => 8, 'capacity' => 8],
            ['number' => 9, 'capacity' => 10],
            ['number' => 10, 'capacity' => 12],
        ];

        foreach ($tableData as $t) {
            RestaurantTable::firstOrCreate(['number' => $t['number']], array_merge($t, ['state' => 'free']));
        }

        // ── Staff ─────────────────────────────────────────────────────────────
        $staffData = [
            ['name' => 'Alice Johnson',  'role' => 'manager',   'email' => 'alice@biteplate.com',  'pin' => '1234'],
            ['name' => 'Marco Rossi',    'role' => 'head_chef', 'email' => 'marco@biteplate.com',  'pin' => '2345'],
            ['name' => 'Sophie Clarke', 'role' => 'waiter',    'email' => 'sophie@biteplate.com', 'pin' => '3456'],
            ['name' => 'James Okafor',  'role' => 'waiter',    'email' => 'james@biteplate.com',  'pin' => '4567'],
            ['name' => 'Priya Patel',   'role' => 'cashier',   'email' => 'priya@biteplate.com',  'pin' => '5678'],
        ];

        foreach ($staffData as $s) {
            Staff::firstOrCreate(['email' => $s['email']], $s);
        }

        // ── Menu Items (via Factory Method pattern) ────────────────────────────
        $starter  = new StarterFactory();
        $main     = new MainCourseFactory();
        $dessert  = new DessertFactory();
        $beverage = new BeverageFactory();
        $combo    = new ComboFactory();

        $menuItems = [
            // Starters
            [$starter,  'Tomato & Basil Soup',       4.95,  'Classic homemade soup with crusty bread.',     ['gluten']],
            [$starter,  'Prawn Cocktail',             7.50,  'Classic British starter.',                      ['shellfish']],
            [$starter,  'Garlic Mushrooms',           5.50,  'Pan-fried in garlic butter.',                   ['dairy', 'gluten']],
            [$starter,  'Caesar Salad',               6.00,  'Romaine, parmesan, croutons.',                  ['gluten', 'dairy', 'eggs']],

            // Mains
            [$main,     'Grilled Salmon',            16.95, 'Atlantic salmon fillet, seasonal veg.',          ['fish']],
            [$main,     'Beef Burger',               13.50, '8oz beef patty, brioche bun, fries.',            ['gluten', 'dairy']],
            [$main,     'Vegetable Lasagne',         11.50, 'Layers of roasted vegetables & béchamel.',       ['gluten', 'dairy']],
            [$main,     'Chicken Tikka Masala',      14.00, 'Classic curry, basmati rice & naan.',            ['gluten', 'dairy', 'nuts']],
            [$main,     'Fish & Chips',              12.95, 'Beer-battered cod, chunky chips, mushy peas.',   ['gluten', 'fish']],
            [$main,     'Mushroom Risotto',          12.00, 'Arborio rice, wild mushrooms, parmesan.',        ['dairy']],

            // Desserts
            [$dessert,  'Chocolate Brownie',          6.50, 'Warm brownie, vanilla ice cream.',               ['gluten', 'dairy', 'eggs']],
            [$dessert,  'Lemon Cheesecake',           6.00, 'Baked cheesecake, raspberry coulis.',            ['gluten', 'dairy', 'eggs']],
            [$dessert,  'Sticky Toffee Pudding',      6.50, 'With clotted cream.',                            ['gluten', 'dairy', 'eggs']],

            // Beverages
            [$beverage, 'Still Water',                2.00, '500ml bottle.',                                  []],
            [$beverage, 'Sparkling Water',            2.50, '500ml bottle.',                                  []],
            [$beverage, 'Orange Juice',               3.00, 'Freshly squeezed.',                              []],
            [$beverage, 'House Lemonade',             3.50, 'Homemade, mint & ice.',                          []],
            [$beverage, 'Coffee',                     2.80, 'Espresso, Americano, Latte or Cappuccino.',      ['dairy']],

            // Combo
            [$combo,    'Lunch Deal (Soup+Main+Water)', 14.95, 'Any starter + any main + still water.',       []],
            [$combo,    'Family Feast',               49.95, '4 mains + 4 drinks + 2 desserts.',              []],
        ];

        foreach ($menuItems as [$factory, $name, $price, $desc, $allergens]) {
            // Only create if not already seeded
            if (!\App\Models\MenuItem::where('name', $name)->exists()) {
                $factory->create($name, $price, $desc, $allergens);
            }
        }
    }
}
