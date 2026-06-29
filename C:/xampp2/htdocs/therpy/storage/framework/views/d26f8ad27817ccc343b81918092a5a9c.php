<?php $__env->startSection('title', 'Verify OTP'); ?>

<?php $__env->startSection('content'); ?>

<div class="login-wrapper">
    
    <div class="login-visual">
        <div class="login-visual-content">
            <div class="login-logo">📱</div>
            <h2>Verify<br><span class="brand-name">Your OTP</span></h2>
            <p>Enter the 6-digit code sent to your email.</p>
            
            <div class="login-features">
                <div class="feature-item">
                    <span class="feature-icon">✉️</span>
                    <span>Check your inbox</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">⏱️</span>
                    <span>Valid for 10 minutes</span>
                </div>
            </div>
        </div>
        
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="login-form-section">
        <div class="login-form-container">

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            
            <?php if(session('test_otp')): ?>
                <div class="test-otp-box">
                    <div class="test-otp-header">🔧 Test Mode</div>
                    <div class="test-otp-code"><?php echo e(session('test_otp')); ?></div>
                    <div class="test-otp-email">Sent to: <?php echo e(session('test_email')); ?></div>
                    <div class="test-otp-note">⚠️ Remove this when mail is configured</div>
                </div>
            <?php endif; ?>

            <div class="login-header">
                <h1>Enter OTP</h1>
                <p>We sent a 6-digit code to <strong><?php echo e($email); ?></strong></p>
            </div>

            <form action="<?php echo e(route('password.verify.post')); ?>" method="POST" id="otpForm">
                <?php echo csrf_field(); ?>

                <div class="otp-inputs">
                    <input type="text" maxlength="1" class="otp-digit" data-index="1" autofocus>
                    <input type="text" maxlength="1" class="otp-digit" data-index="2">
                    <input type="text" maxlength="1" class="otp-digit" data-index="3">
                    <input type="text" maxlength="1" class="otp-digit" data-index="4">
                    <input type="text" maxlength="1" class="otp-digit" data-index="5">
                    <input type="text" maxlength="1" class="otp-digit" data-index="6">
                </div>

                <input type="hidden" name="otp" id="fullOtp" required>

                <button type="submit" class="btn-login" id="btnSubmit">
                    <span class="btn-text">Verify OTP</span>
                    <span class="btn-icon">→</span>
                    <div class="btn-loader"></div>
                </button>

            </form>

            <div class="login-footer">
                <p>Didn't receive? <a href="<?php echo e(route('password.request')); ?>">Resend OTP</a></p>
                <p style="margin-top: 8px;"><a href="<?php echo e(route('login')); ?>">← Back to Sign In</a></p>
            </div>

        </div>
    </div>
</div>

