<?php $__env->startSection('title', $therapist->full_name . ' — Profile'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
    <div class="wrap">
        <span class="back" onclick="history.back()">← Back</span>
    </div>
</div>

<section class="pad" style="padding-top: 0;">
    <div class="wrap">
        <div class="profile-layout">

            
            <aside class="profile-sidebar">
                <div class="profile-card">
                    <div class="profile-photo-large">
                        <?php if($therapist->profile_photo): ?>
                            <img src="<?php echo e(asset('public/'.$therapist->profile_photo)); ?>" alt="<?php echo e($therapist->full_name); ?>">
                        <?php else: ?>
                            <div class="photo-placeholder-large"><?php echo e(strtoupper(substr($therapist->first_name,0,1))); ?></div>
                        <?php endif; ?>
                    </div>
                    <h2><?php echo e($therapist->full_name); ?></h2>
                    <p class="profile-spec"><?php echo e($therapist->specialization ?: 'Support Professional'); ?></p>

                    <div class="profile-quick-stats">
                        <div class="stat">
                            <span class="stat-num"><?php echo e($therapist->experience ?: '0'); ?>+</span>
                            <span class="stat-label">Years Exp.</span>
                        </div>
                        <?php
    $languages = json_decode($therapist->language, true);
?>
                        <div class="stat">
                            <span class="stat-num">
    <?php echo e(is_array($languages)
    ? implode(', ', $languages)
    : ($therapist->language ?: 'English')); ?>

</span>
                         
                            <span class="stat-label">Language</span>
                        </div>
                        <div class="stat">
                            <span class="stat-num"><?php echo e($therapist->fee ? '₹'.$therapist->fee : 'Free'); ?></span>
                            <span class="stat-label">Per Session</span>
                        </div>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('booking.create', $therapist->user_id)); ?>" class="btn btn-primary btn-block" style="margin-top: 20px;">
                            Book Session →
                        </a>
                    <?php endif; ?>
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>?redirect=<?php echo e(route('booking.create', $therapist->user_id)); ?>" class="btn btn-primary btn-block" style="margin-top: 20px;">
                            Sign in to Book →
                        </a>
                    <?php endif; ?>
                </div>
            </aside>

            
            <div class="profile-main">

                <?php if($therapist->bio): ?>
                <div class="profile-section">
                    <h3>About</h3>
                    <p><?php echo e($therapist->bio); ?></p>
                </div>
                <?php endif; ?>

                <?php if($therapist->therapy_style): ?>
                <div class="profile-section">
                    <h3>Therapy Approach</h3>
                    <p><?php echo e($therapist->therapy_style); ?></p>
                </div>
                <?php endif; ?>

                <?php if($therapist->qualification): ?>
                <div class="profile-section">
                    <h3>Qualifications</h3>
                    <p><?php echo e($therapist->qualification); ?></p>
                </div>
                <?php endif; ?>

                <?php if($therapist->achievements): ?>
                <div class="profile-section">
                    <h3>Achievements</h3>
                    <p><?php echo e($therapist->achievements); ?></p>
                </div>
                <?php endif; ?>

                <div class="profile-section">
                    <h3>Session Details</h3>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Duration</span>
                            <span class="detail-value"><?php echo e($therapist->session_duration ?: '50'); ?> mins</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Mode</span>
                            <span class="detail-value"><?php echo e($therapist->mode_session ?: 'Online'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Gender</span>
                            <span class="detail-value"><?php echo e($therapist->gender ?: 'Not specified'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Registration</span>
                            <span class="detail-value"><?php echo e($therapist->reg_no ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <?php if(count($availability) > 0): ?>
                <div class="profile-section">
                    <h3>Availability</h3>
                    <div class="availability-list">
                        <?php $__currentLoopData = $availability; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day => $times): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="avail-row">
                                <span class="avail-day"><?php echo e($day); ?></span>
                                <span class="avail-times"><?php echo e(implode(', ', $times)); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($therapist->linkedin || $therapist->instagram || $therapist->facebook): ?>
                <div class="profile-section">
                    <h3>Connect</h3>
                    <div class="social-links">
                        <?php if($therapist->linkedin): ?>
                            <a href="<?php echo e($therapist->linkedin); ?>" target="_blank" class="social-link">LinkedIn</a>
                        <?php endif; ?>
                        <?php if($therapist->instagram): ?>
                            <a href="<?php echo e($therapist->instagram); ?>" target="_blank" class="social-link">Instagram</a>
                        <?php endif; ?>
                        <?php if($therapist->facebook): ?>
                            <a href="<?php echo e($therapist->facebook); ?>" target="_blank" class="social-link">Facebook</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<style>
.profile-layout {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 30px;
    align-items: start;
}
.profile-sidebar {
    position: sticky;
    top: 100px;
}
.profile-card {
    background: #fff;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    text-align: center;
}
.profile-photo-large {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 20px;
    background: #e8f5e9;
}
.profile-photo-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.photo-placeholder-large {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    font-weight: 700;
    color: #4caf50;
}
.profile-card h2 {
    font-size: 24px;
    margin-bottom: 6px;
    color: #1a1a1a;
}
.profile-spec {
    color: #666;
    font-size: 15px;
    margin-bottom: 20px;
}
.profile-quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}
.stat {
    text-align: center;
}
.stat-num {
    display: block;
    font-size: 16px;
    font-weight: 700;
    color: #2e7d32;
}
.stat-label {
    font-size: 11px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.btn-block {
    display: block;
    width: 100%;
    text-align: center;
    text-decoration: none;
}
.profile-main {
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.profile-section {
    background: #fff;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.profile-section h3 {
    font-size: 18px;
    margin-bottom: 14px;
    color: #1a1a1a;
    padding-bottom: 10px;
    border-bottom: 2px solid #e8f5e9;
}
.profile-section p {
    color: #555;
    line-height: 1.7;
    font-size: 15px;
}
.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.detail-label {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.detail-value {
    font-size: 15px;
    font-weight: 600;
    color: #333;
}
.availability-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.avail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 14px;
    background: #f8faf8;
    border-radius: 8px;
}
.avail-day {
    font-weight: 600;
    color: #333;
}
.avail-times {
    color: #666;
    font-size: 14px;
}
.social-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.social-link {
    padding: 8px 16px;
    background: #f0f7f0;
    border-radius: 8px;
    color: #2e7d32;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}
.social-link:hover {
    background: #2e7d32;
    color: #fff;
}
@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
    .profile-sidebar {
        position: static;
    }
    .detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/therapist-profile.blade.php ENDPATH**/ ?>