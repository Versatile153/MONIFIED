<!-- resources/views/admin/packages/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Investment Packages')

@section('content')
<div class="packages-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Investment Packages</h1>
            <p class="page-subtitle">Manage investment packages and their settings</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.packages.export', request()->all()) }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Export
            </a>
            <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Package
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-box"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Packages</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon active"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['active']) }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon inactive"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['inactive']) }}</div>
                <div class="stat-label">Inactive</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon price"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-info">
                <div class="stat-value">₦{{ number_format($stats['min_price'], 0) }} - ₦{{ number_format($stats['max_price'], 0) }}</div>
                <div class="stat-label">Price Range</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.packages.index') }}" id="filterForm">
            <div class="filters-grid">
                <div class="filter-group">
                    <label>Search</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by name..." 
                               value="{{ request('search') }}" class="form-input">
                    </div>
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
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Packages Table -->
    <div class="card">
        <div class="card-body">
            @if($packages->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Package</th>
                                <th>Price</th>
                                <th>Daily Return</th>
                                <th>Total Return</th>
                                <th>Duration</th>
                                <th>ROI</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($packages as $package)
                            <tr>
                                <td>
                                    <div class="package-cell">
                                        <div class="package-name">{{ $package->name }}</div>
                                        <div class="package-slug">{{ $package->slug }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="price">₦{{ number_format($package->price, 0) }}</span>
                                </td>
                                <td>
                                    <span class="daily-return">₦{{ number_format($package->daily_return, 0) }}</span>
                                </td>
                                <td>
                                    <span class="total-return">₦{{ number_format($package->total_return, 0) }}</span>
                                </td>
                                <td>
                                    <span class="duration">{{ $package->duration_days }} days</span>
                                </td>
                                <td>
                                    <span class="roi {{ $package->return_percentage >= 100 ? 'high' : ($package->return_percentage >= 50 ? 'medium' : 'low') }}">
                                        {{ $package->return_percentage }}%
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.packages.show', $package->id) }}" class="btn-icon view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn-icon edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="togglePackageStatus({{ $package->id }})" class="btn-icon status" title="Toggle Status">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button onclick="duplicatePackage({{ $package->id }})" class="btn-icon duplicate" title="Duplicate">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <button onclick="deletePackage({{ $package->id }})" class="btn-icon delete" title="Delete">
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
                    {{ $packages->links() }}
                    <div class="pagination-info">
                        Showing {{ $packages->firstItem() ?? 0 }} to {{ $packages->lastItem() ?? 0 }} of {{ $packages->total() }} packages
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-box"></i>
                    <h3>No Packages Found</h3>
                    <p>Create your first investment package to get started.</p>
                    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary" style="margin-top: 12px;">
                        <i class="fas fa-plus"></i> Create Package
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* ============================================
       PACKAGES PAGE STYLES
       ============================================ */
    .packages-page { padding: 0; }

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
        grid-template-columns: repeat(4, 1fr);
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
    .stat-icon.price { background: #e8d5f5; color: #6c2bd9; }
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
        grid-template-columns: 1fr 1fr auto;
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

    /* Package Cell */
    .package-cell .package-name {
        font-weight: 600;
        color: #07245D;
        font-size: 13px;
    }
    .package-cell .package-slug {
        font-size: 11px;
        color: #6b7280;
    }

    /* Prices */
    .price { font-weight: 600; color: #07245D; }
    .daily-return { font-weight: 600; color: #27ae60; }
    .total-return { font-weight: 600; color: #17a2b8; }
    .duration { color: #6b7280; }

    /* ROI */
    .roi {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .roi.high { background: #d4edda; color: #27ae60; }
    .roi.medium { background: #fff3cd; color: #f39c12; }
    .roi.low { background: #f8d7da; color: #e74c3c; }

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
    .btn-icon.duplicate { background: #e8d5f5; color: #6c2bd9; }
    .btn-icon.duplicate:hover { background: #6c2bd9; color: #fff; }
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
    @media (max-width: 991px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .filters-grid {
            grid-template-columns: 1fr 1fr;
        }
        .filter-actions {
            grid-column: span 2;
        }
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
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
    // TOGGLE PACKAGE STATUS
    // ============================================
    function togglePackageStatus(packageId) {
        Swal.fire({
            title: 'Toggle Package Status?',
            text: 'This will change the package\'s status.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Toggle'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/packages/${packageId}/status`, {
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
    // DUPLICATE PACKAGE
    // ============================================
    function duplicatePackage(packageId) {
        Swal.fire({
            title: 'Duplicate Package?',
            text: 'This will create a copy of this package.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Duplicate'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/packages/${packageId}/duplicate`, {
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
                            title: 'Duplicated!',
                            text: 'Package duplicated successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to duplicate package.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to duplicate package.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }

    // ============================================
    // DELETE PACKAGE
    // ============================================
    function deletePackage(packageId) {
        Swal.fire({
            title: 'Delete Package?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/packages/${packageId}`, {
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
                            text: data.message || 'Failed to delete package.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete package.',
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