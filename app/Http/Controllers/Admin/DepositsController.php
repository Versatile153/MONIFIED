<?php
// app/Http/Controllers/Admin/DepositsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Admin\DepositsController;

class DepositsController extends Controller
{
    /**
     * Display a listing of deposits.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user')
            ->where('type', Transaction::TYPE_DEPOSIT);

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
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

        $deposits = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->count(),
            'completed' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->where('status', Transaction::STATUS_COMPLETED)->count(),
            'pending' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->where('status', Transaction::STATUS_PENDING)->count(),
            'failed' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->where('status', Transaction::STATUS_FAILED)->count(),
            'total_amount' => Transaction::where('type', Transaction::TYPE_DEPOSIT)->where('status', Transaction::STATUS_COMPLETED)->sum('amount'),
            'today_amount' => Transaction::where('type', Transaction::TYPE_DEPOSIT)
                ->whereDate('created_at', today())
                ->where('status', Transaction::STATUS_COMPLETED)
                ->sum('amount'),
            'today_count' => Transaction::where('type', Transaction::TYPE_DEPOSIT)
                ->whereDate('created_at', today())
                ->count(),
        ];

        return view('admin.deposits.index', compact('deposits', 'stats'));
    }

    /**
     * Display the specified deposit.
     */
    public function show($id)
    {
        $deposit = Transaction::with('user')->findOrFail($id);
        return view('admin.deposits.show', compact('deposit'));
    }

    /**
     * Update deposit status.
     */
    public function updateStatus(Request $request, $id)
    {
        $deposit = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,completed,failed,cancelled'
        ]);

        $oldStatus = $deposit->status;
        $deposit->status = $request->status;

        // If completing deposit, update wallet balance
        if ($request->status === Transaction::STATUS_COMPLETED && $oldStatus !== Transaction::STATUS_COMPLETED) {
            $deposit->completed_at = now();
            
            // Credit user's wallet balance
            $user = $deposit->user;
            $user->wallet_balance += $deposit->amount;
            $user->save();

            // Create notification
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Deposit Completed ✅',
                'message' => 'Your deposit of ₦' . number_format($deposit->amount, 2) . ' has been completed. Your wallet has been credited.',
                'type' => 'deposit',
                'is_read' => false,
                'data' => json_encode([
                    'deposit_id' => $deposit->id,
                    'amount' => $deposit->amount,
                ]),
            ]);
        }

        $deposit->save();

        return response()->json([
            'success' => true,
            'message' => 'Deposit status updated successfully!',
            'status' => $request->status
        ]);
    }

    /**
     * Delete a deposit.
     */
    public function destroy($id)
    {
        $deposit = Transaction::findOrFail($id);

        // Check if deposit is completed and has affected wallet balance
        if ($deposit->status === Transaction::STATUS_COMPLETED) {
            // Reverse the wallet balance
            $user = $deposit->user;
            $user->wallet_balance -= $deposit->amount;
            $user->save();
        }

        $deposit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deposit deleted successfully.'
        ]);
    }

    /**
     * Export deposits data.
     */
    public function export(Request $request)
    {
        $query = Transaction::with('user')->where('type', Transaction::TYPE_DEPOSIT);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $deposits = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="deposits_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($deposits) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Phone', 'Amount', 'Method', 'Reference', 'Status', 'Date']);

            foreach ($deposits as $deposit) {
                fputcsv($file, [
                    $deposit->id,
                    $deposit->user->name ?? 'N/A',
                    $deposit->user->email ?? 'N/A',
                    $deposit->user->phone ?? 'N/A',
                    $deposit->amount,
                    $deposit->payment_method ?? 'N/A',
                    $deposit->reference ?? 'N/A',
                    $deposit->status,
                    $deposit->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get deposit stats for chart.
     */
    public function getStats()
    {
        $dailyData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyData['labels'][] = $date->format('d M');
            $dailyData['amounts'][] = Transaction::where('type', Transaction::TYPE_DEPOSIT)
                ->where('status', Transaction::STATUS_COMPLETED)
                ->whereDate('created_at', $date)
                ->sum('amount');
            $dailyData['counts'][] = Transaction::where('type', Transaction::TYPE_DEPOSIT)
                ->whereDate('created_at', $date)
                ->count();
        }

        return response()->json([
            'success' => true,
            'data' => $dailyData
        ]);
    }
}