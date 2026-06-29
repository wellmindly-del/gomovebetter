<?php $__env->startSection('title', 'Request Withdrawal'); ?>

<?php $__env->startSection('content'); ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="ph-head" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
    <div class="wrap">
        <h1>Request Withdrawal</h1>
        <p>Transfer your earnings to your bank account.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1000px;">

        <form id="withdrawal-form" action="<?php echo e(route('counsellor.withdrawal.store')); ?>" method="POST" class="withdrawal-form" novalidate>
            <?php echo csrf_field(); ?>

            <div class="form-grid">
                
                <div class="form-col left-col">
                    
                    <div class="balance-card">
                        <div class="bal-header">
                            <span>💰 Available Balance</span>
                        </div>
                        <div class="bal-amount" id="wallet-display">₹<?php echo e(number_format($therapist->wallet ?? 0, 2)); ?></div>
                        <div class="bal-footer">Minimum withdrawal: ₹100</div>
                    </div>

                    
                    <div class="form-group" id="group-amount">
                        <label>Withdrawal Amount <span class="req">*</span></label>
                        <div class="input-prefix">
                            <span class="prefix">₹</span>
                            <input type="number" id="amount" name="amount" value="<?php echo e(old('amount')); ?>" 
                                   placeholder="Enter amount" min="100" step="0.01" 
                                   max="<?php echo e($therapist->wallet); ?>" required
                                   oninput="validateAmount(this)">
                            <span class="valid-icon" id="icon-amount"></span>
                        </div>
                        <span class="error-text" id="error-amount">
                            <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </span>
                        <span class="help-text">Max: ₹<?php echo e(number_format($therapist->wallet, 2)); ?></span>
                    </div>

                    
                    <div class="quick-amounts">
                        <button type="button" class="q-btn" onclick="setAmount(100)">₹100</button>
                        <button type="button" class="q-btn" onclick="setAmount(500)">₹500</button>
                        <button type="button" class="q-btn" onclick="setAmount(1000)">₹1K</button>
                        <button type="button" class="q-btn q-btn-full" onclick="setAmount(<?php echo e($therapist->wallet); ?>)">Full Balance</button>
                    </div>
                </div>

                
                <div class="form-col right-col">
                    <div class="col-title">🏦 Bank Details</div>

                    
                    <div class="form-row">
                        <div class="form-group" id="group-bank_name">
                            <label>Bank Name <span class="req">*</span></label>
                            <div class="input-wrap">
                                <input type="text" id="bank_name" name="bank_name" value="<?php echo e(old('bank_name')); ?>" 
                                       placeholder="e.g. SBI" required
                                       oninput="validateText(this, 'bank_name', 2)">
                                <span class="valid-icon" id="icon-bank_name"></span>
                            </div>
                            <span class="error-text" id="error-bank_name">
                                <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </span>
                        </div>
                        <div class="form-group" id="group-account_holder_name">
                            <label>Account Holder <span class="req">*</span></label>
                            <div class="input-wrap">
                                <input type="text" id="account_holder_name" name="account_holder_name" value="<?php echo e(old('account_holder_name')); ?>" 
                                       placeholder="Name as per bank" required
                                       oninput="validateText(this, 'account_holder_name', 3)">
                                <span class="valid-icon" id="icon-account_holder_name"></span>
                            </div>
                            <span class="error-text" id="error-account_holder_name">
                                <?php $__errorArgs = ['account_holder_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </span>
                        </div>
                    </div>

                    
                    <div class="form-group" id="group-bank_account_number">
                        <label>Account Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="text" id="bank_account_number" name="bank_account_number" value="<?php echo e(old('bank_account_number')); ?>" 
                                   placeholder="9-18 digits" required
                                   oninput="validateAccountNumber(this)">
                            <span class="valid-icon" id="icon-bank_account_number"></span>
                        </div>
                        <span class="error-text" id="error-bank_account_number">
                            <?php $__errorArgs = ['bank_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </span>
                    </div>

                    
                    <div class="form-row">
                        <div class="form-group" id="group-bank_ifsc_code">
                            <label>IFSC Code <span class="req">*</span></label>
                            <div class="input-wrap">
                                <input type="text" id="bank_ifsc_code" name="bank_ifsc_code" value="<?php echo e(old('bank_ifsc_code')); ?>" 
                                       placeholder="SBIN0001234" style="text-transform: uppercase;" required
                                       oninput="validateIFSC(this)">
                                <span class="valid-icon" id="icon-bank_ifsc_code"></span>
                            </div>
                            <span class="error-text" id="error-bank_ifsc_code">
                                <?php $__errorArgs = ['bank_ifsc_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </span>
                        </div>
                        <div class="form-group" id="group-branch_name">
                            <label>Branch Name <span class="req">*</span></label>
                            <div class="input-wrap">
                                <input type="text" id="branch_name" name="branch_name" value="<?php echo e(old('branch_name')); ?>" 
                                       placeholder="Branch location" required
                                       oninput="validateText(this, 'branch_name', 2)">
                                <span class="valid-icon" id="icon-branch_name"></span>
                            </div>
                            <span class="error-text" id="error-branch_name">
                                <?php $__errorArgs = ['branch_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </span>
                        </div>
                    </div>

                    
                    <div class="form-group" id="group-swift_code">
                        <label>SWIFT Code <span class="opt">(Optional)</span></label>
                        <div class="input-wrap">
                            <input type="text" id="swift_code" name="swift_code" value="<?php echo e(old('swift_code')); ?>" 
                                   placeholder="8-11 chars (intl.)"
                                   oninput="validateSwift(this)">
                            <span class="valid-icon" id="icon-swift_code"></span>
                        </div>
                        <span class="error-text" id="error-swift_code">
                            <?php $__errorArgs = ['swift_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </span>
                    </div>
                </div>
            </div>

            
            <div class="form-actions">
                <a href="<?php echo e(route('counsellor.withdrawals')); ?>" class="btn-secondary">← Back</a>
                <button type="button" class="btn-primary" onclick="submitForm()">
                    Submit Request →
                </button>
            </div>
        </form>

    </div>
</section>


<script>
const WALLET_BALANCE = <?php echo e($therapist->wallet ?? 0); ?>;

function setAmount(amt) {
    const input = document.getElementById('amount');
    input.value = amt;
    validateAmount(input);
}

// Toast
document.addEventListener('DOMContentLoaded', function() {
    <?php if(session('success')): ?>
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success',
            title: '<?php echo e(session('success')); ?>', showConfirmButton: false,
            timer: 4000, timerProgressBar: true,
            background: '#ecfdf5', color: '#065f46', iconColor: '#10b981',
            customClass: { popup: 'premium-toast premium-toast-success' }
        });
    <?php endif; ?>
    <?php if(session('error')): ?>
        Swal.fire({
            toast: true, position: 'top-end', icon: 'error',
            title: '<?php echo e(session('error')); ?>', showConfirmButton: false,
            timer: 4000, timerProgressBar: true,
            background: '#fef2f2', color: '#991b1b', iconColor: '#ef4444',
            customClass: { popup: 'premium-toast premium-toast-error' }
        });
    <?php endif; ?>
});

// Validation
function setStatus(fieldId, isValid, message = '') {
    const group = document.getElementById('group-' + fieldId);
    const input = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);
    const error = document.getElementById('error-' + fieldId);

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
    group.classList.remove('valid', 'invalid');
    input.style.borderColor = '#e5e7eb'; input.style.background = '#fafafa';
    icon.classList.remove('show'); error.textContent = '';
}

function validateAmount(input) {
    const val = parseFloat(input.value);
    if (!input.value) { clearStatus('amount'); return false; }
    if (isNaN(val) || val < 100) { setStatus('amount', false, 'Min ₹100'); return false; }
    if (val > WALLET_BALANCE) { setStatus('amount', false, 'Max ₹' + WALLET_BALANCE.toFixed(2)); return false; }
    setStatus('amount', true); return true;
}

function validateText(input, fieldId, minLen) {
    const val = input.value.trim();
    if (!val) { clearStatus(fieldId); return false; }
    if (val.length < minLen) { setStatus(fieldId, false, 'Min ' + minLen + ' chars'); return false; }
    setStatus(fieldId, true); return true;
}

function validateAccountNumber(input) {
    const val = input.value.trim().replace(/\s/g, '');
    if (!val) { clearStatus('bank_account_number'); return false; }
    if (!/^\d{9,18}$/.test(val)) { setStatus('bank_account_number', false, '9-18 digits only'); return false; }
    setStatus('bank_account_number', true); return true;
}

function validateIFSC(input) {
    const val = input.value.trim().toUpperCase();
    input.value = val;
    if (!val) { clearStatus('bank_ifsc_code'); return false; }
    if (!/^[A-Z]{4}0[A-Z0-9]{6}$/.test(val)) { setStatus('bank_ifsc_code', false, 'Format: SBIN0001234'); return false; }
    setStatus('bank_ifsc_code', true); return true;
}

function validateSwift(input) {
    const val = input.value.trim().toUpperCase();
    input.value = val;
    if (!val) { clearStatus('swift_code'); return true; }
    if (!/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(val)) { setStatus('swift_code', false, 'Invalid format'); return false; }
    setStatus('swift_code', true); return true;
}

// Submit
function submitForm() {
    const v1 = validateAmount(document.getElementById('amount'));
    const v2 = validateText(document.getElementById('bank_name'), 'bank_name', 2);
    const v3 = validateText(document.getElementById('account_holder_name'), 'account_holder_name', 3);
    const v4 = validateAccountNumber(document.getElementById('bank_account_number'));
    const v5 = validateIFSC(document.getElementById('bank_ifsc_code'));
    const v6 = validateText(document.getElementById('branch_name'), 'branch_name', 2);
    const v7 = validateSwift(document.getElementById('swift_code'));

    if (!v1 || !v2 || !v3 || !v4 || !v5 || !v6 || !v7) {
        const firstInvalid = document.querySelector('.form-group.invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.querySelector('input').focus();
        }
        Swal.fire({
            toast: true, position: 'top-end', icon: 'warning',
            title: 'Fix errors first', showConfirmButton: false, timer: 3000,
            background: '#fff7ed', color: '#9a3412', iconColor: '#f59e0b',
            customClass: { popup: 'premium-toast premium-toast-warning' }
        });
        return;
    }

    const amount = document.getElementById('amount').value;
    const bank = document.getElementById('bank_name').value;

    Swal.fire({
        title: 'Confirm Withdrawal',
        html: `
            <div style="text-align:center;margin:20px 0;">
                <div style="font-size:56px;margin-bottom:12px;">🏦</div>
                <div style="font-size:17px;color:#374151;font-weight:600;">
                    Request <span style="color:#059669;font-size:22px;">₹${parseFloat(amount).toLocaleString('en-IN',{minimumFractionDigits:2})}</span>
                </div>
                <div style="font-size:13px;color:#6b7280;margin-top:6px;">to ${bank}</div>
                <div style="margin-top:14px;padding:10px;background:#f0fdf4;border-radius:10px;border:1px solid #bbf7d0;">
                    <div style="font-size:12px;color:#166534;">
                        <strong>Remaining:</strong> ₹${(WALLET_BALANCE - parseFloat(amount)).toLocaleString('en-IN',{minimumFractionDigits:2})}
                    </div>
                </div>
            </div>
        `,
        icon: false, showCancelButton: true,
        confirmButtonText: 'Yes, Submit', cancelButtonText: 'Cancel',
        reverseButtons: true, buttonsStyling: false,
        customClass: {
            popup: 'premium-modal',
            confirmButton: 'swal-btn swal-btn-approve',
            cancelButton: 'swal-btn swal-btn-cancel',
            actions: 'swal-actions'
        },
        showClass: { popup: 'animate__animated animate__fadeInUp animate__faster' },
        hideClass: { popup: 'animate__animated animate__fadeOutDown animate__faster' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Submitting...',
                html: '<div class="premium-loader"><div class="loader-ring"></div><div style="margin-top:12px;color:#6b7280;font-size:13px;">Processing...</div></div>',
                showConfirmButton: false, allowOutsideClick: false,
                customClass: { popup: 'premium-modal' }
            });
            document.getElementById('withdrawal-form').submit();
        }
    });
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
/* ====== LAYOUT ====== */
.form-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 28px;
    align-items: start;
}

