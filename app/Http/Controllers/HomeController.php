<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Announcement;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     
    public function index()
{
    // Get the profile of the authenticated user
    $profile = Auth::user()->profile;

    // Fetch the total approved deposit for the logged-in user
    $totalApprovedDeposit = Deposit::where('user_id', Auth::id())
        ->where('status', 'approved')
        ->sum('amount');

    // Fetch the total pending deposit for the logged-in user
    $totalPendingDeposit = Deposit::where('user_id', Auth::id())
        ->where('status', 'pending')
        ->sum('amount');
        
    $totalDeposit = Deposit::where('user_id', Auth::id())->sum('amount');

    // Fetch the total approved withdrawal for the logged-in user
    $totalApprovedWithdrawal = Withdrawal::where('user_id', Auth::id())
        ->where('status', 'approved')
        ->sum('amount');

    // Fetch the total pending withdrawal for the logged-in user
    $totalPendingWithdrawal = Withdrawal::where('user_id', Auth::id())
        ->where('status', 'pending')
        ->sum('amount');
        
    $totalWithdrawal = Withdrawal::where('user_id', Auth::id())->sum('amount');

    // Calculate percentages
    $pendingPercentage = ($totalDeposit > 0) ? round(($totalPendingDeposit / $totalDeposit) * 100) : 0;
    $approvedPercentage = ($totalDeposit > 0) ? round(($totalApprovedDeposit / $totalDeposit) * 100) : 0;

    // Fetch the first announcement
    $firstAnnouncement = Announcement::first();

    // Pass the profile, total approved/deposits and withdrawals, and total pending deposits/withdrawals to the view
    return view('home', compact('profile', 'totalWithdrawal', 'totalApprovedDeposit', 'totalPendingDeposit', 
        'totalApprovedWithdrawal', 'totalPendingWithdrawal', 'totalDeposit', 'pendingPercentage', 'approvedPercentage', 
        'firstAnnouncement'));
}

}
