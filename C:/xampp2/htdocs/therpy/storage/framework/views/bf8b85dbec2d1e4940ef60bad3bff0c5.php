<?php $__env->startSection('title', 'Edit My Profile'); ?>

<?php $__env->startSection('content'); ?>


<div class="reg-hero" style="background: linear-gradient(135deg, #1a5f3f 0%, #2e7d32 30%, #4caf50 70%, #81c784 100%); padding: 40px 20px 60px;">
    <div class="reg-hero-content">
        <h1>Edit Your Profile</h1>
        <p>Update your personal information</p>
    </div>
</div>

<section class="reg-section">
    <div class="reg-container">

        
        <?php if(session('success')): ?>
            <div class="alert alert-success" style="background: #e8f5e9; color: #2e7d32; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #4caf50;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-error" style="background: #ffebee; color: #c62828; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #ef5350;">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('customer.profile.update')); ?>" method="POST" id="profileForm" enctype="multipart/form-data" novalidate>
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">👤</div>
                    <h2>Account Information</h2>
                    <p>Your basic login details</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field">
                        <input type="text" name="name" id="name" class="form-input" placeholder=" " value="<?php echo e(old('name', $user->name)); ?>" required>
                        <label for="name">Full Name <span class="req">*</span></label>
                        <span class="field-icon">👤</span>
                        <span class="error-msg" id="error-name"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="nick_name" id="nick_name" class="form-input" placeholder=" " value="<?php echo e(old('nick_name', $userDetail->nick_name ?? '')); ?>">
                        <label for="nick_name">Nick Name</label>
                        <span class="field-icon">✨</span>
                        <span class="error-msg" id="error-nick_name"></span>
                    </div>

                    <div class="floating-field">
                        <input type="email" name="email" id="email" class="form-input" placeholder=" " value="<?php echo e(old('email', $user->email)); ?>" readonly style="background: #f5f5f5;">
                        <label for="email">Email Address</label>
                        <span class="field-icon">📧</span>
                    </div>

                    <div class="floating-field">
                        <input type="tel" name="phone" id="phone" class="form-input" placeholder=" " value="<?php echo e(old('phone', $user->phone)); ?>" required>
                        <label for="phone">Phone Number <span class="req">*</span></label>
                        <span class="field-icon">📱</span>
                        <span class="error-msg" id="error-phone"></span>
                    </div>
                </div>
            </div>

            
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">🧑‍💼</div>
                    <h2>Personal Details</h2>
                    <p>Tell us a bit more about yourself</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field select-field">
                        <select name="gender" id="gender" class="form-input">
                            <option value="" disabled <?php echo e(old('gender', $userDetail->gender ?? '') ? '' : 'selected'); ?>></option>
                            <option value="male" <?php echo e(old('gender', $userDetail->gender ?? '') == 'male' ? 'selected' : ''); ?>>Male</option>
                            <option value="female" <?php echo e(old('gender', $userDetail->gender ?? '') == 'female' ? 'selected' : ''); ?>>Female</option>
                            <option value="other" <?php echo e(old('gender', $userDetail->gender ?? '') == 'other' ? 'selected' : ''); ?>>Other</option>
                            <option value="prefer_not_to_say" <?php echo e(old('gender', $userDetail->gender ?? '') == 'prefer_not_to_say' ? 'selected' : ''); ?>>Prefer not to say</option>
                        </select>
                        <label for="gender">Gender</label>
                        <span class="field-icon">⚧</span>
                        <span class="error-msg" id="error-gender"></span>
                    </div>

                    <div class="floating-field">
                        <input type="date" name="dob" id="dob" class="form-input" placeholder=" " value="<?php echo e(old('dob', $userDetail->dob ? $userDetail->dob->format('Y-m-d') : '')); ?>">
                        <label for="dob">Date of Birth</label>
                        <span class="field-icon">🎂</span>
                        <span class="error-msg" id="error-dob"></span>
                    </div>

                    <div class="floating-field">
                        <input type="number" name="age" id="age" class="form-input" placeholder=" " value="<?php echo e(old('age', $userDetail->age ?? '')); ?>">
                        <label for="age">Age</label>
                        <span class="field-icon">🔢</span>
                        <span class="error-msg" id="error-age"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="preferred_contact" id="preferred_contact" class="form-input">
                            <option value="" disabled <?php echo e(old('preferred_contact', $userDetail->preferred_contact ?? '') ? '' : 'selected'); ?>></option>
                            <option value="phone" <?php echo e(old('preferred_contact', $userDetail->preferred_contact ?? '') == 'phone' ? 'selected' : ''); ?>>Phone</option>
                            <option value="email" <?php echo e(old('preferred_contact', $userDetail->preferred_contact ?? '') == 'email' ? 'selected' : ''); ?>>Email</option>
                            <option value="whatsapp" <?php echo e(old('preferred_contact', $userDetail->preferred_contact ?? '') == 'whatsapp' ? 'selected' : ''); ?>>WhatsApp</option>
                        </select>
                        <label for="preferred_contact">Preferred Contact</label>
                        <span class="field-icon">📞</span>
                        <span class="error-msg" id="error-preferred_contact"></span>
                    </div>
                </div>

                
                <div class="upload-field" style="margin-top: 20px;">
                    <label class="upload-label">
                        <input type="file" name="profile_photo" id="profile_photo" class="upload-input" accept="image/*" onchange="previewImage(this)">
                        <div class="upload-box <?php echo e($userDetail->profile_photo ? 'has-image' : ''); ?>" id="upload-box">
                            <?php if($userDetail->profile_photo): ?>
                                <img id="preview-img" class="preview-img" src="<?php echo e(asset('public/' . $userDetail->profile_photo)); ?>" style="display: block;">
                                <div class="upload-preview" id="upload-preview" style="display: none;">
                                    <span class="upload-icon">📷</span>
                                    <span class="upload-text">Drop your photo here or click to browse</span>
                                    <span class="upload-hint">JPG, PNG up to 2MB</span>
                                </div>
                            <?php else: ?>
                                <div class="upload-preview" id="upload-preview">
                                    <span class="upload-icon">📷</span>
                                    <span class="upload-text">Drop your photo here or click to browse</span>
                                    <span class="upload-hint">JPG, PNG up to 2MB</span>
                                </div>
                                <img id="preview-img" class="preview-img" style="display:none;">
                            <?php endif; ?>
                            <button type="button" class="remove-img" id="remove-img" onclick="removeImage()" style="<?php echo e($userDetail->profile_photo ? 'display: flex;' : 'display: none;'); ?>">✕</button>
                        </div>
                    </label>
                    <input type="hidden" name="remove_photo" id="remove_photo" value="0">
                    <span class="error-msg" id="error-profile_photo"></span>
                </div>
            </div>

            
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">🏠</div>
                    <h2>Address Details</h2>
                    <p>Where are you located?</p>
                </div>

                <div class="form-grid">
                    <div class="floating-field full-width">
                        <input type="text" name="address_line1" id="address_line1" class="form-input" placeholder=" " value="<?php echo e(old('address_line1', $user->address_line1 ?? '')); ?>">
                        <label for="address_line1">Address Line 1</label>
                        <span class="field-icon">🏠</span>
                        <span class="error-msg" id="error-address_line1"></span>
                    </div>

                    <div class="floating-field full-width">
                        <input type="text" name="address_line2" id="address_line2" class="form-input" placeholder=" " value="<?php echo e(old('address_line2', $user->address_line2 ?? '')); ?>">
                        <label for="address_line2">Address Line 2 (Optional)</label>
                        <span class="field-icon">🏢</span>
                        <span class="error-msg" id="error-address_line2"></span>
                    </div>



