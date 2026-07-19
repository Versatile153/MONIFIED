<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Profile;
use App\Models\UserProfile;
use App\Models\Investment;
use App\Models\ContactMessage;
use App\Models\DailyTaskSubmission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendUserEmail;
use App\Models\ReferralWithdrawal; 
use Illuminate\Support\Facades\Log;
use App\Mail\SendAllUsersEmail;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }
public function profiles()
    {
        $profiles = UserProfile::with('user')->latest()->paginate(10); // Fetch user profiles with related user data
        return view('admin.profile', compact('profiles')); // Pass only 'profiles' to the view
    }
   public function messages()
    {
        $messages = ContactMessage::latest()->paginate(10); // Fetch messages, paginated
        return view('admin.messages', compact('messages'));
    }
public function allwithdrawal(Request $request)
{
    $query = User::with('withdrawals')
        ->whereHas('withdrawals');

    // 1. Text search: name or email
    if ($search = trim($request->input('search'))) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // 2. Status filter (active / suspended)
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    // 3. Date range filter (user created_at or withdrawal created_at)
    if ($from = $request->input('from')) {
        $query->whereHas('withdrawals', function ($q) use ($from) {
            $q->whereDate('created_at', '>=', $from);
        });
    }
    if ($to = $request->input('to')) {
        $query->whereHas('withdrawals', function ($q) use ($to) {
            $q->whereDate('created_at', '<=', $to);
        });
    }

    // 4. Minimum withdrawal amount filter
    if ($minAmount = $request->input('min_amount')) {
        $query->whereHas('withdrawals', function ($q) use ($minAmount) {
            $q->where('amount', '>=', $minAmount);
        });
    }

    $users = $query->latest()->paginate(15)->withQueryString();

    // Totals
    $totalUsers         = User::whereHas('withdrawals')->count();
    $totalWithdrawals   = Withdrawal::sum('amount');
    $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();

    return view('admin.withdrawal', compact(
        'users',
        'totalUsers',
        'totalWithdrawals',
        'pendingWithdrawals'
    ));
}

  public function tasks()
    {
        // Fetch users with their daily task submissions
        $users = User::with(['dailyTaskSubmissions' => function ($query) {
            $query->latest(); // Order tasks by latest submission
        }])
        ->whereHas('dailyTaskSubmissions') // Only users with at least one task submission
        ->paginate(10); // Paginate results

        $totalUsers = User::whereHas('dailyTaskSubmissions')->count();
        $totalTasks = DailyTaskSubmission::count();

        return view('admin.tasks', compact('users', 'totalUsers', 'totalTasks'));
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
  public function dashboard(Request $request)
{
    $query = User::with(['deposits', 'withdrawals', 'profile'])->latest();

    // ── Search Filters ────────────────────────────────────────────────
    if ($search = trim($request->input('search'))) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhereHas('profile', function ($sub) use ($search) {
                  $sub->where('phone_number', 'like', "%{$search}%");
              });
        });
    }

    // Date range filter (example: ?from=2025-01-01&to=2025-12-31)
    if ($from = $request->input('from')) {
        $query->whereDate('created_at', '>=', $from);
    }

    if ($to = $request->input('to')) {
        $query->whereDate('created_at', '<=', $to);
    }

    // Status filter (active / suspended / banned / etc.)
    if ($status = $request->input('status')) {
        if ($status === 'active') {
            $query->where('status', 'active');
        } elseif ($status === 'suspended') {
            $query->where('status', 'suspended');
        } elseif ($status === 'all') {
            // show all
        } else {
            $query->where('status', $status);
        }
    }

    // ── Pagination & Stats ─────────────────────────────────────────────
    $users = $query->paginate(15)->withQueryString();

    // Cache these counts if dashboard is hit very frequently
    $totalUsers       = User::count();
    $totalDeposits    = Deposit::sum('amount') ?? 0;
    $totalWithdrawals = Withdrawal::sum('amount') ?? 0;
    $pendingActions   = Deposit::where('status', 'pending')->count() +
                        Withdrawal::where('status', 'pending')->count();

    return view('admin.dashboard', compact(
        'users',
        'totalUsers',
        'totalDeposits',
        'totalWithdrawals',
        'pendingActions'
    ));
}
    
    public function index(Request $request)
{
    $query = User::with(['deposits', 'investments', 'withdrawals']);

    // 1. Text search (name, email, phone)
    if ($search = trim($request->input('search'))) {
        $query->where(function ($q) use ($search) {
            $q->where('name',  'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ;   // ← add phone if you have this column
        });
    }

    // 2. Status filter
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    // 3. Date range
    if ($from = $request->input('from')) {
        $query->whereDate('created_at', '>=', $from);
    }
    if ($to = $request->input('to')) {
        $query->whereDate('created_at', '<=', $to);
    }

    // 4. Minimum transaction amount (example — any transaction type)
    if ($minAmount = $request->input('min_amount')) {
        $query->where(function ($q) use ($minAmount) {
            $q->whereHas('deposits', fn($sq) => $sq->where('amount', '>=', $minAmount))
              ->orWhereHas('withdrawals', fn($sq) => $sq->where('amount', '>=', $minAmount))
              ->orWhereHas('investments', fn($sq) => $sq->where('investment_amount', '>=', $minAmount));
        });
    }

    $users = $query->latest()->paginate(15)->withQueryString();

    // Totals (global - not filtered)
    $totalUsers       = User::count();
    $totalDeposits    = Deposit::sum('amount');
    $totalInvestments = Investment::sum('investment_amount');
    $totalWithdrawals = Withdrawal::sum('amount');

    return view('admin.users', compact(
        'users', 'totalUsers', 'totalDeposits', 'totalInvestments', 'totalWithdrawals'
    ));
}
 public function deposits(Request $request)
{
    $query = User::with(['deposits', 'investments', 'withdrawals'])
        ->where(function ($q) {
            $q->has('deposits')
              ->orHas('investments')
              ->orHas('withdrawals');
        });

    // 1. Text search: name, email
    if ($search = trim($request->input('search'))) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // 2. Status filter (user status)
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    // 3. Deposit Status filter - users with specific deposit status
    if ($depositStatus = $request->input('deposit_status')) {
        $query->whereHas('deposits', function ($q) use ($depositStatus) {
            $q->where('status', $depositStatus);
        });
    }

    // 4. Withdrawal Status filter - users with specific withdrawal status
    if ($withdrawalStatus = $request->input('withdrawal_status')) {
        $query->whereHas('withdrawals', function ($q) use ($withdrawalStatus) {
            $q->where('status', $withdrawalStatus);
        });
    }

    // 5. Investment Status filter - users with specific investment status
    if ($investmentStatus = $request->input('investment_status')) {
        $query->whereHas('investments', function ($q) use ($investmentStatus) {
            $q->where('status', $investmentStatus);
        });
    }

    // 6. Date range filter (created_at of the user)
    if ($from = $request->input('from')) {
        $query->whereDate('created_at', '>=', $from);
    }
    if ($to = $request->input('to')) {
        $query->whereDate('created_at', '<=', $to);
    }

    // 7. Quick date filters (today, yesterday, this week, this month)
    if ($dateFilter = $request->input('date_filter')) {
        switch ($dateFilter) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', today()->subDay());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'last_month':
                $query->whereMonth('created_at', now()->subMonth()->month)
                      ->whereYear('created_at', now()->subMonth()->year);
                break;
        }
    }

    // 8. Deposit date range filter
    if ($depositFrom = $request->input('deposit_from')) {
        $query->whereHas('deposits', function ($q) use ($depositFrom) {
            $q->whereDate('created_at', '>=', $depositFrom);
        });
    }
    if ($depositTo = $request->input('deposit_to')) {
        $query->whereHas('deposits', function ($q) use ($depositTo) {
            $q->whereDate('created_at', '<=', $depositTo);
        });
    }

    // 9. Minimum transaction amount (any type: deposit / withdrawal / investment)
    if ($minAmount = $request->input('min_amount')) {
        $query->where(function ($q) use ($minAmount) {
            $q->whereHas('deposits', function ($sq) use ($minAmount) {
                $sq->where('amount', '>=', $minAmount);
            })
              ->orWhereHas('withdrawals', function ($sq) use ($minAmount) {
                  $sq->where('amount', '>=', $minAmount);
              })
              ->orWhereHas('investments', function ($sq) use ($minAmount) {
                  $sq->where('investment_amount', '>=', $minAmount);
              });
        });
    }

    // 10. Has deposits only filter
    if ($request->input('has_deposits_only')) {
        $query->whereHas('deposits')
              ->whereDoesntHave('withdrawals')
              ->whereDoesntHave('investments');
    }

    // 11. Has withdrawals only filter
    if ($request->input('has_withdrawals_only')) {
        $query->whereHas('withdrawals')
              ->whereDoesntHave('deposits')
              ->whereDoesntHave('investments');
    }

    // Final query + pagination (preserves filters in URL)
    $users = $query->latest()->paginate(15)->withQueryString();

    // Totals (global - not filtered - as in your original code)
    $totalUsers       = User::where(function ($q) {
        $q->has('deposits')->orHas('investments')->orHas('withdrawals');
    })->count();

    $totalDeposits    = Deposit::sum('amount');
    $totalInvestments = Investment::sum('investment_amount');
    $totalWithdrawals = Withdrawal::sum('amount');

    // Additional stats for dashboard
    $todayDeposits = Deposit::whereDate('created_at', today())->sum('amount');
    $pendingDeposits = Deposit::where('status', 'pending')->count();
    $approvedDeposits = Deposit::where('status', 'approved')->count();

    return view('admin.deposits', compact(
        'users',
        'totalUsers',
        'totalDeposits',
        'totalInvestments',
        'totalWithdrawals',
        'todayDeposits',
        'pendingDeposits',
        'approvedDeposits'
    ));
}
    public function updateDeposit(Request $request, $depositId)
    {
        $request->validate([
            'field' => 'required|in:investment_amount,daily_earning,withdrawal_amount',
            'value' => 'required|numeric|min:0',
        ]);

        $deposit = Deposit::findOrFail($depositId);
        $field = $request->field;
        $deposit->$field = $request->value;
        $deposit->save();

        return redirect()->back()->with('success', 'Deposit updated successfully!');
    }

    public function getDepositDetails($depositId)
    {
        $deposit = Deposit::with('user')->findOrFail($depositId);
        return response()->json([
            'user_name' => $deposit->user->name,
            'user_email' => $deposit->user->email,
            'amount' => number_format($deposit->amount, 2),
            'investment_amount' => number_format($deposit->investment_amount, 2),
            'daily_earning' => number_format($deposit->daily_earning, 2),
            'withdrawal_amount' => number_format($deposit->withdrawal_amount, 2),
            'status' => $deposit->status,
            'duration' => $deposit->duration ?? 'N/A',
            'account_number' => $deposit->account_number ?? 'N/A',
            'bank_name' => $deposit->bank_name ?? 'N/A',
            'request' => $deposit->request ?? 'N/A',
            'packages' => $deposit->packages ?? 'N/A',
            'withdrawal_requested_at' => $deposit->withdrawal_requested_at ? $deposit->withdrawal_requested_at->toDateTimeString() : 'N/A',
        ]);
    }

    public function updateDepositStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,approved,canceled']);
        $deposit = Deposit::findOrFail($id);
        $deposit->status = $request->status;
        $deposit->save();

        return redirect()->back()->with('success', "Deposit status updated to {$deposit->status}.");
    }

