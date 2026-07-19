<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;

// Admin Controllers
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\InvestmentsController as AdminInvestmentsController;
use App\Http\Controllers\Admin\TransactionsController;
use App\Http\Controllers\Admin\WithdrawalsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DepositsController;

use App\Http\Controllers\Admin\InvestmentPackageController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// AUTH ROUTES
// ==========================================
Auth::routes(['verify' => true]);

// ==========================================
// PUBLIC ROUTES - Landing Page
// ==========================================

// Home Page - Show Landing Page for guests, Dashboard for logged-in users
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::get('/wel', function () {
   
    return view('welcome2');
})->name('home');

// ==========================================
// USER AUTHENTICATED ROUTES
// ==========================================

// Logout Route (POST)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware(['auth'])->group(function () {
    // Main Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // AJAX Data
    Route::get('/dashboard/data', [DashboardController::class, 'getData'])->name('dashboard.data');
    Route::get('/dashboard/balance', [DashboardController::class, 'getBalance'])->name('dashboard.balance');
    
    // Investment Routes
    Route::post('/dashboard/invest', [InvestmentController::class, 'store'])->name('dashboard.invest');
    Route::get('/dashboard/investments', [InvestmentController::class, 'index'])->name('dashboard.investments');
    Route::get('/investments/{id}/next-earning', [InvestmentController::class, 'getNextEarningTime'])->name('investments.next-earning');
    Route::post('/investments/{id}/trigger-earning', [InvestmentController::class, 'triggerEarning'])->name('investments.trigger-earning');
    Route::get('/investments/{id}/details', [InvestmentController::class, 'getInvestmentDetails'])->name('investments.details');
    
    // Deposit Routes
    Route::post('/dashboard/deposit', [DepositController::class, 'store'])->name('dashboard.deposit');
    
    // Withdrawal Routes
    Route::post('/dashboard/withdraw', [WithdrawalController::class, 'store'])->name('dashboard.withdraw');
    Route::get('/dashboard/withdraw/check', [WithdrawalController::class, 'checkEligibility'])->name('dashboard.withdraw.check');
    
    // Profile Routes
    Route::post('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile');
    Route::post('/dashboard/bank-details', [DashboardController::class, 'updateBankDetails'])->name('dashboard.bank-details');
    
    // Earnings Check (AJAX)
    Route::post('/dashboard/check-earning', [DashboardController::class, 'checkEarning'])->name('dashboard.check-earning');
    
    // Notifications
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
});

// Task Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks/claim', [TaskController::class, 'claim'])->name('tasks.claim');
    Route::post('/tasks/claim-all', [TaskController::class, 'claimAll'])->name('tasks.claim-all');
});

// Cron Job Endpoint
Route::get('/cron/process-earnings', [InvestmentController::class, 'processDailyEarnings'])
    ->name('cron.process-earnings');

