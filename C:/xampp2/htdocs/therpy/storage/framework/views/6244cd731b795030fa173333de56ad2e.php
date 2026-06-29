<?php $__env->startSection('title', 'Create Coupon'); ?>

<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <h1>🎫 Create Coupon</h1>
    <p>Generate a new discount code</p>
</div>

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
                           oninput="validateCode(this)">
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
                <span class="help-text">Unique code, uppercase recommended</span>
            </div>

            
            <div class="cp-form-group" id="group-discount_percent">
                <label>Discount % <span class="req">*</span></label>
                <div class="input-wrap">
                    <input type="number" id="discount_percent" name="discount_percent" value="<?php echo e(old('discount_percent')); ?>" 
                           placeholder="e.g. 20" min="1" max="100" required
                           oninput="validatePercent(this)">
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
                    <input type="number" id="usage_limit" name="usage_limit" value="<?php echo e(old('usage_limit', 100)); ?>" 
                           placeholder="e.g. 100" min="1" required
                           oninput="validateNumber(this, 'usage_limit', 1)">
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

            
            <div class="cp-form-group">
                <label>Start Date <span class="opt">(Optional)</span></label>
                <input type="date" name="start_date" value="<?php echo e(old('start_date')); ?>" 
                       min="<?php echo e(now()->format('Y-m-d')); ?>">
                <span class="help-text">Leave blank for immediate</span>
            </div>

            
            <div class="cp-form-group" id="group-end_date">
                <label>End Date <span class="opt">(Optional)</span></label>
                <input type="date" id="end_date" name="end_date" value="<?php echo e(old('end_date')); ?>" 
                       min="<?php echo e(now()->format('Y-m-d')); ?>">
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
                Create Coupon
            </button>
        </div>
    </form>
</div>

<script>
function setStatus(fieldId, isValid, message = '') {
    const group = document.getElementById('group-' + fieldId);
    const input = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);
    const error = document.getElementById('error-' + fieldId);
    
    if (!group || !icon) return;

    if (isValid) {
        group.classList.remove('invalid'); group.classList.add('valid');
        input.style.borderColor = '#10b981'; input.style.background = '#fff';
        icon.innerHTML = '✓'; icon.classList.add('show');
        error.textContent = '';
    } else {
        group.classList.remove('valid'); group.classList.add('invalid');
        input.style.borderColor = '#ef4444'; input.style.background = '#fef2f2';
        icon.innerHTML = '✕'; icon.classList.add('show');
        if (message) error.textContent = message;
    }
}

function clearStatus(fieldId) {
    const group = document.getElementById('group-' + fieldId);
    const input = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);
    const error = document.getElementById('error-' + fieldId);
    if (!group || !icon) return;
    group.classList.remove('valid', 'invalid');
    input.style.borderColor = '#e5e7eb'; input.style.background = '#fafafa';
    icon.classList.remove('show'); error.textContent = '';
}

function validateCode(input) {
    const val = input.value.trim().toUpperCase();
    input.value = val;
    if (!val) { clearStatus('code'); return false; }
    if (!/^[A-Z0-9]{3,50}$/.test(val)) { setStatus('code', false, '3-50 chars, letters & numbers only'); return false; }
    setStatus('code', true); return true;
}

function validatePercent(input) {
    const val = parseFloat(input.value);
    if (!input.value) { clearStatus('discount_percent'); return false; }
    if (isNaN(val) || val < 1 || val > 100) { setStatus('discount_percent', false, 'Enter 1-100'); return false; }
    setStatus('discount_percent', true); return true;
}

function validateNumber(input, fieldId, min) {
    const val = parseFloat(input.value);
    if (!input.value) { clearStatus(fieldId); return false; }
    if (isNaN(val) || val < min) { setStatus(fieldId, false, 'Min ' + min); return false; }
    setStatus(fieldId, true); return true;
}

function submitCoupon() {
    const v1 = validateCode(document.getElementById('code'));
    const v2 = validatePercent(document.getElementById('discount_percent'));
    const v3 = validateNumber(document.getElementById('usage_limit'), 'usage_limit', 1);

    if (!v1 || !v2 || !v3) {
        const firstInvalid = document.querySelector('.form-group.invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.querySelector('input')?.focus();
        }
        Swal.fire({
            toast: true, position: 'top-end', icon: 'warning',
            title: 'Fix errors first', showConfirmButton: false, timer: 3000,
            background: '#fff7ed', color: '#9a3412', iconColor: '#f59e0b',
            customClass: { popup: 'premium-toast premium-toast-warning' }
        });
        return;
    }

    const code = document.getElementById('code').value;
    const discount = document.getElementById('discount_percent').value;

    Swal.fire({
        title: 'Create Coupon?',
        html: `
            <div style="text-align:center;margin:20px 0;">
                <div style="font-size:56px;margin-bottom:12px;">🎫</div>
                <code style="font-size:20px;padding:8px 16px;background:#1f2937;color:#fff;border-radius:8px;">${code}</code>
                <div style="font-size:18px;color:#059669;font-weight:700;margin-top:12px;">${discount}% OFF</div>
            </div>
        `,
        icon: false, showCancelButton: true,
        confirmButtonText: 'Create', cancelButtonText: 'Cancel',
        reverseButtons: true, buttonsStyling: false,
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
                showConfirmButton: false, allowOutsideClick: false,
                customClass: { popup: 'premium-modal' }
            });
            document.getElementById('coupon-form').submit();
        }
    });
}
</script>

<style>
.content-header { margin-bottom: 24px; }
.content-header h1 { font-size: 26px; font-weight: 700; color: #1f2937; }

.cp-form-card {
    background: #fff;
    border-radius: 20px;
    padding: 32px;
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
}
.cp-form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}
.req { color: #ef4444; }
.opt { color: #9ca3af; font-weight: 400; font-size: 11px; }

.cp-form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 15px;
    color: #1f2937;
    transition: all 0.2s;
    background: #fafafa;
}
.cp-form-group input:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.input-wrap { position: relative; }
.suffix {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 700;
    color: #6b7280;
    font-size: 14px;
}
.valid-icon {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    font-weight: 700;
    opacity: 0;
    transition: all 0.2s;
}
.form-group.valid .valid-icon { opacity: 1; color: #10b981; }
.form-group.invalid .valid-icon { opacity: 1; color: #ef4444; }
.form-group.valid input { border-color: #10b981 !important; background: #fff !important; }
.form-group.invalid input { border-color: #ef4444 !important; background: #fef2f2 !important; }

.error-text { font-size: 12px; color: #ef4444; min-height: 16px; }
.help-text { font-size: 11px; color: #9ca3af; }

.checkbox-group { grid-column: 1 / -1; }
.checkbox-label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f9fafb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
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
    transition: all 0.2s;
    flex-shrink: 0;
}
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
}
.btn-secondary:hover { background: #e5e7eb; }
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
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16,185,129,0.35);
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

@media (max-width: 640px) {
    .cp-form-grid { grid-template-columns: 1fr; }
    .checkbox-group { grid-column: 1; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/coupons/create.blade.php ENDPATH**/ ?>