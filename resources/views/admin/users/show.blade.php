<!-- resources/views/admin/users/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'User Details - ' . $user->name)

@section('content')
<div class="user-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('admin.users.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
            <h1 class="page-title">User Details</h1>
            <p class="page-subtitle">View and manage user information</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit User
            </a>
            <button onclick="toggleUserStatus({{ $user->id }})" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Toggle Status
            </button>
            <button onclick="deleteUser({{ $user->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- User Profile Card -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar" style="background: #07245D;">
                {{ $user->initials ?? strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="profile-info">
                <div class="profile-name">{{ $user->name }}</div>
                <div class="profile-email">{{ $user->email }}</div>
                <div class="profile-meta">
                    <span><i class="fas fa-phone"></i> {{ $user->phone ?? 'N/A' }}</span>
                    <span><i class="fas fa-user-tag"></i> ID: #{{ $user->id }}</span>
                    <span><i class="fas fa-code-branch"></i> Ref: {{ $user->referral_code }}</span>
                    <span><i class="fas fa-calendar-alt"></i> Joined: {{ $user->created_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
            <div class="profile-status">
                <span class="status-badge {{ $user->status }}">
                    {{ ucfirst($user->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon wallet"><i class="fas fa-wallet"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($user->wallet_balance, 2) }}</div>
                <div class="stat-label">Wallet Balance</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon earnings"><i class="fas fa-coins"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($user->total_earnings, 2) }}</div>
                <div class="stat-label">Total Earnings</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon invested"><i class="fas fa-chart-line"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_invested'], 2) }}</div>
                <div class="stat-label">Total Invested</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon referrals"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_referrals'] }}</div>
                <div class="stat-label">Total Referrals</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon active-invest"><i class="fas fa-folder-open"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['active_investments'] }}</div>
                <div class="stat-label">Active Investments</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon refer-earn"><i class="fas fa-gift"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['referral_earnings'], 2) }}</div>
                <div class="stat-label">Referral Earnings</div>
            </div>
        </div>
    </div>

    <!-- User Details Grid -->
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-6">
            <!-- Personal Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-circle"></i> Personal Information</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">{{ $user->name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email Address</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone Number</span>
                            <span class="info-value">{{ $user->phone ?? 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Referral Code</span>
                            <span class="info-value"><strong>{{ $user->referral_code }}</strong></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Referred By</span>
                            <span class="info-value">{{ $user->referrer ? $user->referrer->name : 'None' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                <span class="status-badge {{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Joined Date</span>
                            <span class="info-value">{{ $user->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Last Updated</span>
                            <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Details -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-university"></i> Bank Details</h3>
                </div>
                <div class="card-body">
                    @if($user->bank_name && $user->account_number && $user->account_name)
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Bank Name</span>
                                <span class="info-value">{{ $user->bank_name }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Account Number</span>
                                <span class="info-value">{{ $user->account_number }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Account Name</span>
                                <span class="info-value">{{ $user->account_name }}</span>
                            </div>
                        </div>
                    @else
                        <div class="empty-state small">
                            <i class="fas fa-university"></i>
                            <p>No bank details provided</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-6">
            <!-- Recent Investments -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-line"></i> Recent Investments</h3>
                    <a href="#" class="card-link">View All</a>
                </div>
                <div class="card-body">
                    @if($investments->count() > 0)
                        @foreach($investments as $investment)
                            <div class="investment-item">
                                <div class="invest-info">
                                    <div class="invest-name">{{ $investment->package->name ?? 'Investment' }}</div>
                                    <div class="invest-meta">
                                        <span>₦{{ number_format($investment->amount_invested, 2) }}</span>
                                        <span>•</span>
                                        <span>Day {{ $investment->days_elapsed ?? 0 }}/{{ $investment->duration_days ?? 0 }}</span>
                                    </div>
                                </div>
                                <div class="invest-status">
                                    <span class="status-badge {{ $investment->status }}">
                                        {{ $investment->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state small">
                            <i class="fas fa-chart-line"></i>
                            <p>No investments yet</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exchange-alt"></i> Recent Transactions</h3>
                    <a href="#" class="card-link">View All</a>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                        @foreach($transactions as $transaction)
                            <div class="transaction-item">
                                <div class="tx-icon {{ $transaction->type === 'deposit' ? 'deposit' : ($transaction->type === 'withdrawal' ? 'withdrawal' : 'earning') }}">
                                    <i class="fas fa-{{ $transaction->type === 'deposit' ? 'arrow-down' : ($transaction->type === 'withdrawal' ? 'arrow-up' : 'chart-line') }}"></i>
                                </div>
                                <div class="tx-info">
                                    <div class="tx-title">{{ $transaction->description }}</div>
                                    <div class="tx-date">{{ $transaction->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="tx-amount {{ $transaction->type === 'deposit' ? 'credit' : ($transaction->type === 'withdrawal' ? 'debit' : 'earning') }}">
                                    {{ $transaction->type === 'deposit' ? '+' : ($transaction->type === 'withdrawal' ? '-' : '+') }}₦{{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state small">
                            <i class="fas fa-exchange-alt"></i>
                            <p>No transactions yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* ============================================
       USER DETAILS PAGE STYLES
       ============================================ */
    .user-details-page { padding: 16px; }

    /* Back Link */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #6b7280;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        margin-bottom: 8px;
    }
    .back-link:hover {
        color: #07245D;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .header-left { flex: 1; }
    .page-title {
        font-size: 24px;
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
        flex-wrap: wrap;
    }

    /* Profile Card */
    .profile-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
    }
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .profile-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .profile-info { flex: 1; }
    .profile-name {
        font-size: 22px;
        font-weight: 700;
        color: #07245D;
    }
    .profile-email {
        font-size: 14px;
        color: #6b7280;
    }
    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 4px;
        font-size: 13px;
        color: #6b7280;
    }
    .profile-meta i { margin-right: 4px; color: #07245D; }
    .profile-status { margin-left: auto; }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.04);
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .stat-icon.wallet { background: #d4edda; color: #27ae60; }
    .stat-icon.earnings { background: #e8d5f5; color: #6c2bd9; }
    .stat-icon.invested { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.referrals { background: #fff3cd; color: #f39c12; }
    .stat-icon.active-invest { background: #d4edda; color: #27ae60; }
    .stat-icon.refer-earn { background: #f8d7da; color: #e74c3c; }
    .stat-value {
        font-size: 18px;
        font-weight: 700;
        color: #07245D;
    }
    .stat-label {
        font-size: 11px;
        color: #6b7280;
    }

    /* Row Layout */
    .row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .col-lg-6 { width: 100%; }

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
    .card-link {
        font-size: 13px;
        color: #F6613C;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .card-link:hover { color: #07245D; }
    .card-body { padding: 16px 20px; }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 8px;
    }
    .info-label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a2e;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.active { background: #d4edda; color: #27ae60; }
    .status-badge.inactive { background: #f8d7da; color: #e74c3c; }
    .status-badge.suspended { background: #fff3cd; color: #f39c12; }
    .status-badge.completed { background: #d1ecf1; color: #17a2b8; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }

    /* Investment Item */
    .investment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(7,36,93,0.04);
    }
    .investment-item:last-child { border-bottom: none; }
    .invest-name {
        font-weight: 600;
        color: #07245D;
        font-size: 14px;
    }
    .invest-meta {
        font-size: 12px;
        color: #6b7280;
        display: flex;
        gap: 6px;
        align-items: center;
    }

    /* Transaction Item */
    .transaction-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(7,36,93,0.04);
    }
    .transaction-item:last-child { border-bottom: none; }
    .tx-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        flex-shrink: 0;
    }
    .tx-icon.deposit { background: #27ae60; }
    .tx-icon.withdrawal { background: #e74c3c; }
    .tx-icon.earning { background: #17a2b8; }
    .tx-info { flex: 1; }
    .tx-title {
        font-size: 13px;
        font-weight: 500;
        color: #1a1a2e;
    }
    .tx-date {
        font-size: 11px;
        color: #6b7280;
    }
    .tx-amount {
        font-weight: 700;
        font-size: 13px;
    }
    .tx-amount.credit { color: #27ae60; }
    .tx-amount.debit { color: #e74c3c; }
    .tx-amount.earning { color: #17a2b8; }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 20px 10px;
        color: #6b7280;
    }
    .empty-state.small { padding: 12px; }
    .empty-state i {
        font-size: 28px;
        opacity: 0.3;
        margin-bottom: 4px;
        display: block;
    }
    .empty-state p {
        font-size: 13px;
        margin: 0;
    }

    /* Buttons */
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
    .btn-danger {
        background: #e74c3c;
        color: #fff;
    }
    .btn-danger:hover {
        background: #c0392b;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 991px) {
        .row {
            grid-template-columns: 1fr;
        }
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        .profile-status {
            margin-left: 0;
        }
        .profile-meta {
            justify-content: center;
        }
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }
        .page-actions {
            justify-content: stretch;
        }
        .page-actions .btn {
            flex: 1;
            justify-content: center;
        }
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .stat-card {
            padding: 10px 12px;
        }
        .stat-value {
            font-size: 16px;
        }
        .stat-icon {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }
        .profile-avatar {
            width: 56px;
            height: 56px;
            font-size: 22px;
        }
        .profile-name {
            font-size: 18px;
        }
        .profile-meta {
            font-size: 12px;
            gap: 8px;
        }
    }
</style>

<script>
    // ============================================
    // USER MANAGEMENT FUNCTIONS
    // ============================================

    // Toggle User Status
    function toggleUserStatus(userId) {
        Swal.fire({
            title: 'Toggle User Status?',
            text: 'This will change the user\'s status to the next available status.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Toggle'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/users/${userId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update user status.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // Delete User
    function deleteUser(userId) {
        Swal.fire({
            title: 'Delete User?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '{{ route("admin.users.index") }}';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to delete user.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete user.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }
</script>
@endsection