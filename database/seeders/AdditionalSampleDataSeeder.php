<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Menu;

class AdditionalSampleDataSeeder extends Seeder
{
    public function run()
    {
        // Create additional customers
        $customers = [
            [
                'nama' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'password' => bcrypt('password123')
            ],
            [
                'nama' => 'Bob Smith',
                'email' => 'bob@example.com',
                'password' => bcrypt('password123')
            ],
            [
                'nama' => 'Carol Davis',
                'email' => 'carol@example.com',
                'password' => bcrypt('password123')
            ],
            [
                'nama' => 'David Wilson',
                'email' => 'david@example.com',
                'password' => bcrypt('password123')
            ]
        ];

        foreach ($customers as $customerData) {
            Customer::firstOrCreate(
                ['email' => $customerData['email']],
                $customerData
            );
        }

        // Get all customers and menus
        $allCustomers = Customer::all();
        $allMenus = Menu::all();

        // Create additional orders for the past few days
        $dates = [
            now()->subDays(3),
            now()->subDays(2),
            now()->subDays(1),
            now(),
        ];

        foreach ($dates as $date) {
            // Create 2-4 orders per day
            $ordersPerDay = rand(2, 4);
            
            for ($i = 0; $i < $ordersPerDay; $i++) {
                $customer = $allCustomers->random();
                
                // Calculate order totals
                $subtotal = 0;
                $orderItems = [];
                
                // Add 1-3 random menu items per order
                $itemCount = rand(1, 3);
                $selectedMenus = $allMenus->random($itemCount);
                
                foreach ($selectedMenus as $menu) {
                    $quantity = rand(1, 3);
                    $itemSubtotal = $menu->harga * $quantity;
                    $subtotal += $itemSubtotal;
                    
                    $orderItems[] = [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->nama,
                        'menu_price' => $menu->harga,
                        'quantity' => $quantity,
                        'subtotal' => $itemSubtotal,
                        'special_instructions' => rand(0, 1) ? 'Extra hot' : null
                    ];
                }
                
                $taxAmount = $subtotal * 0.1; // 10% tax
                $totalAmount = $subtotal + $taxAmount;
                
                // Create order
                $order = Order::create([
                    'order_number' => 'ORD-' . $date->format('Ymd') . '-' . str_pad(Order::whereDate('created_at', $date->format('Y-m-d'))->count() + 1, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'status' => collect(['pending', 'confirmed', 'preparing', 'ready', 'completed'])->random(),
                    'notes' => 'Sample order for ' . $date->format('Y-m-d'),
                    'created_at' => $date,
                    'updated_at' => $date
                ]);
                
                // Create order items
                foreach ($orderItems as $itemData) {
                    OrderItem::create(array_merge($itemData, [
                        'order_id' => $order->id,
                        'created_at' => $date,
                        'updated_at' => $date
                    ]));
                }
                
                // Create payment (80% chance of having payment)
                if (rand(1, 10) <= 8) {
                    Payment::create([
                        'payment_number' => 'PAY-' . $date->format('Ymd') . '-' . str_pad(Payment::whereDate('created_at', $date->format('Y-m-d'))->count() + 1, 4, '0', STR_PAD_LEFT),
                        'order_id' => $order->id,
                        'amount' => $totalAmount,
                        'payment_method' => collect(['cash', 'card', 'digital_wallet'])->random(),
                        'status' => 'completed',
                        'paid_at' => $date->addMinutes(rand(5, 30)),
                        'created_at' => $date,
                        'updated_at' => $date
                    ]);
                    
                    // Update order status to confirmed if payment is completed
                    $order->update(['status' => 'completed']);
                }
            }
        }
        
        echo "Additional sample data created successfully!\n";
        echo "Total Customers: " . Customer::count() . "\n";
        echo "Total Orders: " . Order::count() . "\n";
        echo "Total Payments: " . Payment::count() . "\n";
    }
}