public function toggleDepositStatus(Request $request, $id)
{
    try {
        $deposit = Deposit::findOrFail($id);

        // Get requested status
        $requestedStatus = $request->input('status');

        if ($requestedStatus === null) {
            // Toggle behavior
            $newStatus = $deposit->status === 'approved' ? 'pending' : 'approved';
        } else {
            $newStatus = $requestedStatus;
        }

        // Validate status
        $allowed = ['pending', 'approved', 'rejected', 'processing'];
        if (!in_array($newStatus, $allowed)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status value'
            ], 422);
        }

        $wasApproved = $deposit->status === 'approved';
        $willBeApproved = $newStatus === 'approved';

        // Update deposit status
        $deposit->status = $newStatus;
        $deposit->save();

        // ----------------------------------------------------
        // REFERRAL COMMISSION (5%) ONLY ON FIRST APPROVED DEPOSIT
        // ----------------------------------------------------
        if (!$wasApproved && $willBeApproved) {

            $referredUser = $deposit->user;

            if ($referredUser && $referredUser->referrer_id) {

                $referrer = User::find($referredUser->referrer_id);

                if ($referrer) {

                    // Check FIRST approved deposit
                    $firstApprovedDeposit = Deposit::where('user_id', $referredUser->id)
                        ->where('status', 'approved')
                        ->orderBy('created_at', 'asc')
                        ->first();

                    if ($firstApprovedDeposit && $firstApprovedDeposit->id == $deposit->id) {

                        // Prevent duplicate commission
                        $alreadyProcessed = ReferralWithdrawal::where('deposit_id', $deposit->id)->exists();

                        if (!$alreadyProcessed) {

                            $commission = $deposit->amount * 0.05;

                            // Add earnings to referrer
                            $referrer->increment('referral_earning', $commission);

                            // Save commission history
                            ReferralWithdrawal::create([
                                'referrer_id'       => $referrer->id,
                                'referred_user_id'  => $referredUser->id,
                                'deposit_id'        => $deposit->id,
                                'deposit_amount'    => $deposit->amount,
                                'commission_amount' => $commission,
                                'processed_at'      => now(),
                            ]);

                            Log::info('Referral commission awarded', [
                                'referrer_id' => $referrer->id,
                                'referred_id' => $referredUser->id,
                                'deposit_id'  => $deposit->id,
                                'deposit'     => $deposit->amount,
                                'commission'  => $commission,
                            ]);
                        }
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'status'  => $deposit->status,
            'message' => 'Status updated successfully'
        ]);

    } catch (\Exception $e) {

        Log::error('Failed to update deposit status', [
            'deposit_id' => $id,
            'error'      => $e->getMessage(),
            'trace'      => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to update deposit status: ' . $e->getMessage()
        ], 500);
    }
}

    public function toggleWithdrawalStatus(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->status = $request->input('status', $withdrawal->status === 'approved' ? 'pending' : 'approved');
        $withdrawal->save();

        return response()->json(['success' => true, 'status' => $withdrawal->status]);
    }