<style>
/* Same base styles as forgot-password */
.login-wrapper { display: flex; min-height: 100vh; width: 100%; font-family: inherit; }
.login-visual { flex: 1; background: linear-gradient(135deg, #1a5f3f 0%, #2e7d32 25%, #43a047 50%, #66bb6a 75%, #81c784 100%); display: flex; align-items: center; justify-content: center; padding: 60px; position: relative; overflow: hidden; }
.login-visual-content { position: relative; z-index: 2; max-width: 420px; color: #fff; }
.login-logo { font-size: 64px; margin-bottom: 24px; animation: float 3s ease-in-out infinite; }
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.login-visual h2 { font-size: 36px; font-weight: 700; line-height: 1.3; margin-bottom: 16px; text-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.brand-name { background: linear-gradient(135deg, #fff 0%, #e8f5e9 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.login-visual p { font-size: 16px; line-height: 1.7; opacity: 0.95; margin-bottom: 40px; }
.login-features { display: flex; flex-direction: column; gap: 16px; }
.feature-item { display: flex; align-items: center; gap: 14px; font-size: 15px; font-weight: 500; background: rgba(255,255,255,0.12); padding: 14px 20px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.15); transition: all 0.3s ease; }
.feature-item:hover { background: rgba(255,255,255,0.2); transform: translateX(8px); }
.feature-icon { font-size: 22px; }
.shape { position: absolute; border-radius: 50%; background: rgba(255,255,255,0.08); animation: shapeMove 20s linear infinite; }
.shape-1 { width: 400px; height: 400px; top: -100px; right: -100px; animation-duration: 25s; }
.shape-2 { width: 300px; height: 300px; bottom: -50px; left: -50px; animation-duration: 30s; animation-direction: reverse; }
.shape-3 { width: 200px; height: 200px; top: 50%; left: 50%; animation-duration: 20s; }
@keyframes shapeMove { 0% { transform: rotate(0deg) translate(0, 0); } 33% { transform: rotate(120deg) translate(30px, 30px); } 66% { transform: rotate(240deg) translate(-20px, 20px); } 100% { transform: rotate(360deg) translate(0, 0); } }
.login-form-section { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; background: linear-gradient(180deg, #fafbfa 0%, #f0f7f0 100%); position: relative; }
.login-form-container { width: 100%; max-width: 440px; }
.alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; animation: slideDown 0.4s ease; }
@keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
.alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #4caf50; }
.alert-error { background: #ffebee; color: #c62828; border-left: 4px solid #ef5350; }
.alert-icon { font-weight: 700; font-size: 16px; }
.login-header { margin-bottom: 32px; }
.login-header h1 { font-size: 32px; font-weight: 800; color: #1b5e20; margin-bottom: 8px; letter-spacing: -0.5px; }
.login-header p { color: #78909c; font-size: 15px; }
.login-header p strong { color: #2e7d32; }

/* OTP Inputs */
.otp-inputs { display: flex; gap: 10px; justify-content: center; margin-bottom: 32px; }
.otp-digit { width: 56px; height: 64px; border: 2.5px solid #e0e7e0; border-radius: 14px; font-size: 24px; font-weight: 700; text-align: center; color: #2e7d32; background: #fff; transition: all 0.3s; outline: none; }
.otp-digit:focus { border-color: #4caf50; box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.08); transform: translateY(-2px); }
.otp-digit.filled { background: #e8f5e9; border-color: #4caf50; }

/* Test OTP Box */
.test-otp-box { background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); border: 2px dashed #ff9800; border-radius: 14px; padding: 24px; margin-bottom: 24px; text-align: center; animation: slideDown 0.4s ease; }
.test-otp-header { font-size: 14px; font-weight: 700; color: #e65100; margin-bottom: 12px; }
.test-otp-code { font-size: 36px; font-weight: 800; color: #e65100; letter-spacing: 8px; font-family: 'Courier New', monospace; margin-bottom: 8px; }
.test-otp-email { font-size: 13px; color: #bf360c; margin-bottom: 8px; }
.test-otp-note { font-size: 11px; color: #ff9800; font-weight: 500; }

.btn-login { width: 100%; padding: 16px; border: none; border-radius: 14px; background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%); color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 20px rgba(46, 125, 50, 0.2); }
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(46, 125, 50, 0.35); }
.btn-login:active { transform: translateY(0); }
.btn-icon { transition: transform 0.3s; }
.btn-login:hover .btn-icon { transform: translateX(4px); }
.btn-loader { position: absolute; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.8s linear infinite; opacity: 0; transition: opacity 0.3s; }
.btn-login.loading .btn-text, .btn-login.loading .btn-icon { opacity: 0; }
.btn-login.loading .btn-loader { opacity: 1; }
@keyframes spin { to { transform: rotate(360deg); } }
.login-footer { text-align: center; margin-top: 28px; }
.login-footer p { color: #78909c; font-size: 15px; font-weight: 500; }
.login-footer a { color: #2e7d32; font-weight: 700; text-decoration: none; position: relative; }
.login-footer a::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: #4caf50; transition: width 0.3s; }
.login-footer a:hover::after { width: 100%; }

@media (max-width: 900px) { .login-wrapper { flex-direction: column; } .login-visual { padding: 40px 24px; min-height: auto; } .login-visual h2 { font-size: 28px; } .login-features { flex-direction: row; flex-wrap: wrap; } .feature-item { flex: 1; min-width: 200px; } .login-form-section { padding: 32px 24px; } }
@media (max-width: 480px) { .login-visual { display: none; } .login-form-section { padding: 24px 20px; } .otp-digit { width: 44px; height: 52px; font-size: 20px; } }
</style>

<script>
(function() {
    const form = document.getElementById('otpForm');
    const btnSubmit = document.getElementById('btnSubmit');
    const digits = document.querySelectorAll('.otp-digit');
    const fullOtp = document.getElementById('fullOtp');

    // Auto-focus and auto-advance
    digits.forEach((digit, index) => {
        digit.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value) {
                this.classList.add('filled');
                // Move to next
                if (index < digits.length - 1) {
                    digits[index + 1].focus();
                }
            } else {
                this.classList.remove('filled');
            }
            
            updateFullOtp();
        });

        // Handle backspace
        digit.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && index > 0) {
                digits[index - 1].focus();
            }
        });

        // Paste handling
        digit.addEventListener('paste', function(e) {
            e.preventDefault();
            const pasted = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            
            pasted.split('').forEach((num, i) => {
                if (digits[i]) {
                    digits[i].value = num;
                    digits[i].classList.add('filled');
                }
            });
            
            if (digits[pasted.length - 1]) {
                digits[pasted.length - 1].focus();
            }
            
            updateFullOtp();
        });
    });

    function updateFullOtp() {
        let otp = '';
        digits.forEach(d => otp += d.value);
        fullOtp.value = otp;
    }

    form.addEventListener('submit', function(e) {
        updateFullOtp();
        
        if (fullOtp.value.length !== 6) {
            e.preventDefault();
            digits.forEach(d => d.style.borderColor = '#ef5350');
            setTimeout(() => {
                digits.forEach(d => d.style.borderColor = '');
            }, 2000);
            return;
        }

        btnSubmit.classList.add('loading');
        btnSubmit.disabled = true;
    });
})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/auth/verify-otp.blade.php ENDPATH**/ ?>