<?php
// app/Http/Controllers/Admin/SettingsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\InvestmentPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        // Get general settings
        $settings = [
            'site_name' => config('app.name', 'Monnified'),
            'site_url' => config('app.url', url('/')),
            'timezone' => config('app.timezone', 'UTC'),
            'locale' => config('app.locale', 'en'),
            'maintenance_mode' => app()->isDownForMaintenance(),
            'currency_symbol' => config('app.currency_symbol', '₦'),
            'currency_code' => config('app.currency_code', 'NGN'),
        ];

        // Get investment settings from cache or defaults
        $investmentSettings = Cache::get('investment_settings', [
            'min_deposit' => 3600,
            'max_deposit' => 10000000,
            'min_withdrawal' => 1000,
            'max_withdrawal' => 1000000,
            'withdrawal_charge' => 15,
            'welcome_bonus' => 300,
            'processing_time' => 24,
            'auto_invest' => 0,
            'referral_level1' => 20,
            'referral_level2' => 2,
            'referral_level3' => 1,
            'referral_bonus' => 1000,
        ]);

        // Get email settings
        $emailSettings = [
            'mail_driver' => config('mail.default', 'smtp'),
            'mail_host' => config('mail.mailers.smtp.host', ''),
            'mail_port' => config('mail.mailers.smtp.port', 587),
            'mail_encryption' => config('mail.mailers.smtp.encryption', 'tls'),
            'mail_username' => config('mail.mailers.smtp.username', ''),
            'mail_password' => config('mail.mailers.smtp.password', ''),
            'mail_from_address' => config('mail.from.address', ''),
            'mail_from_name' => config('mail.from.name', ''),
        ];

        // Get admin info
        $admin = auth('admin')->user();

        // Get system stats
        $systemStats = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'database_size' => $this->getDatabaseSize(),
        ];

        // Get recent admins
        $recentAdmins = Admin::latest()->take(5)->get();

        return view('admin.settings.index', compact(
            'settings',
            'investmentSettings',
            'emailSettings',
            'admin',
            'systemStats',
            'recentAdmins'
        ));
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required|string|max:255',
            'site_url' => 'required|url',
            'timezone' => 'required|string',
            'locale' => 'required|string|in:en,fr,es,pt,ar',
            'currency_symbol' => 'nullable|string|max:5',
            'currency_code' => 'nullable|string|max:5',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->updateEnvFile([
                'APP_NAME' => $request->site_name,
                'APP_URL' => $request->site_url,
                'APP_TIMEZONE' => $request->timezone,
                'APP_LOCALE' => $request->locale,
                'CURRENCY_SYMBOL' => $request->currency_symbol ?? '₦',
                'CURRENCY_CODE' => $request->currency_code ?? 'NGN',
            ]);

            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            return redirect()->back()
                ->with('success', 'General settings updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update general settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    /**
     * Update investment settings.
     */
    public function updateInvestment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_deposit' => 'required|numeric|min:100',
            'max_deposit' => 'nullable|numeric|min:0',
            'min_withdrawal' => 'required|numeric|min:100',
            'max_withdrawal' => 'nullable|numeric|min:0',
            'withdrawal_charge' => 'required|numeric|min:0|max:100',
            'welcome_bonus' => 'required|numeric|min:0',
            'processing_time' => 'nullable|numeric|min:1',
            'auto_invest' => 'nullable|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $settings = [
                'min_deposit' => $request->min_deposit,
                'max_deposit' => $request->max_deposit ?? 0,
                'min_withdrawal' => $request->min_withdrawal,
                'max_withdrawal' => $request->max_withdrawal ?? 0,
                'withdrawal_charge' => $request->withdrawal_charge,
                'welcome_bonus' => $request->welcome_bonus,
                'processing_time' => $request->processing_time ?? 24,
                'auto_invest' => $request->auto_invest ?? 0,
            ];

            Cache::put('investment_settings', $settings, 86400);

            return redirect()->back()
                ->with('success', 'Investment settings updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update investment settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    /**
     * Update referral settings.
     */
    public function updateReferral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'referral_level1' => 'required|numeric|min:0|max:100',
            'referral_level2' => 'required|numeric|min:0|max:100',
            'referral_level3' => 'required|numeric|min:0|max:100',
            'referral_bonus' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $settings = Cache::get('investment_settings', []);
            $settings['referral_level1'] = $request->referral_level1;
            $settings['referral_level2'] = $request->referral_level2;
            $settings['referral_level3'] = $request->referral_level3;
            $settings['referral_bonus'] = $request->referral_bonus ?? 0;

            Cache::put('investment_settings', $settings, 86400);

            return redirect()->back()
                ->with('success', 'Referral settings updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update referral settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    /**
     * Update email settings.
     */
    public function updateEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail_driver' => 'required|string|in:smtp,sendmail,mailgun,ses,log',
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_encryption' => 'nullable|string|in:tls,ssl,null',
            'mail_username' => 'required|string',
            'mail_password' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $envData = [
                'MAIL_MAILER' => $request->mail_driver,
                'MAIL_HOST' => $request->mail_host,
                'MAIL_PORT' => $request->mail_port,
                'MAIL_ENCRYPTION' => $request->mail_encryption === 'null' ? 'null' : $request->mail_encryption,
                'MAIL_USERNAME' => $request->mail_username,
                'MAIL_FROM_ADDRESS' => $request->mail_from_address,
                'MAIL_FROM_NAME' => '"' . $request->mail_from_name . '"',
            ];

            // Only update password if provided
            if ($request->filled('mail_password')) {
                $envData['MAIL_PASSWORD'] = $request->mail_password;
            }

            $this->updateEnvFile($envData);

            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            return redirect()->back()
                ->with('success', 'Email settings updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update email settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    /**
     * Send test email.
     */
    public function sendTestEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address.'
            ], 422);
        }

        try {
            Mail::raw('This is a test email from your application. If you received this, your email configuration is working correctly!', function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Test Email - ' . config('app.name'))
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send test email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update admin profile.
     */
    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            if ($request->filled('password')) {
                if (!Hash::check($request->current_password, $admin->password)) {
                    return redirect()->back()
                        ->with('error', 'Current password is incorrect.')
                        ->withInput();
                }
                $admin->password = Hash::make($request->password);
            }

            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->phone = $request->phone;
            $admin->save();

            return redirect()->back()
                ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update profile: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    /**
     * Clear application cache.
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('optimize:clear');

            return redirect()->back()
                ->with('success', 'All caches cleared successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to clear cache: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Toggle maintenance mode.
     */
    public function toggleMaintenance(Request $request)
    {
        try {
            $isDown = app()->isDownForMaintenance();

            if ($isDown) {
                Artisan::call('up');
                $message = 'Application is now live and accessible to all users.';
            } else {
                $secret = $request->secret ?? 'secret';
                Artisan::call('down', ['--secret' => $secret]);
                $message = 'Application is now in maintenance mode. Users will see a maintenance page.';
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Failed to toggle maintenance mode: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to toggle maintenance mode: ' . $e->getMessage());
        }
    }

    /**
     * Create database backup.
     */
    public function backupDatabase()
    {
        try {
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            $backupPath = storage_path('backups');
            if (!File::exists($backupPath)) {
                File::makeDirectory($backupPath, 0755, true);
            }

            $filename = $database . '_' . date('Y-m-d_H-i-s') . '.sql';
            $filePath = $backupPath . '/' . $filename;

            $command = sprintf(
                'mysqldump -h %s -u %s %s %s > %s',
                escapeshellarg($host),
                escapeshellarg($username),
                $password ? '-p' . escapeshellarg($password) : '',
                escapeshellarg($database),
                escapeshellarg($filePath)
            );

            exec($command, $output, $returnCode);

            if ($returnCode === 0 && File::exists($filePath)) {
                $size = File::size($filePath);
                $sizeFormatted = $this->formatFileSize($size);
                
                return redirect()->back()
                    ->with('success', "Database backup created successfully! File: {$filename} ({$sizeFormatted})");
            }

            return redirect()->back()
                ->with('error', 'Failed to create database backup. Please check MySQL credentials.');

        } catch (\Exception $e) {
            Log::error('Failed to backup database: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to backup database: ' . $e->getMessage());
        }
    }

    /**
     * Optimize database tables.
     */
    public function optimizeDatabase()
    {
        try {
            $tables = DB::select('SHOW TABLES');
            $database = config('database.connections.mysql.database');
            $tableKey = 'Tables_in_' . $database;
            
            $optimized = 0;
            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                DB::statement("OPTIMIZE TABLE {$tableName}");
                $optimized++;
            }

            return redirect()->back()
                ->with('success', "Database optimized successfully! ({$optimized} tables)");

        } catch (\Exception $e) {
            Log::error('Failed to optimize database: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to optimize database: ' . $e->getMessage());
        }
    }

    /**
     * Clear application logs.
     */
    public function clearLogs()
    {
        try {
            $logPath = storage_path('logs');
            $files = File::files($logPath);
            
            $deleted = 0;
            foreach ($files as $file) {
                if (File::delete($file)) {
                    $deleted++;
                }
            }

            return redirect()->back()
                ->with('success', "Application logs cleared successfully! ({$deleted} files deleted)");

        } catch (\Exception $e) {
            Log::error('Failed to clear logs: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to clear logs: ' . $e->getMessage());
        }
    }

    /**
     * Generate sitemap.
     */
    public function generateSitemap()
    {
        try {
            // This is a placeholder - you can implement actual sitemap generation
            $sitemapPath = public_path('sitemap.xml');
            
            $urls = [
                route('home'),
                route('dashboard'),
                route('invest'),
                route('wallet'),
                route('withdraw'),
                route('team'),
                route('affiliate'),
                route('tasks'),
                route('profile'),
                route('about'),
            ];

            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            
            foreach ($urls as $url) {
                $xml .= '<url>';
                $xml .= '<loc>' . htmlspecialchars($url) . '</loc>';
                $xml .= '<changefreq>daily</changefreq>';
                $xml .= '<priority>0.8</priority>';
                $xml .= '</url>';
            }
            
            $xml .= '</urlset>';
            
            File::put($sitemapPath, $xml);

            return redirect()->back()
                ->with('success', 'Sitemap generated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to generate sitemap: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to generate sitemap: ' . $e->getMessage());
        }
    }

    /**
     * Get database size.
     */
    private function getDatabaseSize()
    {
        try {
            $database = config('database.connections.mysql.database');
            $result = DB::select("SELECT SUM(data_length + index_length) as size FROM information_schema.tables WHERE table_schema = ?", [$database]);
            
            if (!empty($result) && isset($result[0]->size)) {
                return $this->formatFileSize($result[0]->size);
            }
            
            return 'N/A';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    /**
     * Format file size.
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }

    /**
     * Helper method to update .env file.
     */
    private function updateEnvFile($data)
    {
        $envPath = base_path('.env');
        
        if (!File::exists($envPath)) {
            throw new \Exception('.env file not found.');
        }

        $envContent = File::get($envPath);
        $lines = explode("\n", $envContent);

        foreach ($data as $key => $value) {
            $found = false;
            $newValue = $key . '=' . $value;

            foreach ($lines as $index => $line) {
                if (strpos($line, $key . '=') === 0) {
                    $lines[$index] = $newValue;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $lines[] = $newValue;
            }
        }

        File::put($envPath, implode("\n", $lines));
    }
}