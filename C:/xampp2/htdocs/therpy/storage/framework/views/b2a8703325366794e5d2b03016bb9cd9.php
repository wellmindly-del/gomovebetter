<?php $__env->startSection('title', 'Join as Professional'); ?>

<?php $__env->startSection('content'); ?>


<div class="reg-hero" style="background: linear-gradient(135deg, #1565c0 0%, #1976d2 30%, #42a5f5 70%, #90caf9 100%);">
    <div class="reg-hero-content">
        <h1>Join Aasra Circle</h1>
        <p>Apply to become a Counsellor in just a few steps</p>
    </div>
</div>

<section class="reg-section">
    <div class="reg-container">

        
        <div class="steps-nav">
            <div class="step-item active" data-step="1">
                <div class="step-circle">1</div>
                <span class="step-label">Account</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item" data-step="2">
                <div class="step-circle">2</div>
                <span class="step-label">Personal</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item" data-step="3">
                <div class="step-circle">3</div>
                <span class="step-label">Address</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item" data-step="4">
                <div class="step-circle">4</div>
                <span class="step-label">Professional</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item" data-step="5">
                <div class="step-circle">5</div>
                <span class="step-label">Profile</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item" data-step="6">
                <div class="step-circle">6</div>
                <span class="step-label">Review</span>
            </div>
        </div>

        <form action="<?php echo e(route('counsellor.register')); ?>" method="POST" id="registerForm" enctype="multipart/form-data" novalidate>
            <?php echo csrf_field(); ?>

            
            <div class="step-panel active" id="step-1">
                <div class="panel-header">
                    <!-- <div class="panel-icon">👤</div> -->
                    <h2>Account Information</h2>
                    <p>Let's start with your basic login details</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field full-width">
                        <input type="text" name="name" id="name" class="form-input" placeholder=" " value="<?php echo e(old('name')); ?>" required>
                        <label for="name">Full Name <span class="req">*</span></label>
                        <!-- <span class="field-icon">👤</span> -->
                        <span class="error-msg" id="error-name"></span>
                    </div>

                    <div class="floating-field">
                        <input type="email" name="email" id="email" class="form-input" placeholder=" " value="<?php echo e(old('email')); ?>" required>
                        <label for="email">Email Address <span class="req">*</span></label>
                        <!-- <span class="field-icon">📧</span> -->
                        <span class="error-msg" id="error-email"></span>
                    </div>

                    <div class="floating-field">
                        <input type="tel" name="phone" id="phone" class="form-input" placeholder=" " value="<?php echo e(old('phone')); ?>" required>
                        <label for="phone">Phone Number <span class="req">*</span></label>
                        <!-- <span class="field-icon">📱</span> -->
                        <span class="error-msg" id="error-phone"></span>
                    </div>

                    <div class="floating-field">
                        <input type="password" name="password" id="password" class="form-input" placeholder=" " required>
                        <label for="password">Password <span class="req">*</span></label>
                        <span class="field-icon toggle-password" onclick="togglePassword('password')">👁️</span>
                        <span class="error-msg" id="error-password"></span>
                    </div>

                    <div class="floating-field">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" placeholder=" " required>
                        <label for="password_confirmation">Confirm Password <span class="req">*</span></label>
                        <span class="field-icon toggle-password" onclick="togglePassword('password_confirmation')">👁️</span>
                        <span class="error-msg" id="error-password_confirmation"></span>
                    </div>
                </div>

                <div class="password-strength" id="password-strength">
                    <div class="strength-bar">
                        <div class="strength-fill" id="strength-fill"></div>
                    </div>
                    <span class="strength-text" id="strength-text">Enter password</span>
                </div>

                <div class="password-hints">
                    <span id="hint-length">✓ At least 6 characters</span>
                    <span id="hint-upper">✓ One uppercase letter</span>
                    <span id="hint-number">✓ One number</span>
                    <span id="hint-special">✓ One special character</span>
                </div>
            </div>

            
            <div class="step-panel" id="step-2">
                <div class="panel-header">
                    <!-- <div class="panel-icon">🧑‍💼</div> -->
                    <h2>Personal Details</h2>
                    <p>Tell us a bit more about yourself</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field select-field">
                        <select name="gender" id="gender" class="form-input" required>
                            <option value="" disabled <?php echo e(old('gender') ? '' : 'selected'); ?>></option>
                            <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>>Male</option>
                            <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>>Female</option>
                            <option value="other" <?php echo e(old('gender') == 'other' ? 'selected' : ''); ?>>Other</option>
                            <option value="prefer_not_to_say" <?php echo e(old('gender') == 'prefer_not_to_say' ? 'selected' : ''); ?>>Prefer not to say</option>
                        </select>
                        <label for="gender">Gender <span class="req">*</span></label>
                        <!-- <span class="field-icon">⚧</span> -->
                        <span class="error-msg" id="error-gender"></span>
                    </div>

                    <div class="floating-field">
                        <input type="date" name="dob" id="dob" class="form-input" placeholder=" " value="<?php echo e(old('dob')); ?>" required>
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <!-- <span class="field-icon">🎂</span> -->
                        <span class="error-msg" id="error-dob"></span>
                    </div>

                    <div class="floating-field">
                        <input type="number" name="age" id="age" class="form-input" placeholder=" " value="<?php echo e(old('age')); ?>" required>
                        <label for="age">Age <span class="req">*</span></label>
                        <!-- <span class="field-icon">🔢</span> -->
                        <span class="error-msg" id="error-age"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="language" id="language" class="form-input" placeholder=" " value="<?php echo e(old('language')); ?>">
                        <label for="language">Languages You Speak</label>
                        <!-- <span class="field-icon">🗣️</span> -->
                        <span class="error-msg" id="error-language"></span>
                    </div>
                </div>

                <div class="upload-field">
                    <label class="upload-label">
                        <input type="file" name="profile_photo" id="profile_photo" class="upload-input" accept="image/*" onchange="previewImage(this)">
                        <div class="upload-box" id="upload-box">
                            <div class="upload-preview" id="upload-preview">
                                <!-- <span class="upload-icon">📷</span> -->
                                <span class="upload-text">Drop your photo here or click to browse</span>
                                <span class="upload-hint">JPG, PNG up to 2MB</span>
                            </div>
                            <img id="preview-img" class="preview-img" style="display:none;">
                            <button type="button" class="remove-img" id="remove-img" onclick="removeImage()" style="display:none;">✕</button>
                        </div>
                    </label>
                    <span class="error-msg" id="error-profile_photo"></span>
                </div>
            </div>

            
            <div class="step-panel" id="step-3">
                <div class="panel-header">
                    <!-- <div class="panel-icon">🏠</div> -->
                    <h2>Address Details</h2>
                    <p>Where is your practice located?</p>
                </div>

                <div class="form-grid">
                    <div class="floating-field full-width">
                        <input type="text" name="address_line1" id="address_line1" class="form-input" placeholder=" " value="<?php echo e(old('address_line1')); ?>">
                        <label for="address_line1">Address Line 1</label>
                        <!-- <span class="field-icon">🏠</span> -->
                        <span class="error-msg" id="error-address_line1"></span>
                    </div>

                    <div class="floating-field full-width">
                        <input type="text" name="address_line2" id="address_line2" class="form-input" placeholder=" " value="<?php echo e(old('address_line2')); ?>">
                        <label for="address_line2">Address Line 2 (Optional)</label>
                        <!-- <span class="field-icon">🏢</span> -->
                        <span class="error-msg" id="error-address_line2"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="city" id="city" class="form-input" placeholder=" " value="<?php echo e(old('city')); ?>">
                        <label for="city">City</label>
                        <!-- <span class="field-icon">🌆</span> -->
                        <span class="error-msg" id="error-city"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="state" id="state" class="form-input" placeholder=" " value="<?php echo e(old('state')); ?>">
                        <label for="state">State</label>
                        <!-- <span class="field-icon">🗺️</span> -->
                        <span class="error-msg" id="error-state"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="country" id="country" class="form-input" placeholder=" " value="<?php echo e(old('country')); ?>">
                        <label for="country">Country</label>
                        <!-- <span class="field-icon">🌍</span> -->
                        <span class="error-msg" id="error-country"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="postal_code" id="postal_code" class="form-input" placeholder=" " value="<?php echo e(old('postal_code')); ?>">
                        <label for="postal_code">Postal Code</label>
                        <!-- <span class="field-icon">📮</span> -->
                        <span class="error-msg" id="error-postal_code"></span>
                    </div>
                </div>
            </div>

            
            <div class="step-panel" id="step-4">
                <div class="panel-header">
                    <!-- <div class="panel-icon">🎓</div> -->
                    <h2>Professional Information</h2>
                    <p>Your credentials and practice details</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field">
                        <input type="text" name="specialization" id="specialization" class="form-input" placeholder=" " value="<?php echo e(old('specialization')); ?>" required>
                        <label for="specialization">Specialization <span class="req">*</span></label>
                        <!-- <span class="field-icon">🎯</span> -->
                        <span class="error-msg" id="error-specialization"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="qualification" id="qualification" class="form-input" placeholder=" " value="<?php echo e(old('qualification')); ?>" required>
                        <label for="qualification">Qualifications <span class="req">*</span></label>
                        <!-- <span class="field-icon">📜</span> -->
                        <span class="error-msg" id="error-qualification"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="experience" id="experience" class="form-input" required>
                            <option value="" disabled <?php echo e(old('experience') ? '' : 'selected'); ?>></option>
                            <option value="1-2 years" <?php echo e(old('experience') == '1-2 years' ? 'selected' : ''); ?>>1-2 years</option>
                            <option value="3-5 years" <?php echo e(old('experience') == '3-5 years' ? 'selected' : ''); ?>>3-5 years</option>
                            <option value="5-7 years" <?php echo e(old('experience') == '5-7 years' ? 'selected' : ''); ?>>5-7 years</option>
                            <option value="7+ years" <?php echo e(old('experience') == '7+ years' ? 'selected' : ''); ?>>7+ years</option>
                        </select>
                        <label for="experience">Years of Experience <span class="req">*</span></label>
                        <!-- <span class="field-icon">⏳</span> -->
                        <span class="error-msg" id="error-experience"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="reg_no" id="reg_no" class="form-input" placeholder=" " value="<?php echo e(old('reg_no')); ?>">
                        <label for="reg_no">Registration / License No.</label>
                        <!-- <span class="field-icon">🆔</span> -->
                        <span class="error-msg" id="error-reg_no"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="fee" id="fee" class="form-input" placeholder=" " value="<?php echo e(old('fee')); ?>" required>
                        <!-- <label for="fee">Consultation Fee</label> -->
                        <label for="fee">Consultation Fee <span class="req">*</span></label>
                        <!-- <span class="field-icon">💰</span> -->
                        <span class="error-msg" id="error-fee"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="currency" id="currency" class="form-input">
                            <option value="" disabled <?php echo e(old('currency') ? '' : 'selected'); ?>></option>
                            <option value="INR" <?php echo e(old('currency') == 'INR' ? 'selected' : ''); ?>>INR (₹)</option>
                            <option value="USD" <?php echo e(old('currency') == 'USD' ? 'selected' : ''); ?>>USD ($)</option>
                            <option value="EUR" <?php echo e(old('currency') == 'EUR' ? 'selected' : ''); ?>>EUR (€)</option>
                            <option value="GBP" <?php echo e(old('currency') == 'GBP' ? 'selected' : ''); ?>>GBP (£)</option>
                        </select>
                        <label for="currency">Currency</label>
                        <!-- <span class="field-icon">💱</span> -->
                        <span class="error-msg" id="error-currency"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="mode_session" id="mode_session" class="form-input">
                            <option value="" disabled <?php echo e(old('mode_session') ? '' : 'selected'); ?>></option>
                            <option value="Online" <?php echo e(old('mode_session') == 'Online' ? 'selected' : ''); ?>>Online</option>
                            <option value="In-Person" <?php echo e(old('mode_session') == 'In-Person' ? 'selected' : ''); ?>>In-Person</option>
                            <option value="Both" <?php echo e(old('mode_session') == 'Both' ? 'selected' : ''); ?>>Both</option>
                        </select>
                        <label for="mode_session">Session Mode</label>
                        <!-- <span class="field-icon">💻</span> -->
                        <span class="error-msg" id="error-mode_session"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="session_duration" id="session_duration" class="form-input">
                            <option value="" disabled <?php echo e(old('session_duration') ? '' : 'selected'); ?>></option>
                            <option value="30 min" <?php echo e(old('session_duration') == '30 min' ? 'selected' : ''); ?>>30 min</option>
                            <option value="45 min" <?php echo e(old('session_duration') == '45 min' ? 'selected' : ''); ?>>45 min</option>
                            <option value="50 min" <?php echo e(old('session_duration') == '50 min' ? 'selected' : ''); ?>>50 min</option>
                            <option value="60 min" <?php echo e(old('session_duration') == '60 min' ? 'selected' : ''); ?>>60 min</option>
                            <option value="90 min" <?php echo e(old('session_duration') == '90 min' ? 'selected' : ''); ?>>90 min</option>
                        </select>
                        <label for="session_duration">Session Duration</label>
                        <!-- <span class="field-icon">⏱️</span> -->
                        <span class="error-msg" id="error-session_duration"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="online_method" id="online_method" class="form-input">
                            <option value="" disabled <?php echo e(old('online_method') ? '' : 'selected'); ?>></option>
                            <option value="Yes" <?php echo e(old('online_method') == 'Yes' ? 'selected' : ''); ?>>Yes</option>
                            <option value="No" <?php echo e(old('online_method') == 'No' ? 'selected' : ''); ?>>No</option>
                        </select>
                        <label for="online_method">Online Platform</label>
                        <!-- <span class="field-icon">📹</span> -->
                        <span class="error-msg" id="error-online_method"></span>
                    </div>
                </div>
            </div>

            
            <div class="step-panel" id="step-5">
                <div class="panel-header">
                    <!-- <div class="panel-icon">✨</div> -->
                    <h2>Profile & Social Links</h2>
                    <p>Help clients know you better</p>
                </div>

                <div class="form-grid">
                    <div class="floating-field full-width textarea-field">
                        <textarea name="bio" id="bio" class="form-input" placeholder=" " rows="4"><?php echo e(old('bio')); ?></textarea>
                        <label for="bio">About You / Bio</label>
                        <!-- <span class="field-icon">📝</span> -->
                        <span class="error-msg" id="error-bio"></span>
                    </div>

                    <div class="floating-field full-width textarea-field">
                        <textarea name="therapy_style" id="therapy_style" class="form-input" placeholder=" " rows="3"><?php echo e(old('therapy_style')); ?></textarea>
                        <label for="therapy_style">Therapy Approach / Style</label>
                        <!-- <span class="field-icon">🧠</span> -->
                        <span class="error-msg" id="error-therapy_style"></span>
                    </div>

                    <div class="floating-field full-width textarea-field">
                        <textarea name="achievements" id="achievements" class="form-input" placeholder=" " rows="3"><?php echo e(old('achievements')); ?></textarea>
                        <label for="achievements">Achievements & Awards</label>
                        <!-- <span class="field-icon">🏆</span> -->
                        <span class="error-msg" id="error-achievements"></span>
                    </div>

                    <div class="floating-field full-width textarea-field">
                        <textarea name="certificates" id="certificates" class="form-input" placeholder=" " rows="3"><?php echo e(old('certificates')); ?></textarea>
                        <label for="certificates">Certifications</label>
                        <!-- <span class="field-icon">📜</span> -->
                        <span class="error-msg" id="error-certificates"></span>
                    </div>
                </div>

                <div class="form-grid two-col" style="margin-top: 20px;">
                    <div class="floating-field">
                        <input type="url" name="linkedin" id="linkedin" class="form-input" placeholder=" " value="<?php echo e(old('linkedin')); ?>">
                        <label for="linkedin">LinkedIn Profile</label>
                        <!-- <span class="field-icon">💼</span> -->
                        <span class="error-msg" id="error-linkedin"></span>
                    </div>

                    <div class="floating-field">
                        <input type="url" name="instagram" id="instagram" class="form-input" placeholder=" " value="<?php echo e(old('instagram')); ?>">
                        <label for="instagram">Instagram</label>
                        <!-- <span class="field-icon">📸</span> -->
                        <span class="error-msg" id="error-instagram"></span>
                    </div>

                    <div class="floating-field">
                        <input type="url" name="facebook" id="facebook" class="form-input" placeholder=" " value="<?php echo e(old('facebook')); ?>">
                        <label for="facebook">Facebook</label>
                        <!-- <span class="field-icon">👥</span> -->
                        <span class="error-msg" id="error-facebook"></span>
                    </div>

                    <div class="floating-field">
                        <input type="url" name="websitelink" id="websitelink" class="form-input" placeholder=" " value="<?php echo e(old('websitelink')); ?>">
                        <label for="websitelink">Website / Portfolio</label>
                        <!-- <span class="field-icon">🌐</span> -->
                        <span class="error-msg" id="error-websitelink"></span>
                    </div>
                </div>
            </div>

            
            <div class="step-panel" id="step-6">
                <div class="panel-header">
                    <!-- <div class="panel-icon">✅</div> -->
                    <h2>Review & Submit</h2>
                    <p>Double-check your information before submitting your application</p>
                </div>

                <div class="review-grid" id="review-content">
                    
                </div>

                <div class="terms-field">
                    <label class="checkbox-modern" id="terms-label">
                        <input type="checkbox" name="terms" id="terms" value="1" <?php echo e(old('terms') ? 'checked' : ''); ?>>
                        <span class="checkmark"></span>
                        <span class="checkbox-text">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a> <span class="req">*</span></span>
                    </label>
                    <span class="error-msg" id="error-terms"></span>
                </div>
            </div>

            
            <div class="form-nav">
                <button type="button" class="btn btn-secondary" id="btn-prev" onclick="changeStep(-1)" style="display:none; margin-top:8px;">
                    ← Previous
                </button>
                <button type="button" class="btn btn-primary" id="btn-next" onclick="changeStep(1)" style="margin-top: 8px;">
                    Next Step →
                </button>
                <button type="submit" class="btn btn-success" id="btn-submit" style="display:none; margin-top: 8px;">
                    ✨ Submit Application
                </button>
            </div>

        </form>

        <div class="auth-footer-modern">
            <p>Already applied? <a href="<?php echo e(route('counsellor.login')); ?>">Sign in to your account</a></p>
            <p style="margin-top:8px;"><a href="<?php echo e(route('login')); ?>" style="color:#888;">← Back to Customer Login</a></p>
        </div>
    </div>