.form-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.left-col {
    position: sticky;
    top: 20px;
}

.right-col {
    background: #fff;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
}

.col-title {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f3f4f6;
}

/* ====== BALANCE CARD ====== */
.balance-card {
    background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    border-radius: 20px;
    padding: 28px;
    color: #fff;
    box-shadow: 0 10px 40px rgba(16, 185, 129, 0.25);
    position: relative;
    overflow: hidden;
}
.balance-card::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -10%;
    width: 160px;
    height: 160px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.bal-header {
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,255,255,0.85);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    position: relative;
}
.bal-amount {
    font-size: 32px;
    font-weight: 800;
    line-height: 1.2;
    position: relative;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.bal-footer {
    font-size: 12px;
    color: rgba(255,255,255,0.75);
    margin-top: 8px;
    position: relative;
}

/* ====== QUICK AMOUNTS ====== */
.quick-amounts {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 8px;
}
.q-btn {
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #374151;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.q-btn:hover {
    background: #f0fdf4;
    border-color: #10b981;
    color: #059669;
}
.q-btn-full {
    grid-column: 1 / -1;
    background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
    border-color: #10b981;
    color: #059669;
}

/* ====== FORM FIELDS ====== */
.form-group {
    margin-bottom: 0;
    transition: all 0.2s;
}
.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}
.req { color: #ef4444; }
.opt { color: #9ca3af; font-weight: 400; font-size: 11px; }

.form-group input {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 14px;
    color: #1f2937;
    transition: all 0.2s;
    background: #fafafa;
}
.form-group input:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.input-wrap, .input-prefix {
    position: relative;
}
.input-prefix .prefix {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 700;
    color: #6b7280;
    font-size: 14px;
}
.input-prefix input {
    padding-left: 36px;
    padding-right: 36px;
}

.valid-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    font-weight: 700;
    opacity: 0;
    transition: all 0.2s;
    pointer-events: none;
}
.form-group.valid .valid-icon {
    opacity: 1;
    color: #10b981;
}
.form-group.invalid .valid-icon {
    opacity: 1;
    color: #ef4444;
}

.error-text {
    display: block;
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    min-height: 16px;
}
.help-text {
    display: block;
    color: #9ca3af;
    font-size: 11px;
    margin-top: 4px;
}

/* ====== ACTIONS ====== */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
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
    transition: all 0.2s;
    font-size: 14px;
}
.btn-secondary:hover {
    background: #e5e7eb;
}
.btn-primary {
    padding: 12px 28px;
    border-radius: 12px;
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    color: #fff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.25);
    font-size: 14px;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.35);
}

