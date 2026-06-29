<?php $__env->startSection('title', 'Counsellor Reset Password'); ?>

<?php $__env->startSection('content'); ?>

<div class="login-wrapper">
    
    <div class="login-visual">
        <div class="login-visual-content">
            <div class="login-logo">🔑</div>
            <h2>Create New<br><span class="brand-name">Password</span></h2>
            <p>Choose a strong password for your counsellor account.</p>
            
            <div class="login-features">
                <div class="feature-item">
                    <span class="feature-icon">🔒</span>
                    <span>Min 6 characters</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🛡️</span>
                    <span>Secure & encrypted</span>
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

            <div class="login-header">
                <h1>New Password</h1>
                <p>Set a new password for <strong><?php echo e($email); ?></strong></p>
            </div>

            <form action="<?php echo e(route('counsellor.password.update')); ?>" method="POST" id="resetForm">
                <?php echo csrf_field(); ?>

                <div class="floating-field has-value">
                    <input type="email" class="form-input" value="<?php echo e($email); ?>" disabled>
                    <label>Email Address</label>
                    <span class="field-icon">📧</span>
                    <span class="field-line"></span>
                </div>

                <div class="floating-field">
                    <input type="password" name="password" id="password" class="form-input" 
                           placeholder=" " required minlength="6">
                    <label for="password">New Password</label>
                    <span class="field-icon">🔒</span>
                    <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                    <span class="field-line"></span>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-text"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="floating-field">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" 
                           placeholder=" " required>
                    <label for="password_confirmation">Confirm Password</label>
                    <span class="field-icon">🔒</span>
                    <span class="toggle-password" onclick="togglePassword('password_confirmation')">👁️</span>
                    <span class="field-line"></span>
                </div>

                <button type="submit" class="btn-login" id="btnSubmit">
                    <span class="btn-text">Reset Password</span>
                    <span class="btn-icon">→</span>
                    <div class="btn-loader"></div>
                </button>

            </form>

            <div class="login-footer">
                <p>Back to <a href="<?php echo e(route('counsellor.login')); ?>">Sign In</a></p>
            </div>

        </div>
    </div>
</div>

