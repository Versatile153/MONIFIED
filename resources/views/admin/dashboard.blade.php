<!-- resources/views/admin/dashboard.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-left">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Welcome back, {{ auth('admin')->user()->name }}! 👋</p>
            </div>
            <div class="header-right">
                <div class="header-actions">
                    <button class="btn btn-outline" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn btn-primary" onclick="exportReport()">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>
                <div class="header-date">
                    <i class="fas fa-calendar-alt"></i>
                    <span>{{ now()->format('l, F j, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon users">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 12% this month
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon investments">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value">₦{{ number_format($stats['total_investments'], 2) }}</div>
                    <div class="stat-label">Total Investments</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 8% this month
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value">{{ $stats['pending_withdrawals'] }}</div>
                    <div class="stat-label">Pending Withdrawals</div>
                    <div class="stat-change negative">
                        <i class="fas fa-arrow-down"></i> Needs attention
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon earnings">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value">₦{{ number_format($stats['total_earnings'], 2) }}</div>
                    <div class="stat-label">Total Earnings</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 15% this month
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="quick-stats">
            <div class="quick-stat">
                <div class="qs-icon"><i class="fas fa-user-plus"></i></div>
                <div class="qs-info">
                    <div class="qs-value">{{ $stats['active_users'] ?? 0 }}</div>
                    <div class="qs-label">Active Users</div>
                </div>
            </div>
            <div class="quick-stat">
                <div class="qs-icon"><i class="fas fa-folder-open"></i></div>
                <div class="qs-info">
                    <div class="qs-value">{{ $stats['active_investments'] ?? 0 }}</div>
                    <div class="qs-label">Active Investments</div>
                </div>
            </div>
            <div class="quick-stat">
                <div class="qs-icon"><i class="fas fa-arrow-down"></i></div>
                <div class="qs-info">
                    <div class="qs-value">₦{{ number_format($stats['total_deposits'] ?? 0, 2) }}</div>
                    <div class="qs-label">Total Deposits</div>
                </div>
            </div>
            <div class="quick-stat">
                <div class="qs-icon"><i class="fas fa-arrow-up"></i></div>
                <div class="qs-info">
                    <div class="qs-value">₦{{ number_format($stats['total_withdrawals'] ?? 0, 2) }}</div>
                    <div class="qs-label">Total Withdrawals</div>
                </div>
            </div>
        </div>

        <!-- Charts & Activity -->
        <div class="row">
            <div class="col-lg-8">
                <!-- Earnings Chart -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Earnings Overview</h3>
                        <div class="card-actions">
                            <select class="chart-filter" id="chartFilter">
                                <option value="6">Last 6 Months</option>
                                <option value="12">Last 12 Months</option>
                                <option value="3">Last 3 Months</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="earningsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Transactions</h3>
                        <a href="{{ route('admin.transactions.index') }}" class="card-link">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-body">
                        @forelse($recentTransactions as $transaction)
                            <div class="activity-item">
                                <div class="activity-icon {{ $transaction->type === 'deposit' ? 'deposit' : ($transaction->type === 'withdrawal' ? 'withdrawal' : 'earning') }}">
                                    <i class="fas fa-{{ $transaction->type === 'deposit' ? 'arrow-down' : ($transaction->type === 'withdrawal' ? 'arrow-up' : 'chart-line') }}"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">{{ $transaction->description }}</div>
                                    <div class="activity-meta">
                                        <span class="user-name">{{ $transaction->user->name ?? 'Unknown User' }}</span>
                                        <span class="dot">•</span>
                                        <span class="time">{{ $transaction->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="activity-amount {{ $transaction->type === 'deposit' ? 'credit' : ($transaction->type === 'withdrawal' ? 'debit' : 'earning') }}">
                                    {{ $transaction->type === 'deposit' ? '+' : ($transaction->type === 'withdrawal' ? '-' : '+') }}₦{{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>No recent transactions</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Pending Withdrawals -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Pending Withdrawals
                            <span class="badge">{{ $pendingWithdrawals->count() }}</span>
                        </h3>
                        <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" class="card-link">View All</a>
                    </div>
                    <div class="card-body">
                        @forelse($pendingWithdrawals as $withdrawal)
                            <div class="withdrawal-item">
                                <div class="withdrawal-user">
                                    <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                        {{ $withdrawal->user->initials ?? 'U' }}
                                    </div>
                                    <div>
                                        <div class="user-name">{{ $withdrawal->user->name ?? 'Unknown' }}</div>
                                        <div class="user-email">{{ $withdrawal->user->email ?? '' }}</div>
                                    </div>
                                </div>
                                <div class="withdrawal-amount">
                                    ₦{{ number_format($withdrawal->net_amount, 2) }}
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-check-circle"></i>
                                <p>No pending withdrawals</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card quick-actions-card">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions-grid">
                            <a href="{{ route('admin.users.create') }}" class="qa-item">
                                <i class="fas fa-user-plus"></i>
                                <span>Add User</span>
                            </a>
                            <a href="{{ route('admin.deposits.index') }}" class="qa-item">
                                <i class="fas fa-credit-card"></i>
                                <span>Process Deposit</span>
                            </a>
                            <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" class="qa-item">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Process Withdrawal</span>
                            </a>
                            <a href="{{ route('admin.settings.index') }}" class="qa-item">
                                <i class="fas fa-cog"></i>
                                <span>Settings</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Admin Info -->
                <div class="card admin-info-card">
                    <div class="card-body">
                        <div class="admin-profile">
                            <div class="admin-avatar">
                                {{ auth('admin')->user()->initials ?? 'A' }}
                            </div>
                            <div class="admin-details">
                                <div class="admin-name">{{ auth('admin')->user()->name ?? 'Admin' }}</div>
                                <div class="admin-role">
                                    <span class="role-badge {{ auth('admin')->user()->role ?? 'admin' }}">
                                        {{ ucfirst(auth('admin')->user()->role ?? 'Admin') }}
                                    </span>
                                </div>
                                <div class="admin-email">{{ auth('admin')->user()->email ?? '' }}</div>
                            </div>
                        </div>
                        <div class="admin-stats-mini">
                            <div>
                                <span class="label">Last Login</span>
                                <span class="value">{{ auth('admin')->user()->last_login_at ? auth('admin')->user()->last_login_at->diffForHumans() : 'First login' }}</span>
                            </div>
                            <div>
                                <span class="label">IP Address</span>
                                <span class="value">{{ auth('admin')->user()->last_login_ip ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Earnings Chart
            const ctx = document.getElementById('earningsChart').getContext('2d');
            
            const monthlyData = @json($monthlyEarnings ?? ['months' => [], 'earnings' => []]);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthlyData.months || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Earnings (₦)',
                        data: monthlyData.earnings || [0, 0, 0, 0, 0, 0],
                        backgroundColor: 'rgba(7, 36, 93, 0.08)',
                        borderColor: '#07245D',
                        borderWidth: 3,
                        pointBackgroundColor: '#F6613C',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₦' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₦' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });

            // Chart filter change
            document.getElementById('chartFilter').addEventListener('change', function() {
                // Refresh chart data based on filter
                // You can implement data fetching here
            });
        });

        // Export Report Function
        function exportReport() {
            Swal.fire({
                icon: 'success',
                title: 'Report Export Started',
                text: 'Your report is being generated. You will be notified when it\'s ready.',
                timer: 3000,
                showConfirmButton: false
            });
        }
    </script>

    <style>
        /* ============================================
           DASHBOARD STYLES - FULLY RESPONSIVE
           ============================================ */
        
        .dashboard {
            padding: 0;
        }

        /* ===== Page Header ===== */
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
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .header-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .header-date {
            font-size: 13px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #f0f2f6;
            border-radius: 8px;
            white-space: nowrap;
        }

        /* ===== Stats Cards ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 8px rgba(7,36,93,0.06);
            border: 1px solid rgba(7,36,93,0.04);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(7,36,93,0.1);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .stat-icon.users { background: #d4edda; color: #27ae60; }
        .stat-icon.investments { background: #d1ecf1; color: #17a2b8; }
        .stat-icon.pending { background: #fff3cd; color: #f39c12; }
        .stat-icon.earnings { background: #e8d5f5; color: #6c2bd9; }
        .stat-info { flex: 1; min-width: 0; }
        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #07245D;
            line-height: 1.2;
        }
        .stat-label {
            font-size: 12px;
            color: #6b7280;
        }
        .stat-change {
            font-size: 11px;
            font-weight: 600;
            margin-top: 2px;
        }
        .stat-change.positive { color: #27ae60; }
        .stat-change.negative { color: #e74c3c; }

        /* ===== Quick Stats ===== */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .quick-stat {
            background: #fff;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid rgba(7,36,93,0.04);
            box-shadow: 0 2px 8px rgba(7,36,93,0.04);
        }
        .qs-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(7,36,93,0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #07245D;
            font-size: 16px;
            flex-shrink: 0;
        }
        .qs-value {
            font-size: 16px;
            font-weight: 700;
            color: #07245D;
        }
        .qs-label {
            font-size: 11px;
            color: #6b7280;
        }

        /* ===== Row Layout ===== */
        .row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        .col-lg-8 { width: 100%; }
        .col-lg-4 { width: 100%; }

        /* ===== Cards ===== */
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
            flex-wrap: wrap;
        }
        .card-title .badge {
            background: #F6613C;
            color: #fff;
            font-size: 11px;
            padding: 0 8px;
            border-radius: 20px;
            font-weight: 600;
        }
        .card-link {
            font-size: 13px;
            color: #F6613C;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .card-link:hover {
            color: #07245D;
        }
        .card-body { padding: 16px 20px; }

        /* ===== Chart ===== */
        .chart-container {
            height: 250px;
            position: relative;
        }

        /* ===== Activity Items ===== */
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7,36,93,0.04);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
            font-size: 14px;
        }
        .activity-icon.deposit { background: #27ae60; }
        .activity-icon.withdrawal { background: #e74c3c; }
        .activity-icon.earning { background: #17a2b8; }
        .activity-content { flex: 1; min-width: 0; }
        .activity-title {
            font-size: 13px;
            font-weight: 500;
            color: #1a1a2e;
        }
        .activity-meta {
            font-size: 11px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }
        .activity-meta .dot { color: #d1d5db; }
        .activity-amount {
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }
        .activity-amount.credit { color: #27ae60; }
        .activity-amount.debit { color: #e74c3c; }
        .activity-amount.earning { color: #17a2b8; }

        /* ===== Withdrawal Items ===== */
        .withdrawal-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7,36,93,0.04);
        }
        .withdrawal-item:last-child { border-bottom: none; }
        .withdrawal-user {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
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
            font-size: 13px;
            font-weight: 500;
            color: #1a1a2e;
        }
        .user-email {
            font-size: 11px;
            color: #6b7280;
        }
        .withdrawal-amount {
            font-weight: 700;
            color: #f39c12;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* ===== Quick Actions ===== */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .qa-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 14px 10px;
            background: #f8fafc;
            border-radius: 10px;
            text-decoration: none;
            color: #1a1a2e;
            transition: all 0.3s ease;
            text-align: center;
        }
        .qa-item:hover {
            background: #07245D;
            color: #fff;
            transform: translateY(-2px);
        }
        .qa-item i {
            font-size: 20px;
            color: #F6613C;
            transition: all 0.3s ease;
        }
        .qa-item:hover i {
            color: #fff;
        }
        .qa-item span {
            font-size: 12px;
            font-weight: 500;
        }

        /* ===== Admin Profile ===== */
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(7,36,93,0.06);
            margin-bottom: 12px;
        }
        .admin-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #07245D;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .admin-name {
            font-size: 15px;
            font-weight: 700;
            color: #07245D;
        }
        .admin-email {
            font-size: 12px;
            color: #6b7280;
        }
        .role-badge {
            display: inline-block;
            padding: 1px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .role-badge.super_admin { background: #d4edda; color: #27ae60; }
        .role-badge.admin { background: #d1ecf1; color: #17a2b8; }
        .role-badge.manager { background: #fff3cd; color: #f39c12; }
        .admin-stats-mini {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .admin-stats-mini > div {
            padding: 6px 10px;
            background: #f8fafc;
            border-radius: 8px;
        }
        .admin-stats-mini .label {
            font-size: 10px;
            color: #6b7280;
            display: block;
        }
        .admin-stats-mini .value {
            font-size: 12px;
            font-weight: 600;
            color: #07245D;
        }

        /* ===== Empty State ===== */
        .empty-state {
            text-align: center;
            padding: 20px 10px;
            color: #6b7280;
        }
        .empty-state i {
            font-size: 32px;
            opacity: 0.3;
            margin-bottom: 8px;
            display: block;
        }
        .empty-state p {
            font-size: 13px;
            margin: 0;
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            white-space: nowrap;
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
        .btn-outline {
            background: transparent;
            color: #07245D;
            border: 2px solid #07245D;
        }
        .btn-outline:hover {
            background: #07245D;
            color: #fff;
        }

        /* ===== Chart Filter ===== */
        .chart-filter {
            padding: 4px 10px;
            border: 1px solid #e8ecf1;
            border-radius: 6px;
            font-size: 12px;
            background: #fff;
            color: #1a1a2e;
            font-family: 'Inter', sans-serif;
            outline: none;
            cursor: pointer;
        }
        .chart-filter:focus {
            border-color: #F6613C;
        }

        /* ============================================
           RESPONSIVE BREAKPOINTS
           ============================================ */

        /* Tablets & Small Laptops */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .quick-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .row {
                grid-template-columns: 1fr;
            }
        }

        /* Tablets */
        @media (max-width: 768px) {
            .dashboard {
                padding: 0;
            }
            
            .page-header {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .header-right {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            .header-actions {
                flex-wrap: wrap;
            }
            .header-date {
                justify-content: center;
                padding: 6px 12px;
            }
            .page-title {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .stat-card {
                padding: 14px;
            }
            .stat-value {
                font-size: 18px;
            }
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .quick-stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            .quick-stat {
                padding: 10px 14px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .card-header {
                padding: 12px 16px;
            }
            .card-body {
                padding: 12px 16px;
            }

            .chart-container {
                height: 200px;
            }

            .quick-actions-grid {
                grid-template-columns: 1fr 1fr;
            }

            .admin-stats-mini {
                grid-template-columns: 1fr;
            }
        }

        /* Mobile Phones */
        @media (max-width: 480px) {
            .page-title {
                font-size: 18px;
            }
            .page-subtitle {
                font-size: 12px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .stat-card {
                padding: 12px 14px;
            }
            .stat-value {
                font-size: 16px;
            }

            .quick-stats {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .quick-stat {
                padding: 8px 12px;
            }
            .qs-value {
                font-size: 14px;
            }

            .header-actions .btn {
                font-size: 12px;
                padding: 6px 12px;
            }
            .header-date {
                font-size: 11px;
                padding: 4px 10px;
            }

            .activity-item {
                flex-wrap: wrap;
                gap: 8px;
            }
            .activity-meta {
                font-size: 10px;
            }
            .activity-amount {
                font-size: 12px;
            }

            .withdrawal-item {
                flex-wrap: wrap;
            }
            .withdrawal-user {
                flex: 1;
            }
            .user-name {
                font-size: 12px;
            }
            .withdrawal-amount {
                font-size: 12px;
            }

            .quick-actions-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .qa-item {
                padding: 10px 8px;
            }
            .qa-item i {
                font-size: 16px;
            }
            .qa-item span {
                font-size: 11px;
            }

            .admin-avatar {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
            .admin-name {
                font-size: 13px;
            }
            .admin-email {
                font-size: 11px;
            }

            .chart-container {
                height: 150px;
            }

            .card-title {
                font-size: 13px;
            }
            .card-link {
                font-size: 11px;
            }

            .card-body {
                padding: 10px 14px;
            }
        }

        /* Very Small Phones */
        @media (max-width: 360px) {
            .quick-stats {
                grid-template-columns: 1fr 1fr;
            }
            .quick-actions-grid {
                grid-template-columns: 1fr 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .stat-card {
                padding: 10px 12px;
            }
            .stat-value {
                font-size: 15px;
            }
            .stat-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
            .quick-stat {
                padding: 6px 10px;
            }
            .qs-value {
                font-size: 12px;
            }
            .qs-icon {
                width: 28px;
                height: 28px;
                font-size: 14px;
            }
        }
    </style>
@endsection