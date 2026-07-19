<!-- resources/views/admin/admins/create.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Create Admin')

@section('content')
<div class="create-admin-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.admins.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Admins
            </a>
            <h1 class="page-title">Create Admin</h1>
            <p class="page-subtitle">Add a new administrator to the system</p>
        </div>
    </div>

    <!-- Create Form -->
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.admins.store') }}" id="createAdminForm">
                @csrf

                <div class="form-grid">
                    <!-- Left Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" 
                                   value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" 
                                   value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" class="form-input" 
                                   value="{{ old('phone') }}">
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Role <span class="required">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>
                                    Super Admin
                                </option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                                    Manager
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1" {{ old('is_active', 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-divider">Set Password</div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-input" 
                               placeholder="Min 8 characters" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="form-input" 
                               placeholder="Confirm password" required>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="createAdminBtn">
                        <i class="fas fa-user-plus"></i> Create Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .create-admin-page { padding: 0; }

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
        grid-column: 1 / -1;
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
        .form-divider {
            grid-column: 1;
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
        .page-title {
            font-size: 20px;
        }
    }
    @media (max-width: 480px) {
        .card-body { padding: 16px; }
        .form-input, .form-select {
            padding: 8px 12px;
            font-size: 13px;
        }
    }
</style>

<script>
    document.getElementById('createAdminForm').addEventListener('submit', function(e) {
        const password = document.querySelector('input[name="password"]').value;
        const confirm = document.querySelector('input[name="password_confirmation"]').value;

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

        const btn = document.getElementById('createAdminBtn');
        btn.classList.add('loading');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    });
</script>
@endsection