<style>
/* Same blue theme */
.login-wrapper { display: flex; min-height: 100vh; width: 100%; font-family: inherit; }
.login-visual { flex: 1; background: linear-gradient(135deg, #0d47a1 0%, #1565c0 20%, #1976d2 40%, #42a5f5 60%, #64b5f6 80%, #90caf9 100%); display: flex; align-items: center; justify-content: center; padding: 60px; position: relative; overflow: hidden; }
.login-visual-content { position: relative; z-index: 2; max-width: 420px; color: #fff; }
.login-logo { font-size: 64px; margin-bottom: 24px; animation: float 3s ease-in-out infinite; }
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.login-visual h2 { font-size: 36px; font-weight: 700; line-height: 1.3; margin-bottom: 16px; text-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.brand-name { background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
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
.login-form-section { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; background: linear-gradient(180deg, #f5f9ff 0%, #e3f2fd 100%); position: relative; }
.login-form-container { width: 100%; max-width: 440px; }
.alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; animation: slideDown 0.4s ease; }
@keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
.alert-success { background: #e3f2fd; color: #1565c0; border-left: 4px solid #1976d2; }
.alert-error { background: #ffebee; color: #c62828; border-left: 4px solid #ef5350; }
.alert-icon { font-weight: 700; font-size: 16px; }
.login-header { margin-bottom: 32px; }
.login-header h1 { font-size: 32px; font-weight: 800; color: #0d47a1; margin-bottom: 8px; letter-spacing: -0.5px; }
.login-header p { color: #546e7a; font-size: 15px; }
.login-header p strong { color: #1565c0; }
.floating-field { position: relative; margin-bottom: 24px; }
.floating-field .form-input { width: 100%; padding: 18px 16px 18px 48px; border: 2.5px solid #e0e7e0; border-radius: 14px; font-size: 15px; font-family: inherit; background: #fff; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); outline: none; box-sizing: border-box; color: #263238; }
.floating-field .form-input:hover { border-color: #bbdefb; background: #f5f9ff; }
.floating-field .form-input:focus { border-color: #1976d2; background: #fff; box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.08), 0 4px 20px rgba(25, 118, 210, 0.08); }
.floating-field label { position: absolute; left: 48px; top: 50%; transform: translateY(-50%); font-size: 15px; color: #90a4ae; pointer-events: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: transparent; padding: 0 4px; font-weight: 500; }
.floating-field .form-input:focus + label, .floating-field.has-value label, .floating-field .form-input:not(:placeholder-shown) + label { top: 0; left: 16px; transform: translateY(-50%) scale(0.85); color: #1976d2; font-weight: 700; background: #fff; }
.floating-field .form-input:focus + label { color: #0d47a1; }
.field-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 18px; opacity: 0.6; transition: all 0.3s; pointer-events: none; }
.floating-field .form-input:focus ~ .field-icon { opacity: 1; transform: translateY(-50%) scale(1.1); }
.field-line { position: absolute; bottom: 0; left: 50%; width: 0; height: 3px; background: linear-gradient(90deg, #1976d2, #42a5f5); border-radius: 0 0 14px 14px; transition: all 0.3s ease; }
.floating-field .form-input:focus ~ .field-line { left: 0; width: 100%; }
.toggle-password { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; opacity: 0.5; font-size: 18px; transition: all 0.3s; user-select: none; }
.toggle-password:hover { opacity: 1; transform: translateY(-50%) scale(1.1); }
.error-text { display: block; font-size: 12px; color: #ef5350; margin-top: 6px; margin-left: 4px; font-weight: 600; }
.btn-login { width: 100%; padding: 16px; border: none; border-radius: 14px; background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%); color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 20px rgba(21, 101, 192, 0.2); }
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(21, 101, 192, 0.35); }
.btn-login:active { transform: translateY(0); }
.btn-icon { transition: transform 0.3s; }
.btn-login:hover .btn-icon { transform: translateX(4px); }
.btn-loader { position: absolute; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.8s linear infinite; opacity: 0; transition: opacity 0.3s; }
.btn-login.loading .btn-text, .btn-login.loading .btn-icon { opacity: 0; }
.btn-login.loading .btn-loader { opacity: 1; }
@keyframes spin { to { transform: rotate(360deg); } }
.login-footer { text-align: center; margin-top: 28px; }
.login-footer p { color: #546e7a; font-size: 15px; font-weight: 500; }
.login-footer a { color: #1565c0; font-weight: 700; text-decoration: none; position: relative; }
.login-footer a::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: #1976d2; transition: width 0.3s; }
.login-footer a:hover::after { width: 100%; }
@media (max-width: 900px) { .login-wrapper { flex-direction: column; } .login-visual { padding: 40px 24px; min-height: auto; } .login-visual h2 { font-size: 28px; } .login-features { flex-direction: row; flex-wrap: wrap; } .feature-item { flex: 1; min-width: 200px; } .login-form-section { padding: 32px 24px; } }
@media (max-width: 480px) { .login-visual { display: none; } .login-form-section { padding: 24px 20px; } }
</style>

<script>
(function() {
    const form = document.getElementById('resetForm');
    const btnSubmit = document.getElementById('btnSubmit');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');

    window.togglePassword = function(id) {
        const input = document.getElementById(id);
        const toggle = input.parentElement.querySelector('.toggle-password');
        if (input.type === 'password') {
            input.type = 'text';
            toggle.textContent = '🙈';
        } else {
            input.type = 'password';
            toggle.textContent = '👁️';
        }
    };

    form.addEventListener('submit', function(e) {
        let valid = true;

        if (passwordInput.value.length < 6) {
            passwordInput.closest('.floating-field').classList.add('has-error');
            valid = false;
        }

        if (passwordInput.value !== confirmInput.value) {
            confirmInput.closest('.floating-field').classList.add('has-error');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            return;
        }

        btnSubmit.classList.add('loading');
        btnSubmit.disabled = true;
    });
})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/counsellor/auth/reset-password.blade.php ENDPATH**/ ?>