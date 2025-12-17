<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:cash,card,digital_wallet,bank_transfer',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        return DB::transaction(function () use ($request) {
            $order = Order::findOrFail($request->order_id);

            // Check if payment already exists
            if ($order->payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment already exists for this order'
                ], 400);
            }

            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'transaction_id' => $request->transaction_id,
                'notes' => $request->notes,
                'paid_at' => now()
            ]);

            // Update order status
            $order->update(['status' => 'confirmed']);

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'payment' => $payment->load('order')
            ], 201);
        });
    }

    public function show($id)
    {
        $payment = Payment::with(['order.orderItems', 'order.customer'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'payment' => $payment
        ]);
    }

    public function index(Request $request)
    {
        $query = Payment::with(['order.customer']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'payments' => $payments
        ]);
    }

    public function refund(Request $request, $id)
    {
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Only completed payments can be refunded'
            ], 400);
        }

        $payment->update([
            'status' => 'refunded',
            'notes' => $request->notes
        ]);

        // Update order status
        $payment->order->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Payment refunded successfully',
            'payment' => $payment
        ]);
    }
}
