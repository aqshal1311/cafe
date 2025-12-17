<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function generateByPayment($paymentId)
    {
        $payment = Payment::with(['order.orderItems', 'order.customer'])->findOrFail($paymentId);
        
        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Receipt can only be generated for completed payments'
            ], 400);
        }

        $receipt = $this->formatReceipt($payment);

        return response()->json([
            'success' => true,
            'receipt' => $receipt
        ]);
    }

    public function generateByOrder($orderId)
    {
        $order = Order::with(['orderItems', 'customer', 'payment'])->findOrFail($orderId);
        
        if (!$order->payment || $order->payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Receipt can only be generated for orders with completed payments'
            ], 400);
        }

        $receipt = $this->formatReceipt($order->payment);

        return response()->json([
            'success' => true,
            'receipt' => $receipt
        ]);
    }

    public function printReceipt($paymentId)
    {
        $payment = Payment::with(['order.orderItems', 'order.customer'])->findOrFail($paymentId);
        
        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Receipt can only be printed for completed payments'
            ], 400);
        }

        $receipt = $this->formatReceipt($payment);
        $printableReceipt = $this->formatPrintableReceipt($receipt);

        return response($printableReceipt)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="receipt-' . $payment->payment_number . '.txt"');
    }

    private function formatReceipt($payment)
    {
        $order = $payment->order;
        
        return [
            'receipt_info' => [
                'payment_number' => $payment->payment_number,
                'order_number' => $order->order_number,
                'date' => $payment->paid_at->format('Y-m-d H:i:s'),
                'cashier' => 'System', // You can modify this based on your auth system
            ],
            'customer_info' => [
                'name' => $order->customer->nama,
                'email' => $order->customer->email,
            ],
            'items' => $order->orderItems->map(function ($item) {
                return [
                    'name' => $item->menu_name,
                    'price' => number_format($item->menu_price, 2),
                    'quantity' => $item->quantity,
                    'subtotal' => number_format($item->subtotal, 2),
                    'special_instructions' => $item->special_instructions,
                ];
            }),
            'totals' => [
                'subtotal' => number_format($order->subtotal, 2),
                'tax_amount' => number_format($order->tax_amount, 2),
                'total_amount' => number_format($order->total_amount, 2),
            ],
            'payment_info' => [
                'method' => ucfirst(str_replace('_', ' ', $payment->payment_method)),
                'amount_paid' => number_format($payment->amount, 2),
                'transaction_id' => $payment->transaction_id,
                'status' => ucfirst($payment->status),
            ],
            'notes' => $order->notes,
        ];
    }

    private function formatPrintableReceipt($receipt)
    {
        $output = "";
        $output .= "=====================================\n";
        $output .= "           PAYMENT RECEIPT           \n";
        $output .= "=====================================\n\n";
        
        $output .= "Receipt #: " . $receipt['receipt_info']['payment_number'] . "\n";
        $output .= "Order #: " . $receipt['receipt_info']['order_number'] . "\n";
        $output .= "Date: " . $receipt['receipt_info']['date'] . "\n";
        $output .= "Cashier: " . $receipt['receipt_info']['cashier'] . "\n\n";
        
        $output .= "Customer: " . $receipt['customer_info']['name'] . "\n";
        $output .= "Email: " . $receipt['customer_info']['email'] . "\n\n";
        
        $output .= "=====================================\n";
        $output .= "ITEMS ORDERED\n";
        $output .= "=====================================\n";
        
        foreach ($receipt['items'] as $item) {
            $output .= $item['name'] . "\n";
            $output .= "  " . $item['quantity'] . " x $" . $item['price'] . " = $" . $item['subtotal'] . "\n";
            if ($item['special_instructions']) {
                $output .= "  Note: " . $item['special_instructions'] . "\n";
            }
            $output .= "\n";
        }
        
        $output .= "=====================================\n";
        $output .= "Subtotal:        $" . $receipt['totals']['subtotal'] . "\n";
        $output .= "Tax:             $" . $receipt['totals']['tax_amount'] . "\n";
        $output .= "-------------------------------------\n";
        $output .= "TOTAL:           $" . $receipt['totals']['total_amount'] . "\n";
        $output .= "=====================================\n\n";
        
        $output .= "Payment Method: " . $receipt['payment_info']['method'] . "\n";
        $output .= "Amount Paid: $" . $receipt['payment_info']['amount_paid'] . "\n";
        if ($receipt['payment_info']['transaction_id']) {
            $output .= "Transaction ID: " . $receipt['payment_info']['transaction_id'] . "\n";
        }
        $output .= "Status: " . $receipt['payment_info']['status'] . "\n\n";
        
        if ($receipt['notes']) {
            $output .= "Notes: " . $receipt['notes'] . "\n\n";
        }
        
        $output .= "=====================================\n";
        $output .= "     Thank you for your business!    \n";
        $output .= "=====================================\n";
        
        return $output;
    }
}