<div class="floating-field select2-field">
    <label class="static-label">🌍 Country</label>
    <div class="custom-select-wrap" id="country-wrap">
        <input type="text" 
               id="country-search" 
               class="form-input select2-input" 
               placeholder="Search country..." 
               autocomplete="off">
        <input type="hidden" name="country" id="country-value" value="<?php echo e(old('country', $user->country ?? $userDetail->country ?? '')); ?>">
        <div class="select2-dropdown" id="country-dropdown"></div>
        <span class="select2-arrow">▾</span>
        <span class="select2-clear" id="country-clear" onclick="clearField('country')" style="display:none;">✕</span>
    </div>
    <span class="error-msg" id="error-country"></span>
</div>
 

<div class="floating-field select2-field">
    <label class="static-label">🗺️ State</label>
    <div class="custom-select-wrap" id="state-wrap">
        <input type="text" 
               id="state-search" 
               class="form-input select2-input" 
               placeholder="Select country first..." 
               autocomplete="off"
               disabled>
        <input type="hidden" name="state" id="state-value" value="<?php echo e(old('state', $user->state ?? $userDetail->state ?? '')); ?>">
        <div class="select2-dropdown" id="state-dropdown"></div>
        <span class="select2-arrow">▾</span>
        <span class="select2-clear" id="state-clear" onclick="clearField('state')" style="display:none;">✕</span>
    </div>
    <span class="error-msg" id="error-state"></span>
</div>
 

<div class="floating-field select2-field">
    <label class="static-label">🌆 City</label>
    <div class="custom-select-wrap" id="city-wrap">
        <input type="text" 
               id="city-search" 
               class="form-input select2-input" 
               placeholder="Select state first..." 
               autocomplete="off"
               disabled>
        <input type="hidden" name="city" id="city-value" value="<?php echo e(old('city', $user->city ?? $userDetail->city ?? '')); ?>">
        <div class="select2-dropdown" id="city-dropdown"></div>
        <span class="select2-arrow">▾</span>
        <span class="select2-clear" id="city-clear" onclick="clearField('city')" style="display:none;">✕</span>
    </div>
    <span class="error-msg" id="error-city"></span>
