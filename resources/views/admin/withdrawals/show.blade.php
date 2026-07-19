<!-- resources/views/admin/withdrawals/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Withdrawal Details - #' . $withdrawal->id)

@section('content')
<div class="withdrawal-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.withdrawals.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Withdrawals
            </a>
            <h1 class="page-title">Withdrawal Details</h1>
            <p class="page-subtitle">View withdrawal request information</p>
        </div>
        <div class="page-actions">
            @if($withdrawal->status == 'pending')
                <button onclick="processWithdrawal({{ $withdrawal->id }})" class="btn btn-outline">
                    <i class="fas fa-play"></i> Process
                </button>
            @endif
            @if($withdrawal->status == 'processing' || $withdrawal->status == 'pending')
                <button onclick="completeWithdrawal({{ $withdrawal->id }})" class="btn btn-success">
                    <i class="fas fa-check"></i> Complete
                </button>
            @endif
            @if($withdrawal->status != 'disbursed')
                <button onclick="rejectWithdrawal({{ $withdrawal->id }})" class="btn btn-danger">
                    <i class="fas fa-times"></i> Reject
                </button>
            @endif
            <button onclick="deleteWithdrawal({{ $withdrawal->id }})" class="btn btn-danger" style="background: #6b7280;">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Withdrawal Details Card -->
    <div class="details-card">
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Withdrawal ID</span>
                <span class="detail-value">#{{ $withdrawal->id }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="status-badge {{ $withdrawal->status }}">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Amount</span>
                <span class="detail-value amount">₦{{ number_format($withdrawal->amount, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Charge (15%)</span>
                <span class="detail-value charge">₦{{ number_format($withdrawal->charge, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Net Amount</span>
                <span class="detail-value net">₦{{ number_format($withdrawal->net_amount, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Bank</span>
                <span class="detail-value">{{ $withdrawal->bank_name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Account Number</span>
                <span class="detail-value">{{ $withdrawal->account_number }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Account Name</span>
                <span class="detail-value">{{ $withdrawal->account_name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Requested Date</span>
                <span class="detail-value">{{ $withdrawal->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Processed Date</span>
                <span class="detail-value">{{ $withdrawal->processed_at ? $withdrawal->processed_at->format('d M Y, h:i A') : 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Completed Date</span>
                <span class="detail-value">{{ $withdrawal->completed_at ? $withdrawal->completed_at->format('d M Y, h:i A') : 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Admin Notes</span>
                <span class="detail-value">{{ $withdrawal->admin_notes ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user"></i> User Information</h3>
                </div>
                <div class="card-body">
                    <div class="user-info">
                        <div class="user-avatar-lg" style="background: #07245D;">
                            {{ $withdrawal->user->initials ?? strtoupper(substr($withdrawal->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="user-details">
                            <div class="user-name-lg">{{ $withdrawal->user->name ?? 'Unknown' }}</div>
                            <div class="user-email-lg">{{ $withdrawal->user->email ?? '' }}</div>
                            <div class="user-phone-lg"><i class="fas fa-phone"></i> {{ $withdrawal->user->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="user-actions">
                        <a href="{{ route('admin.users.show', $withdrawal->user_id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View User
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle"></i> Withdrawal Summary</h3>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Requested Amount</span>
                            <span class="summary-value">₦{{ number_format($withdrawal->amount, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Processing Fee</span>
                            <span class="summary-value">₦{{ number_format($withdrawal->charge, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Net Payout</span>
                            <span class="summary-value net">₦{{ number_format($withdrawal->net_amount, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Status</span>
                            <span class="summary-value">
                                <span class="status-badge {{ $withdrawal->status }}">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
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
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeRejectModal()">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmReject({{ $withdrawal->id }})">
                <i class="fas fa-times"></i> Reject Withdrawal
            </button>
        </div>
    </div>
</div>

<style>
    .withdrawal-details-page { padding: 16px; }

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

    /* Details Card */
    .details-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
    }
    .details-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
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
        font-weight: 600;
        color: #1a1a2e;
    }
    .detail-value.amount { color: #e74c3c; }
    .detail-value.charge { color: #f39c12; }
    .detail-value.net { color: #27ae60; }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.processing { background: #d1ecf1; color: #17a2b8; }
    .status-badge.disbursed { background: #d4edda; color: #27ae60; }
    .status-badge.failed { background: #f8d7da; color: #e74c3c; }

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
    .card-body { padding: 16px 20px; }

    /* User Info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(7,36,93,0.06);
        margin-bottom: 12px;
    }
    .user-avatar-lg {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .user-name-lg {
        font-size: 16px;
        font-weight: 700;
        color: #07245D;
    }
    .user-email-lg {
        font-size: 13px;
        color: #6b7280;
    }
    .user-phone-lg {
        font-size: 13px;
        color: #6b7280;
    }
    .user-phone-lg i { margin-right: 4px; }

    /* Summary Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .summary-item {
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 8px;
    }
    .summary-label {
        font-size: 11px;
        color: #6b7280;
        display: block;
    }
    .summary-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }
    .summary-value.net { color: #27ae60; }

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
    .btn-primary.btn-sm { padding: 6px 12px; font-size: 12px; }
    .btn-outline {
        background: transparent;
        color: #07245D;
        border: 2px solid #07245D;
    }
    .btn-outline:hover {
        background: #07245D;
        color: #fff;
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

    /* Responsive */
    @media (max-width: 1200px) {
        .details-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 991px) {
        .row {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .details-grid {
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
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 480px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
        .details-card {
            padding: 16px;
        }
        .user-info {
            flex-direction: column;
            text-align: center;
        }
        .modal-container {
            margin: 10px;
        }
    }
</style>

<script>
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
        document.getElementById('rejectModal').classList.add('active');
        document.body.style.overflow = 'hidden';
        window.currentRejectId = id;
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
        document.body.style.overflow = '';
        document.getElementById('rejectReason').value = '';
    }

    function confirmReject(id) {
        const reason = document.getElementById('rejectReason').value.trim();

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
                fetch(`/admin/withdrawals/${id}/reject`, {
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
                            window.location.href = '{{ route("admin.withdrawals.index") }}';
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
</script>
@endsection