<?php

namespace Database\Seeders;

use App\Models\KcInventory;
use App\Models\KcProduct;
use App\Models\KcSetting;
use App\Models\KcSupplier;
use App\Models\KcUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KapeCarretoSeeder extends Seeder
{
    public function run(): void
    {
        KcSetting::updateOrCreate(
            ['id' => 1],
            ['cart_location' => 'Calapan City, Oriental Mindoro']
        );

        KcUser::updateOrCreate(
            ['email' => 'admin@kapecarreto.ph'],
            [
                'name' => 'Cart Owner Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $manager = KcUser::updateOrCreate(
            ['email' => 'manager@kapecarreto.ph'],
            [
                'name' => 'Cart Manager',
                'password' => Hash::make('password123'),
                'refund_pin_hash' => Hash::make('1234'),
                'role' => 'manager',
                'is_active' => true,
            ]
        );

        KcUser::updateOrCreate(
            ['email' => 'staff1@kapecarreto.ph'],
            [
                'name' => 'Barista Staff 1',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'shift_schedule' => 'MWF',
                'manager_id' => $manager->id,
                'is_active' => true,
            ]
        );

        KcUser::updateOrCreate(
            ['email' => 'customer@kapecarreto.ph'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        $supplier = KcSupplier::updateOrCreate(
            ['name' => 'Mindoro Coffee & Dairy Supply'],
            [
                'contact_person' => 'Ramon Reyes',
                'phone' => '0917-555-0142',
                'items_supplied' => 'Arabica Espresso Beans, Fresh Milk, Oat Milk (1L), 16oz Clear Cart Cups',
            ]
        );

        $products = [
            ['code' => 'AM', 'name' => 'Americano', 'ingredients' => 'Double Espresso, Hot Water', 'category' => 'Coffee', 'price' => 95],
            ['code' => 'IL', 'name' => 'Iced Latte', 'ingredients' => 'Espresso, Milk, Ice', 'category' => 'Coffee', 'price' => 120],
            ['code' => 'CM', 'name' => 'Caramel Macchiato', 'ingredients' => 'Espresso, Milk, Caramel Syrup, Ice', 'category' => 'Coffee', 'price' => 135],
            ['code' => 'ML', 'name' => 'Matcha Latte', 'ingredients' => 'Ceremonial Matcha, Fresh Milk, Ice', 'category' => 'Non-Coffee', 'price' => 135],
            ['code' => 'LS', 'name' => 'Lemon Soda', 'ingredients' => 'Fresh Lemon, Sparkling Water, Syrup', 'category' => 'Soda', 'price' => 95],
            ['code' => 'BC', 'name' => 'Butter Croissant', 'ingredients' => 'Flour, Cultured Butter, Yeast', 'category' => 'Pastry', 'price' => 110],
        ];

        foreach ($products as $item) {
            KcProduct::updateOrCreate(
                ['name' => $item['name']],
                [
                    'code' => $item['code'],
                    'ingredients' => $item['ingredients'],
                    'subtitle' => $item['ingredients'],
                    'category' => $item['category'],
                    'price' => $item['price'],
                ]
            );
        }

        $inventories = [
            ['item_name' => 'Arabica Espresso Beans', 'unit' => 'kg', 'stock_qty' => 12, 'is_perishable' => false, 'expiration_date' => null],
            ['item_name' => 'Fresh Milk', 'unit' => 'cartons', 'stock_qty' => 24, 'is_perishable' => true, 'expiration_date' => now()->addDays(7)->toDateString()],
            ['item_name' => 'Oat Milk (1L)', 'unit' => 'cartons', 'stock_qty' => 15, 'is_perishable' => true, 'expiration_date' => now()->addDays(14)->toDateString()],
            ['item_name' => '16oz Clear Cart Cups', 'unit' => 'pcs', 'stock_qty' => 300, 'is_perishable' => false, 'expiration_date' => null],
        ];

        foreach ($inventories as $inv) {
            KcInventory::updateOrCreate(
                ['item_name' => $inv['item_name']],
                [
                    'unit' => $inv['unit'],
                    'stock_qty' => $inv['stock_qty'],
                    'reorder_level' => 5,
                    'is_perishable' => $inv['is_perishable'],
                    'expiration_date' => $inv['expiration_date'],
                    'supplier_id' => $supplier->id,
                ]
            );
        }
    }
}