<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserInvestment;
use App\Models\Transaction;
use App\Models\WithdrawalRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_investments' => UserInvestment::count(),
            'active_investments' => UserInvestment::where('status', 'active')->count(),
            'total_deposits' => Transaction::where('type', 'deposit')->where('status', 'completed')->sum('amount'),
            'total_withdrawals' => Transaction::where('type', 'withdrawal')->where('status', 'completed')->sum('amount'),
            'pending_withdrawals' => WithdrawalRequest::where('status', 'pending')->count(),
            'total_earnings' => Transaction::where('type', 'daily_earning')->where('status', 'completed')->sum('amount'),
        ];

        // Recent users
        $recentUsers = User::latest()->take(5)->get();

        // Recent transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Pending withdrawals
        $pendingWithdrawals = WithdrawalRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Monthly earnings chart data
        $monthlyEarnings = $this->getMonthlyEarnings();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentTransactions',
            'pendingWithdrawals',
            'monthlyEarnings'
        ));
    }

    /**
     * Get monthly earnings data for chart.
     *
     * @return array
     */
    private function getMonthlyEarnings()
    {
        $months = [];
        $earnings = [];

        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M');
            
            $total = Transaction::where('type', 'daily_earning')
                ->where('status', 'completed')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');
            
            $earnings[] = $total;
        }

        return [
            'months' => array_reverse($months),
            'earnings' => array_reverse($earnings),
        ];
    }
}