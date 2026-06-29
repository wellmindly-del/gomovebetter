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

                    <span class="stat-num">
                               
                        <div class="stat">
                            <span class="stat-num">
                                <span style="color: #f59e0b;">★</span> 
                                <?php echo e(number_format($averageRating, 1)); ?>

                            </span>
                            <span class="stat-label"><?php echo e($totalReviews); ?> Reviews</span>
                        </div>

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

                    
                
                <?php if($totalReviews > 0): ?>
                <div class="rating-summary-card" style="margin-top: 20px; padding: 20px; background: linear-gradient(135deg, #fffbeb, #fef3c7); border-radius: 16px; border: 1px solid #fde68a;">
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                        <div style="text-align: center;">
                            <div style="font-size: 36px; font-weight: 800; color: #1a1a1a; line-height: 1;"><?php echo e(number_format($averageRating, 1)); ?></div>
                            <div style="font-size: 12px; color: #666;">out of 5</div>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 20px; color: #f59e0b; letter-spacing: 2px;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <?php if($i <= round($averageRating)): ?>
                                        ★
                                    <?php else: ?>
                                        <span style="color: #e5e7eb;">★</span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <div style="font-size: 13px; color: #666; margin-top: 4px;">Based on <?php echo e($totalReviews); ?> review<?php echo e($totalReviews > 1 ? 's' : ''); ?></div>
                        </div>
                    </div>
                    
                    
                    <div class="rating-bars">
                        <?php $__currentLoopData = $ratingDistribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php 
                                $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                            ?>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                <span style="font-size: 12px; color: #666; width: 30px; text-align: right;"><?php echo e($star); ?>★</span>
                                <div style="flex: 1; height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden;">
                                    <div style="width: <?php echo e($percentage); ?>%; height: 100%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 3px; transition: width 0.5s ease;"></div>
                                </div>
                                <span style="font-size: 11px; color: #888; width: 24px; text-align: right;"><?php echo e($count); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="no-rating" style="margin-top: 20px; padding: 16px; background: #f9fafb; border-radius: 12px; text-align: center;">
                    <span style="font-size: 24px; color: #e5e7eb;">★★★★★</span>
                    <p style="margin: 8px 0 0; font-size: 13px; color: #9ca3af;">No reviews yet</p>
                </div>
                <?php endif; ?>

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

                                
                <?php if($totalReviews > 0): ?> 
                <div class="profile-section reviews-section">
                    <h3>
                        <i class="fas fa-comments" style="color: #f59e0b; margin-right: 8px;"></i>
                        What Clients Say (<?php echo e($totalReviews); ?>)
                    </h3>
                    
                    <div class="reviews-list">
                        <?php $__currentLoopData = $therapistReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer-avatar">
                                    <?php if($review->customer && $review->customer->detail && $review->customer->detail->profile_photo): ?>
                                        <img src="<?php echo e(asset('public/'.$review->customer->detail->profile_photo)); ?>" alt="">
                                    <?php else: ?>
                                        <?php echo e(strtoupper(substr($review->customer->name ?? 'A', 0, 1))); ?>

                                    <?php endif; ?>
                                </div>
                                <div class="reviewer-info">
                                    <div class="reviewer-name"><?php echo e($review->customer->name ?? 'Anonymous'); ?></div>
                                    <div class="review-date"><?php echo e($review->created_at->format('d M Y')); ?></div>
                                </div>
                                <div class="review-stars">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <span class="<?php echo e($i <= $review->rating ? 'filled' : ''); ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php if($review->review): ?>
                            <p class="review-text"><?php echo e($review->review); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                                <?php if($therapistReviews->hasMorePages()): ?>
            
            <div class="ajax-pagination">
    <nav>
        <?php if($therapistReviews->onFirstPage()): ?>
            <span class="disabled">← Previous</span>
        <?php else: ?>
            <a href="<?php echo e($therapistReviews->previousPageUrl()); ?>" data-page="<?php echo e($therapistReviews->currentPage() - 1); ?>">← Previous</a>
        <?php endif; ?>

        <?php $__currentLoopData = $therapistReviews->getUrlRange(1, $therapistReviews->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($page == $therapistReviews->currentPage()): ?>
                <span class="active"><?php echo e($page); ?></span>
            <?php else: ?>
                <a href="<?php echo e($url); ?>" data-page="<?php echo e($page); ?>"><?php echo e($page); ?></a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($therapistReviews->hasMorePages()): ?>
            <a href="<?php echo e($therapistReviews->nextPageUrl()); ?>" data-page="<?php echo e($therapistReviews->currentPage() + 1); ?>">Next →</a>
        <?php else: ?>
            <span class="disabled">Next →</span>
        <?php endif; ?>
    </nav>
</div>
        <?php endif; ?>
                </div>
                <?php endif; ?>


            </div> 
        </div>


    </div>
</section>

<style>

    /* Rating Summary */
.rating-summary-card {
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Reviews Section */
.reviews-section {
    margin-top: 24px;
}
.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.review-item {
    padding: 20px;
    background: #fafafa;
    border-radius: 12px;
    border: 1px solid #f0f0f0;
    transition: all 0.2s;
}
.review-item:hover {
    background: #f5f5f5;
    transform: translateX(4px);
}
.review-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.reviewer-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    overflow: hidden;
    flex-shrink: 0;
}
.reviewer-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.reviewer-info {
    flex: 1;
}
.reviewer-name {
    font-weight: 700;
    font-size: 14px;
    color: #1a1a1a;
}
.review-date {
    font-size: 12px;
    color: #888;
}
.review-stars {
    font-size: 14px;
    color: #e5e7eb;
    letter-spacing: 1px;
}
.review-stars .filled {
    color: #f59e0b;
}
.review-text {
    margin: 0;
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    padding-left: 52px;
}

/* Responsive */
@media (max-width: 768px) {
    .review-text {
        padding-left: 0;
    }
    .review-header {
        flex-wrap: wrap;
    }
}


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


/* ============================================
   PAGINATION
============================================ */
.ajax-pagination {
    grid-column: 1 / -1;
    margin-top: 40px;
    display: flex;
    justify-content: center;
}
.ajax-pagination nav {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.ajax-pagination a,
.ajax-pagination span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 14px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
    border: 1.5px solid #e8e8e8;
    background: #fff;
    color: #555;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
.ajax-pagination a:hover {
    background: #f0f9f0;
    border-color: #4caf50;
    color: #4caf50;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.15);
}
.ajax-pagination span.active {
    background: #4caf50;
    color: #fff;
    border-color: #4caf50;
    font-weight: 600;
    box-shadow: 0 4px 16px rgba(76, 175, 80, 0.3);
    cursor: default;
}
.ajax-pagination span.disabled {
    color: #ccc;
    background: #f8f8f8;
    border-color: #e0e0e0;
    cursor: not-allowed;
}
.ajax-pagination a:first-child,
.ajax-pagination a:last-child,
.ajax-pagination span:first-child,
.ajax-pagination span:last-child {
    min-width: 90px;
    font-size: 13px;
}
.ajax-pagination a:focus-visible {
    outline: 2px solid #4caf50;
    outline-offset: 3px;
}

/* ============================================
   MOBILE
============================================ */ 
@media (max-width: 640px) {
    .therapist-card { 
        flex-direction: column; 
        align-items: center; 
        text-align: center; 
    }
    .t-actions { justify-content: center; }
    .t-meta { justify-content: center; }
    
    .ajax-pagination {
        margin-top: 24px;
    }
    .ajax-pagination a,
    .ajax-pagination span {
        min-width: 38px;
        height: 38px;
        font-size: 13px;
        padding: 0 10px;
    }
    .ajax-pagination a:first-child,
    .ajax-pagination a:last-child,
    .ajax-pagination span:first-child,
    .ajax-pagination span:last-child {
        min-width: 70px;
        font-size: 12px;
    }
    .ajax-pagination nav a:not(:first-child):not(:last-child):not(.active),
    .ajax-pagination nav span:not(:first-child):not(:last-child):not(.active) {
        display: none;
    }
}
</style>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/therapist-profile.blade.php ENDPATH**/ ?>