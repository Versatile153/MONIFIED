<!-- resources/views/admin/admins/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Admin Management')

@section('content')
<div class="admins-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Admin Management</h1>
            <p class="page-subtitle">Manage administrator accounts and permissions</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.admins.export', request()->all()) }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Export
            </a>
            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add Admin
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Admins</div>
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
            <div class="stat-icon super"><i class="fas fa-crown"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['super_admins']) }}</div>
                <div class="stat-label">Super Admins</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon admin"><i class="fas fa-user-tie"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['admins']) }}</div>
                <div class="stat-label">Admins</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon manager"><i class="fas fa-user-cog"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['managers']) }}</div>
                <div class="stat-label">Managers</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.admins.index') }}" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Search</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by name or email..." 
                               value="{{ request('search') }}" class="form-input">
                    </div>
                </div>
                <div class="filter-group">
                    <label>Role</label>
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="filter-group filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Admins Table -->
    <div class="card">
        <div class="card-body">
            @if($admins->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Admin</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($admins as $admin)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $admin->role == 'super_admin' ? '#F6613C' : ($admin->role == 'admin' ? '#07245D' : '#6b7280') }}">
                                            {{ $admin->initials ?? strtoupper(substr($admin->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $admin->name }}</div>
                                            <div class="user-id">ID: #{{ $admin->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div><i class="fas fa-envelope"></i> {{ $admin->email }}</div>
                                        <div><i class="fas fa-phone"></i> {{ $admin->phone ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge {{ $admin->role }}">
                                        {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $admin->is_active ? 'active' : 'inactive' }}">
                                        {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="date-info">
                                        @if($admin->last_login_at)
                                            <div>{{ $admin->last_login_at->diffForHumans() }}</div>
                                            <div class="time-ago">{{ $admin->last_login_at->format('d M Y, h:i A') }}</div>
                                        @else
                                            <div class="text-muted">Never</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.admins.show', $admin->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn-icon edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="toggleAdminStatus({{ $admin->id }})" class="btn-icon status" title="Toggle Status">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button onclick="deleteAdmin({{ $admin->id }})" class="btn-icon delete" title="Delete">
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
                    {{ $admins->links() }}
                    <div class="pagination-info">
                        Showing {{ $admins->firstItem() ?? 0 }} to {{ $admins->lastItem() ?? 0 }} of {{ $admins->total() }} admins
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>No Admins Found</h3>
                    <p>Try adjusting your search or filters to find admins.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* ============================================
       ADMINS PAGE STYLES
       ============================================ */
    .admins-page { padding: 0; }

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
        flex-wrap: wrap;
    }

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
    .stat-icon.super { background: #e8d5f5; color: #6c2bd9; }
    .stat-icon.admin { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.manager { background: #fff3cd; color: #f39c12; }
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
        grid-template-columns: 1fr 1fr 1fr auto;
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

    /* Role Badge */
    .role-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .role-badge.super_admin { background: #e8d5f5; color: #6c2bd9; }
    .role-badge.admin { background: #d1ecf1; color: #17a2b8; }
    .role-badge.manager { background: #fff3cd; color: #f39c12; }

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

    /* Date Info */
    .date-info div:first-child {
        font-size: 12px;
        color: #1a1a2e;
    }
    .time-ago {
        font-size: 11px;
        color: #6b7280;
    }
    .text-muted { color: #6b7280; }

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
        .table th, .table td {
            padding: 6px 8px;
            font-size: 12px;
        }
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<script>
    // ============================================
    // TOGGLE ADMIN STATUS
    // ============================================
    function toggleAdminStatus(adminId) {
        Swal.fire({
            title: 'Toggle Admin Status?',
            text: 'This will change the admin\'s status to the next available status.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Toggle'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/admins/${adminId}/status`, {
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
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to update admin status.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update admin status.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // DELETE ADMIN
    // ============================================
    function deleteAdmin(adminId) {
        Swal.fire({
            title: 'Delete Admin?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/admins/${adminId}`, {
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
                            text: data.message || 'Failed to delete admin.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete admin.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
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