<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // ── Stats Cards ──────────────────────────────────────────────
        $totalUsers        = User::where('role', 'user')->count();
        $totalProducts     = Product::whereNull('deleted_at')->count();
        $totalTransactions = Transaction::count();
        $totalRevenue      = Transaction::whereIn('status', ['paid', 'processing', 'shipped', 'delivered'])->sum('total_harga');

        // ── Recent Transactions (5 latest) ───────────────────────────
        $recentTransactions = Transaction::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // ── Orders by Status (for doughnut chart) ────────────────────
        $ordersByStatus = Transaction::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // ── Revenue Last 7 Days (for line chart) ─────────────────────
        $revenueChart = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_harga) as revenue')
            )
            ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered'])
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill missing days with 0
        $revenueLabels = [];
        $revenueData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date            = now()->subDays($i)->format('Y-m-d');
            $label           = now()->subDays($i)->format('d M');
            $revenueLabels[] = $label;
            $revenueData[]   = $revenueChart->has($date) ? (int) $revenueChart[$date]->revenue : 0;
        }

        // ── Low Stock Products (stok <= 10) ──────────────────────────
        $lowStockProducts = Product::whereNull('deleted_at')
            ->where('stok', '<=', 10)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalTransactions',
            'totalRevenue',
            'recentTransactions',
            'ordersByStatus',
            'revenueLabels',
            'revenueData',
            'lowStockProducts',
        ));
    }
}