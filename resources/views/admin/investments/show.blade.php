<!-- resources/views/admin/investments/show.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Investment Details - #' . $investment->id)

@section('content')
<div class="investment-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.investments.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Investments
            </a>
            <h1 class="page-title">Investment Details</h1>
            <p class="page-subtitle">View and manage investment information</p>
        </div>
        <div class="page-actions">
            <button onclick="updateStatus({{ $investment->id }})" class="btn btn-outline">
                <i class="fas fa-sync-alt"></i> Update Status
            </button>
            <button onclick="deleteInvestment({{ $investment->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Investment Summary Card -->
    <div class="summary-card">
        <div class="summary-grid">
            <div class="summary-item">
                <span class="summary-label">Investment ID</span>
                <span class="summary-value">#{{ $investment->id }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Status</span>
                <span class="summary-value">
                    <span class="status-badge {{ $investment->status }}">
                        {{ ucfirst($investment->status) }}
                    </span>
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Package</span>
                <span class="summary-value">{{ $investment->package->name ?? 'N/A' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">User</span>
                <span class="summary-value">
                    <a href="{{ route('admin.users.show', $investment->user_id) }}" class="user-link">
                        {{ $investment->user->name ?? 'Unknown' }}
                    </a>
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Amount Invested</span>
                <span class="summary-value">₦{{ number_format($investment->amount_invested, 2) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Daily Return</span>
                <span class="summary-value">₦{{ number_format($investment->daily_return, 2) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Earned</span>
                <span class="summary-value" style="color: #27ae60;">₦{{ number_format($investment->total_earned, 2) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Progress</span>
                <span class="summary-value">
                    {{ $investment->days_elapsed ?? 0 }}/{{ $investment->duration_days ?? 0 }} days
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $investment->days_elapsed && $investment->duration_days ? ($investment->days_elapsed / $investment->duration_days) * 100 : 0 }}%;"></div>
                    </div>
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Start Date</span>
                <span class="summary-value">{{ $investment->start_date ? $investment->start_date->format('d M Y, h:i A') : 'N/A' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">End Date</span>
                <span class="summary-value">{{ $investment->end_date ? $investment->end_date->format('d M Y, h:i A') : 'N/A' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Last Earning</span>
                <span class="summary-value">{{ $investment->last_earning_date ? $investment->last_earning_date->diffForHumans() : 'Never' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Created</span>
                <span class="summary-value">{{ $investment->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>

    <!-- Transactions & Referrals -->
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exchange-alt"></i> Transaction History</h3>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                        @foreach($transactions as $transaction)
                            <div class="transaction-item">
                                <div class="tx-icon {{ $transaction->type === 'deposit' ? 'deposit' : ($transaction->type === 'withdrawal' ? 'withdrawal' : 'earning') }}">
                                    <i class="fas fa-{{ $transaction->type === 'deposit' ? 'arrow-down' : ($transaction->type === 'withdrawal' ? 'arrow-up' : 'chart-line') }}"></i>
                                </div>
                                <div class="tx-info">
                                    <div class="tx-title">{{ $transaction->description }}</div>
                                    <div class="tx-date">{{ $transaction->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="tx-amount {{ $transaction->type === 'deposit' ? 'credit' : ($transaction->type === 'withdrawal' ? 'debit' : 'earning') }}">
                                    {{ $transaction->type === 'deposit' ? '+' : ($transaction->type === 'withdrawal' ? '-' : '+') }}₦{{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state small">
                            <i class="fas fa-exchange-alt"></i>
                            <p>No transactions found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <!-- Referral Earnings -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-users"></i> Referral Earnings</h3>
                </div>
                <div class="card-body">
                    @if($referralEarnings->count() > 0)
                        @foreach($referralEarnings as $earning)
                            <div class="referral-item">
                                <div class="ref-info">
                                    <div class="ref-user">{{ $earning->user->name ?? 'Unknown' }}</div>
                                    <div class="ref-level">{{ ucfirst($earning->level) }}</div>
                                </div>
                                <div class="ref-amount">
                                    ₦{{ number_format($earning->amount, 2) }}
                                    <span class="ref-percentage">({{ $earning->percentage }}%)</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state small">
                            <i class="fas fa-users"></i>
                            <p>No referral earnings</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- User Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user"></i> User Information</h3>
                </div>
                <div class="card-body">
                    <div class="user-info">
                        <div class="user-avatar-lg" style="background: #07245D;">
                            {{ $investment->user->initials ?? strtoupper(substr($investment->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="user-details">
                            <div class="user-name-lg">{{ $investment->user->name ?? 'Unknown' }}</div>
                            <div class="user-email-lg">{{ $investment->user->email ?? '' }}</div>
                            <div class="user-phone-lg"><i class="fas fa-phone"></i> {{ $investment->user->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="user-actions">
                        <a href="{{ route('admin.users.show', $investment->user_id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View User
                        </a>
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
            <h3>Update Investment Status</h3>
            <button class="modal-close" onclick="closeStatusModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Select Status <span class="required">*</span></label>
                <select id="statusSelect" class="form-select">
                    <option value="active" {{ $investment->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ $investment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ $investment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="expired" {{ $investment->status == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="confirmStatusUpdate({{ $investment->id }})">
                <i class="fas fa-save"></i> Update Status
            </button>
        </div>
    </div>
</div>

<style>
    .investment-details-page { padding: 16px; }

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

    /* Summary Card */
    .summary-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
    }
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
    }
    .summary-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .summary-label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .summary-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }
    .user-link {
        color: #07245D;
        text-decoration: none;
    }
    .user-link:hover {
        text-decoration: underline;
    }
    .progress-bar {
        width: 100%;
        height: 4px;
        background: #e8ecf1;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 4px;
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
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-badge.active { background: #d4edda; color: #27ae60; }
    .status-badge.completed { background: #d1ecf1; color: #17a2b8; }
    .status-badge.pending { background: #fff3cd; color: #f39c12; }
    .status-badge.expired { background: #f8d7da; color: #e74c3c; }

    /* Row Layout */
    .row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .col-lg-7 { width: 100%; }
    .col-lg-5 { width: 100%; }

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

    /* Transaction Item */
    .transaction-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(7,36,93,0.04);
    }
    .transaction-item:last-child { border-bottom: none; }
    .tx-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        flex-shrink: 0;
    }
    .tx-icon.deposit { background: #27ae60; }
    .tx-icon.withdrawal { background: #e74c3c; }
    .tx-icon.earning { background: #17a2b8; }
    .tx-info { flex: 1; }
    .tx-title {
        font-size: 13px;
        font-weight: 500;
        color: #1a1a2e;
    }
    .tx-date {
        font-size: 11px;
        color: #6b7280;
    }
    .tx-amount {
        font-weight: 700;
        font-size: 13px;
    }
    .tx-amount.credit { color: #27ae60; }
    .tx-amount.debit { color: #e74c3c; }
    .tx-amount.earning { color: #17a2b8; }

    /* Referral Item */
    .referral-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(7,36,93,0.04);
    }
    .referral-item:last-child { border-bottom: none; }
    .ref-user {
        font-weight: 500;
        color: #1a1a2e;
        font-size: 13px;
    }
    .ref-level {
        font-size: 11px;
        color: #6b7280;
    }
    .ref-amount {
        font-weight: 700;
        color: #27ae60;
        font-size: 14px;
    }
    .ref-percentage {
        font-size: 11px;
        color: #6b7280;
        font-weight: 400;
    }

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
        .summary-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 991px) {
        .row {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .summary-grid {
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
    }
    @media (max-width: 480px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
        .summary-card {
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
    let selectedInvestmentId = null;

    // ============================================
    // STATUS MODAL FUNCTIONS
    // ============================================

    function updateStatus(investmentId) {
        selectedInvestmentId = investmentId;
        document.getElementById('statusModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('active');
        document.body.style.overflow = '';
        selectedInvestmentId = null;
    }

    function confirmStatusUpdate(investmentId) {
        const status = document.getElementById('statusSelect').value;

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
                fetch(`/admin/investments/${investmentId}/status`, {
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
                            window.location.href = '{{ route("admin.investments.index") }}';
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
</script>
@endsection