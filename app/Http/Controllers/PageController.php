<?php
// app/Http/Controllers/PageController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InvestmentPackage;
use App\Models\UserInvestment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    /**
     * Show the landing/home page
     */
    public function home()
    {
        // If user is logged in, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Get investment packages for the landing page
        $packages = InvestmentPackage::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();

        // Get some stats for the landing page
        $stats = [
            'total_users' => User::where('status', 'active')->count(),
            'total_invested' => UserInvestment::where('status', 'active')->sum('amount_invested') ?? 0,
            'total_payout' => UserInvestment::sum('total_earned') ?? 0,
            'daily_earnings' => UserInvestment::where('status', 'active')->sum('daily_return') ?? 0,
        ];

        return view('landing', compact('packages', 'stats'));
    }

    /**
     * Show the about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show the contact page
     */
    public function contact()
    {
        return view('contact');
    }
}