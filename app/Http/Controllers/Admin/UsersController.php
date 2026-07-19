<?php
// app/Http/Controllers/Admin/UsersController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserInvestment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('referral_code', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date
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

        $users = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
            'new_today' => User::whereDate('created_at', today())->count(),
            'total_invested' => UserInvestment::sum('amount_invested'),
            'total_earnings' => Transaction::where('type', 'daily_earning')->sum('amount'),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::with(['investments', 'transactions', 'referrals'])->findOrFail($id);

        // Get user statistics
        $stats = [
            'total_invested' => $user->investments()->sum('amount_invested'),
            'active_investments' => $user->investments()->where('status', 'active')->count(),
            'total_earnings' => $user->transactions()->where('type', 'daily_earning')->sum('amount'),
            'total_referrals' => $user->referrals()->count(),
            'referral_earnings' => $user->referral_earnings ?? 0,
            'last_transaction' => $user->transactions()->latest()->first(),
        ];

        $investments = $user->investments()->with('package')->latest()->take(10)->get();
        $transactions = $user->transactions()->latest()->take(20)->get();

        return view('admin.users.show', compact('user', 'stats', 'investments', 'transactions'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
            'wallet_balance' => 'nullable|numeric|min:0',
            'total_earnings' => 'nullable|numeric|min:0',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->status = $request->status;

            if ($request->filled('wallet_balance')) {
                $user->wallet_balance = $request->wallet_balance;
            }
            if ($request->filled('total_earnings')) {
                $user->total_earnings = $request->total_earnings;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route('admin.users.show', $user->id)
                ->with('success', 'User updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Toggle user status.
     */
    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $statuses = ['active', 'inactive', 'suspended'];
        $currentIndex = array_search($user->status, $statuses);
        $nextIndex = ($currentIndex + 1) % count($statuses);
        $newStatus = $statuses[$nextIndex];

        $user->status = $newStatus;
        $user->save();

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => "User status changed to " . ucfirst($newStatus)
        ]);
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Check if user has active investments
        if ($user->investments()->where('status', 'active')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete user with active investments.'
            ], 400);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.'
        ]);
    }

    /**
     * Export users data.
     */
    public function export(Request $request)
    {
        $query = User::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Status', 'Wallet Balance', 'Total Earnings', 'Referrals', 'Joined']);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone,
                    $user->status,
                    $user->wallet_balance,
                    $user->total_earnings,
                    $user->referrals()->count(),
                    $user->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    /**
 * Store a newly created user in storage.
 */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'phone' => 'required|string|max:20|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'referral_code' => 'nullable|string|exists:users,referral_code',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'referral_code' => $this->generateReferralCode(),
            'referrer_id' => $request->referral_code ? User::where('referral_code', $request->referral_code)->first()->id : null,
            'status' => 'active',
            'wallet_balance' => 0,
            'total_earnings' => 0,
        ]);

        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'User created successfully!');

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Failed to create user: ' . $e->getMessage())
            ->withInput();
    }
}

/**
 * Generate a unique referral code.
 */
private function generateReferralCode()
{
    $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4) . rand(1000, 9999));
    while (User::where('referral_code', $code)->exists()) {
        $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4) . rand(1000, 9999));
    }
    return $code;
}
}