<!-- resources/views/admin/settings/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="settings-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">⚙️ Settings</h1>
            <p class="page-subtitle">Manage your application settings and preferences</p>
        </div>
        <div class="page-actions">
            <button onclick="location.reload()" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Settings Tabs -->
    <div class="settings-tabs">
        <button class="tab-btn active" data-tab="general" onclick="switchTab('general')">
            <i class="fas fa-cog"></i> <span>General</span>
        </button>
        <button class="tab-btn" data-tab="investment" onclick="switchTab('investment')">
            <i class="fas fa-chart-line"></i> <span>Investment</span>
        </button>
        <button class="tab-btn" data-tab="referral" onclick="switchTab('referral')">
            <i class="fas fa-users"></i> <span>Referral</span>
        </button>
        <button class="tab-btn" data-tab="profile" onclick="switchTab('profile')">
            <i class="fas fa-user"></i> <span>Profile</span>
        </button>
        <button class="tab-btn" data-tab="system" onclick="switchTab('system')">
            <i class="fas fa-server"></i> <span>System</span>
        </button>
        <button class="tab-btn" data-tab="email" onclick="switchTab('email')">
            <i class="fas fa-envelope"></i> <span>Email</span>
        </button>
    </div>

    <!-- ==========================================
    TAB 1: GENERAL SETTINGS
    ========================================== -->
    <div class="tab-content active" id="tab-general">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-globe"></i> General Settings</h3>
                <span class="card-subtitle">Basic application configuration</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.general') }}" class="settings-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Site Name <span class="required">*</span></label>
                            <input type="text" name="site_name" class="form-input" 
                                   value="{{ old('site_name', $settings['site_name']) }}" required>
                            <small class="form-hint">The name of your application</small>
                        </div>
                        <div class="form-group">
                            <label>Site URL <span class="required">*</span></label>
                            <input type="url" name="site_url" class="form-input" 
                                   value="{{ old('site_url', $settings['site_url']) }}" required>
                            <small class="form-hint">The base URL of your application</small>
                        </div>
                        <div class="form-group">
                            <label>Time Zone <span class="required">*</span></label>
                            <select name="timezone" class="form-select">
                                @foreach(['UTC', 'Africa/Lagos', 'Africa/Cairo', 'Africa/Johannesburg', 'America/New_York', 'America/Los_Angeles', 'Europe/London', 'Europe/Paris', 'Asia/Dubai', 'Asia/Tokyo', 'Australia/Sydney'] as $tz)
                                    <option value="{{ $tz }}" {{ old('timezone', $settings['timezone']) == $tz ? 'selected' : '' }}>
                                        {{ $tz }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-hint">Default timezone for all dates and times</small>
                        </div>
                        <div class="form-group">
                            <label>Locale <span class="required">*</span></label>
                            <select name="locale" class="form-select">
                                <option value="en" {{ old('locale', $settings['locale']) == 'en' ? 'selected' : '' }}>🇬🇧 English</option>
                                <option value="fr" {{ old('locale', $settings['locale']) == 'fr' ? 'selected' : '' }}>🇫🇷 French</option>
                                <option value="es" {{ old('locale', $settings['locale']) == 'es' ? 'selected' : '' }}>🇪🇸 Spanish</option>
                                <option value="pt" {{ old('locale', $settings['locale']) == 'pt' ? 'selected' : '' }}>🇧🇷 Portuguese</option>
                                <option value="ar" {{ old('locale', $settings['locale']) == 'ar' ? 'selected' : '' }}>🇸🇦 Arabic</option>
                            </select>
                            <small class="form-hint">Default language for the application</small>
                        </div>
                        <div class="form-group">
                            <label>Currency Symbol</label>
                            <input type="text" name="currency_symbol" class="form-input" 
                                   value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '₦') }}">
                            <small class="form-hint">Currency symbol (e.g., ₦, $, €)</small>
                        </div>
                        <div class="form-group">
                            <label>Currency Code</label>
                            <input type="text" name="currency_code" class="form-input" 
                                   value="{{ old('currency_code', $settings['currency_code'] ?? 'NGN') }}">
                            <small class="form-hint">Currency code (e.g., NGN, USD, EUR)</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save General Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    TAB 2: INVESTMENT SETTINGS
    ========================================== -->
    <div class="tab-content" id="tab-investment">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-coins"></i> Investment Settings</h3>
                <span class="card-subtitle">Configure investment rules and limits</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.investment') }}" class="settings-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Minimum Deposit (₦) <span class="required">*</span></label>
                            <input type="number" name="min_deposit" class="form-input" 
                                   value="{{ old('min_deposit', $investmentSettings['min_deposit']) }}" 
                                   min="100" step="100" required>
                            <small class="form-hint">Minimum amount users can deposit</small>
                        </div>
                        <div class="form-group">
                            <label>Maximum Deposit (₦)</label>
                            <input type="number" name="max_deposit" class="form-input" 
                                   value="{{ old('max_deposit', $investmentSettings['max_deposit'] ?? 10000000) }}" 
                                   min="100" step="1000">
                            <small class="form-hint">Maximum amount users can deposit (0 = unlimited)</small>
                        </div>
                        <div class="form-group">
                            <label>Minimum Withdrawal (₦) <span class="required">*</span></label>
                            <input type="number" name="min_withdrawal" class="form-input" 
                                   value="{{ old('min_withdrawal', $investmentSettings['min_withdrawal']) }}" 
                                   min="100" step="100" required>
                            <small class="form-hint">Minimum amount users can withdraw</small>
                        </div>
                        <div class="form-group">
                            <label>Maximum Withdrawal (₦)</label>
                            <input type="number" name="max_withdrawal" class="form-input" 
                                   value="{{ old('max_withdrawal', $investmentSettings['max_withdrawal'] ?? 1000000) }}" 
                                   min="100" step="1000">
                            <small class="form-hint">Maximum amount users can withdraw per day</small>
                        </div>
                        <div class="form-group">
                            <label>Withdrawal Charge (%) <span class="required">*</span></label>
                            <input type="number" name="withdrawal_charge" class="form-input" 
                                   value="{{ old('withdrawal_charge', $investmentSettings['withdrawal_charge']) }}" 
                                   min="0" max="100" step="0.5" required>
                            <small class="form-hint">Percentage charged on withdrawals</small>
                        </div>
                        <div class="form-group">
                            <label>Welcome Bonus (₦) <span class="required">*</span></label>
                            <input type="number" name="welcome_bonus" class="form-input" 
                                   value="{{ old('welcome_bonus', $investmentSettings['welcome_bonus']) }}" 
                                   min="0" step="100" required>
                            <small class="form-hint">Bonus given to new users upon registration</small>
                        </div>
                        <div class="form-group">
                            <label>Processing Time (Hours)</label>
                            <input type="number" name="processing_time" class="form-input" 
                                   value="{{ old('processing_time', $investmentSettings['processing_time'] ?? 24) }}" 
                                   min="1" step="1">
                            <small class="form-hint">Hours before withdrawal is processed</small>
                        </div>
                        <div class="form-group">
                            <label>Auto-Invest After Deposit</label>
                            <select name="auto_invest" class="form-select">
                                <option value="0" {{ old('auto_invest', $investmentSettings['auto_invest'] ?? 0) == 0 ? 'selected' : '' }}>Disabled</option>
                                <option value="1" {{ old('auto_invest', $investmentSettings['auto_invest'] ?? 0) == 1 ? 'selected' : '' }}>Enabled</option>
                            </select>
                            <small class="form-hint">Automatically invest deposited funds</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Investment Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    TAB 3: REFERRAL SETTINGS
    ========================================== -->
    <div class="tab-content" id="tab-referral">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-users"></i> Referral Settings</h3>
                <span class="card-subtitle">Configure referral commission rates</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.referral') }}" class="settings-form">
                    @csrf
                    <div class="referral-levels">
                        <div class="level-card level-1">
                            <div class="level-header">
                                <span class="level-icon">🥇</span>
                                <span class="level-name">Level 1</span>
                                <span class="level-badge">Direct Referrals</span>
                            </div>
                            <div class="form-group">
                                <label>Commission (%) <span class="required">*</span></label>
                                <input type="number" name="referral_level1" class="form-input" 
                                       value="{{ old('referral_level1', $investmentSettings['referral_level1']) }}" 
                                       min="0" max="100" step="0.5" required>
                                <small class="form-hint">Commission earned from direct referrals</small>
                            </div>
                        </div>
                        <div class="level-card level-2">
                            <div class="level-header">
                                <span class="level-icon">🥈</span>
                                <span class="level-name">Level 2</span>
                                <span class="level-badge">Indirect Referrals</span>
                            </div>
                            <div class="form-group">
                                <label>Commission (%) <span class="required">*</span></label>
                                <input type="number" name="referral_level2" class="form-input" 
                                       value="{{ old('referral_level2', $investmentSettings['referral_level2']) }}" 
                                       min="0" max="100" step="0.5" required>
                                <small class="form-hint">Commission earned from level 2 referrals</small>
                            </div>
                        </div>
                        <div class="level-card level-3">
                            <div class="level-header">
                                <span class="level-icon">🥉</span>
                                <span class="level-name">Level 3</span>
                                <span class="level-badge">Third Level</span>
                            </div>
                            <div class="form-group">
                                <label>Commission (%) <span class="required">*</span></label>
                                <input type="number" name="referral_level3" class="form-input" 
                                       value="{{ old('referral_level3', $investmentSettings['referral_level3']) }}" 
                                       min="0" max="100" step="0.5" required>
                                <small class="form-hint">Commission earned from level 3 referrals</small>
                            </div>
                        </div>
                        <div class="level-card level-bonus">
                            <div class="level-header">
                                <span class="level-icon">🎁</span>
                                <span class="level-name">Referral Bonus</span>
                                <span class="level-badge">Extra Reward</span>
                            </div>
                            <div class="form-group">
                                <label>Bonus Amount (₦)</label>
                                <input type="number" name="referral_bonus" class="form-input" 
                                       value="{{ old('referral_bonus', $investmentSettings['referral_bonus'] ?? 1000) }}" 
                                       min="0" step="100">
                                <small class="form-hint">Bonus given for each successful referral</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Referral Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    TAB 4: PROFILE SETTINGS
    ========================================== -->
    <div class="tab-content" id="tab-profile">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-cog"></i> Profile Settings</h3>
                <span class="card-subtitle">Update your administrator profile</span>
            </div>
            <div class="card-body">
                <div class="profile-preview">
                    <div class="profile-avatar-lg">
                        {{ $admin->initials ?? substr($admin->name, 0, 2) }}
                    </div>
                    <div class="profile-info">
                        <div class="profile-name">{{ $admin->name }}</div>
                        <div class="profile-role">
                            <span class="role-badge {{ $admin->role ?? 'admin' }}">
                                {{ ucfirst($admin->role ?? 'Administrator') }}
                            </span>
                        </div>
                        <div class="profile-email">{{ $admin->email }}</div>
                        <div class="profile-meta">
                            <span>Joined: {{ $admin->created_at->format('M d, Y') }}</span>
                            <span>Last Login: {{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : 'Never' }}</span>
                        </div>
                    </div>
                    <div class="profile-actions">
                        <button onclick="document.getElementById('profileForm').submit()" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.settings.profile') }}" id="profileForm" class="settings-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" 
                                   value="{{ old('name', $admin->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Email <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" 
                                   value="{{ old('email', $admin->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-input" 
                                   value="{{ old('phone', $admin->phone ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" class="form-input" 
                                   value="{{ ucfirst($admin->role ?? 'Administrator') }}" disabled>
                            <small class="form-hint">Role cannot be changed here</small>
                        </div>
                    </div>

                    <div class="form-divider">🔒 Change Password</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-input" 
                                   placeholder="Enter current password">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-input" 
                                   placeholder="Enter new password">
                            <small class="form-hint">Minimum 8 characters</small>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-input" 
                                   placeholder="Confirm new password">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    TAB 5: EMAIL SETTINGS
    ========================================== -->
    <div class="tab-content" id="tab-email">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-envelope"></i> Email Settings</h3>
                <span class="card-subtitle">Configure email delivery</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.email') }}" class="settings-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Mail Driver <span class="required">*</span></label>
                            <select name="mail_driver" class="form-select">
                                <option value="smtp" {{ old('mail_driver', $emailSettings['mail_driver'] ?? 'smtp') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" {{ old('mail_driver', $emailSettings['mail_driver'] ?? 'smtp') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mailgun" {{ old('mail_driver', $emailSettings['mail_driver'] ?? 'smtp') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ old('mail_driver', $emailSettings['mail_driver'] ?? 'smtp') == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="log" {{ old('mail_driver', $emailSettings['mail_driver'] ?? 'smtp') == 'log' ? 'selected' : '' }}>Log (Development)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Mail Host <span class="required">*</span></label>
                            <input type="text" name="mail_host" class="form-input" 
                                   value="{{ old('mail_host', $emailSettings['mail_host'] ?? config('mail.mailers.smtp.host')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Mail Port <span class="required">*</span></label>
                            <input type="number" name="mail_port" class="form-input" 
                                   value="{{ old('mail_port', $emailSettings['mail_port'] ?? config('mail.mailers.smtp.port')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Encryption</label>
                            <select name="mail_encryption" class="form-select">
                                <option value="tls" {{ old('mail_encryption', $emailSettings['mail_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ old('mail_encryption', $emailSettings['mail_encryption'] ?? 'tls') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="null" {{ old('mail_encryption', $emailSettings['mail_encryption'] ?? 'tls') == 'null' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Mail Username <span class="required">*</span></label>
                            <input type="text" name="mail_username" class="form-input" 
                                   value="{{ old('mail_username', $emailSettings['mail_username'] ?? config('mail.mailers.smtp.username')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Mail Password <span class="required">*</span></label>
                            <input type="password" name="mail_password" class="form-input" 
                                   placeholder="••••••••" value="{{ old('mail_password', $emailSettings['mail_password'] ?? '') }}">
                            <small class="form-hint">Leave blank to keep current password</small>
                        </div>
                        <div class="form-group">
                            <label>From Email <span class="required">*</span></label>
                            <input type="email" name="mail_from_address" class="form-input" 
                                   value="{{ old('mail_from_address', $emailSettings['mail_from_address'] ?? config('mail.from.address')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>From Name <span class="required">*</span></label>
                            <input type="text" name="mail_from_name" class="form-input" 
                                   value="{{ old('mail_from_name', $emailSettings['mail_from_name'] ?? config('mail.from.name')) }}" required>
                        </div>
                    </div>

                    <div class="form-divider">📧 Test Email</div>
                    <div class="form-grid">
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label>Send Test Email To</label>
                            <div class="test-email-group">
                                <input type="email" id="test_email" class="form-input" 
                                       placeholder="Enter email to test" value="{{ $admin->email }}">
                                <button type="button" onclick="sendTestEmail()" class="btn btn-accent">
                                    <i class="fas fa-paper-plane"></i> Send Test
                                </button>
                            </div>
                            <small class="form-hint">Send a test email to verify your configuration</small>
                            <div id="testEmailResult" style="margin-top: 10px;"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Email Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    TAB 6: SYSTEM SETTINGS
    ========================================== -->
    <div class="tab-content" id="tab-system">
        <!-- System Info -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-server"></i> System Information</h3>
                <span class="card-subtitle">Server and application status</span>
            </div>
            <div class="card-body">
                <div class="system-grid">
                    <div class="system-item">
                        <span class="system-label">PHP Version</span>
                        <span class="system-value">{{ $systemStats['php_version'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Laravel Version</span>
                        <span class="system-value">{{ $systemStats['laravel_version'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Server Software</span>
                        <span class="system-value">{{ $systemStats['server_software'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Memory Limit</span>
                        <span class="system-value">{{ $systemStats['memory_limit'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Max Execution Time</span>
                        <span class="system-value">{{ $systemStats['max_execution_time'] }}s</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Upload Max Size</span>
                        <span class="system-value">{{ $systemStats['upload_max_filesize'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Post Max Size</span>
                        <span class="system-value">{{ $systemStats['post_max_size'] }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Database Size</span>
                        <span class="system-value">{{ $systemStats['database_size'] ?? 'N/A' }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Cache Driver</span>
                        <span class="system-value">{{ config('cache.default') }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Session Driver</span>
                        <span class="system-value">{{ config('session.driver') }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Queue Driver</span>
                        <span class="system-value">{{ config('queue.default') }}</span>
                    </div>
                    <div class="system-item">
                        <span class="system-label">Maintenance Mode</span>
                        <span class="system-value">
                            <span class="status-badge {{ $settings['maintenance_mode'] ? 'active' : 'inactive' }}">
                                {{ $settings['maintenance_mode'] ? '🔴 Active' : '🟢 Inactive' }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tools"></i> System Actions</h3>
                <span class="card-subtitle">Perform system maintenance tasks</span>
            </div>
            <div class="card-body">
                <div class="system-actions-grid">
                    <button onclick="confirmAction('clearCache')" class="action-btn">
                        <i class="fas fa-broom"></i>
                        <span>Clear Cache</span>
                        <small>Clear all application caches</small>
                    </button>

                    <button onclick="confirmAction('toggleMaintenance')" class="action-btn {{ $settings['maintenance_mode'] ? 'warning' : '' }}">
                        <i class="fas fa-{{ $settings['maintenance_mode'] ? 'play' : 'pause' }}"></i>
                        <span>{{ $settings['maintenance_mode'] ? '🟢 Go Live' : '🔴 Maintenance Mode' }}</span>
                        <small>{{ $settings['maintenance_mode'] ? 'Make site live' : 'Put site in maintenance' }}</small>
                    </button>

                    <button onclick="confirmAction('backupDatabase')" class="action-btn">
                        <i class="fas fa-database"></i>
                        <span>Backup Database</span>
                        <small>Create a database backup</small>
                    </button>

                    <button onclick="confirmAction('optimizeDatabase')" class="action-btn">
                        <i class="fas fa-rocket"></i>
                        <span>Optimize Database</span>
                        <small>Optimize database tables</small>
                    </button>

                    <button onclick="confirmAction('clearLogs')" class="action-btn">
                        <i class="fas fa-trash-alt"></i>
                        <span>Clear Logs</span>
                        <small>Clear application log files</small>
                    </button>

                    <button onclick="confirmAction('generateSitemap')" class="action-btn">
                        <i class="fas fa-sitemap"></i>
                        <span>Generate Sitemap</span>
                        <small>Generate SEO sitemap</small>
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Admins -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-shield"></i> Recent Admin Logins</h3>
                <span class="card-subtitle">Last 5 administrator logins</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Admin</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Last Login</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAdmins as $adminUser)
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                                {{ $adminUser->initials ?? substr($adminUser->name, 0, 2) }}
                                            </div>
                                            <span class="user-name">{{ $adminUser->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $adminUser->email }}</td>
                                    <td>
                                        <span class="role-badge {{ $adminUser->role ?? 'admin' }}">
                                            {{ ucfirst($adminUser->role ?? 'Admin') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($adminUser->last_login_at)
                                            {{ $adminUser->last_login_at->diffForHumans() }}
                                        @else
                                            <span class="text-muted">Never</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No admin users found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* ============================================
       SETTINGS PAGE STYLES
       ============================================ */
    .settings-page { padding: 0; }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #07245D;
        margin: 0;
    }
    .page-subtitle {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }
    .page-actions {
        display: flex;
        gap: 8px;
    }

    /* Settings Tabs */
    .settings-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 4px;
        border-radius: 12px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .tab-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        background: transparent;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    .tab-btn:hover {
        background: rgba(7,36,93,0.04);
        color: #07245D;
    }
    .tab-btn.active {
        background: #fff;
        color: #07245D;
        box-shadow: 0 2px 8px rgba(7,36,93,0.08);
    }
    .tab-btn i { font-size: 16px; }

    /* Tab Content */
    .tab-content {
        display: none;
        animation: fadeIn 0.3s ease;
    }
    .tab-content.active { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Cards */
    .card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .card-header {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(7,36,93,0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .card-title {
        font-size: 15px;
        font-weight: 700;
        color: #07245D;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .card-subtitle {
        font-size: 12px;
        color: #6b7280;
        font-weight: 400;
    }
    .card-body { padding: 20px; }

    /* Forms */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .form-group {
        margin-bottom: 0;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .form-group .required {
        color: #e74c3c;
    }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
        background: #fafbfc;
        color: #1a1a2e;
        outline: none;
    }
    .form-input:focus {
        border-color: #F6613C;
        box-shadow: 0 0 0 3px rgba(246,97,60,0.08);
        background: #fff;
    }
    .form-input:disabled {
        background: #f0f2f6;
        cursor: not-allowed;
    }
    .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        background: #fafbfc;
        color: #1a1a2e;
        outline: none;
        cursor: pointer;
    }
    .form-select:focus {
        border-color: #F6613C;
        box-shadow: 0 0 0 3px rgba(246,97,60,0.08);
    }
    .form-hint {
        display: block;
        font-size: 11px;
        color: #6b7280;
        margin-top: 4px;
    }
    .form-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 20px 0 16px;
        grid-column: 1 / -1;
    }
    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e8ecf1;
    }
    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #e8ecf1;
        margin-top: 20px;
        grid-column: 1 / -1;
    }

    /* Profile Preview */
    .profile-preview {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 16px 20px;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .profile-avatar-lg {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #07245D;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .profile-info { flex: 1; }
    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: #07245D;
    }
    .profile-email {
        font-size: 14px;
        color: #6b7280;
    }
    .profile-meta {
        font-size: 12px;
        color: #6b7280;
        display: flex;
        gap: 16px;
        margin-top: 4px;
    }
    .profile-actions {
        display: flex;
        gap: 8px;
    }

    /* Role Badge */
    .role-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .role-badge.super_admin { background: #d4edda; color: #27ae60; }
    .role-badge.admin { background: #d1ecf1; color: #17a2b8; }
    .role-badge.manager { background: #fff3cd; color: #f39c12; }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-badge.active { background: #d4edda; color: #27ae60; }
    .status-badge.inactive { background: #f8d7da; color: #e74c3c; }

    /* System Grid */
    .system-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }
    .system-item {
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid rgba(7,36,93,0.04);
    }
    .system-label {
        font-size: 11px;
        color: #6b7280;
        display: block;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .system-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
        margin-top: 2px;
        display: block;
    }

    /* Referral Levels */
    .referral-levels {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 16px;
    }
    .level-card {
        padding: 16px;
        border-radius: 12px;
        border: 2px solid #e8ecf1;
        transition: all 0.3s ease;
    }
    .level-card:hover { border-color: #07245D; }
    .level-card.level-1 { border-color: #ffd700; }
    .level-card.level-2 { border-color: #c0c0c0; }
    .level-card.level-3 { border-color: #cd7f32; }
    .level-card.level-bonus { border-color: #27ae60; }
    .level-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .level-icon { font-size: 24px; }
    .level-name {
        font-weight: 700;
        font-size: 14px;
        color: #1a1a2e;
    }
    .level-badge {
        font-size: 10px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
        background: #f0f2f6;
        color: #6b7280;
        margin-left: auto;
    }

    /* System Actions */
    .system-actions-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 20px;
        border: 2px solid #e8ecf1;
        border-radius: 12px;
        background: #fff;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    .action-btn:hover {
        border-color: #07245D;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(7,36,93,0.08);
    }
    .action-btn.warning {
        border-color: #f39c12;
        background: #fff8e7;
    }
    .action-btn.warning:hover {
        border-color: #e67e22;
        background: #fff3d6;
    }
    .action-btn i {
        font-size: 28px;
        color: #07245D;
    }
    .action-btn.warning i { color: #f39c12; }
    .action-btn span {
        font-weight: 600;
        font-size: 14px;
        color: #1a1a2e;
    }
    .action-btn small {
        font-size: 11px;
        color: #6b7280;
    }

    /* Test Email Group */
    .test-email-group {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .test-email-group .form-input { flex: 1; }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn-primary {
        background: #07245D;
        color: #fff;
    }
    .btn-primary:hover {
        background: #0a3a8a;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(7,36,93,0.2);
    }
    .btn-accent {
        background: #F6613C;
        color: #fff;
    }
    .btn-accent:hover {
        background: #d94d2a;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(246,97,60,0.2);
    }
    .btn-outline {
        background: transparent;
        color: #07245D;
        border: 2px solid #07245D;
    }
    .btn-outline:hover {
        background: #07245D;
        color: #fff;
    }

    /* Table */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .table th {
        text-align: left;
        padding: 10px 12px;
        font-weight: 600;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border-bottom: 2px solid #e8ecf1;
    }
    .table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e8ecf1;
        vertical-align: middle;
    }
    .table tbody tr:hover { background: #f8fafc; }
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .user-name {
        font-weight: 600;
        color: #07245D;
        font-size: 13px;
    }
    .text-muted { color: #6b7280; }
    .text-center { text-align: center; }

    /* Responsive */
    @media (max-width: 1024px) {
        .form-grid { grid-template-columns: 1fr 1fr; }
        .system-grid { grid-template-columns: repeat(2, 1fr); }
        .system-actions-grid { grid-template-columns: repeat(2, 1fr); }
        .referral-levels { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .settings-tabs { gap: 2px; padding: 4px; }
        .tab-btn { padding: 8px 14px; font-size: 13px; }
        .tab-btn i { font-size: 14px; }
        .form-grid { grid-template-columns: 1fr; }
        .form-divider { grid-column: 1; }
        .form-actions { grid-column: 1; }
        .system-grid { grid-template-columns: 1fr 1fr; }
        .system-actions-grid { grid-template-columns: 1fr; }
        .referral-levels { grid-template-columns: 1fr; }
        .profile-preview { flex-direction: column; text-align: center; }
        .profile-actions { width: 100%; justify-content: center; }
        .page-title { font-size: 22px; }
        .test-email-group { flex-direction: column; }
        .test-email-group .btn { width: 100%; justify-content: center; }
        .level-badge { margin-left: 0; }
    }
    @media (max-width: 480px) {
        .tab-btn span { display: none; }
        .tab-btn i { font-size: 18px; }
        .system-grid { grid-template-columns: 1fr; }
        .card-body { padding: 14px; }
        .page-header { flex-direction: column; align-items: stretch; }
        .page-actions { justify-content: stretch; }
        .page-actions .btn { flex: 1; justify-content: center; }
        .action-btn { padding: 14px; }
        .action-btn i { font-size: 24px; }
        .action-btn span { font-size: 13px; }
        .profile-meta { flex-direction: column; gap: 4px; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ==========================================
    // TAB SWITCHING
    // ==========================================
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        document.querySelector('.tab-btn[data-tab="' + tab + '"]').classList.add('active');
        localStorage.setItem('admin_settings_tab', tab);
    }

    // Load saved tab
    document.addEventListener('DOMContentLoaded', function() {
        const savedTab = localStorage.getItem('admin_settings_tab');
        if (savedTab) switchTab(savedTab);
    });

    // ==========================================
    // CONFIRM ACTIONS WITH SWEETALERT
    // ==========================================
    function confirmAction(action) {
        const actions = {
            clearCache: {
                title: 'Clear Cache?',
                text: 'This will clear all application caches. This may temporarily slow down the application.',
                icon: 'warning',
                confirmText: 'Yes, Clear Cache',
                url: '{{ route("admin.settings.clear-cache") }}',
                method: 'POST'
            },
            toggleMaintenance: {
                title: '{{ $settings["maintenance_mode"] ? "Go Live?" : "Maintenance Mode?" }}',
                text: '{{ $settings["maintenance_mode"] ? "This will make the application live and accessible to all users." : "This will put the application in maintenance mode. Users will see a maintenance page." }}',
                icon: 'warning',
                confirmText: '{{ $settings["maintenance_mode"] ? "Yes, Go Live" : "Yes, Enable Maintenance" }}',
                url: '{{ route("admin.settings.maintenance") }}',
                method: 'POST'
            },
            backupDatabase: {
                title: 'Backup Database?',
                text: 'This will create a full database backup. The backup will be stored in storage/backups/',
                icon: 'info',
                confirmText: 'Yes, Backup Database',
                url: '{{ route("admin.settings.backup") }}',
                method: 'POST'
            },
            optimizeDatabase: {
                title: 'Optimize Database?',
                text: 'This will optimize all database tables to improve performance.',
                icon: 'info',
                confirmText: 'Yes, Optimize',
                url: '{{ route("admin.settings.optimize") }}',
                method: 'POST'
            },
            clearLogs: {
                title: 'Clear Logs?',
                text: 'This will delete all application log files.',
                icon: 'warning',
                confirmText: 'Yes, Clear Logs',
                url: '{{ route("admin.settings.clear-logs") }}',
                method: 'POST'
            },
            generateSitemap: {
                title: 'Generate Sitemap?',
                text: 'This will generate a new SEO sitemap for your website.',
                icon: 'info',
                confirmText: 'Yes, Generate',
                url: '{{ route("admin.settings.sitemap") }}',
                method: 'POST'
            }
        };

        const config = actions[action];
        if (!config) return;

        Swal.fire({
            title: config.title,
            text: config.text,
            icon: config.icon,
            showCancelButton: true,
            confirmButtonColor: config.icon === 'warning' ? '#e74c3c' : '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: config.confirmText,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait while we process your request.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                // Submit the form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = config.url;
                form.innerHTML = `
                    @csrf
                    <input type="hidden" name="_method" value="${config.method}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // ==========================================
    // SEND TEST EMAIL
    // ==========================================
    function sendTestEmail() {
        const email = document.getElementById('test_email').value;
        const resultDiv = document.getElementById('testEmailResult');

        if (!email) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Email',
                text: 'Please enter a valid email address.',
                confirmButtonColor: '#07245D'
            });
            return;
        }

        Swal.fire({
            title: 'Sending Test Email...',
            text: 'Please wait while we send a test email to ' + email,
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('{{ route("admin.settings.test-email") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Email Sent! ✅',
                    text: 'Test email sent successfully to ' + email,
                    timer: 3000,
                    showConfirmButton: false,
                    confirmButtonColor: '#27ae60'
                });
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Test email sent successfully to ${email}
                    </div>
                `;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to Send Email',
                    text: data.message || 'An error occurred while sending the test email.',
                    confirmButtonColor: '#e74c3c'
                });
                resultDiv.innerHTML = `
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> ${data.message || 'Failed to send test email'}
                    </div>
                `;
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again.',
                confirmButtonColor: '#e74c3c'
            });
            resultDiv.innerHTML = `
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.
                </div>
            `;
        });
    }
</script>
@endsection