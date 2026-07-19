<?php
// app/Http/Controllers/WithdrawalController.php

namespace App\Http\Controllers;

use App\Models\WithdrawalRequest;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\WithdrawalConfirmationMail;

class WithdrawalController extends Controller
{
    /**
     * Process withdrawal - SAVES TO DATABASE
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;
        $charge = $amount * 0.15;
        $netAmount = $amount - $charge;

        // Check if user has sufficient EARNINGS balance (total_earnings)
        $earningsBalance = $user->total_earnings ?? 0;
        
        if ($earningsBalance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient earnings balance. You have ₦' . number_format($earningsBalance, 2) . ' available.',
                'available' => number_format($earningsBalance, 2),
                'requested' => number_format($amount, 2),
            ], 400);
        }

        // Save bank details to user
        $user->bank_name = $request->bank_name;
        $user->account_number = $request->account_number;
        $user->account_name = $request->account_name;
        $user->save();

        DB::beginTransaction();

        try {
            // 1. DEDUCT FROM EARNINGS (total_earnings)
            $user->total_earnings -= $amount;
            $user->save();

            // 2. CREATE WITHDRAWAL REQUEST
            $withdrawal = WithdrawalRequest::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'charge' => $charge,
                'net_amount' => $netAmount,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'status' => 'pending',
                'admin_notes' => null,
                'processed_at' => null,
                'completed_at' => null,
            ]);

            // 3. CREATE TRANSACTION RECORD
            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'WIT-' . strtoupper(Str::random(10)),
                'type' => 'withdrawal',
                'status' => 'pending',
                'amount' => $amount,
                'charge' => $charge,
                'net_amount' => $netAmount,
                'description' => 'Withdrawal request to ' . $request->bank_name,
                'metadata' => json_encode([
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'account_name' => $request->account_name,
                    'request_id' => $withdrawal->id,
                ]),
            ]);

            // 4. CREATE NOTIFICATION
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Withdrawal Requested 🏦',
                'message' => 'Your withdrawal of ₦' . number_format($netAmount, 2) . ' has been requested. It will be processed at midnight.',
                'type' => 'withdrawal',
                'is_read' => false,
                'data' => json_encode([
                    'amount' => $netAmount,
                    'bank' => $request->bank_name,
                    'request_id' => $withdrawal->id,
                ]),
            ]);

            // 5. SEND WITHDRAWAL EMAIL
            $this->sendWithdrawalEmail($user, $withdrawal);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal requested successfully! It will be processed at midnight.',
                'withdrawal' => $withdrawal,
                'new_earnings' => number_format($user->total_earnings, 2),
                'net_amount' => number_format($netAmount, 2),
                'charge' => number_format($charge, 2),
                'status' => 'pending',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Withdrawal failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your withdrawal: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send withdrawal confirmation email to the user
     */
    private function sendWithdrawalEmail($user, $withdrawal)
    {
        try {
            Mail::to($user->email, $user->name)
                ->send(new WithdrawalConfirmationMail($user, $withdrawal));
            
            Log::info('Withdrawal email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send withdrawal email: ' . $e->getMessage());
        }
    }

    /**
     * Check withdrawal eligibility
     */
    public function checkEligibility()
    {
        $user = Auth::user();
        $earningsBalance = $user->total_earnings ?? 0;

        return response()->json([
            'available_earnings' => number_format($earningsBalance, 2),
            'balance' => number_format($user->wallet_balance, 2),
            'can_withdraw' => $earningsBalance >= 1000,
            'min_withdrawal' => 1000,
        ]);
    }
}