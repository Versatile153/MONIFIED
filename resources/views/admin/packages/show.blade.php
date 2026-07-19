<!-- resources/views/admin/packages/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Package Details - ' . $package->name)

@section('content')
<div class="package-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.packages.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Packages
            </a>
            <h1 class="page-title">{{ $package->name }}</h1>
            <p class="page-subtitle">View investment package details and statistics</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Package
            </a>
            <button onclick="togglePackageStatus({{ $package->id }})" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Toggle Status
            </button>
            <button onclick="deletePackage({{ $package->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Package Overview -->
    <div class="overview-grid">
        <div class="overview-card">
            <div class="overview-icon price"><i class="fas fa-money-bill-wave"></i></div>
            <div class="overview-info">
                <div class="overview-value">₦{{ number_format($package->price, 2) }}</div>
                <div class="overview-label">Price</div>
            </div>
        </div>
        <div class="overview-card">
            <div class="overview-icon daily"><i class="fas fa-coins"></i></div>
            <div class="overview-info">
                <div class="overview-value">₦{{ number_format($package->daily_return, 2) }}</div>
                <div class="overview-label">Daily Return</div>
            </div>
        </div>
        <div class="overview-card">
            <div class="overview-icon duration"><i class="fas fa-calendar-alt"></i></div>
            <div class="overview-info">
                <div class="overview-value">{{ $package->duration_days }} days</div>
                <div class="overview-label">Duration</div>
            </div>
        </div>
        <div class="overview-card">
            <div class="overview-icon total"><i class="fas fa-chart-line"></i></div>
            <div class="overview-info">
                <div class="overview-value">₦{{ number_format($package->total_return, 2) }}</div>
                <div class="overview-label">Total Return</div>
            </div>
        </div>
        <div class="overview-card">
            <div class="overview-icon roi"><i class="fas fa-percent"></i></div>
            <div class="overview-info">
                <div class="overview-value">{{ $package->return_percentage }}%</div>
                <div class="overview-label">ROI</div>
            </div>
        </div>
        <div class="overview-card">
            <div class="overview-icon status"><i class="fas fa-circle"></i></div>
            <div class="overview-info">
                <div class="overview-value">
                    <span class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="overview-label">Status</div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-number">{{ number_format($totalInvestors ?? 0) }}</div>
            <div class="stat-label">Total Investors</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">₦{{ number_format($totalInvested ?? 0, 2) }}</div>
            <div class="stat-label">Total Invested</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">₦{{ number_format($totalEarned ?? 0, 2) }}</div>
            <div class="stat-label">Total Earned</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $package->investments()->count() }}</div>
            <div class="stat-label">Total Investments</div>
        </div>
    </div>

    <!-- Package Details -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> Package Details</h3>
        </div>
        <div class="card-body">
            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Package Name</span>
                    <span class="detail-value">{{ $package->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Slug</span>
                    <span class="detail-value">{{ $package->slug }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Price</span>
                    <span class="detail-value">₦{{ number_format($package->price, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Daily Return</span>
                    <span class="detail-value">₦{{ number_format($package->daily_return, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value">{{ $package->duration_days }} days</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total Return</span>
                    <span class="detail-value">₦{{ number_format($package->total_return, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">ROI</span>
                    <span class="detail-value">{{ $package->return_percentage }}%</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Minimum Deposit</span>
                    <span class="detail-value">₦{{ number_format($package->min_deposit ?? $package->price, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Minimum Withdrawal</span>
                    <span class="detail-value">₦{{ number_format($package->min_withdrawal ?? 1000, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Withdrawal Charge</span>
                    <span class="detail-value">{{ $package->withdrawal_charge ?? 15 }}%</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Welcome Bonus</span>
                    <span class="detail-value">₦{{ number_format($package->welcome_bonus ?? 0, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Sort Order</span>
                    <span class="detail-value">{{ $package->sort_order }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">
                        <span class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                            {{ $package->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Created</span>
                    <span class="detail-value">{{ $package->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Last Updated</span>
                    <span class="detail-value">{{ $package->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Investments -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-line"></i> Recent Investments</h3>
            <a href="#" class="card-link">View All</a>
        </div>
        <div class="card-body">
            @if(isset($investments) && $investments->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($investments as $investment)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: {{ $loop->iteration % 2 == 0 ? '#F6613C' : '#07245D' }}">
                                            {{ $investment->user->initials ?? 'U' }}
                                        </div>
                                        <span>{{ $investment->user->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td>₦{{ number_format($investment->amount_invested, 2) }}</td>
                                <td>
                                    <span class="status-badge {{ $investment->status }}">
                                        {{ ucfirst($investment->status) }}
                                    </span>
                                </td>
                                <td>{{ $investment->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state small">
                    <i class="fas fa-chart-line"></i>
                    <p>No investments yet for this package</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .package-details-page { padding: 0; }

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
    .back-link:hover { color: #07245D; }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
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

    /* Overview Grid */
    .overview-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .overview-card {
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
    }
    .overview-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .overview-icon.price { background: #d4edda; color: #27ae60; }
    .overview-icon.daily { background: #d1ecf1; color: #17a2b8; }
    .overview-icon.duration { background: #fff3cd; color: #f39c12; }
    .overview-icon.total { background: #e8d5f5; color: #6c2bd9; }
    .overview-icon.roi { background: #d4edda; color: #27ae60; }
    .overview-icon.status { background: #f8f7fa; color: #6b7280; }
    .overview-value {
        font-size: 18px;
        font-weight: 700;
        color: #07245D;
    }
    .overview-label {
        font-size: 11px;
        color: #6b7280;
    }

    /* Stats Row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 16px 20px;
        text-align: center;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
    }
    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: #07245D;
    }
    .stat-label {
        font-size: 12px;
        color: #6b7280;
        margin-top: 2px;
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
    .card-link {
        font-size: 13px;
        color: #F6613C;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .card-link:hover {
        color: #07245D;
    }
    .card-body { padding: 16px 20px; }

    /* Details Grid */
    .details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 8px;
    }
    .detail-label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .detail-value {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a2e;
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
    .status-badge.completed { background: #d1ecf1; color: #17a2b8; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }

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

    .user-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .user-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        flex-shrink: 0;
    }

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
        .overview-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 991px) {
        .details-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        .overview-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .stats-row {
            grid-template-columns: 1fr 1fr;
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
        .details-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 480px) {
        .overview-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .overview-card {
            padding: 12px;
        }
        .overview-value {
            font-size: 16px;
        }
        .stats-row {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-number {
            font-size: 20px;
        }
    }
</style>

<script>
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
                            window.location.href = '{{ route("admin.packages.index") }}';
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
</script>
@endsection