</div>
 

                    <!-- <div class="floating-field">
                        <input type="text" name="city" id="city" class="form-input" placeholder=" " value="<?php echo e(old('city', $user->city ?? $userDetail->city ?? '')); ?>">
                        <label for="city">City</label>
                        <span class="field-icon">🌆</span>
                        <span class="error-msg" id="error-city"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="state" id="state" class="form-input" placeholder=" " value="<?php echo e(old('state', $user->state ?? $userDetail->state ?? '')); ?>">
                        <label for="state">State</label>
                        <span class="field-icon">🗺️</span>
                        <span class="error-msg" id="error-state"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="country" id="country" class="form-input" placeholder=" " value="<?php echo e(old('country', $user->country ?? $userDetail->country ?? '')); ?>">
                        <label for="country">Country</label>
                        <span class="field-icon">🌍</span>
                        <span class="error-msg" id="error-country"></span>
                    </div> -->
                </div>
            </div>

            
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">🎯</div>
                    <h2>Therapy Preferences</h2>
                    <p>Help us match you with the right therapist</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field">
                        <input type="text" name="looking_for" id="looking_for" class="form-input" placeholder=" " value="<?php echo e(old('looking_for', $userDetail->looking_for ?? '')); ?>">
                        <label for="looking_for">What are you looking for?</label>
                        <span class="field-icon">🔍</span>
                        <span class="error-msg" id="error-looking_for"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="concerns" id="concerns" class="form-input" placeholder=" " value="<?php echo e(old('concerns', $userDetail->concerns ?? '')); ?>">
                        <label for="concerns">Concerns</label>
                        <span class="field-icon">💭</span>
                        <span class="error-msg" id="error-concerns"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="therapist_gender" id="therapist_gender" class="form-input">
                            <option value="" disabled <?php echo e(old('therapist_gender', $userDetail->therapist_gender ?? '') ? '' : 'selected'); ?>></option>
                            <option value="male" <?php echo e(old('therapist_gender', $userDetail->therapist_gender ?? '') == 'male' ? 'selected' : ''); ?>>Male</option>
                            <option value="female" <?php echo e(old('therapist_gender', $userDetail->therapist_gender ?? '') == 'female' ? 'selected' : ''); ?>>Female</option>
                            <option value="any" <?php echo e(old('therapist_gender', $userDetail->therapist_gender ?? '') == 'any' ? 'selected' : ''); ?>>Any</option>
                        </select>
                        <label for="therapist_gender">Therapist Gender Preference</label>
                        <span class="field-icon">⚧</span>
                        <span class="error-msg" id="error-therapist_gender"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="therapist_lang" id="therapist_lang" class="form-input" placeholder=" " value="<?php echo e(old('therapist_lang', $userDetail->therapist_lang ?? '')); ?>">
                        <label for="therapist_lang">Preferred Language</label>
                        <span class="field-icon">🗣️</span>
                        <span class="error-msg" id="error-therapist_lang"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="preferred_session_mode" id="preferred_session_mode" class="form-input">
                            <option value="" disabled <?php echo e(old('preferred_session_mode', $userDetail->preferred_session_mode ?? '') ? '' : 'selected'); ?>></option>
                            <option value="online" <?php echo e(old('preferred_session_mode', $userDetail->preferred_session_mode ?? '') == 'online' ? 'selected' : ''); ?>>Online</option>
                            <option value="offline" <?php echo e(old('preferred_session_mode', $userDetail->preferred_session_mode ?? '') == 'offline' ? 'selected' : ''); ?>>In-Person</option>
                            <option value="both" <?php echo e(old('preferred_session_mode', $userDetail->preferred_session_mode ?? '') == 'both' ? 'selected' : ''); ?>>Both</option>
                        </select>
                        <label for="preferred_session_mode">Session Mode</label>
                        <span class="field-icon">💻</span>
                        <span class="error-msg" id="error-preferred_session_mode"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="online_method" id="online_method" class="form-input">
                            <option value="" disabled <?php echo e(old('online_method', $userDetail->online_method ?? '') ? '' : 'selected'); ?>></option>
                            <option value="Yes" <?php echo e(old('online_method', $userDetail->online_method ?? '') == 'Yes' ? 'selected' : ''); ?>>Yes</option>
                            <option value="No" <?php echo e(old('online_method', $userDetail->online_method ?? '') == 'No' ? 'selected' : ''); ?>>No</option>
                        </select>
                        <label for="online_method">Online Method</label>
                        <span class="field-icon">📹</span>
                        <span class="error-msg" id="error-online_method"></span>
                    </div>

                    <div class="floating-field">
                        <input type="text" name="budget" id="budget" class="form-input" placeholder=" " value="<?php echo e(old('budget', $userDetail->budget ?? '')); ?>">
                        <label for="budget">Budget (per session)</label>
                        <span class="field-icon">💰</span>
                        <span class="error-msg" id="error-budget"></span>
                    </div>

                    <div class="floating-field select-field">
                        <select name="preferred_days" id="preferred_days" class="form-input">
                            <option value="" disabled <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') ? '' : 'selected'); ?>></option>
                            <option value="Monday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Monday' ? 'selected' : ''); ?>>Monday</option>
                            <option value="Tuesday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Tuesday' ? 'selected' : ''); ?>>Tuesday</option>
                            <option value="Wednesday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Wednesday' ? 'selected' : ''); ?>>Wednesday</option>
                            <option value="Thursday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Thursday' ? 'selected' : ''); ?>>Thursday</option>
                            <option value="Friday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Friday' ? 'selected' : ''); ?>>Friday</option>
                            <option value="Saturday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Saturday' ? 'selected' : ''); ?>>Saturday</option>
                            <option value="Sunday" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'Sunday' ? 'selected' : ''); ?>>Sunday</option>
                            <option value="All Days" <?php echo e(old('preferred_days', $userDetail->preferred_days ?? '') == 'All Days' ? 'selected' : ''); ?>>All Days</option>
                        </select>
                        <label for="preferred_days">Preferred Days</label>
                        <span class="field-icon">📅</span>
                        <span class="error-msg" id="error-preferred_days"></span>
                    </div>
                </div>

                <div class="floating-field select-field full-width">
                    <select name="time_slot" id="time_slot" class="form-input">
                        <option value="" disabled <?php echo e(old('time_slot', $userDetail->time_slot ?? '') ? '' : 'selected'); ?>></option>
                        <option value="Morning" <?php echo e(old('time_slot', $userDetail->time_slot ?? '') == 'Morning' ? 'selected' : ''); ?>>Morning</option>
                        <option value="Afternoon" <?php echo e(old('time_slot', $userDetail->time_slot ?? '') == 'Afternoon' ? 'selected' : ''); ?>>Afternoon</option>
                        <option value="Evening" <?php echo e(old('time_slot', $userDetail->time_slot ?? '') == 'Evening' ? 'selected' : ''); ?>>Evening</option>
                        <option value="Night" <?php echo e(old('time_slot', $userDetail->time_slot ?? '') == 'Night' ? 'selected' : ''); ?>>Night</option>
                    </select>
                    <label for="time_slot">Preferred Time Slot</label>
                    <span class="field-icon">⏰</span>
                    <span class="error-msg" id="error-time_slot"></span>
                </div>
            </div>

            
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">🏥</div>
                    <h2>Medical History & Emergency</h2>
                    <p>Your safety is our priority</p>
                </div>

                <div class="form-section-title" style="font-size: 14px; font-weight: 700; color: #2e7d32; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #e8f5e9;">Medical & Therapy History</div>

                <div class="floating-field full-width textarea-field">
                    <textarea name="current_medications" id="current_medications" class="form-input" placeholder=" " rows="3"><?php echo e(old('current_medications', $userDetail->current_medications ?? '')); ?></textarea>
                    <label for="current_medications">Current Medications (if any)</label>
                    <span class="field-icon">💊</span>
                    <span class="error-msg" id="error-current_medications"></span>
                </div>

                <div class="floating-field full-width textarea-field">
                    <textarea name="prev_therapy_details" id="prev_therapy_details" class="form-input" placeholder=" " rows="3"><?php echo e(old('prev_therapy_details', $userDetail->prev_therapy_details ?? '')); ?></textarea>
                    <label for="prev_therapy_details">Previous Therapy Details</label>
                    <span class="field-icon">📝</span>
                    <span class="error-msg" id="error-prev_therapy_details"></span>
                </div>

                <div class="floating-field full-width textarea-field">
                    <textarea name="prev_therapy_experience" id="prev_therapy_experience" class="form-input" placeholder=" " rows="3"><?php echo e(old('prev_therapy_experience', $userDetail->prev_therapy_experience ?? '')); ?></textarea>
                    <label for="prev_therapy_experience">Previous Therapy Experience</label>
                    <span class="field-icon">⭐</span>
                    <span class="error-msg" id="error-prev_therapy_experience"></span>
                </div>

                <div class="form-section-title" style="font-size: 14px; font-weight: 700; color: #2e7d32; text-transform: uppercase; letter-spacing: 1px; margin: 30px 0 20px; padding-bottom: 10px; border-bottom: 2px solid #e8f5e9;">Emergency Contact</div>

                <div class="form-grid two-col">
                    <div class="floating-field">
                        <input type="text" name="emergency_name" id="emergency_name" class="form-input" placeholder=" " value="<?php echo e(old('emergency_name', $userDetail->emergency_name ?? '')); ?>">
                        <label for="emergency_name">Emergency Contact Name</label>
                        <span class="field-icon">👤</span>
                        <span class="error-msg" id="error-emergency_name"></span>
                    </div>

                    <div class="floating-field">
                        <input type="tel" name="emergency_phone" id="emergency_phone" class="form-input" placeholder=" " value="<?php echo e(old('emergency_phone', $userDetail->emergency_phone ?? '')); ?>">
                        <label for="emergency_phone">Emergency Phone</label>
                        <span class="field-icon">🚨</span>
                        <span class="error-msg" id="error-emergency_phone"></span>
                    </div>
                </div>

                <div class="floating-field">
                    <input type="text" name="emergency_relation" id="emergency_relation" class="form-input" placeholder=" " value="<?php echo e(old('emergency_relation', $userDetail->emergency_relation ?? '')); ?>">
                    <label for="emergency_relation">Relation</label>
                    <span class="field-icon">🔗</span>
                    <span class="error-msg" id="error-emergency_relation"></span>
                </div>
            </div>

                        
            <div class="step-panel" style="display: block; margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-icon">🔐</div>
                    <h2>Change Password</h2>
                    <p>Leave blank if you don't want to change your password</p>
                </div>

                <div class="form-grid two-col">
                    <div class="floating-field">
                        <input type="password" name="current_password" id="current_password" class="form-input" placeholder=" " autocomplete="current-password">
                        <label for="current_password">Current Password</label>
                        <span class="field-icon">🔑</span>
                        <span class="error-msg" id="error-current_password"></span>
                    </div>

                    <div></div> 

                    <div class="floating-field">
                        <input type="password" name="new_password" id="new_password" class="form-input" placeholder=" " autocomplete="new-password">
                        <label for="new_password">New Password</label>
                        <span class="field-icon">🆕</span>
                        <span class="error-msg" id="error-new_password"></span>
                    </div>

                    <div class="floating-field">
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-input" placeholder=" " autocomplete="new-password">
                        <label for="new_password_confirmation">Confirm New Password</label>
                        <span class="field-icon">✅</span>
                        <span class="error-msg" id="error-new_password_confirmation"></span>
                    </div>
                </div>
            </div>

            
            <div class="form-nav" style="justify-content: center;">
                <button type="submit" class="btn btn-primary" style="margin-left: 0; padding: 16px 48px; font-size: 16px; background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);">
                    💾 Save Changes
                </button>
                <a href="<?php echo e(route('patient')); ?>" class="btn btn-secondary" style="text-decoration: none;">
                    ← Cancel
                </a>
            </div>

        </form>
    </div>