</section>

<style>
/* ===== ROOT & RESET ===== */
.reg-hero {
    padding: 60px 20px 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.reg-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 20px 20px;
    opacity: 0.3;
    animation: bgMove 20s linear infinite;
}
@keyframes bgMove {
    0% { transform: translate(0,0); }
    100% { transform: translate(20px, 20px); }
}
.reg-hero-content {
    position: relative;
    z-index: 1;
}
.reg-hero h1 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 12px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    letter-spacing: -0.5px;
}
.reg-hero p {
    font-size: 18px;
    color: rgba(255,255,255,0.9);
    font-weight: 400;
}

/* ===== CONTAINER ===== */
.reg-section {
    padding: 0 20px 60px;
    background: linear-gradient(180deg, #f0f4f8 0%, #e3f2fd 100%);
    min-height: 100vh;
}
.reg-container {
    max-width: 900px;
    margin: -40px auto 0;
    position: relative;
    z-index: 10;
}

/* ===== STEPS NAVIGATION ===== */
.steps-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    margin-bottom: 24px;
    gap: 0;
}
.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    position: relative;
    z-index: 2;
}
.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e3f2fd;
    color: #90caf9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 3px solid #e3f2fd;
}
.step-item.active .step-circle,
.step-item.completed .step-circle {
    background: #1976d2;
    color: #fff;
    border-color: #1976d2;
    box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
}
.step-item.completed .step-circle::after {
    content: '✓';
}
.step-item.completed .step-circle {
    font-size: 0;
}
.step-label {
    font-size: 12px;
    font-weight: 600;
    color: #9e9e9e;
    transition: all 0.3s;
    white-space: nowrap;
}
.step-item.active .step-label,
.step-item.completed .step-label {
    color: #1565c0;
}
.step-line {
    width: 40px;
    height: 3px;
    background: #e3f2fd;
    margin: 0 4px;
    margin-bottom: 20px;
    border-radius: 2px;
    transition: all 0.4s;
}
.step-line.completed {
    background: #1976d2;
}

