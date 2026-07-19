<!-- resources/views/admin/packages/edit.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Edit Package - ' . $package->name)

@section('content')
<div class="edit-package-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <a href="{{ route('admin.packages.show', $package->id) }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Package
            </a>
            <h1 class="page-title">Edit Package</h1>
            <p class="page-subtitle">Update investment package details</p>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" id="editPackageForm">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Left Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Package Name <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" 
                                   value="{{ old('name', $package->name) }}" required>
                            <small class="form-hint">e.g., Monni Starter, Monni Pro</small>
                        </div>

                        <div class="form-group">
                            <label>Price (₦) <span class="required">*</span></label>
                            <input type="number" name="price" class="form-input" 
                                   value="{{ old('price', $package->price) }}" step="100" min="100" required>
                        </div>

                        <div class="form-group">
                            <label>Daily Return (₦) <span class="required">*</span></label>
                            <input type="number" name="daily_return" class="form-input" 
                                   value="{{ old('daily_return', $package->daily_return) }}" step="50" min="0" required>
                            <small class="form-hint">Amount credited daily</small>
                        </div>

                        <div class="form-group">
                            <label>Duration (Days) <span class="required">*</span></label>
                            <input type="number" name="duration_days" class="form-input" 
                                   value="{{ old('duration_days', $package->duration_days) }}" step="1" min="1" required>
                            <small class="form-hint">Number of days the investment runs</small>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="form-col">
                        <div class="form-group">
                            <label>Total Return (Auto-calculated)</label>
                            <div class="form-input" style="background: #f0f2f6; font-weight: 600; color: #27ae60;">
                                ₦<span id="totalReturnPreview">{{ number_format($package->total_return, 0) }}</span>
                            </div>
                            <small class="form-hint">Daily Return × Duration</small>
                        </div>

                        <div class="form-group">
                            <label>Minimum Deposit (₦)</label>
                            <input type="number" name="min_deposit" class="form-input" 
                                   value="{{ old('min_deposit', $package->min_deposit) }}" step="100" min="0">
                            <small class="form-hint">Leave empty to use package price</small>
                        </div>

                        <div class="form-group">
                            <label>Minimum Withdrawal (₦)</label>
                            <input type="number" name="min_withdrawal" class="form-input" 
                                   value="{{ old('min_withdrawal', $package->min_withdrawal) }}" step="100" min="0">
                            <small class="form-hint">Minimum amount user can withdraw</small>
                        </div>

                        <div class="form-group">
                            <label>Withdrawal Charge (%)</label>
                            <input type="number" name="withdrawal_charge" class="form-input" 
                                   value="{{ old('withdrawal_charge', $package->withdrawal_charge) }}" step="0.5" min="0" max="100">
                        </div>

                        <div class="form-group">
                            <label>Welcome Bonus (₦)</label>
                            <input type="number" name="welcome_bonus" class="form-input" 
                                   value="{{ old('welcome_bonus', $package->welcome_bonus) }}" step="100" min="0">
                        </div>

                        <div class="form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="form-input" 
                                   value="{{ old('sort_order', $package->sort_order) }}" step="1" min="0">
                            <small class="form-hint">Lower numbers appear first</small>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1" {{ old('is_active', $package->is_active) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $package->is_active) ? '' : 'selected' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.packages.show', $package->id) }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="editPackageBtn">
                        <i class="fas fa-save"></i> Update Package
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .edit-package-page { padding: 0; }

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
    .form-hint {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
        display: block;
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
    // ============================================
    // AUTO-CALCULATE TOTAL RETURN
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        const dailyReturn = document.querySelector('input[name="daily_return"]');
        const duration = document.querySelector('input[name="duration_days"]');
        const totalPreview = document.getElementById('totalReturnPreview');

        function updateTotal() {
            const daily = parseFloat(dailyReturn.value) || 0;
            const days = parseInt(duration.value) || 0;
            const total = daily * days;
            totalPreview.textContent = total.toLocaleString();
        }

        dailyReturn.addEventListener('input', updateTotal);
        duration.addEventListener('input', updateTotal);
        updateTotal();
    });

    // ============================================
    // FORM SUBMIT
    // ============================================
    document.getElementById('editPackageForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('editPackageBtn');
        btn.classList.add('loading');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    });
</script>
@endsection