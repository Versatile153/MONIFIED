<?php
// app/Http/Controllers/Admin/WithdrawalsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\WithdrawalRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WithdrawalsController extends Controller
{
    /**
     * Display a listing of withdrawals.
     */
    public function index(Request $request)
    {
        $query = WithdrawalRequest::with('user');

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

        $withdrawals = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => WithdrawalRequest::count(),
            'pending' => WithdrawalRequest::where('status', 'pending')->count(),
            'processing' => WithdrawalRequest::where('status', 'processing')->count(),
            'completed' => WithdrawalRequest::where('status', 'disbursed')->count(),
            'failed' => WithdrawalRequest::where('status', 'failed')->count(),
            'total_amount' => WithdrawalRequest::where('status', 'disbursed')->sum('net_amount'),
            'total_charge' => WithdrawalRequest::where('status', 'disbursed')->sum('charge'),
            'pending_amount' => WithdrawalRequest::where('status', 'pending')->sum('amount'),
            'today_count' => WithdrawalRequest::whereDate('created_at', today())->count(),
            'today_amount' => WithdrawalRequest::whereDate('created_at', today())
                ->where('status', 'disbursed')
                ->sum('net_amount'),
        ];

        return view('admin.withdrawals.index', compact('withdrawals', 'stats'));
    }

    /**
     * Display the specified withdrawal.
     */
    public function show($id)
    {
        $withdrawal = WithdrawalRequest::with('user')->findOrFail($id);
        
        // Get related transactions
        $transactions = Transaction::where('user_id', $withdrawal->user_id)
            ->where('metadata->request_id', $withdrawal->id)
            ->get();

        return view('admin.withdrawals.show', compact('withdrawal', 'transactions'));
    }

    /**
     * Process a withdrawal (mark as processing).
     */
    public function process($id)
    {
        $withdrawal = WithdrawalRequest::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending withdrawals can be processed.'
            ], 400);
        }

        $withdrawal->status = 'processing';
        $withdrawal->processed_at = now();
        $withdrawal->save();

        // Update transaction status
        Transaction::where('user_id', $withdrawal->user_id)
            ->where('metadata->request_id', $withdrawal->id)
            ->update(['status' => 'processing']);

        // Create notification
        \App\Models\Notification::create([
            'user_id' => $withdrawal->user_id,
            'title' => 'Withdrawal Processing 🔄',
            'message' => 'Your withdrawal of ₦' . number_format($withdrawal->net_amount, 2) . ' is being processed.',
            'type' => 'withdrawal',
            'is_read' => false,
            'data' => json_encode([
                'withdrawal_id' => $withdrawal->id,
                'amount' => $withdrawal->net_amount,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal marked as processing.',
            'status' => 'processing'
        ]);
    }

    /**
     * Complete a withdrawal (mark as disbursed).
     */
    public function complete($id)
    {
        $withdrawal = WithdrawalRequest::findOrFail($id);

        if ($withdrawal->status !== 'processing' && $withdrawal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only processing or pending withdrawals can be completed.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $withdrawal->status = 'disbursed';
            $withdrawal->completed_at = now();
            $withdrawal->save();

            // Update transaction status
            Transaction::where('user_id', $withdrawal->user_id)
                ->where('metadata->request_id', $withdrawal->id)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

            // Create notification
            \App\Models\Notification::create([
                'user_id' => $withdrawal->user_id,
                'title' => 'Withdrawal Completed ✅',
                'message' => 'Your withdrawal of ₦' . number_format($withdrawal->net_amount, 2) . ' has been disbursed to your bank account.',
                'type' => 'withdrawal',
                'is_read' => false,
                'data' => json_encode([
                    'withdrawal_id' => $withdrawal->id,
                    'amount' => $withdrawal->net_amount,
                ]),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal completed successfully.',
                'status' => 'disbursed'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to complete withdrawal: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete withdrawal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a withdrawal.
     */
    public function reject(Request $request, $id)
    {
        $withdrawal = WithdrawalRequest::findOrFail($id);

        if ($withdrawal->status === 'disbursed') {
            return response()->json([
                'success' => false,
                'message' => 'Already disbursed withdrawals cannot be rejected.'
            ], 400);
        }

        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            $user = $withdrawal->user;
            
            // Refund the amount back to user's earnings
            $user->total_earnings += $withdrawal->amount;
            $user->save();

            $withdrawal->status = 'failed';
            $withdrawal->admin_notes = $request->reason ?? 'Withdrawal rejected by admin';
            $withdrawal->save();

            // Update transaction status
            Transaction::where('user_id', $withdrawal->user_id)
                ->where('metadata->request_id', $withdrawal->id)
                ->update([
                    'status' => 'failed',
                ]);

            // Create transaction for refund
            Transaction::create([
                'user_id' => $withdrawal->user_id,
                'transaction_id' => 'REF-' . strtoupper(uniqid()),
                'type' => 'refund',
                'status' => 'completed',
                'amount' => $withdrawal->amount,
                'charge' => 0,
                'net_amount' => $withdrawal->amount,
                'description' => 'Refund for rejected withdrawal #' . $withdrawal->id,
                'completed_at' => now(),
                'metadata' => json_encode([
                    'withdrawal_id' => $withdrawal->id,
                    'reason' => $request->reason,
                ]),
            ]);

            // Create notification
            \App\Models\Notification::create([
                'user_id' => $withdrawal->user_id,
                'title' => 'Withdrawal Rejected ❌',
                'message' => 'Your withdrawal of ₦' . number_format($withdrawal->amount, 2) . ' has been rejected. Reason: ' . ($request->reason ?? 'Not specified'),
                'type' => 'withdrawal',
                'is_read' => false,
                'data' => json_encode([
                    'withdrawal_id' => $withdrawal->id,
                    'amount' => $withdrawal->amount,
                    'reason' => $request->reason,
                ]),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal rejected and funds refunded.',
                'status' => 'failed'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reject withdrawal: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject withdrawal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a withdrawal.
     */
    public function destroy($id)
    {
        $withdrawal = WithdrawalRequest::findOrFail($id);

        if ($withdrawal->status === 'disbursed') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete disbursed withdrawals.'
            ], 400);
        }

        // If pending or processing, refund the amount
        if ($withdrawal->status !== 'failed') {
            $user = $withdrawal->user;
            $user->total_earnings += $withdrawal->amount;
            $user->save();
        }

        $withdrawal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal deleted successfully.'
        ]);
    }

    /**
     * Export withdrawals data.
     */
    public function export(Request $request)
    {
        $query = WithdrawalRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $withdrawals = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="withdrawals_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($withdrawals) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Amount', 'Charge', 'Net Amount', 'Bank', 'Account', 'Status', 'Date', 'Processed At', 'Completed At']);

            foreach ($withdrawals as $withdrawal) {
                fputcsv($file, [
                    $withdrawal->id,
                    $withdrawal->user->name ?? 'N/A',
                    $withdrawal->user->email ?? 'N/A',
                    $withdrawal->amount,
                    $withdrawal->charge,
                    $withdrawal->net_amount,
                    $withdrawal->bank_name,
                    $withdrawal->account_number,
                    $withdrawal->status,
                    $withdrawal->created_at->format('Y-m-d H:i:s'),
                    $withdrawal->processed_at ? $withdrawal->processed_at->format('Y-m-d H:i:s') : 'N/A',
                    $withdrawal->completed_at ? $withdrawal->completed_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get withdrawal stats for chart.
     */
    public function getStats()
    {
        $dailyData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyData['labels'][] = $date->format('d M');
            $dailyData['amounts'][] = WithdrawalRequest::where('status', 'disbursed')
                ->whereDate('created_at', $date)
                ->sum('net_amount');
            $dailyData['counts'][] = WithdrawalRequest::whereDate('created_at', $date)->count();
        }

        // Status distribution
        $statusDistribution = [
            'pending' => WithdrawalRequest::where('status', 'pending')->count(),
            'processing' => WithdrawalRequest::where('status', 'processing')->count(),
            'disbursed' => WithdrawalRequest::where('status', 'disbursed')->count(),
            'failed' => WithdrawalRequest::where('status', 'failed')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'daily' => $dailyData,
                'statuses' => $statusDistribution,
            ]
        ]);
    }

    /**
     * Bulk process withdrawals.
     */
    public function bulkProcess(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:withdrawal_requests,id',
            'action' => 'required|in:process,complete,reject',
            'reason' => 'nullable|string|max:500',
        ]);

        $results = [
            'processed' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        foreach ($request->ids as $id) {
            try {
                $withdrawal = WithdrawalRequest::find($id);
                
                if (!$withdrawal) {
                    $results['failed']++;
                    continue;
                }

                switch ($request->action) {
                    case 'process':
                        $response = $this->process($id);
                        break;
                    case 'complete':
                        $response = $this->complete($id);
                        break;
                    case 'reject':
                        $rejectRequest = new Request(['reason' => $request->reason]);
                        $response = $this->reject($rejectRequest, $id);
                        break;
                }

                if ($response->getData()->success) {
                    $results['processed']++;
                } else {
                    $results['failed']++;
                    $results['errors'][] = $response->getData()->message;
                }
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = $e->getMessage();
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Processed {$results['processed']} withdrawals, {$results['failed']} failed.",
            'data' => $results
        ]);
    }
}