@media (max-width: 768px) {
    .steps-nav {
        padding: 16px 10px;
    }
    .step-label {
        display: none;
    }
    .step-circle {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
    .step-line {
        width: 20px;
        margin-bottom: 0;
    }
}

/* ===== STEP PANELS ===== */
.step-panel {
    display: none;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.06);
    animation: panelIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.step-panel.active {
    display: block;
}
@keyframes panelIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.panel-header {
    text-align: center;
    margin-bottom: 36px;
}
.panel-icon {
    font-size: 48px;
    margin-bottom: 12px;
    display: inline-block;
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}
.panel-header h2 {
    font-size: 26px;
    font-weight: 700;
    color: #0d47a1;
    margin-bottom: 8px;
}
.panel-header p {
    color: #546e7a;
    font-size: 15px;
}

/* ===== FORM GRID ===== */
.form-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
}
.form-grid.two-col {
    grid-template-columns: 1fr 1fr;
}
@media (max-width: 640px) {
    .form-grid.two-col {
        grid-template-columns: 1fr;
    }
    .step-panel {
        padding: 24px 20px;
    }
}
.full-width {
    grid-column: 1 / -1;
}

/* ===== FLOATING FIELDS ===== */
.floating-field {
    position: relative;
}
.floating-field .form-input {
    width: 100%;
    padding: 16px 16px 16px 48px;
    border: 2.5px solid #e0e7e0;
    border-radius: 14px;
    font-size: 15px;
    font-family: inherit;
    background: #fafbfa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
    box-sizing: border-box;
    color: #2c3e2c;
}
.floating-field .form-input:hover {
    border-color: #bbdefb;
    background: #f5f9f5;
}
.floating-field .form-input:focus {
    border-color: #1976d2;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.08), 0 4px 12px rgba(25, 118, 210, 0.05);
}
.floating-field label {
    position: absolute;
    left: 48px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    color: #90a4ae;
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: transparent;
    padding: 0 4px;
    font-weight: 500;
}
.floating-field .form-input:focus + label,
.floating-field .form-input:not(:placeholder-shown) + label {
    top: 0;
    left: 16px;
    transform: translateY(-50%) scale(0.85);
    color: #1976d2;
    font-weight: 700;
    background: #fff;
}
.floating-field .form-input:focus + label {
    color: #0d47a1;
}

