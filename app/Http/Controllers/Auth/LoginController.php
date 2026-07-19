<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use App\Mail\LoginNotificationMail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Format phone number - remove +234 or 0 prefix
     */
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

    /**
     * Validate the user login request.
     */
    protected function validateLogin(Request $request)
    {
        $rules = [
            'password' => ['required', 'string', 'min:6'],
        ];
        
        if ($request->has('email') && !empty($request->email)) {
            $rules['email'] = ['required', 'string', 'email', 'max:255'];
        } elseif ($request->has('phone') && !empty($request->phone)) {
            $request->merge(['phone' => $this->formatPhoneNumber($request->phone)]);
            $rules['phone'] = ['required', 'string', 'size:10', 'regex:/^[0-9]{10}$/'];
        } else {
            $rules['email'] = ['required_without:phone', 'string', 'email'];
            $rules['phone'] = ['required_without:email', 'string'];
        }
        
        $request->validate($rules, [
            'phone.size' => 'Phone number must be exactly 10 digits (e.g., 08012345678).',
            'phone.regex' => 'Phone number must contain only digits.',
        ]);
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        $loginField = $request->has('email') && !empty($request->email) ? 'email' : 'phone';
        $loginValue = $request->input($loginField);
        
        if ($loginField === 'phone') {
            $loginValue = $this->formatPhoneNumber($loginValue);
            $request->merge(['phone' => $loginValue]);
        }

        $user = User::where($loginField, $loginValue)->first();

        if (!$user) {
            $this->incrementLoginAttempts($request);
            return $this->sendFailedLoginResponse($request);
        }

        if ($user->status === 'suspended') {
            return redirect()->back()
                ->withErrors([$loginField => 'Your account has been suspended. Please contact support.'])
                ->withInput($request->except('password'));
        }

        $credentials = [
            $loginField => $loginValue,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $ipAddress = $request->ip();
            $userAgent = $request->userAgent();
            $location = $this->getLocationFromIP($ipAddress);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'login',
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'data' => json_encode([
                    'login_method' => $loginField,
                    'location' => $location,
                    'time' => now()->format('Y-m-d H:i:s'),
                ]),
            ]);

            // Send login notification email (ALWAYS send, not just in production)
            $this->sendLoginNotification($user, $ipAddress, $userAgent, $location);

            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Send login notification email with better error handling - ALWAYS SEND
     */
    protected function sendLoginNotification($user, $ipAddress, $userAgent, $location)
    {
        // REMOVED: if (app()->environment('local')) - Always send emails
        
        // Check if mail is configured
        $mailConfig = Config::get('mail');
        Log::info('Mail Configuration Check:', [
            'default' => $mailConfig['default'] ?? 'not set',
            'mailer' => $mailConfig['mailers'][$mailConfig['default'] ?? 'smtp'] ?? 'not set',
            'from_address' => $mailConfig['from']['address'] ?? 'not set',
            'from_name' => $mailConfig['from']['name'] ?? 'not set',
        ]);

        if (empty(Config::get('mail.from.address'))) {
            Log::error('Mail FROM address not configured. Email will not be sent.');
            return;
        }

        try {
            Log::info('Attempting to send login notification email to: ' . $user->email);
            
            // Try sending directly first (more reliable)
            Mail::to($user->email)->send(new LoginNotificationMail($user, $ipAddress, $userAgent, $location));
            Log::info('Login notification email sent successfully to: ' . $user->email);
            
        } catch (\Exception $e) {
            Log::error('Failed to send login notification email to: ' . $user->email);
            Log::error('Error: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
        }
    }

    /**
     * Get location from IP address
     */
    protected function getLocationFromIP($ip)
    {
        try {
            $response = @file_get_contents("http://ip-api.com/json/{$ip}");
            if ($response) {
                $data = json_decode($response, true);
                if ($data && $data['status'] === 'success') {
                    return $data['city'] . ', ' . $data['regionName'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('IP location lookup failed: ' . $e->getMessage());
        }

        return 'Unknown Location';
    }

    /**
     * Send the response after the user was authenticated.
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();
        $this->clearLoginAttempts($request);

        return redirect()->intended($this->redirectPath())
            ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'logout',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'data' => json_encode([
                    'time' => now()->format('Y-m-d H:i:s'),
                ]),
            ]);
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }

    /**
     * Get the failed login response instance.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $field = $request->has('email') && !empty($request->email) ? 'email' : 'phone';
        $fieldLabel = $field === 'email' ? 'Email' : 'Phone number';

        return redirect()->back()
            ->withInput($request->except('password'))
            ->withErrors([$field => 'Invalid credentials. Please check your ' . $fieldLabel . ' and password.']);
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $token = \Illuminate\Support\Str::random(60);

        \DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => now(),
            ]
        );

        return redirect()->back()
            ->with('success', 'Password reset link sent to your email.');
    }
}