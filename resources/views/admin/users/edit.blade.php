<!-- resources/views/admin/users/edit.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Edit User - ' . $user->name)

@section('content')
<div class="edit-user-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.users.show', $user->id) }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to User
            </a>
            <h1 class="page-title">Edit User</h1>
            <p class="page-subtitle">Update user information for {{ $user->name }}</p>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" id="editUserForm">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Left Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Phone Number <span class="required">*</span></label>
                            <input type="tel" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status', $user->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Referral Code</label>
                            <input type="text" class="form-input" value="{{ $user->referral_code }}" readonly disabled style="background: #f0f2f6; cursor: not-allowed;">
                            <small style="color: #6b7280; font-size: 12px;">Referral code cannot be changed</small>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Wallet Balance</label>
                            <input type="number" name="wallet_balance" class="form-input" value="{{ old('wallet_balance', $user->wallet_balance) }}" step="0.01">
                            <small style="color: #6b7280; font-size: 12px;">Current: ₦{{ number_format($user->wallet_balance, 2) }}</small>
                        </div>

                        <div class="form-group">
                            <label>Total Earnings</label>
                            <input type="number" name="total_earnings" class="form-input" value="{{ old('total_earnings', $user->total_earnings) }}" step="0.01">
                            <small style="color: #6b7280; font-size: 12px;">Current: ₦{{ number_format($user->total_earnings, 2) }}</small>
                        </div>

                        <div class="form-divider">Change Password</div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Leave blank to keep current">
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm new password">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .edit-user-page { padding: 16px; }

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

    .card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid rgba(7,36,93,0.04);
        box-shadow: 0 2px 8px rgba(7,36,93,0.06);
        overflow: hidden;
        margin-top: 20px;
    }
    .card-body { padding: 24px; }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .form-group .required {
        color: #e74c3c;
    }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 14px;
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
    .form-input:disabled {
        background: #f0f2f6;
        cursor: not-allowed;
    }
    .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e8ecf1;
        border-radius: 8px;
        font-size: 14px;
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

    .form-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 20px 0 16px;
    }
    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e8ecf1;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #e8ecf1;
        margin-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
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

    @media (max-width: 991px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }
    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
        }
        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
    @media (max-width: 480px) {
        .card-body { padding: 16px; }
        .page-title { font-size: 20px; }
    }
</style>

<script>
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        const password = document.querySelector('input[name="password"]').value;
        const confirm = document.querySelector('input[name="password_confirmation"]').value;

        if (password || confirm) {
            if (password.length < 8) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Too Short',
                    text: 'Password must be at least 8 characters long.',
                    confirmButtonColor: '#07245D'
                });
                return;
            }
            if (password !== confirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Passwords Mismatch',
                    text: 'Please make sure both passwords match.',
                    confirmButtonColor: '#07245D'
                });
                return;
            }
        }
    });
</script>
@endsection