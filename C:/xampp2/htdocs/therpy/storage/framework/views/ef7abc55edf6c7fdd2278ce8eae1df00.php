<?php $__env->startSection('title', 'Create Coupon'); ?>

<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <h1>🎫 Create Coupon</h1>
    <p>Generate a new discount code</p>
</div>


<?php if(session('success')): ?>
    <div class="alert alert-success" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #dcfce7; border: 1px solid #86efac; color: #166534; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo e(session('success')); ?>

        </div>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #166534; cursor: pointer; font-size: 18px; padding: 0; line-height: 1;">&times;</button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo e(session('error')); ?>

        </div>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #991b1b; cursor: pointer; font-size: 18px; padding: 0; line-height: 1;">&times;</button>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-warning" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #fef3c7; border: 1px solid #fcd34d; color: #92400e; font-weight: 600;">
        <div style="display: flex; align-items: center; margin-bottom: 8px;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i> 
            <strong>Please fix the following errors:</strong>
            <button onclick="this.parentElement.parentElement.remove()" style="margin-left: auto; background: none; border: none; color: #92400e; cursor: pointer; font-size: 18px; padding: 0; line-height: 1;">&times;</button>
        </div>
        <ul style="margin: 0 0 0 24px; padding: 0;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<div class="cp-form-card">
    <form action="<?php echo e(route('admin.coupon.store')); ?>" method="POST" id="coupon-form">
        <?php echo csrf_field(); ?>

        <div class="cp-form-grid">
            
            <div class="cp-form-group" id="group-code">
                <label>Coupon Code <span class="req">*</span></label>
                <div class="input-wrap">
                    <input type="text" id="code" name="code" value="<?php echo e(old('code')); ?>" 
                           placeholder="e.g. SUMMER50" maxlength="50" required
                           style="text-transform: uppercase;"
                           oninput="validateCode(this)" onblur="validateCode(this)">
                    <span class="valid-icon" id="icon-code"></span>
                </div>
                <span class="error-text" id="error-code"><?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                <span class="help-text">Unique code, 3-50 chars, letters & numbers only</span>
            </div>

            
            <div class="cp-form-group" id="group-discount_percent">
                <label>Discount % <span class="req">*</span></label>
                <div class="input-wrap">
                    <input type="text" id="discount_percent" name="discount_percent" value="<?php echo e(old('discount_percent')); ?>" 
                           placeholder="e.g. 20" maxlength="3" required
                           onkeypress="return onlyNumbers(event)"
                           oninput="validatePercent(this)" onblur="validatePercent(this)">
                    <span class="suffix">%</span>
                    <span class="valid-icon" id="icon-discount_percent"></span>
                </div>
                <span class="error-text" id="error-discount_percent"><?php $__errorArgs = ['discount_percent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>

            
            <div class="cp-form-group" id="group-usage_limit">
                <label>Usage Limit <span class="req">*</span></label>
                <div class="input-wrap">
                    <input type="text" id="usage_limit" name="usage_limit" value="<?php echo e(old('usage_limit', 100)); ?>" 
                           placeholder="e.g. 100" maxlength="10" required
                           onkeypress="return onlyNumbers(event)"
                           oninput="validateNumber(this, 'usage_limit', 1)" onblur="validateNumber(this, 'usage_limit', 1)">
                    <span class="valid-icon" id="icon-usage_limit"></span>
                </div>
                <span class="error-text" id="error-usage_limit"><?php $__errorArgs = ['usage_limit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>

            
            <div class="cp-form-group" id="group-start_date">
                <label>Start Date <span class="opt">(Optional)</span></label>
                <input type="date" id="start_date" name="start_date" value="<?php echo e(old('start_date')); ?>" 
                       min="<?php echo e(now()->format('Y-m-d')); ?>"
                       onchange="validateDates()">
                <span class="help-text">Leave blank for immediate activation</span>
                <span class="error-text" id="error-start_date"><?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>

            
            <div class="cp-form-group" id="group-end_date">
                <label>End Date <span class="opt">(Optional)</span></label>
                <input type="date" id="end_date" name="end_date" value="<?php echo e(old('end_date')); ?>" 
                       min="<?php echo e(now()->format('Y-m-d')); ?>"
                       onchange="validateDates()">
                <span class="help-text">Must be after start date if both provided</span>
                <span class="error-text" id="error-end_date"><?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>

            
            <div class="cp-form-group checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="once_per_user" value="1" <?php echo e(old('once_per_user') ? 'checked' : ''); ?>>
                    <span class="checkmark"></span>
                    <div>
                        <strong>Once Per User</strong>
                        <span>Each customer can use this only once</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="cp-form-actions">
            <a href="<?php echo e(route('admin.coupons')); ?>" class="btn-secondary">Cancel</a>
            <button type="button" class="btn-primary" onclick="submitCoupon()">
                <span id="btn-text">Create Coupon</span>
            </button>
        </div>
    </form>
</div>

<script>
// ========== ONLY NUMBERS ALLOWED ==========
function onlyNumbers(e) {
    var charCode = (e.which) ? e.which : e.keyCode;
    // Allow: 0-9 only
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

// ========== INITIALIZE ON PAGE LOAD ==========
document.addEventListener('DOMContentLoaded', function() {
    const codeInput = document.getElementById('code');
    const discountInput = document.getElementById('discount_percent');
    const usageInput = document.getElementById('usage_limit');

    if (codeInput.value) validateCode(codeInput);
    if (discountInput.value) validatePercent(discountInput);
    if (usageInput.value) validateNumber(usageInput, 'usage_limit', 1);

    <?php if($errors->has('code')): ?> setStatus('code', false, '<?php echo e($errors->first('code')); ?>'); <?php endif; ?>
    <?php if($errors->has('discount_percent')): ?> setStatus('discount_percent', false, '<?php echo e($errors->first('discount_percent')); ?>'); <?php endif; ?>
    <?php if($errors->has('usage_limit')): ?> setStatus('usage_limit', false, '<?php echo e($errors->first('usage_limit')); ?>'); <?php endif; ?>
    <?php if($errors->has('start_date')): ?> setStatus('start_date', false, '<?php echo e($errors->first('start_date')); ?>'); <?php endif; ?>
    <?php if($errors->has('end_date')): ?> setStatus('end_date', false, '<?php echo e($errors->first('end_date')); ?>'); <?php endif; ?>
});

// ========== STATUS FUNCTIONS ==========
function setStatus(fieldId, isValid, message = '') {
    const group = document.getElementById('group-' + fieldId);
    const input = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);
    const error = document.getElementById('error-' + fieldId);

    if (!group) return;

    group.classList.remove('valid', 'invalid');

    if (input) {
        input.style.borderColor = '#e5e7eb';
        input.style.background = '#fafafa';
    }
    if (icon) {
        icon.classList.remove('show');
        icon.innerHTML = '';
    }
    if (error) {
        error.textContent = message;
    }

    if (isValid) {
        group.classList.add('valid');
        if (input) {
            input.style.borderColor = '#10b981';
            input.style.background = '#fff';
        }
        if (icon) {
            icon.innerHTML = '✓';
            icon.classList.add('show');
        }
        if (error) error.textContent = '';
    } else if (message) {
        group.classList.add('invalid');
        if (input) {
            input.style.borderColor = '#ef4444';
            input.style.background = '#fef2f2';
        }
        if (icon) {
            icon.innerHTML = '✕';
            icon.classList.add('show');
        }
    }
}

function clearStatus(fieldId) {
    const group = document.getElementById('group-' + fieldId);
    const input = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);
    const error = document.getElementById('error-' + fieldId);

    if (!group) return;

    group.classList.remove('valid', 'invalid');
    if (input) {
        input.style.borderColor = '#e5e7eb';
        input.style.background = '#fafafa';
    }
    if (icon) {
        icon.classList.remove('show');
        icon.innerHTML = '';
    }
    if (error) {
        error.textContent = '';
    }
}

// ========== VALIDATION FUNCTIONS ==========
function validateCode(input) {
    const val = input.value.trim().toUpperCase();
    input.value = val;

    if (!val) {
        clearStatus('code');
        return false;
    }

    if (!/^[A-Z0-9]{3,50}$/.test(val)) {
        setStatus('code', false, '3-50 chars, letters & numbers only (no spaces/special chars)');
        return false;
    }

    setStatus('code', true);
    return true;
}

function validatePercent(input) {
    const val = input.value.trim();

    if (!val) {
        clearStatus('discount_percent');
        return false;
    }

    // Sirf numbers check karo (paste se bhi)
    if (!/^\d+$/.test(val)) {
        setStatus('discount_percent', false, 'Only numbers allowed (1-100)');
        return false;
    }

    const num = parseInt(val);

    if (isNaN(num) || num < 1 || num > 100) {
        setStatus('discount_percent', false, 'Enter a value between 1 and 100');
        return false;
    }

    setStatus('discount_percent', true);
    return true;
}

function validateNumber(input, fieldId, min) {
    const val = input.value.trim();

    if (!val) {
        clearStatus(fieldId);
        return false;
    }

    // Sirf numbers check karo
    if (!/^\d+$/.test(val)) {
        setStatus(fieldId, false, 'Only numbers allowed');
        return false;
    }

    const num = parseInt(val);

    if (isNaN(num) || num < min) {
        setStatus(fieldId, false, 'Minimum value is ' + min);
        return false;
    }

    setStatus(fieldId, true);
    return true;
}

function validateDates() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    if (!startDate && !endDate) {
        clearStatus('start_date');
        clearStatus('end_date');
        return true;
    }

    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);

        if (end <= start) {
            setStatus('end_date', false, 'End date must be after start date');
            return false;
        }
    }

    if (startDate) setStatus('start_date', true);
    if (endDate) setStatus('end_date', true);
    return true;
}

