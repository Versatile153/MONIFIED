<!-- resources/views/admin/users/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Users Management')

@section('content')
<div class="users-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Users Management</h1>
            <p class="page-subtitle">Manage all registered users on the platform</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.export') }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Export CSV
            </a>
            <button class="btn btn-primary" onclick="openAddUserModal()">
                <i class="fas fa-user-plus"></i> Add User
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon active"><i class="fas fa-user-check"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['active']) }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon inactive"><i class="fas fa-user-slash"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['inactive']) }}</div>
                <div class="stat-label">Inactive</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon suspended"><i class="fas fa-user-lock"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['suspended']) }}</div>
                <div class="stat-label">Suspended</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon new"><i class="fas fa-user-plus"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['new_today']) }}</div>
                <div class="stat-label">New Today</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon invested"><i class="fas fa-chart-line"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['total_invested'], 2) }}</div>
                <div class="stat-label">Total Invested</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.users.index') }}" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Search</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by name, email, phone..." 
                               value="{{ request('search') }}" class="form-input">
                    </div>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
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
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Balance</th>
                                <th>Earnings</th>
                                <th>Referrals</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                            {{ $user->initials ?? strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $user->name }}</div>
                                            <div class="user-id">ID: #{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div><i class="fas fa-envelope"></i> {{ $user->email }}</div>
                                        <div><i class="fas fa-phone"></i> {{ $user->phone ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge {{ $user->status }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="amount">₦{{ number_format($user->wallet_balance, 2) }}</span>
                                </td>
                                <td>
                                    <span class="amount">₦{{ number_format($user->total_earnings, 2) }}</span>
                                </td>
                                <td>
                                    <span class="referral-count">{{ $user->referrals()->count() }}</span>
                                </td>
                                <td>
                                    <div class="date-info">
                                        <div>{{ $user->created_at->format('d M Y') }}</div>
                                        <div class="time-ago">{{ $user->created_at->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-icon edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="toggleUserStatus({{ $user->id }})" class="btn-icon status" title="Toggle Status">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button onclick="deleteUser({{ $user->id }})" class="btn-icon delete" title="Delete">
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
                    {{ $users->links() }}
                    <div class="pagination-info">
                        Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>No Users Found</h3>
                    <p>Try adjusting your search or filters to find users.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal" id="addUserModal">
    <div class="modal-overlay" onclick="closeAddUserModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Add New User</h3>
            <button class="modal-close" onclick="closeAddUserModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" id="addUserForm">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
                </div>
                <div class="form-group">
                    <label>Phone Number <span class="required">*</span></label>
                    <input type="tel" name="phone" class="form-input" placeholder="08012345678" required>
                </div>
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-input" placeholder="Min 8 characters" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirm Password <span class="required">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm password" required>
                </div>
                <div class="form-group">
                    <label>Referral Code (Optional)</label>
                    <input type="text" name="referral_code" class="form-input" placeholder="Enter referral code">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeAddUserModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* ============================================
       USERS PAGE STYLES
       ============================================ */
    .users-page { padding: 16px; }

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
    .stat-icon.inactive { background: #f8d7da; color: #e74c3c; }
    .stat-icon.suspended { background: #fff3cd; color: #f39c12; }
    .stat-icon.new { background: #e8d5f5; color: #6c2bd9; }
    .stat-icon.invested { background: #d4edda; color: #27ae60; }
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
    }
    .user-id {
        font-size: 11px;
        color: #6b7280;
    }

    /* Contact Info */
    .contact-info div {
        font-size: 12px;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .contact-info i {
        width: 16px;
        font-size: 12px;
        color: #07245D;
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
    .status-badge.inactive { background: #f8d7da; color: #e74c3c; }
    .status-badge.suspended { background: #fff3cd; color: #f39c12; }

    /* Amount */
    .amount {
        font-weight: 600;
        color: #07245D;
    }

    /* Referral Count */
    .referral-count {
        display: inline-block;
        padding: 2px 8px;
        background: #d1ecf1;
        color: #17a2b8;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Date Info */
    .date-info div:first-child {
        font-size: 12px;
        color: #1a1a2e;
    }
    .time-ago {
        font-size: 11px;
        color: #6b7280;
    }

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
    .btn-icon.edit { background: #fff3cd; color: #f39c12; }
    .btn-icon.edit:hover { background: #f39c12; color: #fff; }
    .btn-icon.status { background: #d4edda; color: #27ae60; }
    .btn-icon.status:hover { background: #27ae60; color: #fff; }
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
        max-width: 520px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 25px 70px rgba(0,0,0,0.15);
    }
    .modal-header {
        padding: 16px 24px;
        border-bottom: 1px solid #e8ecf1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 1;
        border-radius: 16px 16px 0 0;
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
    .modal-close:hover {
        color: #e74c3c;
    }
    .modal-body {
        padding: 24px;
    }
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
        .table th, .table td {
            padding: 6px 8px;
            font-size: 12px;
        }
        .action-buttons {
            flex-wrap: wrap;
        }
        .pagination-wrapper {
            flex-direction: column;
            align-items: center;
        }
        .modal-container {
            margin: 10px;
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
        .page-header {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
        .page-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .modal-body {
            padding: 16px;
        }
    }
</style>

<script>
    // ============================================
    // USER MANAGEMENT FUNCTIONS
    // ============================================

    // Add User Modal
    function openAddUserModal() {
        document.getElementById('addUserModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').classList.remove('active');
        document.body.style.overflow = '';
    }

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
                            window.location.reload();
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

    // Auto-submit filter on change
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