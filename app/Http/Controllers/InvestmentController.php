<?php
// app/Http/Controllers/InvestmentController.php

namespace App\Http\Controllers;

use App\Models\InvestmentPackage;
use App\Models\UserInvestment;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\ReferralEarning;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\InvestmentConfirmationMail;

class InvestmentController extends Controller
{
    /**
     * Get all investments for the authenticated user
     */
    public function index()
    {
        $user = Auth::user();
        $investments = $user->investments()->with('package')->latest()->get();
        $activeInvestments = $user->activeInvestments()->with('package')->get();
        
        return response()->json([
            'investments' => $investments,
            'active_investments' => $activeInvestments,
        ]);
    }

    /**
     * Process investment - SAVES TO DATABASE
     * Supports payment from wallet, earnings, or combined
     */
    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:investment_packages,id',
            'payment_source' => 'nullable|in:wallet,earnings,combined',
            'wallet_amount' => 'nullable|numeric|min:0',
            'earnings_amount' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();
        $package = InvestmentPackage::findOrFail($request->package_id);
        $paymentSource = $request->payment_source ?? 'wallet';
        $totalPrice = $package->price;

        // Check investment limits
        if (!$user->canPurchasePackage($package->id, $package->price)) {
            $remaining = $user->getRemainingPurchases($package->id, $package->price);
            return response()->json([
                'success' => false,
                'message' => 'Maximum purchase limit reached. Remaining: ' . $remaining . ' purchases allowed.',
            ], 400);
        }

        $walletBalance = $user->wallet_balance ?? 0;
        $earningsBalance = $user->total_earnings ?? 0;