// API Routes for AJAX
Route::prefix('api')->middleware(['auth'])->group(function () {
    Route::post('/check-earning', [DashboardController::class, 'checkEarning'])->name('api.check-earning');
    Route::get('/user/balance', [DashboardController::class, 'getBalance'])->name('api.user.balance');
    Route::get('/investments', [InvestmentController::class, 'index'])->name('api.investments');
});

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Guest routes (not logged in as admin)
    Route::middleware(['guest:admin'])->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AdminLoginController::class, 'showForgotForm'])->name('forgot.password');
        Route::post('/forgot-password', [AdminLoginController::class, 'sendResetLink'])->name('forgot.password.submit');
    });

    // Protected admin routes
    Route::middleware(['admin.auth'])->group(function () {
        // Logout
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::get('/users', [UsersController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('/users', [UsersController::class, 'store'])->name('users.store');
        Route::get('/users/{id}', [UsersController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
        Route::post('/users/{id}/status', [UsersController::class, 'toggleStatus'])->name('users.status');
        Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/export', [UsersController::class, 'export'])->name('users.export');

        // Investments Management
        Route::get('/investments', [AdminInvestmentsController::class, 'index'])->name('investments.index');
        Route::get('/investments/{id}', [AdminInvestmentsController::class, 'show'])->name('investments.show');
        Route::post('/investments/{id}/status', [AdminInvestmentsController::class, 'updateStatus'])->name('investments.status');
        Route::delete('/investments/{id}', [AdminInvestmentsController::class, 'destroy'])->name('investments.destroy');
        Route::get('/investments/export', [AdminInvestmentsController::class, 'export'])->name('investments.export');
        Route::get('/investments/stats', [AdminInvestmentsController::class, 'getStats'])->name('investments.stats');
Route::get('/deposits', [DepositsController::class, 'index'])->name('deposits.index');
    Route::get('/deposits/{id}', [DepositsController::class, 'show'])->name('deposits.show');
    Route::post('/deposits/{id}/status', [DepositsController::class, 'updateStatus'])->name('deposits.status');
    Route::delete('/deposits/{id}', [DepositsController::class, 'destroy'])->name('deposits.destroy');
    Route::get('/deposits/export', [DepositsController::class, 'export'])->name('deposits.export');
    Route::get('/deposits/stats', [DepositsController::class, 'getStats'])->name('deposits.stats');



// Transactions Management
Route::get('/transactions', [TransactionsController::class, 'index'])->name('transactions.index');
Route::get('/transactions/{id}', [TransactionsController::class, 'show'])->name('transactions.show');
Route::post('/transactions/{id}/status', [TransactionsController::class, 'updateStatus'])->name('transactions.status');
Route::delete('/transactions/{id}', [TransactionsController::class, 'destroy'])->name('transactions.destroy');
Route::get('/transactions/export', [TransactionsController::class, 'export'])->name('transactions.export');
Route::get('/transactions/stats', [TransactionsController::class, 'getStats'])->name('transactions.stats');

      // In routes/web.php - Admin section

// Withdrawals Management
Route::get('/withdrawals', [WithdrawalsController::class, 'index'])->name('withdrawals.index');
Route::get('/withdrawals/{id}', [WithdrawalsController::class, 'show'])->name('withdrawals.show');
Route::post('/withdrawals/{id}/process', [WithdrawalsController::class, 'process'])->name('withdrawals.process');
Route::post('/withdrawals/{id}/complete', [WithdrawalsController::class, 'complete'])->name('withdrawals.complete');
Route::post('/withdrawals/{id}/reject', [WithdrawalsController::class, 'reject'])->name('withdrawals.reject');
Route::delete('/withdrawals/{id}', [WithdrawalsController::class, 'destroy'])->name('withdrawals.destroy');
Route::get('/withdrawals/export', [WithdrawalsController::class, 'export'])->name('withdrawals.export');
Route::get('/withdrawals/stats', [WithdrawalsController::class, 'getStats'])->name('withdrawals.stats');
Route::post('/withdrawals/bulk', [WithdrawalsController::class, 'bulkProcess'])->name('withdrawals.bulk');


 Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/general', [App\Http\Controllers\Admin\SettingsController::class, 'updateGeneral'])->name('settings.general');
    Route::post('/settings/investment', [App\Http\Controllers\Admin\SettingsController::class, 'updateInvestment'])->name('settings.investment');
    Route::post('/settings/referral', [App\Http\Controllers\Admin\SettingsController::class, 'updateReferral'])->name('settings.referral');
    Route::post('/settings/email', [App\Http\Controllers\Admin\SettingsController::class, 'updateEmail'])->name('settings.email');
    Route::post('/settings/profile', [App\Http\Controllers\Admin\SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/test-email', [App\Http\Controllers\Admin\SettingsController::class, 'sendTestEmail'])->name('settings.test-email');
    
    // System Actions
    Route::post('/settings/clear-cache', [App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('/settings/maintenance', [App\Http\Controllers\Admin\SettingsController::class, 'toggleMaintenance'])->name('settings.maintenance');
    Route::post('/settings/backup', [App\Http\Controllers\Admin\SettingsController::class, 'backupDatabase'])->name('settings.backup');
    Route::post('/settings/optimize', [App\Http\Controllers\Admin\SettingsController::class, 'optimizeDatabase'])->name('settings.optimize');
    Route::post('/settings/clear-logs', [App\Http\Controllers\Admin\SettingsController::class, 'clearLogs'])->name('settings.clear-logs');
    Route::post('/settings/sitemap', [App\Http\Controllers\Admin\SettingsController::class, 'generateSitemap'])->name('settings.sitemap');


 // Profile (separate route for direct profile access)
    Route::get('/profile', [SettingsController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [SettingsController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/avatar', [SettingsController::class, 'updateAvatar'])->name('profile.avatar');


// Investment Packages Management
Route::prefix('packages')->name('packages.')->group(function () {
    Route::get('/', [InvestmentPackageController::class, 'index'])->name('index');
    Route::get('/create', [InvestmentPackageController::class, 'create'])->name('create');
    Route::post('/', [InvestmentPackageController::class, 'store'])->name('store');
    Route::get('/{id}', [InvestmentPackageController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [InvestmentPackageController::class, 'edit'])->name('edit');
    Route::put('/{id}', [InvestmentPackageController::class, 'update'])->name('update');
    Route::post('/{id}/status', [InvestmentPackageController::class, 'toggleStatus'])->name('status');
    Route::delete('/{id}', [InvestmentPackageController::class, 'destroy'])->name('destroy');
    Route::post('/reorder', [InvestmentPackageController::class, 'reorder'])->name('reorder');
    Route::get('/export', [InvestmentPackageController::class, 'export'])->name('export');
    Route::post('/{id}/duplicate', [InvestmentPackageController::class, 'duplicate'])->name('duplicate');
});

// Admin Management (Super Admin only)
Route::middleware(['admin.role:super_admin'])->group(function () {
    Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
    Route::get('/admins/create', [AdminController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
    Route::get('/admins/{id}', [AdminController::class, 'show'])->name('admins.show');
    Route::get('/admins/{id}/edit', [AdminController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{id}', [AdminController::class, 'update'])->name('admins.update');
    Route::post('/admins/{id}/status', [AdminController::class, 'toggleStatus'])->name('admins.status');
    Route::delete('/admins/{id}', [AdminController::class, 'destroy'])->name('admins.destroy');
    Route::get('/admins/export', [AdminController::class, 'export'])->name('admins.export');
});
    });
});

// ==========================================
// FALLBACK - If no route matches, show 404
// ==========================================
Route::fallback(function () {
    abort(404);
});