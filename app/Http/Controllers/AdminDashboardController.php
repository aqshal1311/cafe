<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Dashboard statistics
        $stats = [
            'total_menus' => Menu::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_customers' => Customer::count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_revenue' => Payment::where('status', 'completed')
                                    ->whereDate('created_at', today())
                                    ->sum('amount')
        ];

        // Recent orders
        $recent_orders = Order::with(['customer', 'payment'])
                             ->orderBy('created_at', 'desc')
                             ->limit(5)
                             ->get();

        // Popular menus (based on order items)
        $popular_menus = DB::table('order_items')
                          ->select('menu_name', DB::raw('SUM(quantity) as total_ordered'))
                          ->groupBy('menu_name')
                          ->orderBy('total_ordered', 'desc')
                          ->limit(5)
                          ->get();

        return view('admin.dashboard-new', compact('stats', 'recent_orders', 'popular_menus'));
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        // Sales summary
        $sales_summary = Payment::where('status', 'completed')
                               ->whereBetween('created_at', [$startDate, $endDate])
                               ->selectRaw('
                                   COUNT(*) as total_transactions,
                                   SUM(amount) as total_revenue,
                                   AVG(amount) as average_transaction,
                                   DATE(created_at) as sale_date
                               ')
                               ->groupBy('sale_date')
                               ->orderBy('sale_date', 'desc')
                               ->get();

        // Payment method breakdown
        $payment_methods = Payment::where('status', 'completed')
                                 ->whereBetween('created_at', [$startDate, $endDate])
                                 ->selectRaw('
                                     payment_method,
                                     COUNT(*) as count,
                                     SUM(amount) as total
                                 ')
                                 ->groupBy('payment_method')
                                 ->get();

        // Top selling items
        $top_items = DB::table('order_items')
                      ->join('orders', 'order_items.order_id', '=', 'orders.id')
                      ->join('payments', 'orders.id', '=', 'payments.order_id')
                      ->where('payments.status', 'completed')
                      ->whereBetween('orders.created_at', [$startDate, $endDate])
                      ->selectRaw('
                          order_items.menu_name,
                          SUM(order_items.quantity) as total_quantity,
                          SUM(order_items.subtotal) as total_revenue
                      ')
                      ->groupBy('order_items.menu_name')
                      ->orderBy('total_quantity', 'desc')
                      ->limit(10)
                      ->get();

        return view('admin.sales-report', compact(
            'sales_summary', 
            'payment_methods', 
            'top_items', 
            'startDate', 
            'endDate'
        ));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'tax_rate' => 'required|numeric|min:0|max:1',
            'currency' => 'required|string|max:10',
        ]);

        // In a real application, you would save these to a settings table or config
        // For now, we'll just return success
        return redirect()->route('admin.settings')
                        ->with('success', 'Pengaturan berhasil diperbarui!');
    }
}