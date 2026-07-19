<!-- resources/views/admin/transactions/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="transactions-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Transactions</h1>
            <p class="page-subtitle">View and manage all system transactions</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.transactions.export', request()->all()) }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Export
            </a>
            <button class="btn btn-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-exchange-alt"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Transactions</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon completed"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['completed']) }}</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['pending']) }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon failed"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['failed']) }}</div>
                <div class="stat-label">Failed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amount"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_amount'], 2) }}</div>
                <div class="stat-label">Total Amount</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon today"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['today_amount'], 2) }}</div>
                <div class="stat-label">Today's Transactions</div>
                <div class="stat-sub">{{ $stats['today_count'] }} transactions</div>
            </div>
        </div>
    </div>

    <!-- Quick Type Stats -->
    <div class="type-stats">
        <div class="type-stat">
            <span class="type-icon deposit"><i class="fas fa-arrow-down"></i></span>
            <span class="type-label">Deposits</span>
            <span class="type-count">{{ number_format($stats['deposits']) }}</span>
        </div>
        <div class="type-stat">
            <span class="type-icon withdrawal"><i class="fas fa-arrow-up"></i></span>
            <span class="type-label">Withdrawals</span>
            <span class="type-count">{{ number_format($stats['withdrawals']) }}</span>
        </div>
        <div class="type-stat">
            <span class="type-icon investment"><i class="fas fa-chart-line"></i></span>
            <span class="type-label">Investments</span>
            <span class="type-count">{{ number_format($stats['investments']) }}</span>
        </div>
        <div class="type-stat">
            <span class="type-icon earning"><i class="fas fa-coins"></i></span>
            <span class="type-label">Earnings</span>
            <span class="type-count">{{ number_format($stats['earnings']) }}</span>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.transactions.index') }}" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Search</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by user..." 
                               value="{{ request('search') }}" class="form-input">
                    </div>
                </div>
                <div class="filter-group">
                    <label>Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
                </div>
                <div class="filter-group">
                    <label>Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
                </div>
                <div class="filter-group filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-body">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                            <tr>
                                <td>
                                    <span class="tx-id">#{{ $transaction->id }}</span>
                                </td>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                            {{ $transaction->user->initials ?? strtoupper(substr($transaction->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $transaction->user->name ?? 'Unknown' }}</div>
                                            <div class="user-email">{{ $transaction->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="type-badge {{ $transaction->type }}">
                                        <i class="fas fa-{{ $transaction->type == 'deposit' ? 'arrow-down' : ($transaction->type == 'withdrawal' ? 'arrow-up' : ($transaction->type == 'investment' ? 'chart-line' : 'coins')) }}"></i>
                                        {{ $transaction->type_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="amount {{ $transaction->isCredit() ? 'credit' : 'debit' }}">
                                        {{ $transaction->isCredit() ? '+' : '-' }}₦{{ number_format($transaction->amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $transaction->status }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="method-badge">
                                        <i class="fas fa-{{ $transaction->payment_method == 'opay' ? 'mobile-alt' : ($transaction->payment_method == 'monnify' ? 'university' : 'credit-card') }}"></i>
                                        {{ ucfirst($transaction->payment_method ?? 'N/A') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="date-info">
                                        <div>{{ $transaction->created_at->format('d M Y') }}</div>
                                        <div class="time-ago">{{ $transaction->created_at->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="updateStatus({{ $transaction->id }})" class="btn-icon status" title="Update Status">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button onclick="deleteTransaction({{ $transaction->id }})" class="btn-icon delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Custom Pagination -->
                <div class="custom-pagination-wrapper">
                    <div class="pagination-info">
                        Showing <strong>{{ $transactions->firstItem() ?? 0 }}</strong> to 
                        <strong>{{ $transactions->lastItem() ?? 0 }}</strong> of 
                        <strong>{{ $transactions->total() }}</strong> transactions
                    </div>
                    
                    <div class="pagination-controls">
                        @if($transactions->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $transactions->previousPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <div class="page-numbers">
                            @php
                                $currentPage = $transactions->currentPage();
                                $lastPage = $transactions->lastPage();
                                $showPages = 5;
                                $half = floor($showPages / 2);
                                
                                $start = max(1, $currentPage - $half);
                                $end = min($lastPage, $currentPage + $half);
                                
                                if ($end - $start < $showPages - 1) {
                                    if ($start == 1) {
                                        $end = min($lastPage, $end + ($showPages - ($end - $start) - 1));
                                    } else {
                                        $start = max(1, $start - ($showPages - ($end - $start) - 1));
                                    }
                                }
                            @endphp

                            @if($start > 1)
                                <a href="{{ $transactions->url(1) }}" class="page-link">1</a>
                                @if($start > 2)
                                    <span class="page-dots">...</span>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                @if($i == $currentPage)
                                    <span class="page-link active">{{ $i }}</span>
                                @else
                                    <a href="{{ $transactions->url($i) }}" class="page-link">{{ $i }}</a>
                                @endif
                            @endfor

                            @if($end < $lastPage)
                                @if($end < $lastPage - 1)
                                    <span class="page-dots">...</span>
                                @endif
                                <a href="{{ $transactions->url($lastPage) }}" class="page-link">{{ $lastPage }}</a>
                            @endif
                        </div>

                        @if($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        @endif
                    </div>

                    <div class="pagination-per-page">
                        <span>Show:</span>
                        <select class="per-page-select" onchange="window.location.href=this.value">
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 100]) }}" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-exchange-alt"></i>
                    <h3>No Transactions Found</h3>
                    <p>Try adjusting your search or filters to find transactions.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal" id="statusModal">
    <div class="modal-overlay" onclick="closeStatusModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Update Transaction Status</h3>
            <button class="modal-close" onclick="closeStatusModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Select Status <span class="required">*</span></label>
                <select id="statusSelect" class="form-select">
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="form-group">
                <label>Transaction ID</label>
                <input type="text" id="txIdDisplay" class="form-input" readonly disabled>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="confirmStatusUpdate()">
                <i class="fas fa-save"></i> Update Status
            </button>
        </div>
    </div>
</div>

<style>
    /* ============================================
       TRANSACTIONS PAGE STYLES
       ============================================ */
    .transactions-page { padding: 16px; }

    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 14px;
        margin-bottom: 16px;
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
    .stat-icon.total { background: #d4edda; color: #27ae60; }
    .stat-icon.completed { background: #d4edda; color: #27ae60; }
    .stat-icon.pending { background: #fff3cd; color: #f39c12; }
    .stat-icon.failed { background: #f8d7da; color: #e74c3c; }
    .stat-icon.amount { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.today { background: #e8d5f5; color: #6c2bd9; }
    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #07245D;
    }
    .stat-label {
        font-size: 11px;
        color: #6b7280;
    }
    .stat-sub {
        font-size: 10px;
        color: #6b7280;
        margin-top: 2px;
    }

    /* Type Stats */
    .type-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 16px;
    }
    .type-stat {
        background: #fff;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.04);
    }
    .type-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #fff;
    }
    .type-icon.deposit { background: #27ae60; }
    .type-icon.withdrawal { background: #e74c3c; }
    .type-icon.investment { background: #17a2b8; }
    .type-icon.earning { background: #6c2bd9; }
    .type-label {
        font-size: 13px;
        color: #6b7280;
        flex: 1;
    }
    .type-count {
        font-weight: 700;
        font-size: 16px;
        color: #07245D;
    }

    /* Filters */
    .filters-card {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 20px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.04);
    }
    .filters-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto;
        gap: 14px;
        align-items: end;
    }
    .filter-group label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        display: block;
        margin-bottom: 4px;
    }
    .search-wrapper {
        position: relative;
    }
    .search-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 14px;
    }
    .search-wrapper .form-input {
        padding-left: 36px;
    }
    .form-input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 13px;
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
    .form-select {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 13px;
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
    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .filter-actions .btn {
        padding: 8px 16px;
        font-size: 13px;
        white-space: nowrap;
    }

    /* Table */
    .table-responsive { overflow-x: auto; }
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

    /* Transaction ID */
    .tx-id {
        font-weight: 600;
        color: #07245D;
    }

    /* User Cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar {
        width: 36px;
        height: 36px;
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
    .user-email {
        font-size: 11px;
        color: #6b7280;
    }

    /* Type Badge */
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .type-badge.deposit { background: #d4edda; color: #27ae60; }
    .type-badge.withdrawal { background: #f8d7da; color: #e74c3c; }
    .type-badge.investment { background: #d1ecf1; color: #17a2b8; }
    .type-badge.referral_bonus { background: #e8d5f5; color: #6c2bd9; }
    .type-badge.welcome_bonus { background: #fff3cd; color: #f39c12; }
    .type-badge.team_bonus { background: #d4edda; color: #27ae60; }
    .type-badge.daily_earning { background: #d1ecf1; color: #17a2b8; }

    /* Amount */
    .amount {
        font-weight: 600;
    }
    .amount.credit { color: #27ae60; }
    .amount.debit { color: #e74c3c; }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.completed { background: #d4edda; color: #27ae60; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.processing { background: #d1ecf1; color: #17a2b8; }
    .status-badge.failed { background: #f8d7da; color: #e74c3c; }
    .status-badge.cancelled { background: #e8ecf1; color: #6b7280; }

    /* Method Badge */
    .method-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 10px;
        background: #e8ecf1;
        border-radius: 20px;
        font-size: 12px;
        color: #6b7280;
    }
    .method-badge i { font-size: 12px; }

    /* Date Info */
    .date-info div:first-child { font-size: 12px; color: #1a1a2e; }
    .time-ago { font-size: 11px; color: #6b7280; }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 4px;
    }
    .btn-icon {
        width: 30px;
        height: 30px;
        border: none;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 13px;
        text-decoration: none;
    }
    .btn-icon.view { background: #d1ecf1; color: #17a2b8; }
    .btn-icon.view:hover { background: #17a2b8; color: #fff; }
    .btn-icon.status { background: #fff3cd; color: #f39c12; }
    .btn-icon.status:hover { background: #f39c12; color: #fff; }
    .btn-icon.delete { background: #f8d7da; color: #e74c3c; }
    .btn-icon.delete:hover { background: #e74c3c; color: #fff; }

    /* ============================================
       CUSTOM PAGINATION
       ============================================ */
    .custom-pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e8ecf1;
        flex-wrap: wrap;
        gap: 16px;
    }

    .pagination-info {
        font-size: 13px;
        color: #6b7280;
    }
    .pagination-info strong {
        color: #07245D;
        font-weight: 600;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f8fafc;
        color: #07245D;
        border: 1px solid #e8ecf1;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }
    .page-btn:hover:not(.disabled) {
        background: #07245D;
        color: #fff;
        border-color: #07245D;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(7,36,93,0.15);
    }
    .page-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }

    .page-numbers {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 8px;
        background: transparent;
        color: #6b7280;
        border: 1px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }
    .page-link:hover:not(.active) {
        background: #f0f2f6;
        color: #07245D;
        border-color: #e8ecf1;
    }
    .page-link.active {
        background: #07245D;
        color: #fff;
        border-color: #07245D;
        box-shadow: 0 4px 12px rgba(7,36,93,0.2);
    }

    .page-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        color: #6b7280;
        font-size: 13px;
        font-weight: 500;
    }

    .pagination-per-page {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }
    .pagination-per-page .per-page-select {
        padding: 4px 8px;
        border: 1px solid #e8ecf1;
        border-radius: 6px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        background: #f8fafc;
        color: #1a1a2e;
        cursor: pointer;
        outline: none;
        transition: all 0.3s ease;
    }
    .pagination-per-page .per-page-select:focus {
        border-color: #F6613C;
        box-shadow: 0 0 0 3px rgba(246,97,60,0.08);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }
    .empty-state i {
        font-size: 48px;
        color: #d1d5db;
        margin-bottom: 12px;
    }
    .empty-state h3 {
        font-size: 18px;
        color: #07245D;
        margin-bottom: 4px;
    }
    .empty-state p {
        color: #6b7280;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal.active { display: flex; }
    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        backdrop-filter: blur(4px);
    }
    .modal-container {
        position: relative;
        background: #fff;
        border-radius: 16px;
        max-width: 440px;
        width: 100%;
        box-shadow: 0 25px 70px rgba(0,0,0,0.15);
    }
    .modal-header {
        padding: 16px 24px;
        border-bottom: 1px solid #e8ecf1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 {
        font-size: 18px;
        font-weight: 700;
        color: #07245D;
    }
    .modal-close {
        background: none;
        border: none;
        font-size: 28px;
        color: #6b7280;
        cursor: pointer;
        padding: 4px;
        transition: all 0.3s ease;
    }
    .modal-close:hover { color: #e74c3c; }
    .modal-body { padding: 24px; }
    .modal-body .form-group {
        margin-bottom: 16px;
    }
    .modal-body .form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .modal-body .form-group .required { color: #e74c3c; }
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e8ecf1;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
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

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .type-stats { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 991px) {
        .filters-grid { grid-template-columns: 1fr 1fr; }
        .filter-actions { grid-column: span 2; }
        .custom-pagination-wrapper {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        .pagination-info {
            text-align: center;
        }
        .pagination-controls {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .type-stats { grid-template-columns: 1fr 1fr; }
        .filters-grid { grid-template-columns: 1fr; }
        .filter-actions { grid-column: span 1; }
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }
        .page-actions {
            display: flex;
            flex-wrap: wrap;
        }
        .page-numbers {
            gap: 2px;
        }
        .page-link {
            min-width: 32px;
            height: 32px;
            font-size: 12px;
            padding: 0 6px;
        }
        .page-btn {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }
        .page-dots {
            min-width: 32px;
            height: 32px;
            font-size: 12px;
        }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
        .type-stats { grid-template-columns: 1fr; }
        .stat-card { padding: 10px 12px; }
        .stat-value { font-size: 16px; }
        .stat-icon { width: 32px; height: 32px; font-size: 14px; }
        .modal-container { margin: 10px; }
        .table th, .table td { padding: 6px 8px; font-size: 12px; }
        .action-buttons { flex-wrap: wrap; }
        .pagination-per-page {
            font-size: 12px;
        }
        .pagination-per-page .per-page-select {
            font-size: 12px;
            padding: 2px 6px;
        }
        .custom-pagination-wrapper {
            gap: 8px;
        }
    }
</style>

<script>
    let selectedTxId = null;

    function updateStatus(txId) {
        selectedTxId = txId;
        document.getElementById('txIdDisplay').value = '#' + txId;
        document.getElementById('statusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.body.style.overflow = '';
        selectedTxId = null;
    }

    function confirmStatusUpdate() {
        const status = document.getElementById('statusSelect').value;

        if (!selectedTxId) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No transaction selected.',
                confirmButtonColor: '#07245D'
            });
            return;
        }

        Swal.fire({
            title: 'Update Status?',
            text: 'Are you sure you want to change this transaction\'s status?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Update'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/transactions/${selectedTxId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeStatusModal();
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to update status.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update status.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    function deleteTransaction(txId) {
        Swal.fire({
            title: 'Delete Transaction?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/transactions/${txId}`, {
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
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to delete transaction.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete transaction.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    function refreshData() {
        Swal.fire({
            icon: 'info',
            title: 'Refreshing...',
            text: 'Please wait while we refresh the data.',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            window.location.reload();
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('.form-select');
        selects.forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
    });
</script>
@endsection