<!-- resources/views/admin/withdrawals/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Withdrawals Management')

@section('content')
<div class="withdrawals-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Withdrawals Management</h1>
            <p class="page-subtitle">Manage all user withdrawal requests</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.withdrawals.export', request()->all()) }}" class="btn btn-outline">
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
            <div class="stat-icon total"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Withdrawals</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['pending']) }}</div>
                <div class="stat-label">Pending</div>
                <div class="stat-sub">₦{{ number_format($stats['pending_amount'], 2) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon processing"><i class="fas fa-spinner"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['processing']) }}</div>
                <div class="stat-label">Processing</div>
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
            <div class="stat-icon amount"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_amount'], 2) }}</div>
                <div class="stat-label">Total Disbursed</div>
                <div class="stat-sub">Charge: ₦{{ number_format($stats['total_charge'], 2) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon today"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['today_amount'], 2) }}</div>
                <div class="stat-label">Today's Disbursements</div>
                <div class="stat-sub">{{ $stats['today_count'] }} withdrawals</div>
            </div>
        </div>
    </div>

    <!-- Quick Status Filters -->
    <div class="status-filters">
        <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" 
           class="status-filter {{ request('status') == 'pending' ? 'active' : '' }}">
            <span class="status-dot pending"></span>
            Pending
            <span class="status-count">{{ number_format($stats['pending']) }}</span>
        </a>
        <a href="{{ route('admin.withdrawals.index', ['status' => 'processing']) }}" 
           class="status-filter {{ request('status') == 'processing' ? 'active' : '' }}">
            <span class="status-dot processing"></span>
            Processing
            <span class="status-count">{{ number_format($stats['processing']) }}</span>
        </a>
        <a href="{{ route('admin.withdrawals.index', ['status' => 'disbursed']) }}" 
           class="status-filter {{ request('status') == 'disbursed' ? 'active' : '' }}">
            <span class="status-dot completed"></span>
            Completed
            <span class="status-count">{{ number_format($stats['completed']) }}</span>
        </a>
        <a href="{{ route('admin.withdrawals.index', ['status' => 'failed']) }}" 
           class="status-filter {{ request('status') == 'failed' ? 'active' : '' }}">
            <span class="status-dot failed"></span>
            Failed
            <span class="status-count">{{ number_format($stats['failed']) }}</span>
        </a>
        <a href="{{ route('admin.withdrawals.index') }}" 
           class="status-filter {{ !request('status') ? 'active' : '' }}">
            <span class="status-dot all"></span>
            All
            <span class="status-count">{{ number_format($stats['total']) }}</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.withdrawals.index') }}" id="filterForm">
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
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="disbursed" {{ request('status') == 'disbursed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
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
                <div class="filter-group">
                    <label>Min Amount</label>
                    <input type="number" name="amount_min" value="{{ request('amount_min') }}" class="form-input" placeholder="Min" step="0.01">
                </div>
                <div class="filter-group">
                    <label>Max Amount</label>
                    <input type="number" name="amount_max" value="{{ request('amount_max') }}" class="form-input" placeholder="Max" step="0.01">
                </div>
                <div class="filter-group filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <div class="bulk-actions">
        <span class="bulk-label">
            <input type="checkbox" id="selectAll" onclick="toggleSelectAll()">
            <label for="selectAll">Select All</label>
        </span>
        <span class="bulk-divider">|</span>
        <button class="btn btn-sm btn-success" onclick="bulkAction('process')">
            <i class="fas fa-play"></i> Process Selected
        </button>
        <button class="btn btn-sm btn-primary" onclick="bulkAction('complete')">
            <i class="fas fa-check"></i> Complete Selected
        </button>
        <button class="btn btn-sm btn-danger" onclick="bulkAction('reject')">
            <i class="fas fa-times"></i> Reject Selected
        </button>
        <span class="bulk-info" id="selectedCount">0 selected</span>
    </div>

    <!-- Withdrawals Table -->
    <div class="card">
        <div class="card-body">
            @if($withdrawals->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 30px;">
                                    <input type="checkbox" onchange="toggleSelectAll()" id="selectAllCheckbox">
                                </th>
                                <th>ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Charge</th>
                                <th>Net Amount</th>
                                <th>Bank</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($withdrawals as $withdrawal)
                            <tr>
                                <td>
                                    <input type="checkbox" class="withdrawal-checkbox" value="{{ $withdrawal->id }}" onchange="updateSelectedCount()">
                                </td>
                                <td>
                                    <span class="wd-id">#{{ $withdrawal->id }}</span>
                                </td>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                            {{ $withdrawal->user->initials ?? strtoupper(substr($withdrawal->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $withdrawal->user->name ?? 'Unknown' }}</div>
                                            <div class="user-email">{{ $withdrawal->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="amount">₦{{ number_format($withdrawal->amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="charge">₦{{ number_format($withdrawal->charge, 2) }}</span>
                                </td>
                                <td>
                                    <span class="net-amount">₦{{ number_format($withdrawal->net_amount, 2) }}</span>
                                </td>
                                <td>
                                    <div class="bank-info">
                                        <div class="bank-name">{{ $withdrawal->bank_name }}</div>
                                        <div class="bank-account">{{ $withdrawal->account_number }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge {{ $withdrawal->status }}">
                                        {{ ucfirst($withdrawal->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="date-info">
                                        <div>{{ $withdrawal->created_at->format('d M Y') }}</div>
                                        <div class="time-ago">{{ $withdrawal->created_at->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($withdrawal->status == 'pending')
                                            <button onclick="processWithdrawal({{ $withdrawal->id }})" class="btn-icon process" title="Process">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        @endif
                                        @if($withdrawal->status == 'processing' || $withdrawal->status == 'pending')
                                            <button onclick="completeWithdrawal({{ $withdrawal->id }})" class="btn-icon complete" title="Complete">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                        @if($withdrawal->status != 'disbursed')
                                            <button onclick="rejectWithdrawal({{ $withdrawal->id }})" class="btn-icon reject" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                        <button onclick="deleteWithdrawal({{ $withdrawal->id }})" class="btn-icon delete" title="Delete">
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
                        Showing <strong>{{ $withdrawals->firstItem() ?? 0 }}</strong> to 
                        <strong>{{ $withdrawals->lastItem() ?? 0 }}</strong> of 
                        <strong>{{ $withdrawals->total() }}</strong> withdrawals
                    </div>
                    
                    <div class="pagination-controls">
                        @if($withdrawals->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $withdrawals->previousPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <div class="page-numbers">
                            @php
                                $currentPage = $withdrawals->currentPage();
                                $lastPage = $withdrawals->lastPage();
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
                                <a href="{{ $withdrawals->url(1) }}" class="page-link">1</a>
                                @if($start > 2)
                                    <span class="page-dots">...</span>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                @if($i == $currentPage)
                                    <span class="page-link active">{{ $i }}</span>
                                @else
                                    <a href="{{ $withdrawals->url($i) }}" class="page-link">{{ $i }}</a>
                                @endif
                            @endfor

                            @if($end < $lastPage)
                                @if($end < $lastPage - 1)
                                    <span class="page-dots">...</span>
                                @endif
                                <a href="{{ $withdrawals->url($lastPage) }}" class="page-link">{{ $lastPage }}</a>
                            @endif
                        </div>

                        @if($withdrawals->hasMorePages())
                            <a href="{{ $withdrawals->nextPageUrl() }}" class="page-btn">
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
                    <i class="fas fa-arrow-up"></i>
                    <h3>No Withdrawals Found</h3>
                    <p>Try adjusting your search or filters to find withdrawals.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal" id="rejectModal">
    <div class="modal-overlay" onclick="closeRejectModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Reject Withdrawal</h3>
            <button class="modal-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Reason for Rejection <span class="required">*</span></label>
                <textarea id="rejectReason" class="form-input" rows="4" placeholder="Enter reason for rejection..."></textarea>
            </div>
            <div class="form-group">
                <label>Withdrawal ID</label>
                <input type="text" id="rejectWidDisplay" class="form-input" readonly disabled>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeRejectModal()">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmReject()">
                <i class="fas fa-times"></i> Reject Withdrawal
            </button>
        </div>
    </div>
</div>

<style>
    /* ============================================
       WITHDRAWALS PAGE STYLES
       ============================================ */
    .withdrawals-page { padding: 16px; }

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
    .stat-icon.total { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.pending { background: #fff3cd; color: #f39c12; }
    .stat-icon.processing { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.completed { background: #d4edda; color: #27ae60; }
    .stat-icon.amount { background: #d4edda; color: #27ae60; }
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

    /* Status Filters */
    .status-filters {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .status-filter {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        background: #f8fafc;
        border: 1px solid #e8ecf1;
        color: #6b7280;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .status-filter:hover {
        background: #f0f2f6;
        border-color: #d1d5db;
    }
    .status-filter.active {
        background: #07245D;
        border-color: #07245D;
        color: #fff;
    }
    .status-filter .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .status-dot.pending { background: #f39c12; }
    .status-dot.processing { background: #17a2b8; }
    .status-dot.completed { background: #27ae60; }
    .status-dot.failed { background: #e74c3c; }
    .status-dot.all { background: #6b7280; }
    .status-filter .status-count {
        background: rgba(0,0,0,0.06);
        padding: 0 6px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-filter.active .status-count {
        background: rgba(255,255,255,0.2);
        color: #fff;
    }

    /* Filters */
    .filters-card {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 16px;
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

    /* Bulk Actions */
    .bulk-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 16px;
        border: 1px solid #e8ecf1;
        flex-wrap: wrap;
    }
    .bulk-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }
    .bulk-label input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #07245D;
        cursor: pointer;
    }
    .bulk-divider {
        color: #e8ecf1;
    }
    .bulk-info {
        font-size: 13px;
        color: #6b7280;
        margin-left: auto;
    }
    .btn-sm {
        padding: 4px 12px;
        font-size: 12px;
    }
    .btn-success {
        background: #27ae60;
        color: #fff;
    }
    .btn-success:hover {
        background: #1a8a4a;
    }
    .btn-danger {
        background: #e74c3c;
        color: #fff;
    }
    .btn-danger:hover {
        background: #c0392b;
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

    /* Checkbox */
    .table th input[type="checkbox"],
    .table td input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #07245D;
        cursor: pointer;
    }

    /* Withdrawal ID */
    .wd-id {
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

    /* Amounts */
    .amount {
        font-weight: 600;
        color: #e74c3c;
    }
    .charge {
        font-size: 12px;
        color: #f39c12;
    }
    .net-amount {
        font-weight: 700;
        color: #27ae60;
    }

    /* Bank Info */
    .bank-info .bank-name {
        font-weight: 500;
        color: #1a1a2e;
        font-size: 13px;
    }
    .bank-info .bank-account {
        font-size: 11px;
        color: #6b7280;
        font-family: monospace;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.processing { background: #d1ecf1; color: #17a2b8; }
    .status-badge.disbursed { background: #d4edda; color: #27ae60; }
    .status-badge.failed { background: #f8d7da; color: #e74c3c; }

    /* Date Info */
    .date-info div:first-child { font-size: 12px; color: #1a1a2e; }
    .time-ago { font-size: 11px; color: #6b7280; }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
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
    .btn-icon.process { background: #fff3cd; color: #f39c12; }
    .btn-icon.process:hover { background: #f39c12; color: #fff; }
    .btn-icon.complete { background: #d4edda; color: #27ae60; }
    .btn-icon.complete:hover { background: #27ae60; color: #fff; }
    .btn-icon.reject { background: #f8d7da; color: #e74c3c; }
    .btn-icon.reject:hover { background: #e74c3c; color: #fff; }
    .btn-icon.delete { background: #e8ecf1; color: #6b7280; }
    .btn-icon.delete:hover { background: #6b7280; color: #fff; }

    /* Pagination */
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
    }
    @media (max-width: 991px) {
        .filters-grid { grid-template-columns: 1fr 1fr; }
        .filter-actions { grid-column: span 2; }
        .custom-pagination-wrapper {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        .pagination-info { text-align: center; }
        .pagination-controls { flex-wrap: wrap; justify-content: center; }
    }
    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .filters-grid { grid-template-columns: 1fr; }
        .filter-actions { grid-column: span 1; }
        .status-filters { gap: 6px; }
        .status-filter { font-size: 12px; padding: 4px 10px; }
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }
        .page-actions {
            display: flex;
            flex-wrap: wrap;
        }
        .bulk-actions {
            flex-wrap: wrap;
            gap: 8px;
        }
        .bulk-info { margin-left: 0; width: 100%; }
        .page-numbers { gap: 2px; }
        .page-link { min-width: 32px; height: 32px; font-size: 12px; padding: 0 6px; }
        .page-btn { width: 32px; height: 32px; font-size: 12px; }
        .page-dots { min-width: 32px; height: 32px; font-size: 12px; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
        .stat-card { padding: 10px 12px; }
        .stat-value { font-size: 16px; }
        .stat-icon { width: 32px; height: 32px; font-size: 14px; }
        .modal-container { margin: 10px; }
        .table th, .table td { padding: 6px 8px; font-size: 12px; }
        .action-buttons { flex-wrap: wrap; }
        .pagination-per-page { font-size: 12px; }
        .pagination-per-page .per-page-select { font-size: 12px; padding: 2px 6px; }
        .custom-pagination-wrapper { gap: 8px; }
        .status-filter .status-count { display: none; }
    }
</style>

<script>
    let selectedWithdrawalId = null;
    let selectedAction = null;

    // ============================================
    // SELECT ALL / SELECTED COUNT
    // ============================================

    function toggleSelectAll() {
        const checked = document.getElementById('selectAllCheckbox').checked;
        document.querySelectorAll('.withdrawal-checkbox').forEach(cb => cb.checked = checked);
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const count = document.querySelectorAll('.withdrawal-checkbox:checked').length;
        document.getElementById('selectedCount').textContent = count + ' selected';
    }

    // ============================================
    // BULK ACTIONS
    // ============================================

    function bulkAction(action) {
        const selected = document.querySelectorAll('.withdrawal-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select at least one withdrawal.',
                confirmButtonColor: '#07245D'
            });
            return;
        }

        const ids = Array.from(selected).map(cb => cb.value);
        const actionLabels = {
            'process': 'process',
            'complete': 'complete',
            'reject': 'reject'
        };

        Swal.fire({
            title: 'Bulk Action',
            text: `Are you sure you want to ${actionLabels[action]} ${ids.length} withdrawal(s)?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: action === 'reject' ? '#e74c3c' : '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: `Yes, ${actionLabels[action]}`
        }).then((result) => {
            if (result.isConfirmed) {
                if (action === 'reject') {
                    // Show reject modal for bulk
                    selectedWithdrawalId = ids;
                    selectedAction = 'bulk_reject';
                    document.getElementById('rejectWidDisplay').value = ids.length + ' withdrawals selected';
                    document.getElementById('rejectModal').classList.add('active');
                    document.body.style.overflow = 'hidden';
                    return;
                }

                performBulkAction(action, ids);
            }
        });
    }

    function performBulkAction(action, ids) {
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait while we process the selected withdrawals.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        let data = {
            ids: ids,
            action: action
        };

        if (action === 'reject') {
            data.reason = document.getElementById('rejectReason').value || 'Bulk rejection';
        }

        fetch('/admin/withdrawals/bulk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Bulk Action Completed',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to process bulk action.',
                    confirmButtonColor: '#07245D'
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to process bulk action.',
                confirmButtonColor: '#07245D'
            });
        });
    }

    // ============================================
    // PROCESS WITHDRAWAL
    // ============================================

    function processWithdrawal(id) {
        Swal.fire({
            title: 'Process Withdrawal?',
            text: 'This will mark the withdrawal as processing.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Process'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/withdrawals/${id}/process`, {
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
                            title: 'Processed!',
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
                            text: data.message || 'Failed to process withdrawal.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to process withdrawal.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // COMPLETE WITHDRAWAL
    // ============================================

    function completeWithdrawal(id) {
        Swal.fire({
            title: 'Complete Withdrawal?',
            text: 'This will mark the withdrawal as disbursed.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#27ae60',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Complete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/withdrawals/${id}/complete`, {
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
                            title: 'Completed!',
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
                            text: data.message || 'Failed to complete withdrawal.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to complete withdrawal.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // REJECT WITHDRAWAL
    // ============================================

    function rejectWithdrawal(id) {
        selectedWithdrawalId = id;
        selectedAction = 'single_reject';
        document.getElementById('rejectWidDisplay').value = '#' + id;
        document.getElementById('rejectModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
        document.body.style.overflow = '';
        selectedWithdrawalId = null;
        selectedAction = null;
        document.getElementById('rejectReason').value = '';
    }

    function confirmReject() {
        const reason = document.getElementById('rejectReason').value.trim();

        if (selectedAction === 'bulk_reject') {
            const ids = selectedWithdrawalId;
            closeRejectModal();
            performBulkAction('reject', ids);
            return;
        }

        if (!reason) {
            Swal.fire({
                icon: 'warning',
                title: 'Reason Required',
                text: 'Please provide a reason for rejecting this withdrawal.',
                confirmButtonColor: '#07245D'
            });
            return;
        }

        Swal.fire({
            title: 'Reject Withdrawal?',
            text: 'This action cannot be undone. The funds will be refunded.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/withdrawals/${selectedWithdrawalId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ reason: reason })
                })
                .then(response => response.json())
                .then(data => {
                    closeRejectModal();
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Rejected!',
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
                            text: data.message || 'Failed to reject withdrawal.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    closeRejectModal();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to reject withdrawal.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // DELETE WITHDRAWAL
    // ============================================

    function deleteWithdrawal(id) {
        Swal.fire({
            title: 'Delete Withdrawal?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/withdrawals/${id}`, {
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
                            text: data.message || 'Failed to delete withdrawal.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete withdrawal.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // REFRESH DATA
    // ============================================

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

    // ============================================
    // AUTO-SUBMIT FILTER
    // ============================================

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