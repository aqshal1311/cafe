<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.special_instructions' => 'nullable|string',
            'tax_rate' => 'nullable|numeric|min:0|max:1',
            'notes' => 'nullable|string'
        ]);

        return DB::transaction(function () use ($request) {
            $taxRate = $request->tax_rate ?? 0.1; // Default 10% tax
            $subtotal = 0;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $request->customer_id,
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'status' => 'pending',
                'notes' => $request->notes
            ]);

            // Create order items
            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $itemSubtotal = $menu->harga * $item['quantity'];
                $subtotal += $itemSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->nama,
                    'menu_price' => $menu->harga,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                    'special_instructions' => $item['special_instructions'] ?? null
                ]);
            }

            // Update order totals
            $taxAmount = $subtotal * $taxRate;
            $totalAmount = $subtotal + $taxAmount;

            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'order' => $order->load(['orderItems', 'customer'])
            ], 201);
        });
    }

    public function show($id)
    {
        $order = Order::with(['orderItems', 'customer', 'payment'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    public function index(Request $request)
    {
        $query = Order::with(['customer', 'payment']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'order' => $order
        ]);
    }

    public function adminIndex()
    {
        $orders = Order::with(['customer', 'orderItems'])
                      ->orderBy('created_at', 'desc')
                      ->get();
        
        return view('admin.orders', compact('orders'));
    }

    public function adminShow($id)
    {
        $order = Order::with(['orderItems', 'customer', 'payment'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    public function storeFromCustomer(Request $request)
    {
        // Log the incoming request for debugging
        \Log::info('Customer order request received', [
            'data' => $request->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'nullable|email',
                'table_number' => 'required|integer|min:1',
                'items' => 'required|array|min:1',
                'items.*.menu_id' => 'required|exists:menus,id',
                'items.*.quantity' => 'required|integer|min:1',
                'notes' => 'nullable|string'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Customer order validation failed', [
                'errors' => $e->errors(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        }

        return DB::transaction(function () use ($request) {
            // Create or find customer
            $customer = Customer::firstOrCreate(
                ['email' => $request->customer_email ?: 'guest@cafe.com'],
                [
                    'nama' => $request->customer_name,
                    'email' => $request->customer_email ?: 'guest@cafe.com',
                    'password' => bcrypt('password123') // Default password for guest
                ]
            );

            $subtotal = 0;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'table_number' => $request->table_number,
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'status' => 'pending',
                'notes' => $request->notes
            ]);

            // Create order items
            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $itemSubtotal = $menu->harga * $item['quantity'];
                $subtotal += $itemSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->nama,
                    'menu_price' => $menu->harga,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal
                ]);
            }

            // Calculate totals (10% tax)
            $taxAmount = $subtotal * 0.1;
            $totalAmount = $subtotal + $taxAmount;

            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount
            ]);

            // Log successful order creation
            \Log::info('Customer order created successfully', [
                'order_number' => $order->order_number,
                'customer_name' => $customer->nama,
                'table_number' => $order->table_number,
                'total_amount' => $totalAmount,
                'items_count' => count($request->items)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'order' => $order->load(['orderItems', 'customer'])
            ], 201);
        });
    }
}
