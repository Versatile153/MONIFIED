<!-- resources/views/admin/deposits/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Deposit Details - #' . $deposit->id)

@section('content')
<div class="deposit-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.deposits.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Deposits
            </a>
            <h1 class="page-title">Deposit Details</h1>
            <p class="page-subtitle">View deposit transaction information</p>
        </div>
        <div class="page-actions">
            <button onclick="updateStatus({{ $deposit->id }})" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Update Status
            </button>
            <button onclick="deleteDeposit({{ $deposit->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Deposit Details Card -->
    <div class="details-card">
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Deposit ID</span>
                <span class="detail-value">#{{ $deposit->id }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="status-badge {{ $deposit->status }}">
                        {{ ucfirst($deposit->status) }}
                    </span>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Amount</span>
                <span class="detail-value amount-large">₦{{ number_format($deposit->amount, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value">
                    <i class="fas fa-{{ $deposit->payment_method == 'opay' ? 'mobile-alt' : ($deposit->payment_method == 'monnify' ? 'university' : 'credit-card') }}"></i>
                    {{ ucfirst($deposit->payment_method ?? 'N/A') }}
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Reference</span>
                <span class="detail-value reference">{{ $deposit->reference ?? 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Transaction ID</span>
                <span class="detail-value reference">{{ $deposit->transaction_id ?? 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Created Date</span>
                <span class="detail-value">{{ $deposit->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Completed Date</span>
                <span class="detail-value">{{ $deposit->completed_at ? $deposit->completed_at->format('d M Y, h:i A') : 'N/A' }}</span>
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
                            {{ $deposit->user->initials ?? strtoupper(substr($deposit->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="user-details">
                            <div class="user-name-lg">{{ $deposit->user->name ?? 'Unknown' }}</div>
                            <div class="user-email-lg">{{ $deposit->user->email ?? '' }}</div>
                            <div class="user-phone-lg"><i class="fas fa-phone"></i> {{ $deposit->user->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="user-actions">
                        <a href="{{ route('admin.users.show', $deposit->user_id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View User
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle"></i> Deposit Summary</h3>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Amount</span>
                            <span class="summary-value">₦{{ number_format($deposit->amount, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Charge</span>
                            <span class="summary-value">₦{{ number_format($deposit->charge ?? 0, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Net Amount</span>
                            <span class="summary-value">₦{{ number_format($deposit->net_amount ?? $deposit->amount, 2) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Status</span>
                            <span class="summary-value">
                                <span class="status-badge {{ $deposit->status }}">
                                    {{ ucfirst($deposit->status) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal" id="statusModal">
    <div class="modal-overlay" onclick="closeStatusModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Update Deposit Status</h3>
            <button class="modal-close" onclick="closeStatusModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Select Status <span class="required">*</span></label>
                <select id="statusSelect" class="form-select">
                    <option value="pending" {{ $deposit->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $deposit->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="failed" {{ $deposit->status == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="cancelled" {{ $deposit->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="confirmStatusUpdate({{ $deposit->id }})">
                <i class="fas fa-save"></i> Update Status
            </button>
        </div>
    </div>
</div>

<style>
    .deposit-details-page { padding: 16px; }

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
    .amount-large {
        font-size: 20px;
        color: #27ae60;
    }
    .reference {
        font-family: monospace;
        font-size: 13px;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.completed { background: #d4edda; color: #27ae60; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.failed { background: #f8d7da; color: #e74c3c; }
    .status-badge.cancelled { background: #e8ecf1; color: #6b7280; }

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
    // STATUS MODAL FUNCTIONS
    // ============================================

    function updateStatus(depositId) {
        document.getElementById('statusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function confirmStatusUpdate(depositId) {
        const status = document.getElementById('statusSelect').value;

        Swal.fire({
            title: 'Update Status?',
            text: 'Are you sure you want to change this deposit\'s status?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#07245D',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Update'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/deposits/${depositId}/status`, {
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
    // DELETE DEPOSIT
    // ============================================

    function deleteDeposit(depositId) {
        Swal.fire({
            title: 'Delete Deposit?',
            text: 'This action cannot be undone. Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/deposits/${depositId}`, {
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
                            window.location.href = '{{ route("admin.deposits.index") }}';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to delete deposit.',
                            confirmButtonColor: '#07245D'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete deposit.',
                        confirmButtonColor: '#07245D'
                    });
                });
            }
        });
    }
</script>
@endsection