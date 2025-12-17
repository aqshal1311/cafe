<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PaymentSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create sample categories
        $categories = [
            ['nama' => 'Beverages'],
            ['nama' => 'Main Course'],
            ['nama' => 'Desserts'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::firstOrCreate($category);
        }

        // Create sample menus
        $menus = [
            ['nama' => 'Coffee', 'harga' => 25000, 'kategori' => 'Beverages', 'deskripsi' => 'Fresh brewed coffee'],
            ['nama' => 'Tea', 'harga' => 20000, 'kategori' => 'Beverages', 'deskripsi' => 'Hot tea'],
            ['nama' => 'Nasi Goreng', 'harga' => 35000, 'kategori' => 'Main Course', 'deskripsi' => 'Indonesian fried rice'],
            ['nama' => 'Mie Ayam', 'harga' => 30000, 'kategori' => 'Main Course', 'deskripsi' => 'Chicken noodles'],
            ['nama' => 'Ice Cream', 'harga' => 15000, 'kategori' => 'Desserts', 'deskripsi' => 'Vanilla ice cream'],
        ];

        foreach ($menus as $menu) {
            \App\Models\Menu::firstOrCreate(['nama' => $menu['nama']], $menu);
        }

        // Create sample customer
        $customer = \App\Models\Customer::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'nama' => 'John Doe',
                'email' => 'customer@example.com',
                'password' => bcrypt('password123')
            ]
        );

        // Create sample order
        $order = \App\Models\Order::create([
            'order_number' => \App\Models\Order::generateOrderNumber(),
            'customer_id' => $customer->id,
            'subtotal' => 80000,
            'tax_amount' => 8000,
            'total_amount' => 88000,
            'status' => 'confirmed',
            'notes' => 'Sample order for testing'
        ]);

        // Create sample order items
        $orderItems = [
            [
                'order_id' => $order->id,
                'menu_id' => 1,
                'menu_name' => 'Coffee',
                'menu_price' => 25000,
                'quantity' => 2,
                'subtotal' => 50000,
            ],
            [
                'order_id' => $order->id,
                'menu_id' => 3,
                'menu_name' => 'Nasi Goreng',
                'menu_price' => 35000,
                'quantity' => 1,
                'subtotal' => 35000,
            ]
        ];

        foreach ($orderItems as $item) {
            \App\Models\OrderItem::create($item);
        }

        // Create sample payment
        \App\Models\Payment::create([
            'payment_number' => \App\Models\Payment::generatePaymentNumber(),
            'order_id' => $order->id,
            'amount' => 88000,
            'payment_method' => 'cash',
            'status' => 'completed',
            'paid_at' => now()
        ]);
    }
}
