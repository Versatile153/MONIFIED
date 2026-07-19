<?php
// app/Http/Controllers/Admin/TransactionsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class TransactionsController extends Controller
{
    /**
     * Display a listing of all transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by amount range
        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }
        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $transactions = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => Transaction::count(),
            'completed' => Transaction::where('status', Transaction::STATUS_COMPLETED)->count(),
            'pending' => Transaction::where('status', Transaction::STATUS_PENDING)->count(),
            'failed' => Transaction::where('status', Transaction::STATUS_FAILED)->count(),
            'total_amount' => Transaction::where('status', Transaction::STATUS_COMPLETED)->sum('amount'),
            'deposits' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->count(),
            'withdrawals' => Transaction::where('type', Transaction::TYPE_WITHDRAWAL)->count(),
            'investments' => Transaction::where('type', Transaction::TYPE_INVESTMENT)->count(),
            'earnings' => Transaction::where('type', Transaction::TYPE_DAILY_EARNING)->count(),
            'today_count' => Transaction::whereDate('created_at', today())->count(),
            'today_amount' => Transaction::whereDate('created_at', today())
                ->where('status', Transaction::STATUS_COMPLETED)
                ->sum('amount'),
        ];

        // Get transaction types for filter
        $types = [
            Transaction::TYPE_DEPOSIT => 'Deposit',
            Transaction::TYPE_WITHDRAWAL => 'Withdrawal',
            Transaction::TYPE_INVESTMENT => 'Investment',
            Transaction::TYPE_REFERRAL_BONUS => 'Referral Bonus',
            Transaction::TYPE_WELCOME_BONUS => 'Welcome Bonus',
            Transaction::TYPE_TEAM_BONUS => 'Team Bonus',
            Transaction::TYPE_DAILY_EARNING => 'Daily Earning',
        ];

        return view('admin.transactions.index', compact('transactions', 'stats', 'types'));
    }

    /**
     * Display the specified transaction.
     */
    public function show($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Update transaction status.
     */
    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,completed,failed,cancelled'
        ]);

        $oldStatus = $transaction->status;
        $transaction->status = $request->status;

        // If completing transaction, update completed_at
        if ($request->status === Transaction::STATUS_COMPLETED && $oldStatus !== Transaction::STATUS_COMPLETED) {
            $transaction->completed_at = now();
            
            // If it's a deposit, credit user's wallet
            if ($transaction->type === Transaction::TYPE_DEPOSIT) {
                $user = $transaction->user;
                $user->wallet_balance += $transaction->amount;
                $user->save();

                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Deposit Completed ✅',
                    'message' => 'Your deposit of ₦' . number_format($transaction->amount, 2) . ' has been completed. Your wallet has been credited.',
                    'type' => 'deposit',
                    'is_read' => false,
                    'data' => json_encode([
                        'transaction_id' => $transaction->id,
                        'amount' => $transaction->amount,
                    ]),
                ]);
            }
        }

        $transaction->save();

        return response()->json([
            'success' => true,
            'message' => 'Transaction status updated successfully!',
            'status' => $request->status
        ]);
    }

    /**
     * Delete a transaction.
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        // If it's a completed deposit, reverse the wallet balance
        if ($transaction->type === Transaction::TYPE_DEPOSIT && 
            $transaction->status === Transaction::STATUS_COMPLETED) {
            $user = $transaction->user;
            $user->wallet_balance -= $transaction->amount;
            $user->save();
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully.'
        ]);
    }

    /**
     * Export transactions data.
     */
    public function export(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="transactions_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Type', 'Amount', 'Status', 'Payment Method', 'Reference', 'Date']);

            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->user->name ?? 'N/A',
                    $transaction->user->email ?? 'N/A',
                    $transaction->type,
                    $transaction->amount,
                    $transaction->status,
                    $transaction->payment_method ?? 'N/A',
                    $transaction->reference ?? 'N/A',
                    $transaction->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get transaction stats for chart.
     */
    public function getStats()
    {
        $dailyData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyData['labels'][] = $date->format('d M');
            $dailyData['amounts'][] = Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereDate('created_at', $date)
                ->sum('amount');
            $dailyData['counts'][] = Transaction::whereDate('created_at', $date)->count();
        }

        // Type distribution
        $typeDistribution = [
            'deposits' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->count(),
            'withdrawals' => Transaction::where('type', Transaction::TYPE_WITHDRAWAL)->count(),
            'investments' => Transaction::where('type', Transaction::TYPE_INVESTMENT)->count(),
            'earnings' => Transaction::where('type', Transaction::TYPE_DAILY_EARNING)->count(),
            'referrals' => Transaction::where('type', Transaction::TYPE_REFERRAL_BONUS)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'daily' => $dailyData,
                'types' => $typeDistribution,
            ]
        ]);
    }

    /**
     * Get transaction by reference.
     */
    public function findByReference($reference)
    {
        $transaction = Transaction::where('reference', $reference)->with('user')->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaction
        ]);
    }

    /**
     * Get user transaction history.
     */
    public function userTransactions($userId)
    {
        $user = User::findOrFail($userId);
        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.transactions.user', compact('user', 'transactions'));
    }
}