<!-- resources/views/admin/investments/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Investments Management')

@section('content')
<div class="investments-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Investments Management</h1>
            <p class="page-subtitle">Manage all user investments on the platform</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.investments.export') }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Export CSV
            </a>
            <button class="btn btn-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-chart-line"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Investments</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon active"><i class="fas fa-play-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['active']) }}</div>
                <div class="stat-label">Active</div>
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
            <div class="stat-icon invested"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_invested'], 2) }}</div>
                <div class="stat-label">Total Invested</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon earned"><i class="fas fa-coins"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_earned'], 2) }}</div>
                <div class="stat-label">Total Earned</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.investments.index') }}" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Search</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by user name or email..." 
                               value="{{ request('search') }}" class="form-input">
                    </div>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Package</label>
                    <select name="package_id" class="form-select">
                        <option value="">All Packages</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}" {{ request('package_id') == $package->id ? 'selected' : '' }}>
                                {{ $package->name }}
                            </option>
                        @endforeach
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
                    <a href="{{ route('admin.investments.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Investments Table -->
    <div class="card">
        <div class="card-body">
            @if($investments->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Investment</th>
                                <th>User</th>
                                <th>Package</th>
                                <th>Amount</th>
                                <th>Daily Return</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($investments as $investment)
                            <tr>
                                <td>
                                    <div class="investment-cell">
                                        <div class="inv-id">#{{ $investment->id }}</div>
                                        <div class="inv-date">{{ $investment->created_at->format('d M Y') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                            {{ $investment->user->initials ?? strtoupper(substr($investment->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $investment->user->name ?? 'Unknown' }}</div>
                                            <div class="user-email">{{ $investment->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="package-info">
                                        <div class="pkg-name">{{ $investment->package->name ?? 'N/A' }}</div>
                                        <div class="pkg-duration">{{ $investment->duration_days }} days</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="amount-info">
                                        <div class="amount">₦{{ number_format($investment->amount_invested, 2) }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="daily-return">
                                        ₦{{ number_format($investment->daily_return, 2) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="progress-cell">
                                        <div class="progress-text">
                                            {{ $investment->days_elapsed ?? 0 }}/{{ $investment->duration_days }} days
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: {{ $investment->days_elapsed && $investment->duration_days ? ($investment->days_elapsed / $investment->duration_days) * 100 : 0 }}%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge {{ $investment->status }}">
                                        {{ ucfirst($investment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.investments.show', $investment->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="updateStatus({{ $investment->id }})" class="btn-icon status" title="Update Status">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button onclick="deleteInvestment({{ $investment->id }})" class="btn-icon delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $investments->links() }}
                    <div class="pagination-info">
                        Showing {{ $investments->firstItem() ?? 0 }} to {{ $investments->lastItem() ?? 0 }} of {{ $investments->total() }} investments
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-chart-line"></i>
                    <h3>No Investments Found</h3>
                    <p>Try adjusting your search or filters to find investments.</p>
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
            <h3>Update Investment Status</h3>
            <button class="modal-close" onclick="closeStatusModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Select Status <span class="required">*</span></label>
                <select id="statusSelect" class="form-select">
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
            <div class="form-group">
                <label>Investment ID</label>
                <input type="text" id="investmentIdDisplay" class="form-input" readonly disabled>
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
       INVESTMENTS PAGE STYLES
       ============================================ */
    .investments-page { padding: 16px; }

    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 14px;
        margin-bottom: 20px;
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
    .stat-icon.active { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.completed { background: #d4edda; color: #27ae60; }
    .stat-icon.pending { background: #fff3cd; color: #f39c12; }
    .stat-icon.invested { background: #e8d5f5; color: #6c2bd9; }
    .stat-icon.earned { background: #d4edda; color: #27ae60; }
    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #07245D;
    }
    .stat-label {
        font-size: 11px;
        color: #6b7280;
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
    .table-responsive {
        overflow-x: auto;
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
    .table tbody tr:hover {
        background: #f8fafc;
    }

    /* Investment Cell */
    .investment-cell .inv-id {
        font-weight: 600;
        color: #07245D;
        font-size: 13px;
    }
    .investment-cell .inv-date {
        font-size: 11px;
        color: #6b7280;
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

    /* Package Info */
    .package-info .pkg-name {
        font-weight: 500;
        color: #1a1a2e;
        font-size: 13px;
    }
    .package-info .pkg-duration {
        font-size: 11px;
        color: #6b7280;
    }

    /* Amount Info */
    .amount-info .amount {
        font-weight: 600;
        color: #07245D;
    }

    /* Daily Return */
    .daily-return {
        font-weight: 600;
        color: #27ae60;
    }

    /* Progress Cell */
    .progress-cell {
        min-width: 100px;
    }
    .progress-text {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 4px;
    }
    .progress-bar {
        width: 100%;
        height: 4px;
        background: #e8ecf1;
        border-radius: 4px;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: #F6613C;
        border-radius: 4px;
        transition: width 0.5s ease;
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
    .status-badge.active { background: #d4edda; color: #27ae60; }
    .status-badge.completed { background: #d1ecf1; color: #17a2b8; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.expired { background: #f8d7da; color: #e74c3c; }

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

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #e8ecf1;
        flex-wrap: wrap;
        gap: 12px;
    }
    .pagination-info {
        font-size: 13px;
        color: #6b7280;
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
    .modal.active {
        display: flex;
    }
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
    .modal-body .form-group .required {
        color: #e74c3c;
    }
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e8ecf1;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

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
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 991px) {
        .filters-grid {
            grid-template-columns: 1fr 1fr;
        }
        .filter-actions {
            grid-column: span 2;
        }
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .filters-grid {
            grid-template-columns: 1fr;
        }
        .filter-actions {
            grid-column: span 1;
        }
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }
        .page-actions {
            display: flex;
            flex-wrap: wrap;
        }
        .pagination-wrapper {
            flex-direction: column;
            align-items: center;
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
        .modal-container {
            margin: 10px;
        }
        .table th, .table td {
            padding: 6px 8px;
            font-size: 12px;
        }
    }
</style>

<script>
    let selectedInvestmentId = null;

    // ============================================
    // STATUS MODAL FUNCTIONS
    // ============================================

    function updateStatus(investmentId) {
        selectedInvestmentId = investmentId;
        document.getElementById('investmentIdDisplay').value = '#' + investmentId;
        document.getElementById('statusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.body.style.overflow = '';
        selectedInvestmentId = null;
    }

    function confirmStatusUpdate() {
        const status = document.getElementById('statusSelect').value;

        if (!selectedInvestmentId) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No investment selected.',
                confirmButtonColor: '#07245D'
            });
            return;
        }

        Swal.fire({
            title: 'Update Status?',
            text: 'Are you sure you want to change this investment\'s status?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Update'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/investments/${selectedInvestmentId}/status`, {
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

    // ============================================
    // DELETE INVESTMENT
    // ============================================

    function deleteInvestment(investmentId) {
        Swal.fire({
            title: 'Delete Investment?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/investments/${investmentId}`, {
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
                            text: data.message || 'Failed to delete investment.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete investment.',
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