/* Textarea specific */
.textarea-field .form-input {
    padding-top: 20px;
    padding-bottom: 16px;
    min-height: 100px;
    resize: vertical;
}
.textarea-field label {
    top: 24px;
    transform: translateY(0);
}
.textarea-field .form-input:focus + label,
.textarea-field .form-input:not(:placeholder-shown) + label {
    top: 0;
    transform: translateY(-50%) scale(0.85);
}

/* Select specific */
.select-field .form-input {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%239e9e9e' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 40px;
}
.select-field select option:first-child {
    display: none;
}
.select-field label {
    top: 50%;
}
.select-field .form-input:focus + label,
.select-field .form-input:valid + label {
    top: 0;
    left: 16px;
    transform: translateY(-50%) scale(0.85);
    background: #fff;
    color: #1976d2;
    font-weight: 700;
}

/* Field Icons */
.field-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    opacity: 0.6;
    transition: all 0.3s;
    pointer-events: none;
}
.textarea-field .field-icon {
    top: 24px;
    transform: none;
}
.floating-field .form-input:focus ~ .field-icon {
    opacity: 1;
    transform: translateY(-50%) scale(1.1);
}
.textarea-field .form-input:focus ~ .field-icon {
    transform: scale(1.1);
}
.toggle-password {
    pointer-events: all;
    cursor: pointer;
    opacity: 0.5;
    left: auto;
    right: 16px;
}
.toggle-password:hover {
    opacity: 1;
}

