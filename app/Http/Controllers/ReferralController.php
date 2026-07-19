<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\ReferralWithdrawal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
    use App\Models\ReferralWithdrawalRequest;
    
class ReferralController extends Controller
{
    public function withdraw(Request $request)
    {
        $user = Auth::user();

        // Sum all available commissions
        $totalCommission = ReferralWithdrawal::where('referrer_id', $user->id)
                            ->where('withdrawn', false)
                            ->sum('commission_amount');

        // Minimum withdrawal
        if ($totalCommission < 2000) {
            return redirect()->back()->with('error', 'Minimum withdrawal ₦2000 required');
        }

        DB::beginTransaction();

        try {
            // Create a withdrawal record (optional: you can mark commissions as withdrawn)
            ReferralWithdrawal::where('referrer_id', $user->id)
                ->where('withdrawn', false)
                ->update(['withdrawn' => true, 'withdrawn_at' => now()]);

            // Here you can also trigger payment processing (bank transfer, wallet, etc.)

            DB::commit();
            return redirect()->back()->with('success', 'Referral commission withdrawn successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong, try again');
        }
    }
    
   
public function store(Request $request)
    {
        $request->validate([
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'bank' => 'required|string|max:100',
            'amount' => 'required|numeric|min:200',
        ]);

        ReferralWithdrawalRequest::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'bank' => $request->bank,
        ]);

        return redirect()->back()->with('success', 'Referral withdrawal request submitted!');
    }
    
    
  public function requestWithdrawal(Request $request)
{
    $request->validate([
        'account_name'   => 'required|string|max:255',
        'account_number' => 'required|string|max:20',
        'bank'           => 'required|string|max:100',
        'amount'         => 'required|numeric|min:2000',
    ]);

    $userId = auth()->id();
    $requestedAmount = (float) $request->amount;

    \Log::info('=== REFERRAL WITHDRAWAL REQUEST STARTED ===', [
        'user_id' => $userId,
        'requested_amount' => $requestedAmount,
    ]);

    // 1. Calculate total available commission
    $totalCommission = \App\Models\ReferralWithdrawal::where('referrer_id', $userId)
                        ->where('withdrawn', false)
                        ->sum('commission_amount');

    \Log::info('Available commission calculated', [
        'total_commission' => $totalCommission,
        'requested_amount' => $requestedAmount,
        'sufficient' => $requestedAmount <= $totalCommission
    ]);

    if ($requestedAmount > $totalCommission) {
        \Log::warning('Insufficient commission', [
            'requested' => $requestedAmount,
            'available' => $totalCommission
        ]);
        return redirect()->back()->with('error', 'Insufficient referral commission balance.');
    }

    // 2. Create withdrawal request
    $withdrawalRequest = \App\Models\ReferralWithdrawalRequest::create([
        'user_id'        => $userId,
        'amount'         => $requestedAmount,
        'account_name'   => $request->account_name,
        'account_number' => $request->account_number,
        'bank'           => $request->bank,
        'status'         => 'pending',
    ]);

    \Log::info('Withdrawal request created', [
        'request_id' => $withdrawalRequest->id,
        'amount'     => $requestedAmount
    ]);

    // 3. Deduct commission (with detailed logs)
    $remainingAmount = $requestedAmount;
    $deductedTotal = 0;

    $commissions = \App\Models\ReferralWithdrawal::where('referrer_id', $userId)
                    ->where('withdrawn', false)
                    ->where('commission_amount', '>', 0)
                    ->orderBy('created_at', 'asc')
                    ->get();

    \Log::info('Found commissions to deduct from', ['count' => $commissions->count()]);

    foreach ($commissions as $index => $commission) {
        if ($remainingAmount <= 0) {
            \Log::info('Remaining amount reached zero, stopping deduction');
            break;
        }

        $commissionAmount = (float) $commission->commission_amount;
        $deductNow = min($remainingAmount, $commissionAmount);

        \Log::info("Deducting from commission #{$commission->id}", [
            'index' => $index + 1,
            'commission_id' => $commission->id,
            'original_commission' => $commissionAmount,
            'deducting_now' => $deductNow,
            'remaining_before' => $remainingAmount
        ]);

        $commission->update([
            'withdrawn'             => true,
            'withdrawn_amount'      => $deductNow,
            'withdrawal_request_id' => $withdrawalRequest->id,
            'processed_at'          => now(),
        ]);

        $remainingAmount -= $deductNow;
        $deductedTotal += $deductNow;

        \Log::info("Commission #{$commission->id} updated successfully", [
            'new_withdrawn' => true,
            'withdrawn_amount' => $deductNow
        ]);
    }

    \Log::info('=== WITHDRAWAL DEDUCTION COMPLETED ===', [
        'request_id' => $withdrawalRequest->id,
        'requested' => $requestedAmount,
        'total_deducted' => $deductedTotal,
        'remaining' => $remainingAmount,
        'success' => $remainingAmount <= 0
    ]);

    return redirect()->back()->with('success', 'Withdrawal request submitted successfully! 
        ₦' . number_format($requestedAmount, 2) . ' has been deducted from your commission.');
}
}