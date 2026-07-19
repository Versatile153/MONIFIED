<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInvestment;
use App\Models\Transaction;
use App\Models\InvestmentPackage;
use App\Models\ReferralEarning;
use App\Models\Notification;
use App\Models\WithdrawalRequest;
use App\Models\TeamReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user statistics
        $stats = $this->getUserStats($user);
        
        // Get active investments with next earning time
        $activeInvestments = $user->activeInvestments()
            ->with('package')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Add next earning time to each investment
        foreach ($activeInvestments as $investment) {
            $investment->next_earning_at = $investment->next_earning_time;
            $investment->is_due = $investment->is_earning_due;
            $investment->next_earning_seconds = $investment->getNextEarningSeconds();
        }
        
        // Get all transactions
        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get recent transactions (limited to 5 for dashboard)
        $recentTransactions = $transactions->take(5);
        
        // Get investment packages
        $packages = InvestmentPackage::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        
        // Get referral earnings
        $referralEarnings = $user->referralEarnings()
            ->with('referredUser')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get notifications
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get withdrawal requests
        $withdrawals = $user->withdrawalRequests()
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get referral count by level
        $referralCounts = $this->getReferralCounts($user);
        
        // Prepare data for view
        $data = [
            'user' => $user,
            'stats' => $stats,
            'activeInvestments' => $activeInvestments,
            'transactions' => $transactions,
            'recentTransactions' => $recentTransactions,
            'packages' => $packages,
            'referralEarnings' => $referralEarnings,
            'notifications' => $notifications,
            'withdrawals' => $withdrawals,
            'referralCounts' => $referralCounts,
            'referralLink' => url('/register?ref=' . $user->referral_code),
        ];
        
        return view('dashboard', $data);
    }

    /**
     * Get user statistics
     */
    private function getUserStats($user)
    {
        return [
            'wallet_balance' => $user->wallet_balance ?? 0,
            'total_earnings' => $user->total_earnings ?? 0,
            'referral_earnings' => $user->referral_earnings ?? 0,
            'investment_earnings' => $user->investment_earnings ?? 0,
            'team_bonus' => $user->team_bonus ?? 0,
            'active_investments' => $user->activeInvestments()->count(),
            'total_invested' => $user->investments()->sum('amount_invested'),
            'total_referrals' => $user->referrals()->count(),
        ];
    }

    /**
     * Get referral counts by level
     */
    private function getReferralCounts($user)
    {
        $level1 = $user->referrals()->count();
        $level2 = 0;
        $level3 = 0;

        foreach ($user->referrals as $referral) {
            $level2 += $referral->referrals()->count();
            foreach ($referral->referrals as $level2Referral) {
                $level3 += $level2Referral->referrals()->count();
            }
        }

        return [
            'level1' => $level1,
            'level2' => $level2,
            'level3' => $level3,
        ];
    }

    /**
     * Process deposit request - SAVES TO DATABASE
     * Deposits go to WALLET BALANCE only
     */
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:3600',
            'method' => 'required|in:opay,monnify,paga',
            'identifier' => 'required|string',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;

        DB::beginTransaction();

        try {
            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'DEP-' . strtoupper(Str::random(10)),
                'type' => 'deposit',
                'status' => 'pending',
                'amount' => $amount,
                'charge' => 0,
                'net_amount' => $amount,
                'payment_method' => $request->method,
                'description' => 'Deposit via ' . ucfirst($request->method),
                'completed_at' => null,
                'metadata' => json_encode([
                    'method' => $request->method,
                    'identifier' => $request->identifier,
                ]),
            ]);

            // Process deposit - add to WALLET BALANCE only
            $user->wallet_balance += $amount;
            $user->save();

            // Update transaction status
            $transaction->status = 'completed';
            $transaction->completed_at = Carbon::now();
            $transaction->save();

            // Create notification
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Deposit Successful 💰',
                'message' => 'Your deposit of ₦' . number_format($amount, 2) . ' has been credited to your wallet.',
                'type' => 'deposit',
                'is_read' => false,
                'data' => json_encode([
                    'amount' => $amount,
                    'transaction_id' => $transaction->transaction_id,
                ]),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Deposit successful! ₦' . number_format($amount, 2) . ' added to your wallet.',
                'transaction' => $transaction,
                'new_balance' => number_format($user->wallet_balance, 2),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Deposit failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Deposit failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process withdrawal request - SAVES TO DATABASE
     * Withdrawals are deducted from TOTAL_EARNINGS only
     * Also deducts from REFERRAL_EARNINGS accordingly
     */
    public function withdraw(Request $request)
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
            ], 400);
        }

        // Save bank details to user
        $user->bank_name = $request->bank_name;
        $user->account_number = $request->account_number;
        $user->account_name = $request->account_name;
        $user->save();

        DB::beginTransaction();

        try {
            // Deduct from earnings (total_earnings)
            $user->total_earnings -= $amount;
            $user->save();

            // Create withdrawal request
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

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'WIT-' . strtoupper(Str::random(10)),
                'type' => 'withdrawal',
                'status' => 'pending',
                'amount' => $amount,
                'charge' => $charge,
                'net_amount' => $netAmount,
                'description' => 'Withdrawal request to ' . $request->bank_name,
                'completed_at' => null,
                'metadata' => json_encode([
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'account_name' => $request->account_name,
                    'request_id' => $withdrawal->id,
                ]),
            ]);

            // Create notification
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Withdrawal Requested 🏦',
                'message' => 'Your withdrawal of ₦' . number_format($netAmount, 2) . ' has been requested. It will be processed at midnight.',
                'type' => 'withdrawal',
                'is_read' => false,
                'data' => json_encode([
                    'amount' => $netAmount,
                    'bank' => $request->bank_name,
                ]),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal requested successfully! It will be processed at midnight.',
                'withdrawal' => $withdrawal,
                'new_earnings' => number_format($user->total_earnings, 2),
                'net_amount' => number_format($netAmount, 2),
                'charge' => number_format($charge, 2),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Withdrawal failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Withdrawal failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update user profile - SAVES TO DATABASE
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:20',
            'account_name' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8',
        ]);

        DB::beginTransaction();

        try {
            // Update user
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            
            // Update bank details if provided
            if ($request->filled('bank_name')) {
                $user->bank_name = $request->bank_name;
            }
            if ($request->filled('account_number')) {
                $user->account_number = $request->account_number;
            }
            if ($request->filled('account_name')) {
                $user->account_name = $request->account_name;
            }
            
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Create notification
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Profile Updated ✅',
                'message' => 'Your profile has been updated successfully.',
                'type' => 'profile',
                'is_read' => false,
                'data' => json_encode(['updated_at' => Carbon::now()]),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Profile update failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update bank details only - SAVES TO DATABASE
     */
    public function updateBankDetails(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        try {
            $user->bank_name = $request->bank_name;
            $user->account_number = $request->account_number;
            $user->account_name = $request->account_name;
            $user->save();

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Bank Details Updated 🏦',
                'message' => 'Your bank details have been updated successfully.',
                'type' => 'profile',
                'is_read' => false,
                'data' => json_encode(['updated_at' => Carbon::now()]),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bank details updated successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error('Bank details update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bank details update failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get dashboard data via AJAX
     */
    public function getData(Request $request)
    {
        $user = Auth::user();
        
        return response()->json([
            'user' => $user,
            'stats' => $this->getUserStats($user),
            'referralCounts' => $this->getReferralCounts($user),
        ]);
    }

    /**
     * Get user balance via AJAX
     */
    public function getBalance(Request $request)
    {
        $user = Auth::user();
        
        return response()->json([
            'wallet_balance' => number_format($user->wallet_balance, 2),
            'total_earnings' => number_format($user->total_earnings, 2),
            'referral_earnings' => number_format($user->referral_earnings, 2),
            'investment_earnings' => number_format($user->investment_earnings, 2),
            'team_bonus' => number_format($user->team_bonus ?? 0, 2),
        ]);
    }
    
    /**
     * Check and process earning for a specific investment
     */
    public function checkEarning(Request $request)
    {
        $request->validate(['investment_id' => 'required|exists:user_investments,id']);
        
        $investment = UserInvestment::with('user')->find($request->investment_id);
        
        if (!$investment || $investment->user_id != auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }
        
        // Get next earning time
        $nextEarning = $investment->next_earning_time;
        
        if (!$nextEarning) {
            return response()->json([
                'success' => false,
                'message' => 'Investment is not active'
            ]);
        }
        
        $isDue = Carbon::now()->gte($nextEarning);
        
        if ($isDue && $investment->status === 'active') {
            $processed = $investment->processDailyEarning();
            if ($processed) {
                $nextEarningTime = Carbon::now()->addHours(24);
                return response()->json([
                    'success' => true,
                    'processed' => true,
                    'amount' => number_format($investment->daily_return, 2),
                    'total_earned' => number_format($investment->total_earned, 2),
                    'new_earnings' => number_format($investment->user->total_earnings, 2),
                    'next_earning' => $nextEarningTime->diffForHumans(),
                    'next_timestamp' => $nextEarningTime->timestamp,
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'processed' => false,
            'next_time' => $nextEarning->timestamp,
            'next_human' => $nextEarning->diffForHumans(),
            'is_due' => $isDue,
        ]);
    }

    /**
     * Process referral rewards - CREDITS TO EARNINGS ONLY
     */
    public function processReferralRewards(Request $request)
    {
        $user = Auth::user();
        
        DB::beginTransaction();
        
        try {
            $rewards = TeamReward::checkAndAwardTeamRewards($user);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Referral rewards processed successfully.',
                'rewards' => $rewards,
                'new_earnings' => number_format($user->total_earnings, 2),
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Referral rewards processing failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to process referral rewards: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if user can withdraw
     */
    public function checkWithdrawalEligibility(Request $request)
    {
        $user = Auth::user();
        
        $earningsBalance = $user->total_earnings ?? 0;
        $hasBankDetails = !empty($user->bank_name) && !empty($user->account_number) && !empty($user->account_name);
        
        return response()->json([
            'success' => true,
            'can_withdraw' => $earningsBalance >= 1000 && $hasBankDetails,
            'earnings_balance' => number_format($earningsBalance, 2),
            'has_bank_details' => $hasBankDetails,
            'min_withdrawal' => 1000,
        ]);
    }
}