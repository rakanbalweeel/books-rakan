<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'month');
        $startDate = $this->getStartDate($period, $request);
        $endDate = $request->input('end_date') ? now()->parse($request->input('end_date'))->endOfDay() : now()->endOfDay();

        // Revenue stats
        $revenue = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedOrders = Order::where('status', 'completed')->whereBetween('created_at', [$startDate, $endDate])->count();
        $pendingOrders = Order::where('status', 'pending')->whereBetween('created_at', [$startDate, $endDate])->count();
        $cancelledOrders = Order::where('status', 'cancelled')->whereBetween('created_at', [$startDate, $endDate])->count();

        $newUsers = User::where('role', 'user')->whereBetween('created_at', [$startDate, $endDate])->count();

        // Order status breakdown
        $ordersByStatus = Order::whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as total'), DB::raw('sum(total_amount) as amount'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Top selling books
        $topBooks = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('books', 'books.id', '=', 'order_items.book_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'books.id',
                'books.title',
                'books.author',
                'books.price',
                'books.stock',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('books.id', 'books.title', 'books.author', 'books.price', 'books.stock')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        // Revenue by category
        $revenueByCategory = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('books', 'books.id', '=', 'order_items.book_id')
            ->join('categories', 'categories.id', '=', 'books.category_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        // Daily revenue chart data (last 30 days or within period)
        $dailyRevenue = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as orders'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Top customers
        $topCustomers = Order::where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id) as total_orders'),
                DB::raw('SUM(orders.total_amount) as total_spent')
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        // Low stock books
        $lowStockBooks = Book::where('is_active', true)
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'period', 'startDate', 'endDate',
            'revenue', 'totalOrders', 'completedOrders', 'pendingOrders', 'cancelledOrders',
            'newUsers', 'ordersByStatus',
            'topBooks', 'revenueByCategory', 'dailyRevenue',
            'topCustomers', 'lowStockBooks'
        ));
    }

    private function getStartDate(string $period, Request $request)
    {
        if ($request->input('start_date')) {
            return now()->parse($request->input('start_date'))->startOfDay();
        }

        return match ($period) {
            'today' => now()->startOfDay(),
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            'all' => now()->subYears(10),
            default => now()->startOfMonth(),
        };
    }
}
