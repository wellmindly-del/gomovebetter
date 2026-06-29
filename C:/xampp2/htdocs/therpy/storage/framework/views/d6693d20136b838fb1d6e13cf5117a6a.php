<?php $__env->startSection('title', 'My Profile'); ?>
<?php $__env->startSection('page_title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="profile-page">
    
    <!-- Profile Header Card -->
    <div class="profile-header-card">
        <div class="profile-cover"></div>
        <div class="profile-header-content">
            <div class="profile-avatar-wrapper" onclick="document.getElementById('profilePhotoInput').click()" style="cursor: pointer;" title="Click to change photo">
                <div class="profile-avatar" id="avatarPreview">
                    <?php if($userDetail && $userDetail->profile_photo): ?>
                        <img src="<?php echo e(asset('public/' . $userDetail->profile_photo)); ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 24px;">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div class="avatar-badge">
                    <i class="fas fa-camera"></i>
                </div>
                <!-- Hidden file input -->
                <input type="file" id="profilePhotoInput" name="profile_photo" accept="image/*" style="display: none;" onchange="previewPhoto(this)">
            </div>
            <div class="profile-info">
                <h2><?php echo e(Auth::user()->name); ?></h2>
                <p class="profile-role">Super Administrator</p>
                <p class="profile-email"><i class="fas fa-envelope"></i> <?php echo e(Auth::user()->email); ?></p>
                <p class="profile-since"><i class="fas fa-calendar"></i> Member since <?php echo e(Auth::user()->created_at->format('M Y')); ?></p>
            </div>
            <div class="profile-actions">
                <button type="button" class="btn btn-primary" onclick="toggleEditMode()">
                    <i class="fas fa-pen"></i> Edit Profile
                </button>
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Left: Personal Info -->
        <div class="profile-section">
            <div class="content-card">
                <div class="card-header-flex">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                </div>
                
                <!-- View Mode -->
                <div class="profile-view" id="profileView">
                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value"><?php echo e(Auth::user()->name); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Address</span>
                        <span class="info-value"><?php echo e(Auth::user()->email); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Phone Number</span>
                        <span class="info-value"><?php echo e($userDetail->phone_number ?? Auth::user()->phone ?? 'Not set'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Role</span>
                        <span class="info-value"><span class="role-badge">Super Admin</span></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value"><span class="status-badge status-active">Active</span></span>
                    </div>
                </div>

                <!-- Edit Mode -->
                <form class="profile-edit" id="profileEdit" style="display: none;" action="<?php echo e(route('admin.profile.update')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <!-- Hidden file input for photo (syncs with header) -->
                    <input type="file" id="editPhotoInput" name="profile_photo" accept="image/*" style="display: none;">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo e(Auth::user()->name); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo e(Auth::user()->email); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="<?php echo e(Auth::user()->phone); ?>" placeholder="Enter phone number">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-ghost" onclick="toggleEditMode()">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Password & Security -->
        <div class="profile-section">
            <div class="content-card">
                <div class="card-header-flex">
                    <h3><i class="fas fa-lock"></i> Security</h3>
                </div>
                
                <form action="<?php echo e(route('admin.profile.password')); ?>" method="POST" class="password-form">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="form-group">
                        <label>Current Password</label>
                        <div class="password-input">
                            <input type="password" name="current_password" id="currentPass" placeholder="Enter current password" required>
                            <button type="button" class="toggle-pass" onclick="togglePass('currentPass')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <?php $__errorArgs = ['current_password'];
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
                    
                    <div class="form-group">
                        <label>New Password</label>
                        <div class="password-input">
                            <input type="password" name="new_password" id="newPass" placeholder="Enter new password" required>
                            <button type="button" class="toggle-pass" onclick="togglePass('newPass')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <div class="password-input">
                            <input type="password" name="new_password_confirmation" id="confirmPass" placeholder="Confirm new password" required>
                            <button type="button" class="toggle-pass" onclick="togglePass('confirmPass')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="password-strength" id="passStrength">
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <span class="strength-text" id="strengthText">Enter password</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
            </div>

            <!-- Activity Log -->
            <div class="content-card" style="margin-top: 24px;">
                <div class="card-header-flex">
                    <h3><i class="fas fa-clock-rotate-left"></i> Recent Activity</h3>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon blue"><i class="fas fa-sign-in-alt"></i></div>
                        <div class="activity-content">
                            <p>Logged in from new device</p>
                            <span><?php echo e(now()->subMinutes(5)->diffForHumans()); ?></span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon green"><i class="fas fa-user-edit"></i></div>
                        <div class="activity-content">
                            <p>Profile updated</p>
                            <span><?php echo e(Auth::user()->updated_at->diffForHumans()); ?></span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon purple"><i class="fas fa-shield-alt"></i></div>
                        <div class="activity-content">
                            <p>Password last changed</p>
                            <span><?php echo e(Auth::user()->updated_at->diffForHumans()); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
.profile-page { max-width: 1200px; margin: 0 auto; }

/* Header Card */
.profile-header-card {
    background: #fff;
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm), 0 0 0 1px rgba(226, 232, 240, 0.6);
    overflow: hidden;
    margin-bottom: 24px;
    position: relative;
}

.profile-cover {
    height: 140px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed, #a855f7);
    position: relative;
}

.profile-cover::after {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.profile-header-content {
    padding: 0 32px 24px;
    display: flex;
    align-items: flex-end;
    gap: 24px;
    position: relative;
}

.profile-avatar-wrapper {
    position: relative;
    margin-top: -50px;
    flex-shrink: 0;
    transition: transform 0.2s;
}

.profile-avatar-wrapper:hover {
    transform: scale(1.05);
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 24px;
    background: linear-gradient(135deg, #4f46e5, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 36px;
    font-weight: 800;
    border: 4px solid #fff;
    box-shadow: 0 8px 24px rgba(79, 70, 229, 0.3);
    overflow: hidden;
}

.avatar-badge {
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 28px;
    height: 28px;
    background: #10b981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 12px;
    border: 3px solid #fff;
    transition: all 0.2s;
}

.profile-avatar-wrapper:hover .avatar-badge {
    background: #4f46e5;
    transform: scale(1.1);
}

.profile-info { flex: 1; padding-bottom: 4px; }

.profile-info h2 {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
}

.profile-role {
    font-size: 13px;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 8px;
}

.profile-email, .profile-since {
    font-size: 13px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 4px;
}

.profile-actions { padding-bottom: 8px; }

/* Grid Layout */
.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

@media (max-width: 900px) {
    .profile-grid { grid-template-columns: 1fr; }
    .profile-header-content { flex-direction: column; align-items: center; text-align: center; padding: 0 20px 24px; }
    .profile-info { text-align: center; }
}

/* Info Rows */
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 25px;
    border-bottom: 1px solid #f1f5f9;
}

.info-row:last-child { border-bottom: none; }

.info-label {
    font-size: 13px;
    color: #64748b;
    font-weight: 600;
}

.info-value {
    font-size: 14px;
    color: #0f172a;
    font-weight: 600;
}

.role-badge {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status-active {
    background: #d1fae5;
    color: #065f46;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

/* Form Styles */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
}

.form-group {
    margin-bottom: 16px;
    padding: 5px 25px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    font-family: inherit;
    background: #fff;
    transition: all 0.2s;
}

.form-group input:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
}

.password-input {
    position: relative;
}

.password-input input { padding-right: 44px; }

.toggle-pass {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 14px;
    padding: 4px;
}

.toggle-pass:hover { color: #4f46e5; }

.password-strength {
    margin: 12px 0 20px;
    padding: 5px 25px;
}

.strength-bar {
    height: 4px;
    background: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 6px;
}

.strength-fill {
    height: 100%;
    width: 0;
    border-radius: 4px;
    transition: all 0.3s;
}

.strength-text {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
}

.btn-full { width: fit-content; margin: 30px;}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 20px;
    padding: 20px;
    border-top: 1px solid #f1f5f9;
}

.error-text {
    font-size: 12px;
    color: #ef4444;
    margin-top: 4px;
    display: block;
}

/* Activity List */
.activity-list { padding: 8px 26px; }

.activity-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid #f8fafc;
}

.activity-item:last-child { border-bottom: none; }

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.activity-icon.blue { background: #eef2ff; color: #4f46e5; }
.activity-icon.green { background: #d1fae5; color: #059669; }
.activity-icon.purple { background: #f3e8ff; color: #7c3aed; }

.activity-content p {
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 2px;
}

.activity-content span {
    font-size: 12px;
    color: #94a3b8;
}

/* Photo Upload Overlay */
.photo-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
}

.profile-avatar-wrapper:hover .photo-overlay {
    opacity: 1;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function toggleEditMode() {
    const view = document.getElementById('profileView');
    const edit = document.getElementById('profileEdit');
    
    if (view.style.display === 'none') {
        view.style.display = 'block';
        edit.style.display = 'none';
    } else {
        view.style.display = 'none';
        edit.style.display = 'block';
    }
}

function togglePass(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Photo Preview Function
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover; border-radius: 24px;">';
            
            // Sync with edit form
            const editInput = document.getElementById('editPhotoInput');
            const dt = new DataTransfer();
            dt.items.add(input.files[0]);
            editInput.files = dt.files;
        };
        
        reader.readAsDataURL(input.files[0]);
        
        // Auto open edit mode if not already
        const edit = document.getElementById('profileEdit');
        if (edit.style.display === 'none') {
            toggleEditMode();
        }
    }
}

// Password strength checker
document.getElementById('newPass')?.addEventListener('input', function() {
    const val = this.value;
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    
    let strength = 0;
    if (val.length >= 6) strength++;
    if (val.length >= 10) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;
    
    const colors = ['#ef4444', '#f59e0b', '#3b82f6', '#10b981', '#10b981'];
    const labels = ['Too weak', 'Weak', 'Fair', 'Good', 'Strong'];
    
    fill.style.width = (strength / 5 * 100) + '%';
    fill.style.background = colors[strength - 1] || '#e2e8f0';
    text.textContent = labels[strength - 1] || 'Enter password';
    text.style.color = colors[strength - 1] || '#94a3b8';
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/profile/index.blade.php ENDPATH**/ ?>