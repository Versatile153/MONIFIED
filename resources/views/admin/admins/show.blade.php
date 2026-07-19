<!-- resources/views/admin/admins/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Admin Details - ' . $admin->name)

@section('content')
<div class="admin-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.admins.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Admins
            </a>
            <h1 class="page-title">Admin Details</h1>
            <p class="page-subtitle">View administrator information</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Admin
            </a>
            <button onclick="toggleAdminStatus({{ $admin->id }})" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Toggle Status
            </button>
            <button onclick="deleteAdmin({{ $admin->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Admin Profile Card -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar" style="background: {{ $admin->role == 'super_admin' ? '#F6613C' : ($admin->role == 'admin' ? '#07245D' : '#6b7280') }}">
                {{ $admin->initials ?? strtoupper(substr($admin->name, 0, 2)) }}
            </div>
            <div class="profile-info">
                <div class="profile-name">{{ $admin->name }}</div>
                <div class="profile-email">{{ $admin->email }}</div>
                <div class="profile-meta">
                    <span><i class="fas fa-phone"></i> {{ $admin->phone ?? 'N/A' }}</span>
                    <span><i class="fas fa-user-tag"></i> ID: #{{ $admin->id }}</span>
                    <span><i class="fas fa-calendar-alt"></i> Joined: {{ $admin->created_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
            <div class="profile-status">
                <span class="role-badge {{ $admin->role }}">
                    {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                </span>
                <span class="status-badge {{ $admin->is_active ? 'active' : 'inactive' }}">
                    {{ $admin->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon role"><i class="fas fa-user-tag"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ ucfirst(str_replace('_', ' ', $admin->role)) }}</div>
                <div class="stat-label">Role</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon status"><i class="fas fa-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $admin->is_active ? 'Active' : 'Inactive' }}</div>
                <div class="stat-label">Status</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon login"><i class="fas fa-sign-in-alt"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : 'Never' }}</div>
                <div class="stat-label">Last Login</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon ip"><i class="fas fa-map-marker-alt"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $admin->last_login_ip ?? 'N/A' }}</div>
                <div class="stat-label">IP Address</div>
            </div>
        </div>
    </div>

    <!-- Admin Details -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> Account Information</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value">{{ $admin->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email Address</span>
                    <span class="info-value">{{ $admin->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone Number</span>
                    <span class="info-value">{{ $admin->phone ?? 'Not provided' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="info-value">
                        <span class="role-badge {{ $admin->role }}">
                            {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge {{ $admin->is_active ? 'active' : 'inactive' }}">
                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Joined Date</span>
                    <span class="info-value">{{ $admin->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Login</span>
                    <span class="info-value">{{ $admin->last_login_at ? $admin->last_login_at->format('d M Y, h:i A') : 'Never' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last IP</span>
                    <span class="info-value">{{ $admin->last_login_ip ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Log (Optional) -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history"></i> Recent Activity</h3>
        </div>
        <div class="card-body">
            @if(isset($activities) && $activities->count() > 0)
                @foreach($activities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-{{ $activity->icon ?? 'clock' }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ $activity->description }}</div>
                            <div class="activity-meta">
                                <span>{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state small">
                    <i class="fas fa-history"></i>
                    <p>No activity records found</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .admin-details-page { padding: 0; }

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
    .profile-status {
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: flex-end;
        margin-left: auto;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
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
    .stat-icon.role { background: #e8d5f5; color: #6c2bd9; }
    .stat-icon.status { background: #d4edda; color: #27ae60; }
    .stat-icon.login { background: #d1ecf1; color: #17a2b8; }
    .stat-icon.ip { background: #fff3cd; color: #f39c12; }
    .stat-value {
        font-size: 18px;
        font-weight: 700;
        color: #07245D;
    }
    .stat-label {
        font-size: 11px;
        color: #6b7280;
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

    /* Activity Items */
    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(7,36,93,0.04);
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(7,36,93,0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #07245D;
        flex-shrink: 0;
    }
    .activity-content { flex: 1; }
    .activity-title {
        font-size: 13px;
        font-weight: 500;
        color: #1a1a2e;
    }
    .activity-meta {
        font-size: 11px;
        color: #6b7280;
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
    @media (max-width: 991px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        .profile-status {
            margin-left: 0;
            align-items: center;
        }
        .profile-meta {
            justify-content: center;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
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
    }
    @media (max-width: 480px) {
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
        .stats-grid {
            grid-template-columns: 1fr 1fr;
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
                            window.location.href = '{{ route("admin.admins.index") }}';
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
</script>
@endsection