/* ====== SWEETALERT ====== */
.premium-toast {
    border-radius: 16px !important;
    padding: 14px 20px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important;
    border: none !important;
}
.premium-toast-success { border-left: 4px solid #10b981 !important; }
.premium-toast-error { border-left: 4px solid #ef4444 !important; }
.premium-toast-warning { border-left: 4px solid #f59e0b !important; }

.premium-modal {
    border-radius: 24px !important;
    padding: 28px !important;
    background: #fff !important;
    box-shadow: 0 25px 80px rgba(0,0,0,0.2) !important;
    border: none !important;
}

.swal-actions { gap: 12px !important; margin-top: 20px !important; }
.swal-btn {
    padding: 10px 24px !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    border: none !important;
}
.swal-btn-approve {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3) !important;
}
.swal-btn-approve:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4) !important;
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
    width: 48px;
    height: 48px;
    border: 4px solid #d1fae5;
    border-top: 4px solid #10b981;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ====== RESPONSIVE ====== */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    .left-col {
        position: static;
        flex-direction: row;
        flex-wrap: wrap;
    }
    .balance-card {
        flex: 1;
        min-width: 200px;
    }
    .quick-amounts {
        flex: 1;
        min-width: 200px;
    }
    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .bal-amount {
        font-size: 24px;
    }
    .right-col {
        padding: 18px;
    }
    .form-actions {
        flex-direction: column;
    }
    .btn-secondary, .btn-primary {
        width: 100%;
        text-align: center;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/counsellor/withdrawals/create.blade.php ENDPATH**/ ?>