// ========== SUBMIT ==========
function submitCoupon() {
    const v1 = validateCode(document.getElementById('code'));
    const v2 = validatePercent(document.getElementById('discount_percent'));
    const v3 = validateNumber(document.getElementById('usage_limit'), 'usage_limit', 1);
    const v4 = validateDates();

    if (!v1 || !v2 || !v3 || !v4) {
        const firstInvalid = document.querySelector('.cp-form-group.invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => {
                firstInvalid.querySelector('input')?.focus();
            }, 300);
        }

        // Show specific error message
        let errorMsg = 'Please fix the errors first';
        const invalidFields = document.querySelectorAll('.cp-form-group.invalid');
        if (invalidFields.length > 0) {
            const firstError = invalidFields[0].querySelector('.error-text');
            if (firstError && firstError.textContent) {
                errorMsg = firstError.textContent;
            }
        }

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: errorMsg,
            showConfirmButton: false,
            timer: 4000,
            background: '#fff7ed',
            color: '#9a3412',
            iconColor: '#f59e0b',
            customClass: { popup: 'premium-toast premium-toast-warning' }
        });
        return;
    }

    const code = document.getElementById('code').value;
    const discount = document.getElementById('discount_percent').value;
    const usageLimit = document.getElementById('usage_limit').value;
    const startDate = document.getElementById('start_date').value || 'Immediate';
    const endDate = document.getElementById('end_date').value || 'No expiry';

    Swal.fire({
        title: 'Create Coupon?',
        html: `
            <div style="text-align:center;margin:20px 0;">
                <div style="font-size:56px;margin-bottom:16px;">🎫</div>
                <code style="font-size:20px;padding:10px 20px;background:#1f2937;color:#fff;border-radius:8px;display:inline-block;margin-bottom:12px;">${code}</code>
                <div style="font-size:24px;color:#059669;font-weight:700;margin:8px 0;">${discount}% OFF</div>
                <div style="font-size:13px;color:#6b7280;margin-top:8px;">
                    <div>Usage Limit: ${usageLimit}</div>
                    <div>Start: ${startDate}</div>
                    <div>End: ${endDate}</div>
                </div>
            </div>
        `,
        icon: false,
        showCancelButton: true,
        confirmButtonText: 'Create',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            popup: 'premium-modal',
            confirmButton: 'swal-btn swal-btn-approve',
            cancelButton: 'swal-btn swal-btn-cancel'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Creating...',
                html: '<div class="premium-loader"><div class="loader-ring"></div></div>',
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                customClass: { popup: 'premium-modal' }
            });

            const btn = document.querySelector('.btn-primary');
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btn.style.cursor = 'not-allowed';

            document.getElementById('coupon-form').submit();
        }
    });
}