</section>

<style>
/* ===== REUSE SAME GREEN STYLES FROM CUSTOMER REGISTER ===== */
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

.reg-section {
    padding: 0 20px 60px;
    background: linear-gradient(180deg, #f8faf8 0%, #f0f7f0 100%);
    min-height: 100vh;
}
.reg-container {
    max-width: 900px;
    margin: -40px auto 0;
    position: relative;
    z-index: 10;
}

.step-panel {
    display: none;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.06);
    animation: panelIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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
    color: #1b5e20;
    margin-bottom: 8px;
}
.panel-header p {
    color: #78909c;
    font-size: 15px;
}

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
    border-color: #c8e6c9;
    background: #f5f9f5;
}
.floating-field .form-input:focus {
    border-color: #4caf50;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.08), 0 4px 12px rgba(76, 175, 80, 0.05);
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
    color: #4caf50;
    font-weight: 700;
    background: #fff;
}
.floating-field .form-input:focus + label {
    color: #2e7d32;
}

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
    color: #4caf50;
    font-weight: 700;
}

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

/* Error States */
.floating-field.has-error .form-input {
    border-color: #ef5350;
    background: #fff5f5;
}
.floating-field.has-error label {
    color: #ef5350 !important;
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

/* ===== FILE UPLOAD ===== */
.upload-field {
    margin-top: 20px;
}
.upload-input {
    display: none;
}
.upload-box {
    border: 2.5px dashed #c8e6c9;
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
    border-color: #4caf50;
    background: #f1f8f1;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(76, 175, 80, 0.08);
}
.upload-box.has-image {
    border-style: solid;
    border-color: #4caf50;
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
    color: #546e54;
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

/* ===== BUTTONS ===== */
.form-nav {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 32px;
    gap: 16px;
    flex-wrap: wrap;
}
.btn {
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
    text-decoration: none;
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.btn:active {
    transform: translateY(0);
}
.btn-primary {
    background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
    color: #fff;
}
.btn-primary:hover {
    box-shadow: 0 8px 20px rgba(46, 125, 50, 0.3);
}
.btn-secondary {
    background: #fff;
    color: #546e54;
    border: 2px solid #e8f5e9;
}
.btn-secondary:hover {
    background: #f1f8f1;
    border-color: #c8e6c9;
}

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f8f1;
}
::-webkit-scrollbar-thumb {
    background: #c8e6c9;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
    background: #81c784;
}
</style>

<style>
.select2-field .static-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #4caf50;
    margin-bottom: 6px;
    letter-spacing: 0.3px;
}
.custom-select-wrap {
    position: relative;
}
.select2-input {
    width: 100%;
    padding: 14px 44px 14px 16px !important;
    border: 2.5px solid #e0e7e0;
    border-radius: 14px;
    font-size: 15px;
    font-family: inherit;
    background: #fafbfa;
    transition: all 0.3s;
    outline: none;
    box-sizing: border-box;
    color: #2c3e2c;
    cursor: pointer;
}
.select2-input:focus {
    border-color: #4caf50;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(76,175,80,0.08);
}
.select2-input:disabled {
    background: #f5f5f5;
    color: #bdbdbd;
    cursor: not-allowed;
    border-color: #e0e0e0;
}
.select2-arrow {
    position: absolute;
    right: 36px;
    top: 50%;
    transform: translateY(-50%);
    color: #90a4ae;
    font-size: 14px;
    pointer-events: none;
    transition: transform 0.2s;
}
.custom-select-wrap.open .select2-arrow {
    transform: translateY(-50%) rotate(180deg);
}
.select2-clear {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #ef5350;
    font-size: 14px;
    cursor: pointer;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #ffebee;
    transition: all 0.2s;
    font-weight: 700;
}
.select2-clear:hover {
    background: #ef5350;
    color: #fff;
    transform: translateY(-50%) scale(1.1);
}
.select2-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0; right: 0;
    background: #fff;
    border: 2px solid #c8e6c9;
    border-radius: 14px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    z-index: 9999;
    max-height: 240px;
    overflow-y: auto;
}
.select2-dropdown.open {
    display: block;
    animation: dropIn 0.2s ease;
}
@keyframes dropIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}
.select2-dropdown::-webkit-scrollbar { width: 5px; }
.select2-dropdown::-webkit-scrollbar-thumb { background: #c8e6c9; border-radius: 10px; }
 
.select2-option {
    padding: 11px 16px;
    font-size: 14px;
    color: #2c3e2c;
    cursor: pointer;
    transition: all 0.15s;
    border-bottom: 1px solid #f1f8f1;
    display: flex;
    align-items: center;
    gap: 8px;
}
.select2-option:last-child { border-bottom: none; }
.select2-option:hover, .select2-option.highlighted {
    background: #f1f8f1;
    color: #2e7d32;
    padding-left: 22px;
}
.select2-option.selected {
    background: #e8f5e9;
    color: #2e7d32;
    font-weight: 700;
}
.select2-option.selected::after {
    content: '✓';
    margin-left: auto;
    color: #4caf50;
    font-weight: 800;
}
.select2-no-results {
    padding: 20px;
    text-align: center;
    color: #90a4ae;
    font-size: 13px;
}
.select2-loading {
    padding: 20px;
    text-align: center;
    color: #90a4ae;
    font-size: 13px;
}
.select2-loading::before {
    content: '';
    display: inline-block;
    width: 16px; height: 16px;
    border: 2px solid #c8e6c9;
    border-top-color: #4caf50;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin-right: 8px;
    vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<script>
(function() {
    // ===== VALIDATION RULES =====
    const validators = {
        name: {
            required: true,
            min: 2,
            max: 100,
            pattern: /^[a-zA-Z\s]+$/,
            msg: 'Please enter a valid full name'
        },
        phone: {
            required: true,
            pattern: /^[\+]?[\d\s\-\(\)]{10,20}$/,
            msg: 'Please enter a valid phone number'
        },
        age: {
            validate: (value) => {
                if (!value) return true;
                const age = parseInt(value, 10);
                return age >= 10 && age <= 120;
            },
            msg: 'Age must be between 10 and 120'
        },
        dob: {
            validate: (value) => {
                if (!value) return true;
                const dob = new Date(value);
                const today = new Date();
                if (dob >= today) return false;
                let age = today.getFullYear() - dob.getFullYear();
                const monthDiff = today.getMonth() - dob.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) age--;
                return age >= 18;
            },
            msg: 'You must be at least 18 years old'
        },
        budget: {
            pattern: /^\d+(\.\d{1,2})?$/,
            msg: 'Please enter a valid budget'
        },
        emergency_phone: {
            pattern: /^[\+]?[\d\s\-\(\)]{10,20}$/,
            msg: 'Please enter a valid phone number'
        }
    };

    const form = document.getElementById('profileForm');

    // ===== REAL-TIME VALIDATION =====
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
            if (defaultPreview) defaultPreview.style.display = 'none';
            box.classList.add('has-image');
            document.getElementById('remove_photo').value = '0';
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
        if (defaultPreview) defaultPreview.style.display = 'block';
        box.classList.remove('has-image');
        document.getElementById('remove_photo').value = '1';
    };

    // ===== FORM SUBMIT =====
    form.addEventListener('submit', function(e) {
        let valid = true;
        const inputs = form.querySelectorAll('input[required], select[required]');

        inputs.forEach(input => {
            const name = input.name;
            const rule = validators[name];
            const errorEl = document.getElementById('error-' + name);
            const fieldEl = input.closest('.floating-field');
            let error = '';

            if (!input.value.trim()) {
                error = rule && rule.msg ? rule.msg : 'This field is required';
            }
            if (!error && rule && rule.pattern && input.value) {
                if (!rule.pattern.test(input.value)) error = rule.msg;
            }

            if (error) {
                valid = false;
                if (errorEl) errorEl.textContent = error;
                if (fieldEl) fieldEl.classList.add('has-error');
            }
        });

                // Validate password fields only if new password is entered
        if (newPassInput && newPassInput.value.trim()) {
            if (currPassInput && !validatePasswordField(currPassInput)) valid = false;
            if (!validatePasswordField(newPassInput)) valid = false;
            if (confirmPassInput && !validatePasswordField(confirmPassInput)) valid = false;
        }

        if (!valid) {
            e.preventDefault();
            const firstError = document.querySelector('.has-error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // ===== AGE AUTO-CALCULATE FROM DOB =====
    const dobInput = document.getElementById('dob');
    const ageInput = document.getElementById('age');
    if (dobInput && ageInput) {
        dobInput.addEventListener('change', function() {
            if (this.value) {
                const dob = new Date(this.value);
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
                if (age > 0 && age < 120) ageInput.value = age;
            }
        });
    }

        // ===== PASSWORD CHANGE VALIDATION =====
    const newPassInput = document.getElementById('new_password');
    const currPassInput = document.getElementById('current_password');
    const confirmPassInput = document.getElementById('new_password_confirmation');

    function validatePasswordField(input, showError = true) {
        const name = input.name;
        const errorEl = document.getElementById('error-' + name);
        const fieldEl = input.closest('.floating-field');
        let error = '';

        if (name === 'new_password') {
            if (input.value && input.value.length < 6) {
                error = 'Password must be at least 6 characters';
            }
        } else if (name === 'current_password') {
            if (newPassInput && newPassInput.value.trim() && !input.value.trim()) {
                error = 'Current password is required when setting a new password';
            }
        } else if (name === 'new_password_confirmation') {
            if (newPassInput && newPassInput.value.trim() && input.value !== newPassInput.value) {
                error = 'Passwords do not match';
            }
        }

        if (error && showError) {
            if (errorEl) errorEl.textContent = error;
            if (fieldEl) fieldEl.classList.add('has-error');
            return false;
        } else {
            if (errorEl) errorEl.textContent = '';
            if (fieldEl) fieldEl.classList.remove('has-error');
            return true;
        }
    }

    // Real-time listeners
    if (newPassInput) {
        newPassInput.addEventListener('input', function() {
            validatePasswordField(this, false);
            if (currPassInput) validatePasswordField(currPassInput, false);
            if (confirmPassInput) validatePasswordField(confirmPassInput, false);
        });
        newPassInput.addEventListener('blur', function() {
            validatePasswordField(this);
            if (currPassInput) validatePasswordField(currPassInput);
            if (confirmPassInput) validatePasswordField(confirmPassInput);
        });
    }

    if (currPassInput) {
        currPassInput.addEventListener('input', function() {
            this.closest('.floating-field')?.classList.remove('has-error');
            document.getElementById('error-current_password').textContent = '';
        });
        currPassInput.addEventListener('blur', function() {
            validatePasswordField(this);
        });
    }

    if (confirmPassInput) {
        confirmPassInput.addEventListener('input', function() {
            this.closest('.floating-field')?.classList.remove('has-error');
            document.getElementById('error-new_password_confirmation').textContent = '';
        });
        confirmPassInput.addEventListener('blur', function() {
            validatePasswordField(this);
        });
    }

})();
</script>

<script>
(function() {
 
    // ===== STATE =====
    let allCountries = [];
    let allStates = [];
    let allCities = [];
    let selectedCountryId = null;
    let selectedStateId = null;
    // Saved values from DB (for edit mode pre-select)
    const savedCountry = '<?php echo e(old("country", $user->country ?? $userDetail->country ?? "")); ?>';
    const savedState   = '<?php echo e(old("state",   $user->state   ?? $userDetail->state   ?? "")); ?>';
    const savedCity    = '<?php echo e(old("city",    $user->city    ?? $userDetail->city    ?? "")); ?>';
 
    // ===== LOAD COUNTRIES on page load =====
    fetch('/api/countries')
        .then(r => r.json())
        .then(data => {
            allCountries = data;
            // Pre-select if edit mode
            if (savedCountry) {
                const match = allCountries.find(c => c.name === savedCountry);
                if (match) {
                    selectCountry(match, false);
                } else {
                    // Value exists but not in DB — just show it
                    document.getElementById('country-search').value = savedCountry;
                    document.getElementById('country-value').value  = savedCountry;
                    showClear('country');
                }
            }
        });
 
    // ===== GENERIC DROPDOWN SETUP =====
    function setupDropdown(inputId, dropdownId, wrapId, getOptions, onSelect) {
        const input    = document.getElementById(inputId);
        const dropdown = document.getElementById(dropdownId);
        const wrap     = document.getElementById(wrapId);
        let highlightIdx = -1;
 
        input.addEventListener('focus', function() {
            if (this.disabled) return;
            renderOptions(this.value);
        });
 
        input.addEventListener('input', function() {
            highlightIdx = -1;
            renderOptions(this.value);
        });
 
        input.addEventListener('keydown', function(e) {
            const opts = dropdown.querySelectorAll('.select2-option:not(.select2-no-results)');
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightIdx = Math.min(highlightIdx + 1, opts.length - 1);
                updateHighlight(opts);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightIdx = Math.max(highlightIdx - 1, 0);
                updateHighlight(opts);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (highlightIdx >= 0 && opts[highlightIdx]) opts[highlightIdx].click();
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });
 
        function updateHighlight(opts) {
            opts.forEach((o, i) => o.classList.toggle('highlighted', i === highlightIdx));
            if (opts[highlightIdx]) opts[highlightIdx].scrollIntoView({ block: 'nearest' });
        }
 
        function renderOptions(query) {
            const options = getOptions();
            if (!options) return;
            const q = query.toLowerCase().trim();
            const filtered = q ? options.filter(o => o.name.toLowerCase().includes(q)) : options;
 
            dropdown.innerHTML = '';
            if (!filtered.length) {
                dropdown.innerHTML = '<div class="select2-no-results">No results found</div>';
            } else {
                filtered.slice(0, 200).forEach(function(item) {
                    const div = document.createElement('div');
                    div.className = 'select2-option';
                    div.textContent = item.name;
                    div.dataset.id   = item.id;
                    div.dataset.name = item.name;
                    const currentVal = document.getElementById(inputId.replace('-search', '-value')).value;
                    if (currentVal === item.name) div.classList.add('selected');
                    div.addEventListener('mousedown', function(e) {
                        e.preventDefault();
                        onSelect(item);
                    });
                    dropdown.appendChild(div);
                });
            }
            openDropdown();
        }
 
        function openDropdown() {
            dropdown.classList.add('open');
            wrap.classList.add('open');
        }
 
        function closeDropdown() {
            dropdown.classList.remove('open');
            wrap.classList.remove('open');
        }
 
        input.addEventListener('blur', function() {
            setTimeout(closeDropdown, 150);
        });
 
        // Click outside
        document.addEventListener('click', function(e) {
            if (!wrap.contains(e.target)) closeDropdown();
        });
    }
 
    // ===== COUNTRY DROPDOWN =====
    setupDropdown(
        'country-search', 'country-dropdown', 'country-wrap',
        function() { return allCountries; },
        function(item) { selectCountry(item, true); }
    );
 
    function selectCountry(item, resetChildren) {
        document.getElementById('country-search').value = item.name;
        document.getElementById('country-value').value  = item.name;
        selectedCountryId = item.id;
        showClear('country');
        document.getElementById('country-dropdown').classList.remove('open');
        document.getElementById('country-wrap').classList.remove('open');
 
        // Enable state
        const stateInput = document.getElementById('state-search');
        stateInput.disabled = false;
        stateInput.placeholder = 'Loading states...';
 
        if (resetChildren) {
            clearField('state');
            clearField('city');
        }
 
        // Load states
        fetch('/api/states?country_id=' + item.id)
            .then(r => r.json())
            .then(data => {
                allStates = data;
                stateInput.placeholder = allStates.length ? 'Search state...' : 'No states available';
                stateInput.disabled = !allStates.length;
 
                // Pre-select saved state in edit mode
                if (!resetChildren && savedState) {
                    const match = allStates.find(s => s.name === savedState);
                    if (match) selectState(match, false);
                    else {
                        document.getElementById('state-search').value = savedState;
                        document.getElementById('state-value').value  = savedState;
                        showClear('state');
                    }
                }
            });
    }
 
    // ===== STATE DROPDOWN =====
    setupDropdown(
        'state-search', 'state-dropdown', 'state-wrap',
        function() { return allStates; },
        function(item) { selectState(item, true); }
    );
 
    function selectState(item, resetChildren) {
        document.getElementById('state-search').value = item.name;
        document.getElementById('state-value').value  = item.name;
        selectedStateId = item.id;
        showClear('state');
        document.getElementById('state-dropdown').classList.remove('open');
        document.getElementById('state-wrap').classList.remove('open');
 
        // Enable city
        const cityInput = document.getElementById('city-search');
        cityInput.disabled = false;
        cityInput.placeholder = 'Loading cities...';
 
        if (resetChildren) clearField('city');
 
        // Load cities
        fetch('/api/cities?state_id=' + item.id)
            .then(r => r.json())
            .then(data => {
                allCities = data;
                cityInput.placeholder = allCities.length ? 'Search city...' : 'No cities available';
                cityInput.disabled = !allCities.length;
 
                // Pre-select saved city
                if (!resetChildren && savedCity) {
                    const match = allCities.find(c => c.name === savedCity);
                    if (match) {
                        document.getElementById('city-search').value = match.name;
                        document.getElementById('city-value').value  = match.name;
                        showClear('city');
                    } else {
                        document.getElementById('city-search').value = savedCity;
                        document.getElementById('city-value').value  = savedCity;
                        showClear('city');
                    }
                }
            });
    }
 
    // ===== CITY DROPDOWN =====
    setupDropdown(
        'city-search', 'city-dropdown', 'city-wrap',
        function() { return allCities; },
        function(item) {
            document.getElementById('city-search').value = item.name;
            document.getElementById('city-value').value  = item.name;
            showClear('city');
            document.getElementById('city-dropdown').classList.remove('open');
            document.getElementById('city-wrap').classList.remove('open');
        }
    );
 
    // ===== CLEAR FIELD =====
    window.clearField = function(field) {
        document.getElementById(field + '-search').value = '';
        document.getElementById(field + '-value').value  = '';
        document.getElementById(field + '-clear').style.display = 'none';
 
        if (field === 'country') {
            selectedCountryId = null;
            allStates = [];
            allCities = [];
            const stateInput = document.getElementById('state-search');
            stateInput.disabled = true;
            stateInput.placeholder = 'Select country first...';
            clearField('state');
            clearField('city');
        }
        if (field === 'state') {
            selectedStateId = null; 
            allCities = [];
            const cityInput = document.getElementById('city-search');
            cityInput.disabled = true;
            cityInput.placeholder = 'Select state first...';
            clearField('city');
        }
    };
 
    function showClear(field) {
        document.getElementById(field + '-clear').style.display = 'flex';
    }
 
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/profile.blade.php ENDPATH**/ ?>