        // Handle different payment sources
        if ($paymentSource === 'wallet') {
            if ($walletBalance < $totalPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance. You have ₦' . number_format($walletBalance, 2) . ' but need ₦' . number_format($totalPrice, 2) . '.',
                    'required' => $totalPrice,
                    'wallet_balance' => $walletBalance,
                    'earnings_balance' => $earningsBalance,
                    'payment_source' => $paymentSource,
                ], 400);
            }
            
            $walletToDeduct = $totalPrice;
            $earningsToDeduct = 0;
            
        } elseif ($paymentSource === 'earnings') {
            if ($earningsBalance < $totalPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient earnings balance. You have ₦' . number_format($earningsBalance, 2) . ' but need ₦' . number_format($totalPrice, 2) . '.',
                    'required' => $totalPrice,
                    'wallet_balance' => $walletBalance,
                    'earnings_balance' => $earningsBalance,
                    'payment_source' => $paymentSource,
                ], 400);
            }
            
            $walletToDeduct = 0;
            $earningsToDeduct = $totalPrice;
            
        } elseif ($paymentSource === 'combined') {
            $walletAmount = (float) $request->wallet_amount ?? 0;
            $earningsAmount = (float) $request->earnings_amount ?? 0;
            
            if (abs($walletAmount + $earningsAmount - $totalPrice) > 0.01) {
                return response()->json([
                    'success' => false,
                    'message' => 'The sum of wallet amount (₦' . number_format($walletAmount, 2) . ') and earnings amount (₦' . number_format($earningsAmount, 2) . ') does not equal the package price (₦' . number_format($totalPrice, 2) . ').',
                    'required' => $totalPrice,
                    'wallet_balance' => $walletBalance,
                    'earnings_balance' => $earningsBalance,
                ], 400);
            }
            
            if ($walletAmount > $walletBalance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance. You have ₦' . number_format($walletBalance, 2) . ' but want to pay ₦' . number_format($walletAmount, 2) . ' from wallet.',
                    'wallet_balance' => $walletBalance,
                    'earnings_balance' => $earningsBalance,
                ], 400);
            }
            
            if ($earningsAmount > $earningsBalance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient earnings balance. You have ₦' . number_format($earningsBalance, 2) . ' but want to pay ₦' . number_format($earningsAmount, 2) . ' from earnings.',
                    'wallet_balance' => $walletBalance,
                    'earnings_balance' => $earningsBalance,
                ], 400);
            }
            
            $walletToDeduct = $walletAmount;
            $earningsToDeduct = $earningsAmount;
            
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment source. Choose wallet, earnings, or combined.',
            ], 400);
        }

        DB::beginTransaction();

        try {
            // 1. DEDUCT FROM APPROPRIATE SOURCES
            $deductionDetails = [];
            
            if ($walletToDeduct > 0) {
                $user->wallet_balance -= $walletToDeduct;
                $deductionDetails[] = '₦' . number_format($walletToDeduct, 2) . ' from wallet';
            }
            
            if ($earningsToDeduct > 0) {
                $user->total_earnings -= $earningsToDeduct;
                $deductionDetails[] = '₦' . number_format($earningsToDeduct, 2) . ' from earnings';
            }
            
            $user->save();

            // 2. CREATE INVESTMENT RECORD
            $investment = UserInvestment::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'amount_invested' => $package->price,
                'daily_return' => $package->daily_return,
                'duration_days' => $package->duration_days,
                'days_elapsed' => 0,
                'total_earned' => 0,
                'expected_return' => $package->total_return,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays($package->duration_days),
                'status' => 'active',
                'last_earning_date' => null,
            ]);

            // 3. INCREMENT PURCHASE COUNT
            $user->incrementPurchaseCount($package->id);

            // 4. CREATE INVESTMENT TRANSACTION
            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'INV-' . strtoupper(Str::random(10)),
                'type' => 'investment',
                'status' => 'completed',
                'amount' => $package->price,
                'charge' => 0,
                'net_amount' => $package->price,
                'description' => 'Investment in ' . $package->name . ' using ' . implode(' + ', $deductionDetails),
                'completed_at' => Carbon::now(),
                'metadata' => json_encode([
                    'package_id' => $package->id,
                    'investment_id' => $investment->id,
                    'payment_source' => $paymentSource,
                    'wallet_deducted' => $walletToDeduct,
                    'earnings_deducted' => $earningsToDeduct,
                ]),
            ]);

            // 5. PROCESS REFERRAL COMMISSIONS
            if ($user->referrer_id && $user->referrer_id != $user->id) {
                $this->processReferralCommissions($user, $investment);
            }

            // 6. CREDIT FIRST 24-HOUR EARNING
            $firstEarning = $package->daily_return;
            $user->total_earnings += $firstEarning;
            $user->investment_earnings += $firstEarning;
            $user->save();

            $investment->total_earned += $firstEarning;
            $investment->days_elapsed += 1;
            $investment->last_earning_date = Carbon::now();
            $investment->save();

            // 7. CREATE FIRST EARNING TRANSACTION
            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'DAILY-' . strtoupper(Str::random(10)),
                'type' => 'daily_earning',
                'status' => 'completed',
                'amount' => $firstEarning,
                'charge' => 0,
                'net_amount' => $firstEarning,
                'description' => 'Instant first day earning from ' . $package->name,
                'completed_at' => Carbon::now(),
                'metadata' => json_encode(['investment_id' => $investment->id]),
            ]);

            // 8. CREATE NOTIFICATION
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Investment Successful! 🎉',
                'message' => 'You invested ₦' . number_format($package->price, 2) . ' in ' . $package->name . '. First earning of ₦' . number_format($firstEarning, 2) . ' credited instantly!',
                'type' => 'investment',
                'is_read' => false,
                'data' => json_encode([
                    'package_id' => $package->id,
                    'investment_id' => $investment->id,
                    'amount' => $package->price,
                    'first_earning' => $firstEarning,
                ]),
            ]);

            // 9. SEND INVESTMENT CONFIRMATION EMAIL
            $this->sendInvestmentEmail($user, $package, $investment, $firstEarning, $deductionDetails);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Investment successful! Your first earning has been credited instantly.',
                'investment' => $investment,
                'new_balance' => number_format($user->wallet_balance, 2),
                'new_earnings' => number_format($user->total_earnings, 2),
                'first_earning' => number_format($firstEarning, 2),
                'remaining_purchases' => $user->getRemainingPurchases($package->id, $package->price),
                'wallet_deducted' => number_format($walletToDeduct, 2),
                'earnings_deducted' => number_format($earningsToDeduct, 2),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Investment failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your investment: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send investment confirmation email to the user
     */
    private function sendInvestmentEmail($user, $package, $investment, $firstEarning, $deductionDetails)
    {
        try {
            Mail::to($user->email, $user->name)
                ->send(new InvestmentConfirmationMail($user, $package, $investment, $firstEarning, $deductionDetails));
            
            Log::info('Investment email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send investment email: ' . $e->getMessage());
        }
    }

    /**
     * Process referral commissions for Level 1, 2, 3
     */
    private function processReferralCommissions($user, $investment)
    {
        $investedAmount = $investment->amount_invested;
        
        // Level 1: 20% - Direct Referral
        if ($user->referrer_id && $user->referrer_id != $user->id) {
            $referrer = User::find($user->referrer_id);
            if ($referrer) {
                $this->creditReferral($referrer, $user, $investment, 'level1', 20);
                
                // Level 2: 2% - Referral of Referral
                if ($referrer->referrer_id && $referrer->referrer_id != $referrer->id) {
                    $level2User = User::find($referrer->referrer_id);
                    if ($level2User && $level2User->id != $user->id) {
                        $this->creditReferral($level2User, $user, $investment, 'level2', 2);
                        
                        // Level 3: 1%
                        if ($level2User->referrer_id && $level2User->referrer_id != $level2User->id) {
                            $level3User = User::find($level2User->referrer_id);
                            if ($level3User && $level3User->id != $user->id && $level3User->id != $referrer->id) {
                                $this->creditReferral($level3User, $user, $investment, 'level3', 1);
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * Credit a single referral commission
     */
    private function creditReferral($referrer, $investor, $investment, $level, $percentage)
    {
        if (!$referrer) return;
        if ($referrer->id == $investor->id) return;

        // Calculate commission based on investment amount
        $amount = ($investment->amount_invested * $percentage) / 100;

        if ($amount > 0) {
            // Check if already credited to prevent duplicates
            $existing = ReferralEarning::where('user_id', $referrer->id)
                                       ->where('referred_user_id', $investor->id)
                                       ->where('investment_id', $investment->id)
                                       ->where('level', $level)
                                       ->first();
            
            if ($existing) {
                return;
            }

            $referralEarning = ReferralEarning::create([
                'user_id' => $referrer->id,
                'referred_user_id' => $investor->id,
                'investment_id' => $investment->id,
                'level' => $level,
                'percentage' => $percentage,
                'amount' => $amount,
                'status' => 'pending',
                'credited_at' => null,
            ]);

            // CREDIT TO EARNINGS
            $referrer->total_earnings += $amount;
            $referrer->referral_earnings += $amount;
            $referrer->save();

            $referralEarning->status = 'credited';
            $referralEarning->credited_at = Carbon::now();
            $referralEarning->save();

            Transaction::create([
                'user_id' => $referrer->id,
                'transaction_id' => 'REF-' . strtoupper(Str::random(10)),
                'type' => 'referral_bonus',
                'status' => 'completed',
                'amount' => $amount,
                'charge' => 0,
                'net_amount' => $amount,
                'description' => ucfirst($level) . ' referral commission (' . $percentage . '%) from ' . $investor->name . '\'s ₦' . number_format($investment->amount_invested, 2) . ' investment',
                'completed_at' => Carbon::now(),
                'metadata' => json_encode([
                    'referred_user_id' => $investor->id,
                    'level' => $level,
                    'percentage' => $percentage,
                    'investment_id' => $investment->id,
                ]),
            ]);

            Notification::create([
                'user_id' => $referrer->id,
                'title' => 'Referral Bonus! 🎉',
                'message' => 'You earned ₦' . number_format($amount, 2) . ' as ' . ucfirst($level) . ' referral commission (' . $percentage . '%) from ' . $investor->name . '\'s ₦' . number_format($investment->amount_invested, 2) . ' investment.',
                'type' => 'referral_bonus',
                'is_read' => false,
                'data' => json_encode([
                    'amount' => $amount,
                    'level' => $level,
                    'percentage' => $percentage,
                    'investment_id' => $investment->id,
                ]),
            ]);
        }
    }

    /**
     * Process daily earnings for all active investments
     */
    public function processDailyEarnings()
    {
        DB::beginTransaction();
        
        try {
            $processed = 0;
            $totalEarned = 0;
            $errors = [];
            
            $investments = UserInvestment::where('status', 'active')
                ->where('days_elapsed', '<', DB::raw('duration_days'))
                ->where(function($query) {
                    $query->whereNull('last_earning_date')
                          ->orWhere('last_earning_date', '<=', Carbon::now()->subHours(24));
                })
                ->get();

            Log::info('Processing daily earnings', [
                'total_investments' => $investments->count(),
                'timestamp' => Carbon::now()
            ]);

            foreach ($investments as $investment) {
                try {
                    $user = $investment->user;
                    
                    if (!$investment->isActive()) {
                        $investment->status = 'completed';
                        $investment->save();
                        Log::info('Investment marked as completed', ['investment_id' => $investment->id]);
                        continue;
                    }

                    $dailyAmount = $investment->daily_return;
                    
                    // CREDIT TO EARNINGS
                    $user->total_earnings += $dailyAmount;
                    $user->investment_earnings += $dailyAmount;
                    $user->save();

                    $investment->total_earned += $dailyAmount;
                    $investment->days_elapsed += 1;
                    $investment->last_earning_date = Carbon::now();
                    $investment->save();

                    Transaction::create([
                        'user_id' => $user->id,
                        'transaction_id' => 'DAILY-' . strtoupper(Str::random(10)),
                        'type' => 'daily_earning',
                        'status' => 'completed',
                        'amount' => $dailyAmount,
                        'charge' => 0,
                        'net_amount' => $dailyAmount,
                        'description' => 'Daily earning from ' . ($investment->package->name ?? 'Investment'),
                        'completed_at' => Carbon::now(),
                        'metadata' => json_encode([
                            'investment_id' => $investment->id,
                            'day' => $investment->days_elapsed
                        ]),
                    ]);

                    $processed++;
                    $totalEarned += $dailyAmount;

                    Log::info('Daily earning processed', [
                        'investment_id' => $investment->id,
                        'user_id' => $user->id,
                        'amount' => $dailyAmount,
                        'day' => $investment->days_elapsed
                    ]);

                    if ($investment->days_elapsed >= $investment->duration_days) {
                        $investment->status = 'completed';
                        $investment->save();

                        Notification::create([
                            'user_id' => $user->id,
                            'title' => 'Investment Completed! 🎉',
                            'message' => 'Your ' . ($investment->package->name ?? 'Investment') . ' investment has been completed. Total earnings: ₦' . number_format($investment->total_earned, 2),
                            'type' => 'investment_completed',
                            'is_read' => false,
                            'data' => json_encode(['investment_id' => $investment->id]),
                        ]);

                        Log::info('Investment completed', ['investment_id' => $investment->id]);
                    }
                } catch (\Exception $e) {
                    Log::error('Error processing investment daily earning', [
                        'investment_id' => $investment->id ?? null,
                        'error' => $e->getMessage()
                    ]);
                    $errors[] = $e->getMessage();
                }
            }

            DB::commit();

            Log::info('Daily earnings processing completed', [
                'processed' => $processed,
                'total_earned' => $totalEarned,
                'errors' => $errors,
                'timestamp' => Carbon::now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Daily earnings processed successfully',
                'processed' => $processed,
                'total_earned' => $totalEarned,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Daily earnings processing failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process daily earnings: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getNextEarningTime($investmentId)
    {
        $investment = UserInvestment::with('user')->findOrFail($investmentId);
        
        if ($investment->user_id != auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        if ($investment->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Investment is not active'
            ]);
        }

        $lastEarning = $investment->last_earning_date 
            ? Carbon::parse($investment->last_earning_date)
            : Carbon::parse($investment->start_date);
            
        $nextEarning = $lastEarning->copy()->addHours(24);
        $isDue = Carbon::now()->gte($nextEarning);

        return response()->json([
            'success' => true,
            'next_earning' => $nextEarning->timestamp,
            'next_earning_human' => $nextEarning->diffForHumans(),
            'is_due' => $isDue,
            'status' => $investment->status,
            'days_elapsed' => $investment->days_elapsed,
            'duration_days' => $investment->duration_days,
        ]);
    }

    public function triggerEarning($investmentId)
    {
        $investment = UserInvestment::with('user')->findOrFail($investmentId);
        
        if ($investment->user_id != auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        if ($investment->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Investment is not active'
            ]);
        }

        $lastEarning = $investment->last_earning_date 
            ? Carbon::parse($investment->last_earning_date)
            : Carbon::parse($investment->start_date);
            
        $nextEarning = $lastEarning->copy()->addHours(24);

        if (Carbon::now()->lt($nextEarning)) {
            return response()->json([
                'success' => false,
                'message' => 'Not yet time for next earning',
                'next_earning' => $nextEarning->diffForHumans(),
                'next_earning_timestamp' => $nextEarning->timestamp
            ]);
        }

        DB::beginTransaction();
        
        try {
            $user = $investment->user;
            $dailyAmount = $investment->daily_return;
            
            $user->total_earnings += $dailyAmount;
            $user->investment_earnings += $dailyAmount;
            $user->save();

            $investment->total_earned += $dailyAmount;
            $investment->days_elapsed += 1;
            $investment->last_earning_date = Carbon::now();
            $investment->save();

            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'DAILY-' . strtoupper(Str::random(10)),
                'type' => 'daily_earning',
                'status' => 'completed',
                'amount' => $dailyAmount,
                'charge' => 0,
                'net_amount' => $dailyAmount,
                'description' => 'Manual daily earning from ' . ($investment->package->name ?? 'Investment'),
                'completed_at' => Carbon::now(),
                'metadata' => json_encode([
                    'investment_id' => $investment->id,
                    'day' => $investment->days_elapsed
                ]),
            ]);

            if ($investment->days_elapsed >= $investment->duration_days) {
                $investment->status = 'completed';
                $investment->save();

                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Investment Completed! 🎉',
                    'message' => 'Your ' . ($investment->package->name ?? 'Investment') . ' investment has been completed. Total earnings: ₦' . number_format($investment->total_earned, 2),
                    'type' => 'investment_completed',
                    'is_read' => false,
                    'data' => json_encode(['investment_id' => $investment->id]),
                ]);
            }

            DB::commit();

            $nextEarningTime = Carbon::now()->addHours(24);

            return response()->json([
                'success' => true,
                'message' => 'Earning processed successfully',
                'amount' => number_format($dailyAmount, 2),
                'new_balance' => number_format($user->wallet_balance, 2),
                'new_earnings' => number_format($user->total_earnings, 2),
                'total_earned' => number_format($investment->total_earned, 2),
                'days_elapsed' => $investment->days_elapsed,
                'next_earning' => $nextEarningTime->diffForHumans(),
                'next_earning_timestamp' => $nextEarningTime->timestamp
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Manual earning trigger failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process earning: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getInvestmentDetails($investmentId)
    {
        $investment = UserInvestment::with(['package', 'user'])->findOrFail($investmentId);
        
        if ($investment->user_id != auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $lastEarning = $investment->last_earning_date 
            ? Carbon::parse($investment->last_earning_date)
            : Carbon::parse($investment->start_date);
            
        $nextEarning = $lastEarning->copy()->addHours(24);
        $isDue = Carbon::now()->gte($nextEarning);

        return response()->json([
            'success' => true,
            'investment' => [
                'id' => $investment->id,
                'package_name' => $investment->package->name ?? 'Investment',
                'amount_invested' => number_format($investment->amount_invested, 2),
                'daily_return' => number_format($investment->daily_return, 2),
                'total_earned' => number_format($investment->total_earned, 2),
                'days_elapsed' => $investment->days_elapsed,
                'duration_days' => $investment->duration_days,
                'status' => $investment->status,
                'start_date' => $investment->start_date->format('Y-m-d H:i:s'),
                'next_earning_time' => $nextEarning->timestamp,
                'next_earning_human' => $nextEarning->diffForHumans(),
                'is_earning_due' => $isDue,
                'progress_percentage' => $investment->duration_days > 0 
                    ? round(($investment->days_elapsed / $investment->duration_days) * 100, 1) 
                    : 0,
            ]
        ]);
    }

    public function checkInvestmentEligibility($packageId)
    {
        $user = Auth::user();
        $package = InvestmentPackage::findOrFail($packageId);
        
        $walletBalance = $user->wallet_balance ?? 0;
        $earningsBalance = $user->total_earnings ?? 0;
        $totalBalance = $walletBalance + $earningsBalance;
        
        $canInvestFromWallet = $walletBalance >= $package->price;
        $canInvestFromEarnings = $earningsBalance >= $package->price;
        $canInvestFromCombined = $totalBalance >= $package->price;
        
        $remaining = $user->getRemainingPurchases($package->id, $package->price);
        
        return response()->json([
            'success' => true,
            'package_id' => $package->id,
            'package_price' => $package->price,
            'wallet_balance' => $walletBalance,
            'earnings_balance' => $earningsBalance,
            'total_balance' => $totalBalance,
            'can_invest_from_wallet' => $canInvestFromWallet,
            'can_invest_from_earnings' => $canInvestFromEarnings,
            'can_invest_combined' => $canInvestFromCombined,
            'remaining_purchases' => $remaining,
            'max_purchases' => $package->max_purchases ?? 5,
        ]);
    }

    public function checkAndProcessEarnings()
    {
        $result = $this->processDailyEarnings();
        return $result;
    }
}