<?php
// app/Http/Controllers/Admin/InvestmentsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserInvestment;
use App\Models\InvestmentPackage;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ReferralEarning;

class InvestmentsController extends Controller
{
    /**
     * Display a listing of investments.
     */
    public function index(Request $request)
    {
        $query = UserInvestment::with(['user', 'package']);

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by package
        if ($request->filled('package_id')) {
            $query->where('package_id', $request->package_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $investments = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => UserInvestment::count(),
            'active' => UserInvestment::where('status', 'active')->count(),
            'completed' => UserInvestment::where('status', 'completed')->count(),
            'pending' => UserInvestment::where('status', 'pending')->count(),
            'total_invested' => UserInvestment::sum('amount_invested'),
            'total_earned' => UserInvestment::sum('total_earned'),
            'active_users' => UserInvestment::where('status', 'active')->distinct('user_id')->count(),
        ];

        // Get packages for filter
        $packages = InvestmentPackage::where('is_active', true)->get();

        return view('admin.investments.index', compact('investments', 'stats', 'packages'));
    }

    /**
     * Display the specified investment.
     * FIXED: Using correct relationship for referral earnings
     */
    public function show($id)
    {
        $investment = UserInvestment::with(['user', 'package'])->findOrFail($id);

        // Get transactions using the relationship
        $transactions = $investment->transactions()->latest()->get();

        // If no transactions found, try alternative method
        if ($transactions->isEmpty()) {
            $transactions = Transaction::where('user_id', $investment->user_id)
                ->where('metadata->investment_id', $investment->id)
                ->latest()
                ->get();
        }

        // Get referral earnings - FIXED: Use the correct relationship
        // This uses the hasMany relationship with foreign key 'investment_id'
        $referralEarnings = ReferralEarning::where('investment_id', $investment->id)
            ->with('user')
            ->get();

        return view('admin.investments.show', compact('investment', 'transactions', 'referralEarnings'));
    }

    /**
     * Update investment status.
     */
    public function updateStatus(Request $request, $id)
    {
        $investment = UserInvestment::findOrFail($id);

        $request->validate([
            'status' => 'required|in:active,completed,pending,expired'
        ]);

        $oldStatus = $investment->status;
        $investment->status = $request->status;
        $investment->save();

        // Create notification if status changed
        if ($oldStatus !== $request->status) {
            \App\Models\Notification::create([
                'user_id' => $investment->user_id,
                'title' => 'Investment Status Updated',
                'message' => 'Your ' . ($investment->package->name ?? 'Investment') . ' status has been changed from ' . ucfirst($oldStatus) . ' to ' . ucfirst($request->status) . '.',
                'type' => 'investment',
                'is_read' => false,
                'data' => json_encode([
                    'investment_id' => $investment->id,
                    'old_status' => $oldStatus,
                    'new_status' => $request->status,
                ]),
            ]);

            // If completed, mark as completed with end date
            if ($request->status === 'completed' && $oldStatus !== 'completed') {
                $investment->end_date = now();
                $investment->save();

                // Create completion transaction if not exists
                if (!Transaction::where('user_id', $investment->user_id)
                    ->where('metadata->investment_id', $investment->id)
                    ->where('type', 'investment_completed')
                    ->exists()) {
                    
                    Transaction::create([
                        'user_id' => $investment->user_id,
                        'investment_id' => $investment->id,
                        'transaction_id' => 'CMP-' . strtoupper(uniqid()),
                        'type' => 'investment_completed',
                        'status' => 'completed',
                        'amount' => $investment->amount_invested,
                        'charge' => 0,
                        'net_amount' => $investment->amount_invested,
                        'description' => 'Investment completed: ' . ($investment->package->name ?? 'Investment'),
                        'completed_at' => now(),
                        'metadata' => json_encode(['investment_id' => $investment->id]),
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Investment status updated successfully!',
            'status' => $request->status
        ]);
    }

    /**
     * Export investments data.
     */
    public function export(Request $request)
    {
        $query = UserInvestment::with(['user', 'package']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $investments = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="investments_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($investments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Package', 'Amount', 'Daily Return', 'Duration', 'Status', 'Total Earned', 'Progress', 'Start Date', 'End Date']);

            foreach ($investments as $investment) {
                fputcsv($file, [
                    $investment->id,
                    $investment->user->name ?? 'N/A',
                    $investment->user->email ?? 'N/A',
                    $investment->package->name ?? 'N/A',
                    $investment->amount_invested,
                    $investment->daily_return,
                    $investment->duration_days . ' days',
                    $investment->status,
                    $investment->total_earned,
                    $investment->days_elapsed . '/' . $investment->duration_days . ' days',
                    $investment->created_at->format('Y-m-d'),
                    $investment->end_date ? $investment->end_date->format('Y-m-d') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get investment stats for chart.
     */
    public function getStats()
    {
        $monthlyData = [];

        for ($i = 0; $i < 6; $i++) {
            $month = now()->subMonths($i);
            $monthlyData['labels'][] = $month->format('M Y');
            $monthlyData['investments'][] = UserInvestment::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount_invested');
            $monthlyData['earnings'][] = UserInvestment::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_earned');
        }

        return response()->json([
            'success' => true,
            'data' => [
                'labels' => array_reverse($monthlyData['labels']),
                'investments' => array_reverse($monthlyData['investments']),
                'earnings' => array_reverse($monthlyData['earnings']),
            ]
        ]);
    }

    /**
     * Delete an investment.
     */
    public function destroy($id)
    {
        $investment = UserInvestment::findOrFail($id);

        // Check if investment has transactions
        if (Transaction::where('user_id', $investment->user_id)
            ->where('metadata->investment_id', $investment->id)
            ->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete investment with associated transactions.'
            ], 400);
        }

        $investment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Investment deleted successfully.'
        ]);
    }
}