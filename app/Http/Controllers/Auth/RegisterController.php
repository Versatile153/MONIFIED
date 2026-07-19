<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Mail\WelcomeMail;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm(Request $request)
    {
        $referralCode = $request->query('ref');
        return view('auth.register', compact('referralCode'));
    }

    protected function formatPhoneNumber($phone)
    {
        if (!$phone) return '';
        
        $cleaned = preg_replace('/[\s\-\(\)\+]/', '', $phone);
        
        if (strpos($cleaned, '234') === 0) {
            $cleaned = substr($cleaned, 3);
        } elseif (strpos($cleaned, '0') === 0) {
            $cleaned = substr($cleaned, 1);
        }
        
        if (strlen($cleaned) > 10) {
            $cleaned = substr($cleaned, -10);
        }
        
        return $cleaned;
    }

    protected function validator(array $data)
    {
        $data['phone'] = $this->formatPhoneNumber($data['phone'] ?? '');
        
        $rules = [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'size:10', 'unique:users', 'regex:/^[0-9]{10}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        $messages = [
            'name.regex' => 'Name should only contain letters and spaces.',
            'phone.size' => 'Phone number must be exactly 10 digits (e.g., 08012345678).',
            'phone.regex' => 'Phone number must contain only digits.',
            'phone.unique' => 'This phone number is already registered.',
        ];

        if (!empty($data['referral_code'])) {
            $rules['referral_code'] = ['string', 'exists:users,referral_code'];
            $messages['referral_code.exists'] = 'The referral code you entered is invalid. Please check and try again.';
        }

        return Validator::make($data, $rules, $messages);
    }

    protected function create(array $data)
    {
        $data['phone'] = $this->formatPhoneNumber($data['phone']);
        
        $referrer = null;
        $referralCode = $data['referral_code'] ?? null;

        if (!empty($referralCode)) {
            $referrer = User::where('referral_code', $referralCode)->first();
            if ($referrer) {
                Log::info("User registered with referral code: {$referralCode} by referrer ID: {$referrer->id}");
            }
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'referrer_id' => $referrer ? $referrer->id : null,
            'status' => 'active',
            'wallet_balance' => 0,
            'referral_earnings' => 0,
            'investment_earnings' => 0,
            'team_bonus' => 0,
            'total_earnings' => 0,
            'welcome_bonus_claimed' => 0,
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'country' => 'Nigeria',
        ]);

        // Welcome bonus is handled in the User model's boot method
        // It adds 300 to total_earnings ONLY

        $this->sendWelcomeEmail($user);

        return $user;
    }

    protected function sendWelcomeEmail($user)
    {
        try {
            Log::info('Attempting to send welcome email to: ' . $user->email);
            
            if (Config::get('mail.default') !== 'smtp' || empty(Config::get('mail.mailers.smtp.host'))) {
                Log::warning('Mail not configured, skipping welcome email');
                return;
            }
            
            Mail::to($user->email)->send(new WelcomeMail($user));
            Log::info('Welcome email sent successfully');
            
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email: ' . $e->getMessage());
        }
    }

    protected function registered(Request $request, $user)
    {
        $message = 'Registration successful! Welcome to Monnified. You have received ₦300 welcome bonus added to your earnings.';

        return redirect($this->redirectTo)->with('success', $message);
    }
}