// Enter key handle karo
document.getElementById('coupon-form').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
        submitCoupon();
    }
});
</script>

<style>
.content-header { margin-bottom: 24px; }
.content-header h1 { font-size: 26px; font-weight: 700; color: #1f2937; margin: 0 0 4px 0; }
.content-header p { color: #6b7280; margin: 0; font-size: 14px; }

.cp-form-card {
    background: #fff;
    border-radius: 20px;
    padding: 32px;
    margin: 5px auto;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    max-width: 700px;
}
.cp-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.cp-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    position: relative;
}
.cp-form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 4px;
}
.req { color: #ef4444; font-size: 14px; }
.opt { color: #9ca3af; font-weight: 400; font-size: 11px; }

.cp-form-group input[type="text"],
.cp-form-group input[type="date"] {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 15px;
    color: #1f2937;
    transition: all 0.2s ease;
    background: #fafafa;
    box-sizing: border-box;
}
.cp-form-group input:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.input-wrap { position: relative; display: flex; align-items: center; }
.suffix {
    position: absolute;
    right: 40px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 700;
    color: #6b7280;
    font-size: 14px;
    pointer-events: none;
}
.valid-icon {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    font-weight: 700;
    opacity: 0;
    transition: all 0.2s ease;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cp-form-group.valid input {
    border-color: #10b981 !important;
    background: #fff !important;
    padding-right: 40px;
}

.cp-form-group.invalid input {
    border-color: #ef4444 !important;
    background: #fef2f2 !important;
    padding-right: 40px;
}

.cp-form-group.valid .valid-icon {
    opacity: 1;
    color: #10b981;
}

.cp-form-group.invalid .valid-icon {
    opacity: 1;
    color: #ef4444;
}

.error-text { 
    font-size: 12px; 
    color: #ef4444; 
    min-height: 16px; 
    display: block;
    margin-top: 2px;
}
.help-text { 
    font-size: 11px; 
    color: #9ca3af; 
    display: block;
    margin-top: 2px;
}

.checkbox-group { grid-column: 1 / -1; }
.checkbox-label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f9fafb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 2px solid transparent;
}
.checkbox-label:hover { background: #f3f4f6; }
.checkbox-label input { display: none; }
.checkmark {
    width: 24px; height: 24px;
    border: 2px solid #d1d5db;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    flex-shrink: 0;
    background: #fff;
}
.checkbox-label:hover .checkmark { border-color: #9ca3af; }
.checkbox-label input:checked + .checkmark {
    background: #10b981;
    border-color: #10b981;
}
.checkbox-label input:checked + .checkmark::after {
    content: '✓';
    color: #fff;
    font-size: 14px;
    font-weight: 700;
}
.checkbox-label div { display: flex; flex-direction: column; }
.checkbox-label div strong { font-size: 14px; color: #374151; }
.checkbox-label div span { font-size: 12px; color: #9ca3af; }

.cp-form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 28px;
    padding-top: 20px;
    border-top: 1px solid #f3f4f6;
}
.btn-secondary {
    padding: 12px 24px;
    border-radius: 12px;
    background: #f3f4f6;
    color: #4b5563;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}
.btn-secondary:hover { background: #e5e7eb; transform: translateY(-1px); }
.btn-primary {
    padding: 12px 28px;
    border-radius: 12px;
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-size: 14px;
    box-shadow: 0 4px 16px rgba(16,185,129,0.25);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}
.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16,185,129,0.35);
}
.btn-primary:active:not(:disabled) {
    transform: translateY(0);
}

.premium-toast {
    border-radius: 16px !important;
    padding: 14px 20px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important;
}
.premium-toast-warning { border-left: 4px solid #f59e0b !important; }
.premium-modal {
    border-radius: 24px !important;
    padding: 28px !important;
    background: #fff !important;
    box-shadow: 0 25px 80px rgba(0,0,0,0.2) !important;
}
.swal-btn {
    padding: 10px 24px !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    border: none !important;
    transition: all 0.2s ease !important;
}
.swal-btn-approve {
    background: linear-gradient(135deg, #059669, #10b981) !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(16,185,129,0.3) !important;
}
.swal-btn-approve:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 24px rgba(16,185,129,0.4) !important;
}
.swal-btn-cancel {
    background: #f3f4f6 !important;
    color: #4b5563 !important;
    border: 1px solid #e5e7eb !important;
}
.swal-btn-cancel:hover {
    background: #e5e7eb !important;
}
.premium-loader { text-align: center; padding: 16px; }
.loader-ring {
    display: inline-block;
    width: 48px; height: 48px;
    border: 4px solid #d1fae5;
    border-top: 4px solid #10b981;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.alert {
    animation: slideIn 0.3s ease-out;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 640px) {
    .cp-form-card { margin: 16px; padding: 20px; }
    .cp-form-grid { grid-template-columns: 1fr; gap: 16px; }
    .checkbox-group { grid-column: 1; }
    .cp-form-actions { flex-direction: column-reverse; }
    .btn-secondary, .btn-primary { width: 100%; justify-content: center; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/coupons/create.blade.php ENDPATH**/ ?>