public function getUserProfile($id)
{
    try {
        $user = User::with(['deposits', 'withdrawals', 'investments'])->find($id);
        
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $latestWithdrawal = $user->withdrawals->sortByDesc('created_at')->first();

        return response()->json([
            'name'          => $user->name,
            'email'         => $user->email,
            'status'        => ucfirst($user->status ?? 'unknown'),
            'account_number'=> $latestWithdrawal?->account_number ?? 'N/A',
            'bank_name'     => $latestWithdrawal?->bank_name ?? 'N/A',
            'account_name'  => $latestWithdrawal?->account_name ?? 'N/A',

            'deposits' => $user->deposits->map(fn($d) => [
                'id'         => $d->id,
                'amount'     => (float) $d->amount,           // ← Send raw number
                'status'     => ucfirst($d->status ?? 'pending'),
                'created_at' => $d->created_at?->format('Y-m-d'),
                'receipt'    => $d->receipt,
            ]),

            'investments' => $user->investments->map(fn($i) => [
                'investment_amount' => (float) ($i->investment_amount ?? 0),
                'daily_earning'     => (float) ($i->daily_earning ?? 0),
                'duration'          => $i->duration ?? 'N/A',
            ]),

            'withdrawals' => $user->withdrawals->map(fn($w) => [
                'id'            => $w->id,
                'amount'        => (float) $w->amount,
                'status'        => ucfirst($w->status ?? 'pending'),
                'created_at'    => $w->created_at?->format('Y-m-d'),
                'account_number'=> $w->account_number ?? 'N/A',
                'bank_name'     => $w->bank_name ?? 'N/A',
                'account_name'  => $w->account_name ?? 'N/A',
            ]),
        ]);
    } catch (\Exception $e) {
        \Log::error('getUserProfile error: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
}
    public function suspendUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'active' ? 'suspended' : 'active';
        $user->save();

        $action = $user->status === 'suspended' ? 'suspended' : 'reactivated';
        return redirect()->back()->with('success', "User has been {$action} successfully.");
    }
    
    public function updateTaskStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,rejected',
    ]);

    $task = DailyTaskSubmission::findOrFail($id);
    $task->status = $request->status;
    $task->save();

    return response()->json([
        'success' => true,
        'message' => "Task status updated to {$task->status} successfully!",
    ]);
}