/* Error States */
.floating-field.has-error .form-input {
    border-color: #ef5350;
    background: #fff5f5;
}
.floating-field.has-error label {
    color: #ef5350 !important;
}
.terms-field.has-error .checkbox-modern .checkmark {
    border-color: #ef5350;
    background: #fff5f5;
}
.terms-field.has-error .checkbox-modern .checkbox-text {
    color: #ef5350;
}
.error-msg {
    display: block;
    font-size: 12px;
    color: #ef5350;
    margin-top: 6px;
    margin-left: 4px;
    font-weight: 600;
    min-height: 18px;
    animation: shake 0.4s;
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-4px); }
    75% { transform: translateX(4px); }
}
.req {
    color: #ef5350;
}

/* ===== PASSWORD STRENGTH ===== */
.password-strength {
    margin-top: 16px;
    margin-bottom: 12px;
}
.strength-bar {
    height: 6px;
    background: #e3f2fd;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 8px;
}
.strength-fill {
    height: 100%;
    width: 0%;
    border-radius: 3px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.strength-fill.weak { width: 25%; background: #ef5350; }
.strength-fill.fair { width: 50%; background: #ffa726; }
.strength-fill.good { width: 75%; background: #ffee58; }
.strength-fill.strong { width: 100%; background: #66bb6a; }
.strength-text {
    font-size: 13px;
    font-weight: 600;
    color: #78909c;
}
.strength-text.weak { color: #ef5350; }
.strength-text.fair { color: #ffa726; }
.strength-text.good { color: #fbc02d; }
.strength-text.strong { color: #66bb6a; }

.password-hints {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 20px;
    margin-bottom: 8px;
}
.password-hints span {
    font-size: 12px;
    color: #b0bec5;
    font-weight: 500;
    transition: all 0.3s;
}
.password-hints span.valid {
    color: #66bb6a;
    font-weight: 700;
}
.password-hints span.valid::before {
    content: '✓ ';
}

/* ===== FILE UPLOAD ===== */
.upload-field {
    margin-top: 20px;
}
.upload-input {
    display: none;
}
.upload-box {
    border: 2.5px dashed #bbdefb;
    border-radius: 16px;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    background: #fafbfa;
    overflow: hidden;
}
.upload-box:hover {
    border-color: #1976d2;
    background: #f1f8ff;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(25, 118, 210, 0.08);
}
.upload-box.has-image {
    border-style: solid;
    border-color: #1976d2;
    padding: 0;
    height: 200px;
}
.upload-icon {
    font-size: 40px;
    display: block;
    margin-bottom: 12px;
}
.upload-text {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #1565c0;
    margin-bottom: 6px;
}
.upload-hint {
    display: block;
    font-size: 13px;
    color: #90a4ae;
}
.preview-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 14px;
}
.remove-img {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(239, 83, 80, 0.9);
    color: #fff;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 5;
}
.remove-img:hover {
    transform: scale(1.1);
    background: #e53935;
}

/* ===== FORM SECTION TITLE ===== */
.form-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #1565c0;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e3f2fd;
}

/* ===== CHECKBOX MODERN ===== */
.terms-field {
    margin-top: 24px;
    padding: 20px;
    background: #f5f9ff;
    border-radius: 14px;
    border: 2px solid #e3f2fd;
    transition: all 0.3s;
}
.terms-field:hover {
    border-color: #bbdefb;
}
.checkbox-modern {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    position: relative;
}
.checkbox-modern input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.checkmark {
    width: 24px;
    height: 24px;
    min-width: 24px;
    border: 2.5px solid #bbdefb;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    margin-top: 1px;
}
.checkbox-modern input:checked + .checkmark {
    background: #1976d2;
    border-color: #1976d2;
}
.checkbox-modern input:checked + .checkmark::after {
    content: '✓';
    color: #fff;
    font-size: 14px;
    font-weight: 700;
}
.checkbox-modern input:focus + .checkmark {
    box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.15);
}
.checkbox-text {
    font-size: 14px;
    color: #37474f;
    line-height: 1.5;
    font-weight: 500;
}
.checkbox-text a {
    color: #1565c0;
    font-weight: 700;
    text-decoration: none;
    border-bottom: 1px solid #bbdefb;
    transition: all 0.2s;
}
.checkbox-text a:hover {
    border-bottom-color: #1565c0;
}

/* ===== REVIEW PANEL ===== */
.review-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 30px;
}
.review-item {
    background: #f5f9ff;
    border-radius: 12px;
    padding: 16px;
    border: 1.5px solid #e3f2fd;
    transition: all 0.3s;
}
.review-item:hover {
    border-color: #1976d2;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(25, 118, 210, 0.06);
}
.review-label {
    font-size: 11px;
    font-weight: 700;
    color: #64b5f6;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}
.review-value {
    font-size: 14px;
    color: #263238;
    font-weight: 600;
    word-break: break-word;
}
.review-value.empty {
    color: #90a4ae;
    font-style: italic;
}
.review-edit {
    float: right;
    font-size: 11px;
    color: #1976d2;
    cursor: pointer;
    font-weight: 700;
    text-transform: uppercase;
}
.review-edit:hover {
    text-decoration: underline;
}
@media (max-width: 640px) {
    .review-grid {
        grid-template-columns: 1fr;
    }
}

/* ===== BUTTONS ===== */
/* .form-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 32px;
    gap: 16px;
} */
/* .btn {
    padding: 14px 32px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 8px;
} */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.btn:active {
    transform: translateY(0);
}
.btn-primary {
    background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
    color: #fff;
    margin-left: auto;
}
.btn-primary:hover {
    box-shadow: 0 8px 20px rgba(21, 101, 192, 0.3);
}
.btn-secondary {
    background: #fff;
    color: #37474f;
    border: 2px solid #e3f2fd;
}
.btn-secondary:hover {
    background: #f5f9ff;
    border-color: #bbdefb;
}
.btn-success {
    background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
    color: #fff;
    margin-left: auto;
    font-size: 16px;
    padding: 16px 40px;
}
.btn-success:hover {
    box-shadow: 0 8px 24px rgba(46, 125, 50, 0.35);
}

/* ===== FOOTER ===== */
.auth-footer-modern {
    text-align: center;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #e3f2fd;
}
.auth-footer-modern p {
    color: #546e7a;
    font-size: 15px;
    font-weight: 500;
}
.auth-footer-modern a {
    color: #1565c0;
    font-weight: 700;
    text-decoration: none;
    position: relative;
}
.auth-footer-modern a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: #1976d2;
    transition: width 0.3s;
}
.auth-footer-modern a:hover::after {
    width: 100%;
}

/* ===== LOADING STATE ===== */
.btn-loading {
    position: relative;
    color: transparent !important;
    pointer-events: none;
}
.btn-loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    left: 50%;
    top: 50%;
    margin-left: -10px;
    margin-top: -10px;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f8ff;
}
::-webkit-scrollbar-thumb {
    background: #bbdefb;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
    background: #90caf9;
}
</style>

<script>
(function() {
    let currentStep = 1;
    const totalSteps = 6;

    // ===== VALIDATION RULES =====
    const validators = {
        name: {
            required: true,
            min: 2,
            max: 100,
            pattern: /^[a-zA-Z\s]+$/,
            msg: 'Please enter a valid full name (letters only, min 2 chars)'
        },
        email: {
            required: true,
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            msg: 'Please enter a valid email address'
        },
        phone: {
            required: true,
            pattern: /^[\+]?[\d\s\-\(\)]{10,20}$/,
            msg: 'Please enter a valid phone number (min 10 digits)'
        },
        password: {
            required: true,
            min: 6,
            msg: 'Password must be at least 6 characters'
        },
        password_confirmation: {
            required: true,
            match: 'password',
            msg: 'Passwords do not match'
        },
        specialization: {
            required: true,
            min: 2,
            max: 200,
            msg: 'Specialization is required'
        },
        qualification: {
            required: true,
            min: 2,
            max: 200,
            msg: 'Qualification is required'
        },
        experience: {
            required: true,
            msg: 'Please select your experience'
        },
        age: {
            validate: (value) => {
                const age = parseInt(value, 10);
                return !value || (age >= 18 && age <= 120);
            },
            msg: 'Age must be between 18 and 120'
        },
        dob: {
            validate: (value) => {
                if (!value) return true;
                const dob = new Date(value);
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const monthDiff = today.getMonth() - dob.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) age--;
                return age >= 18;
            },
            msg: 'You must be at least 18 years old'
        },
        fee: {
            pattern: /^\d+(\.\d{1,2})?$/,
            msg: 'Please enter a valid fee amount and it is required'
        },
        linkedin: {
            pattern: /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/,
            msg: 'Please enter a valid URL'
        },
        instagram: {
            pattern: /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/,
            msg: 'Please enter a valid URL'
        },
        facebook: {
            pattern: /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/,
            msg: 'Please enter a valid URL'
        },
        websitelink: {
            pattern: /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/,
            msg: 'Please enter a valid URL'
        }
    };

    // ===== DOM ELEMENTS =====
    const form = document.getElementById('registerForm');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnSubmit = document.getElementById('btn-submit');

    // ===== STEP NAVIGATION =====
    window.changeStep = function(direction) {
        if (direction > 0 && !validateStep(currentStep)) {
            shakePanel();
            return;
        }

        const newStep = currentStep + direction;
        if (newStep < 1 || newStep > totalSteps) return;

        document.getElementById('step-' + currentStep).classList.remove('active');
        document.querySelector('.step-item[data-step="' + currentStep + '"]').classList.remove('active');
        if (direction > 0) {
            document.querySelector('.step-item[data-step="' + currentStep + '"]').classList.add('completed');
            const lines = document.querySelectorAll('.step-line');
            if (lines[currentStep - 1]) lines[currentStep - 1].classList.add('completed');
        } else {
            document.querySelector('.step-item[data-step="' + currentStep + '"]').classList.remove('completed');
            const lines = document.querySelectorAll('.step-line');
            if (lines[currentStep - 2]) lines[currentStep - 2].classList.remove('completed');
        }

        currentStep = newStep;

        document.getElementById('step-' + currentStep).classList.add('active');
        document.querySelector('.step-item[data-step="' + currentStep + '"]').classList.add('active');

        btnPrev.style.display = currentStep === 1 ? 'none' : 'inline-flex';
        if (currentStep === totalSteps) {
            btnNext.style.display = 'none';
            btnSubmit.style.display = 'inline-flex';
            buildReview();
        } else {
            btnNext.style.display = 'inline-flex';
            btnSubmit.style.display = 'none';
        }

        document.querySelector('.reg-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    function shakePanel() {
        const panel = document.getElementById('step-' + currentStep);
        panel.style.animation = 'none';
        panel.offsetHeight;
        panel.style.animation = 'panelIn 0.5s, shake 0.4s';
    }

    // ===== VALIDATION =====
    function validateStep(step) {
        let valid = true;
        const panel = document.getElementById('step-' + step);
        const inputs = panel.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            const name = input.name;
            if (!name) return;
            const rule = validators[name];
            if (!rule && !input.required && input.value === '') return;

            const errorEl = document.getElementById('error-' + name);
            const fieldEl = input.closest('.floating-field') || input.closest('.terms-field') || input.closest('.upload-field');
            let error = '';

            if ((rule && rule.required) || input.required) {
                if (!input.value.trim()) {
                    error = rule && rule.msg ? rule.msg : 'This field is required';
                }
            }
            if (!error && rule && rule.pattern && input.value) {
                if (!rule.pattern.test(input.value)) error = rule.msg;
            }
            if (!error && rule && rule.min && input.value.length < rule.min) error = rule.msg;
            if (!error && rule && rule.max && input.value.length > rule.max) error = rule.msg;
            if (!error && rule && rule.match) {
                const matchVal = document.querySelector('[name="' + rule.match + '"]').value;
                if (input.value !== matchVal) error = rule.msg;
            }
            if (!error && name === 'dob' && input.value) {
                const dob = new Date(input.value);
                const today = new Date();
                if (dob >= today) error = 'Date of birth must be in the past';
            }

             // ADD THIS
            if (!error && rule && typeof rule.validate === 'function' && input.value) {
                if (!rule.validate(input.value)) {
                    error = rule.msg;
                }
            }


            if (!error && rule && typeof rule.validate === 'function' && input.value) {
                if (!rule.validate(input.value)) error = rule.msg;
            }

            if (error) {
                valid = false;
                if (errorEl) errorEl.textContent = error;
                if (fieldEl) fieldEl.classList.add('has-error');
            } else {
                if (errorEl) errorEl.textContent = '';
                if (fieldEl) fieldEl.classList.remove('has-error');
            }
        });

        if (step === 6) {
            const termsInput = document.getElementById('terms');
            const termsError = document.getElementById('error-terms');
            const termsField = document.getElementById('terms-label')?.closest('.terms-field');
            if (termsInput && !termsInput.checked) {
                valid = false;
                if (termsError) termsError.textContent = 'You must agree to the Terms of Service and Privacy Policy';
                if (termsField) termsField.classList.add('has-error');
            } else {
                if (termsError) termsError.textContent = '';
                if (termsField) termsField.classList.remove('has-error');
            }
        }

        return valid;
    }

    // Real-time validation
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('blur', function() {
            const name = this.name;
            const rule = validators[name];
            if (!rule && !this.required) return;

            const errorEl = document.getElementById('error-' + name);
            const fieldEl = this.closest('.floating-field');
            let error = '';

            if ((rule && rule.required) || this.required) {
                if (!this.value.trim()) error = rule && rule.msg ? rule.msg : 'This field is required';
            }
            if (!error && rule && rule.pattern && this.value) {
                if (!rule.pattern.test(this.value)) error = rule.msg;
            }
            if (!error && rule && rule.min && this.value.length < rule.min) error = rule.msg;
            if (!error && rule && rule.max && this.value.length > rule.max) error = rule.msg;
            if (!error && rule && rule.match) {
                const matchVal = document.querySelector('[name="' + rule.match + '"]').value;
                if (this.value !== matchVal) error = rule.msg;
            }
            if (!error && name === 'dob' && this.value) {
                const dob = new Date(this.value);
                const today = new Date();
                if (dob >= today) error = 'Date of birth must be in the past';
            }
            if (!error && rule && typeof rule.validate === 'function' && this.value) {
                if (!rule.validate(this.value)) error = rule.msg;
            }

            if (error) {
                if (errorEl) errorEl.textContent = error;
                if (fieldEl) fieldEl.classList.add('has-error');
            } else {
                if (errorEl) errorEl.textContent = '';
                if (fieldEl) fieldEl.classList.remove('has-error');
            }
        });

        input.addEventListener('input', function() {
            const fieldEl = this.closest('.floating-field');
            if (fieldEl) fieldEl.classList.remove('has-error');
            const errorEl = document.getElementById('error-' + this.name);
            if (errorEl) errorEl.textContent = '';
        });
    });

    document.getElementById('terms')?.addEventListener('change', function() {
        const termsError = document.getElementById('error-terms');
        const termsField = document.getElementById('terms-label')?.closest('.terms-field');
        if (this.checked) {
            if (termsError) termsError.textContent = '';
            if (termsField) termsField.classList.remove('has-error');
        }
    });

    // ===== PASSWORD STRENGTH =====
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const val = this.value;
            const fill = document.getElementById('strength-fill');
            const text = document.getElementById('strength-text');

            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            document.getElementById('hint-length').classList.toggle('valid', val.length >= 6);
            document.getElementById('hint-upper').classList.toggle('valid', /[A-Z]/.test(val));
            document.getElementById('hint-number').classList.toggle('valid', /[0-9]/.test(val));
            document.getElementById('hint-special').classList.toggle('valid', /[^A-Za-z0-9]/.test(val));

            fill.className = 'strength-fill';
            text.className = 'strength-text';

            if (val.length === 0) {
                text.textContent = 'Enter password';
            } else if (score <= 2) {
                fill.classList.add('weak');
                text.classList.add('weak');
                text.textContent = 'Weak password';
            } else if (score === 3) {
                fill.classList.add('fair');
                text.classList.add('fair');
                text.textContent = 'Fair password';
            } else if (score === 4) {
                fill.classList.add('good');
                text.classList.add('good');
                text.textContent = 'Good password';
            } else {
                fill.classList.add('strong');
                text.classList.add('strong');
                text.textContent = 'Strong password! 💪';
            }
        });
    }

    // ===== TOGGLE PASSWORD =====
    window.togglePassword = function(id) {
        const input = document.getElementById(id);
        const icon = input.parentElement.querySelector('.toggle-password');
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = '🙈';
        } else {
            input.type = 'password';
            icon.textContent = '👁️';
        }
    };

    // ===== IMAGE PREVIEW =====
    window.previewImage = function(input) {
        const file = input.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            document.getElementById('error-profile_photo').textContent = 'Image must be under 2MB';
            input.value = '';
            return;
        }
        if (!file.type.startsWith('image/')) {
            document.getElementById('error-profile_photo').textContent = 'Please upload an image file';
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview-img');
            const box = document.getElementById('upload-box');
            const removeBtn = document.getElementById('remove-img');
            const defaultPreview = document.getElementById('upload-preview');

            preview.src = e.target.result;
            preview.style.display = 'block';
            removeBtn.style.display = 'flex';
            defaultPreview.style.display = 'none';
            box.classList.add('has-image');
            document.getElementById('error-profile_photo').textContent = '';
        };
        reader.readAsDataURL(file);
    };

    window.removeImage = function() {
        const input = document.getElementById('profile_photo');
        const preview = document.getElementById('preview-img');
        const box = document.getElementById('upload-box');
        const removeBtn = document.getElementById('remove-img');
        const defaultPreview = document.getElementById('upload-preview');

        input.value = '';
        preview.src = '';
        preview.style.display = 'none';
        removeBtn.style.display = 'none';
        defaultPreview.style.display = 'block';
        box.classList.remove('has-image');
    };

    // ===== BUILD REVIEW =====
    function buildReview() {
        const container = document.getElementById('review-content');
        const fields = [
            { name: 'name', label: 'Full Name' },
            { name: 'email', label: 'Email' },
            { name: 'phone', label: 'Phone' },
            { name: 'gender', label: 'Gender' },
            { name: 'dob', label: 'Date of Birth' },
            { name: 'age', label: 'Age' },
            { name: 'language', label: 'Languages' },
            { name: 'address_line1', label: 'Address Line 1' },
            { name: 'address_line2', label: 'Address Line 2' },
            { name: 'city', label: 'City' },
            { name: 'state', label: 'State' },
            { name: 'country', label: 'Country' },
            { name: 'postal_code', label: 'Postal Code' },
            { name: 'specialization', label: 'Specialization' },
            { name: 'qualification', label: 'Qualifications' },
            { name: 'experience', label: 'Experience' },
            { name: 'reg_no', label: 'Registration No.' },
            { name: 'fee', label: 'Consultation Fee' },
            { name: 'currency', label: 'Currency' },
            { name: 'mode_session', label: 'Session Mode' },
            { name: 'session_duration', label: 'Session Duration' },
            { name: 'online_method', label: 'Online Platform' },
            { name: 'bio', label: 'Bio' },
            { name: 'therapy_style', label: 'Therapy Style' },
            { name: 'achievements', label: 'Achievements' },
            { name: 'certificates', label: 'Certifications' },
            { name: 'linkedin', label: 'LinkedIn' },
            { name: 'instagram', label: 'Instagram' },
            { name: 'facebook', label: 'Facebook' },
            { name: 'websitelink', label: 'Website' },
        ];

        let html = '';
        fields.forEach(f => {
            const input = document.querySelector('[name="' + f.name + '"]');
            let val = input ? input.value : '';
            if (input && input.type === 'file') {
                val = input.files.length > 0 ? input.files[0].name : 'No file selected';
            }
            const isEmpty = !val || val === 'No file selected';
            html += `
                <div class="review-item">
                    <div class="review-label">${f.label} <span class="review-edit" onclick="goToField('${f.name}')">Edit</span></div>
                    <div class="review-value ${isEmpty ? 'empty' : ''}">${val || '—'}</div>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    window.goToField = function(name) {
        for (let i = 1; i <= totalSteps; i++) {
            const panel = document.getElementById('step-' + i);
            if (panel.querySelector('[name="' + name + '"]')) {
                document.querySelectorAll('.step-item').forEach((item, idx) => {
                    item.classList.remove('active', 'completed');
                    if (idx + 1 === i) item.classList.add('active');
                    if (idx + 1 < i) item.classList.add('completed');
                });
                document.querySelectorAll('.step-line').forEach((line, idx) => {
                    line.classList.toggle('completed', idx < i - 1);
                });
                document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));

                currentStep = i;
                document.getElementById('step-' + i).classList.add('active');
                btnPrev.style.display = i === 1 ? 'none' : 'inline-flex';
                btnNext.style.display = 'inline-flex';
                btnSubmit.style.display = 'none';

                setTimeout(() => {
                    const el = document.querySelector('[name="' + name + '"]');
                    if (el) {
                        el.focus();
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.closest('.floating-field')?.classList.add('has-error');
                        setTimeout(() => el.closest('.floating-field')?.classList.remove('has-error'), 1000);
                    }
                }, 100);
                break;
            }
        }
    };

    // ===== FORM SUBMIT =====
    form.addEventListener('submit', function(e) {
        if (!validateStep(currentStep)) {
            e.preventDefault();
            shakePanel();
            return;
        }
        btnSubmit.classList.add('btn-loading');
        btnSubmit.disabled = true;
    });

    // ===== AGE AUTO-CALCULATE FROM DOB =====
    const dobInput = document.getElementById('dob');
    const ageInput = document.getElementById('age');
    if (dobInput && ageInput) {
        dobInput.addEventListener('change', function() {
            if (this.value && !ageInput.value) {
                const dob = new Date(this.value);
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
                if (age > 0 && age < 120) ageInput.value = age;
            }
        });
    }

})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/counsellor/auth/register.blade.php ENDPATH**/ ?>