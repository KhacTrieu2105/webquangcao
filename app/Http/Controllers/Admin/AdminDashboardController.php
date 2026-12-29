<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
            'total_boards' => AdvertisingBoard::count(),
            'available_boards' => AdvertisingBoard::where('status', 'available')->where('approval_status', 'approved')->count(),
            'booked_boards' => AdvertisingBoard::where('status', 'booked')->count(),
            'total_customers' => User::whereHas('role', fn ($q) => $q->where('slug', 'customer'))->count(),
            'total_sellers' => User::whereHas('role', fn ($q) => $q->where('slug', 'seller'))->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $pendingBoards = AdvertisingBoard::with(['seller', 'category'])->where('approval_status', 'pending')->latest()->take(5)->get();

        $revenueByMonth = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue, COUNT(*) as orders_count")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingBoards', 'revenueByMonth'));
    }

    public function reports(): View
    {
        $topBoards = AdvertisingBoard::with('category')
            ->withCount('orderItems')
            ->orderByDesc('views_count')
            ->take(10)
            ->get();

        $revenueByProvince = DB::table('order_items')
            ->join('advertising_boards', 'order_items.board_id', '=', 'advertising_boards.id')
            ->selectRaw('advertising_boards.province, COUNT(order_items.id) as bookings, SUM(order_items.subtotal) as revenue')
            ->groupBy('advertising_boards.province')
            ->orderByDesc('revenue')
            ->get();

        return view('admin.reports.index', compact('topBoards', 'revenueByProvince'));
    }
}