public function sendEmail(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email'   => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|min:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors'  => $validator->errors()
        ], 422);
    }

    try {
        Mail::to($request->email)->send(new SendUserEmail(
            $request->subject,
            $request->message
        ));

        Log::info('Email sent successfully to: ' . $request->email);

        return response()->json([
            'success' => true,
            'message' => 'Email sent successfully to ' . $request->email
        ]);

    } catch (\Exception $e) {
        Log::error('Email sending failed: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());

        return response()->json([
            'success' => false,
            'message' => 'Failed to send email. Check logs for details.',
            'error'   => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}




public function sendEmailAll(Request $request)
{
    $validator = Validator::make($request->all(), [
        'subject' => 'required|string|max:255',
        'message' => 'required|string|min:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors'  => $validator->errors()
        ], 422);
    }

    try {
        $users = User::whereNotNull('email')
                    ->where('email', '!=', '')
                    ->get();

        $subject = $request->subject;
        $messageContent = $request->message;
        $count = 0;

        foreach ($users as $user) {
            try {
                // Using queue() so it doesn't slow down the admin panel
                Mail::to($user->email)
                    ->queue(new SendAllUsersEmail($subject, $messageContent));
                
                $count++;
            } catch (\Exception $e) {
                Log::error("Failed to queue email to {$user->email}: " . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Email successfully queued for {$count} users.",
            'sent_to' => $count
        ]);

    } catch (\Exception $e) {
        Log::error('Bulk email failed: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while sending bulk emails. Check logs.'
        ], 500);
    }
}
}