<?php $__env->startSection('title', 'Professional Details'); ?>
<?php $__env->startSection('page_title', 'Professional Profile'); ?>

<?php $__env->startSection('content'); ?> 


<div class="profile-hero" style="background: linear-gradient(135deg, #0f172a 0%, #14532d 50%, #166534 100%);">
    <div class="profile-hero-bg" style="background: radial-gradient(circle, rgba(16,185,129,0.2) 0%, transparent 70%);"></div>
    <div class="profile-hero-content">
        <div class="profile-avatar-large" style="background: linear-gradient(135deg, #10b981, #059669);">
            <?php if($therapist->profile_photo): ?>
                <img src="<?php echo e(asset('public/'.$therapist->profile_photo)); ?>" alt="">
            <?php else: ?>
                <?php echo e(strtoupper(substr($therapist->first_name ?? 'T', 0, 1))); ?>

            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1><?php echo e($therapist->full_name ?? 'N/A'); ?></h1>
            <p class="profile-role"><?php echo e($therapist->specialization ?? 'Therapist'); ?></p>
            <div class="profile-meta">
                <span><i class="fas fa-envelope"></i> <?php echo e($therapist->email); ?></span>
                <span><i class="fas fa-phone"></i> <?php echo e($therapist->phone_number ?? 'N/A'); ?></span>
                <span><i class="fas fa-rupee-sign"></i> <?php echo e($therapist->currency ?? 'INR'); ?> <?php echo e(number_format($therapist->fee ?? 0, 2)); ?>/session</span>
            </div>
        </div>
      
    </div>
</div>

<div class="detail-layout">

    
    <div class="detail-col">

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-briefcase-medical"></i></div>
                <h3>Professional Information</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Qualification</span>
                    <span class="info-value"><?php echo e($therapist->qualification ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Experience</span>
                    <span class="info-value"><?php echo e($therapist->experience ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Registration No</span>
                    <span class="info-value"><?php echo e($therapist->reg_no ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Specialization</span>
                    <span class="info-value"><?php echo e($therapist->specialization ?? 'General'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Session Fee</span>
                    <span class="info-value"><?php echo e($therapist->currency ?? 'INR'); ?> <?php echo e(number_format($therapist->fee ?? 0, 2)); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Session Duration</span>
                    <span class="info-value"><?php echo e($therapist->session_duration ?? '50'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Mode</span>
                    <span class="info-value"><?php echo e($therapist->mode_session ?? 'Online'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Online Method</span>
                    <span class="info-value"><?php echo e($therapist->online_method ?? 'Zoom'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Language</span>
                    <span class="info-value"><?php echo e($therapist->language ?? 'English'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon blue"><i class="fas fa-user"></i></div>
                <h3>Personal Information</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Full Name</span>
                    <span class="info-value"><?php echo e($therapist->full_name ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Gender</span>
                    <span class="info-value"><?php echo e(ucfirst($therapist->gender ?? 'Not specified')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Date of Birth</span>
                    <span class="info-value"><?php echo e($therapist->dob ? $therapist->dob->format('d M Y') : 'Not provided'); ?></span>
                </div>
                <div class="info-row">
    <span class="info-key">Age</span>
    <span class="info-value">
        <?php echo e($therapist->dob ? \Carbon\Carbon::parse($therapist->dob)->age . ' Years' : 'Not provided'); ?>

    </span>
</div>
                <div class="info-row">
                    <span class="info-key">Phone</span>
                    <span class="info-value"><?php echo e($therapist->phone_number ?? 'N/A'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Address</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Address Line 1</span>
                    <span class="info-value"><?php echo e($therapist->address_line1 ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Address Line 2</span>
                    <span class="info-value"><?php echo e($therapist->address_line2 ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">City</span>
                    <span class="info-value"><?php echo e($therapist->city ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">State</span>
                    <span class="info-value"><?php echo e($therapist->state ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Country</span>
                    <span class="info-value"><?php echo e($therapist->country ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Postal Code</span>
                    <span class="info-value"><?php echo e($therapist->postal_code ?? 'Not provided'); ?></span>
                </div>
            </div>
        </div>

    </div>

    
    <div class="detail-col">

        
        <div class="mini-stats-grid">
            <div class="mini-stat">
                <div class="mini-stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <h4><?php echo e($therapist->bookings->count()); ?></h4>
                    <p>Total Sessions</p>
                </div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-icon green"><i class="fas fa-wallet"></i></div>
                <div>
                    <h4>₹<?php echo e(number_format($therapist->bookings->where('status','paid','completed')->sum('price'), 0)); ?></h4>
                    <p>Total Earnings</p>
                </div>
            </div>
            <!-- <div class="mini-stat">
                <div class="mini-stat-icon purple"><i class="fas fa-star"></i></div>
                <div>
                    <h4><?php echo e(number_format($therapist->bookings->avg('review.rating') ?? 0, 1)); ?></h4>
                    <p>Avg Rating</p>
                </div>
            </div> -->
        </div>


                    

        
        <?php if($therapist->bio): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon purple"><i class="fas fa-quote-left"></i></div>
                <h3>Bio</h3>
            </div>
            <div class="bio-text">
                <?php echo e($therapist->bio); ?>

            </div>
        </div>
        <?php endif; ?>

        
        <?php if($therapist->therapy_style): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon teal"><i class="fas fa-spa"></i></div>
                <h3>Therapy Style</h3>
            </div>
            <div class="bio-text">
                <?php echo e($therapist->therapy_style); ?>

            </div>
        </div>
        <?php endif; ?>

        
        <?php if($therapist->achievements || $therapist->certificates): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-trophy"></i></div>
                <h3>Achievements & Certificates</h3>
            </div>
            <div class="info-list">
                <?php if($therapist->achievements): ?>
                <div class="info-row">
                    <span class="info-key">Achievements</span>
                    <span class="info-value"><?php echo e($therapist->achievements); ?></span>
                </div>
                <?php endif; ?>
                <?php if($therapist->certificates): ?>
                <div class="info-row">
                    <span class="info-key">Certificates</span>
                    <span class="info-value"><?php echo e($therapist->certificates); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if($therapist->linkedin || $therapist->instagram || $therapist->facebook || $therapist->websitelink): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon blue"><i class="fas fa-share-alt"></i></div>
                <h3>Social Links</h3>
            </div>
            <div class="social-links">
                <?php if($therapist->linkedin): ?>
                <a href="<?php echo e($therapist->linkedin); ?>" target="_blank" class="social-link linkedin">
                    <i class="fab fa-linkedin-in"></i> LinkedIn
                </a>
                <?php endif; ?>
                <?php if($therapist->instagram): ?>
                <a href="<?php echo e($therapist->instagram); ?>" target="_blank" class="social-link instagram">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
                <?php endif; ?>
                <?php if($therapist->facebook): ?>
                <a href="<?php echo e($therapist->facebook); ?>" target="_blank" class="social-link facebook">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
                <?php endif; ?>
                <?php if($therapist->websitelink): ?>
                <a href="<?php echo e($therapist->websitelink); ?>" target="_blank" class="social-link website">
                    <i class="fas fa-globe"></i> Website
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="detail-card-premium availability-card">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-clock"></i></div>
                <h3>Availability Schedule</h3>
                <a href="<?php echo e(route('admin.therapist.availability', $therapist->user_id)); ?>" class="view-all-btn" title="View Full Availability">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="availability-list compact">
                <?php
                    $availabilities = $therapist->availabilities->take(5);
                    $totalCount = $therapist->availabilities->count();
                ?>
                
                <?php $__empty_1 = true; $__currentLoopData = $availabilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="availability-item">
                    <span class="day-badge"><?php echo e($slot->day_name); ?></span>
                    <span class="time-range"><?php echo e($slot->start_time); ?> - <?php echo e($slot->end_time); ?></span>
                    <span class="slot-status <?php echo e($slot->is_available ? 'open' : 'closed'); ?>">
                        <?php echo e($slot->is_available ? 'Available' : 'Unavailable'); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-mini">
                    <i class="fas fa-clock"></i>
                    <p>No availability set</p>
                </div>
                <?php endif; ?>
                
                <?php if($totalCount > 5): ?>
                <div class="show-more-hint">
                   <a href="<?php echo e(route('admin.therapist.availability', $therapist->user_id)); ?>" style="text-decoration: none;"> <span>+<?php echo e($totalCount - 5); ?> more slots</span></a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-history"></i></div>
                <h3>Recent Sessions</h3>
                <a href="<?php echo e(route('admin.bookings')); ?>?therapist=<?php echo e($therapist->user_id); ?>" class="view-all-link">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="booking-history-list">
                <?php $__empty_1 = true; $__currentLoopData = $therapist->bookings->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="history-item">
                    <div class="history-main">
                        <span class="history-id">#<?php echo e($booking->id); ?></span>
                        <span class="history-service"><?php echo e($booking->service->service_name ?? 'General Support'); ?></span>
                    </div>
                    <div class="history-meta">
                        <span class="history-date"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?></span>
                        <span class="history-status status-<?php echo e(strtolower($booking->status)); ?>"><?php echo e(ucfirst($booking->status)); ?></span>
                    </div>
                    <div class="history-amount">
                        <?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?>

                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-mini">
                    <i class="fas fa-calendar-times"></i>
                    <p>No sessions yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
/* ===== VIEW ALL ARROW BUTTON ===== */
.view-all-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(16,185,129,0.3);
}
.view-all-btn:hover {
    transform: translateX(4px) scale(1.05);
    box-shadow: 0 4px 16px rgba(16,185,129,0.4);
}
.view-all-btn i {
    transition: transform 0.3s ease;
}
.view-all-btn:hover i {
    transform: translateX(2px);
}

/* ===== COMPACT AVAILABILITY LIST ===== */
.availability-list.compact {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.availability-list.compact .availability-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    background: #f8fafc;
    border-radius: 10px;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}
.availability-list.compact .availability-item:hover {
    background: #f1f5f9;
    border-left-color: #10b981;
    transform: translateX(2px);
}
.availability-list.compact .day-badge {
    min-width: 70px;
    padding: 5px 10px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #fff;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-align: center;
}
.availability-list.compact .time-range {
    flex: 1;
    font-size: 13px;
    color: #334155;
    font-weight: 600;
}
.availability-list.compact .slot-status {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}
.availability-list.compact .slot-status.open {
    background: #dcfce7;
    color: #166534;
}
.availability-list.compact .slot-status.closed {
    background: #fee2e2;
    color: #991b1b;
}

/* Show more hint */
.show-more-hint {
    text-align: center;
    padding: 8px;
    color: #10b981;
    font-size: 12px;
    font-weight: 600;
    background: rgba(16,185,129,0.05);
    border-radius: 8px;
    border: 1px dashed rgba(16,185,129,0.2);
}

/* ===== EXISTING STYLES ===== */
.profile-status-badge.pending {
    background: rgba(245,158,11,0.2);
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.3);
}
.profile-status-badge.approved {
    background: rgba(16,185,129,0.2);
    color: #34d399;
    border: 1px solid rgba(16,185,129,0.3);
}
.profile-status-badge.rejected {
    background: rgba(239,68,68,0.2);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
}

.bio-text {
    font-size: 14px;
    color: #475569;
    line-height: 1.7;
    padding: 8px 0;
}

.social-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.social-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
}
.social-link.linkedin {
    background: #e0f2fe;
    color: #0ea5e9;
}
.social-link.instagram {
    background: #fce7f3;
    color: #ec4899;
}
.social-link.facebook {
    background: #dbeafe;
    color: #3b82f6;
}
.social-link.website {
    background: #f3e8ff;
    color: #8b5cf6;
}
.social-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Import all styles from user detail page */
.profile-hero { position: relative; border-radius: 20px; margin-bottom: 28px; overflow: hidden; }
.profile-hero-bg { position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; border-radius: 50%; }
.profile-hero-content { position: relative; display: flex; align-items: center; gap: 24px; padding: 40px; z-index: 1; }
.profile-avatar-large { width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 40px; font-weight: 800; border: 4px solid rgba(255,255,255,0.2); overflow: hidden; flex-shrink: 0; }
.profile-avatar-large img { width: 100%; height: 100%; object-fit: cover; }
.profile-info h1 { color: #fff; font-size: 28px; font-weight: 800; margin: 0 0 4px 0; }
.profile-role { color: #94a3b8; font-size: 15px; margin: 0 0 12px 0; }
.profile-meta { display: flex; gap: 20px; flex-wrap: wrap; }
.profile-meta span { color: #cbd5e1; font-size: 13px; display: flex; align-items: center; gap: 6px; }
.profile-meta i { color: #60a5fa; font-size: 12px; }
.profile-status-badge { margin-left: auto; padding: 10px 24px; border-radius: 30px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
.profile-status-badge.active { background: rgba(16,185,129,0.2); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
.profile-status-badge.inactive { background: rgba(239,68,68,0.2); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
.detail-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
@media (max-width: 900px) { .detail-layout { grid-template-columns: 1fr; } .profile-hero-content { flex-direction: column; text-align: center; } .profile-status-badge { margin-left: 0; margin-top: 16px; } .profile-meta { justify-content: center; } }
.detail-card-premium { background: #fff; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.04); transition: all 0.2s; }
.detail-card-premium:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
.card-premium-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 2px solid #f8fafc; }
.card-premium-header h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; flex: 1; }
.premium-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; }
.premium-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.premium-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.premium-icon.red { background: linear-gradient(135deg, #ef4444, #dc2626); }
.premium-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
.premium-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
.premium-icon.teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
.view-all-link { font-size: 13px; color: #3b82f6; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px; }
.view-all-link:hover { color: #1d4ed8; }
.info-list { display: flex; flex-direction: column; gap: 14px; }
.info-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
.info-key { font-size: 13px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; min-width: 140px; }
.info-value { font-size: 14px; color: #334155; font-weight: 600; text-align: right; word-break: break-word; }
.mini-stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
.mini-stat { background: #fff; border-radius: 16px; padding: 20px; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
.mini-stat h4 { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0; }
.mini-stat p { font-size: 12px; color: #94a3b8; margin: 2px 0 0 0; text-transform: uppercase; letter-spacing: 0.5px; }
.mini-stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; }
.mini-stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.mini-stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.mini-stat-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
.booking-history-list { display: flex; flex-direction: column; gap: 12px; }
.history-item { display: flex; align-items: center; gap: 16px; padding: 14px 16px; background: #f8fafc; border-radius: 12px; transition: all 0.2s; }
.history-item:hover { background: #f1f5f9; transform: translateX(4px); }
.history-main { flex: 1; display: flex; flex-direction: column; gap: 2px; }
.history-id { font-family: monospace; font-weight: 700; color: #3b82f6; font-size: 13px; }
.history-service { font-size: 13px; color: #64748b; }
.history-meta { display: flex; align-items: center; gap: 10px; }
.history-date { font-size: 12px; color: #94a3b8; }
.history-status { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
.history-amount { font-weight: 700; color: #0f172a; font-size: 14px; min-width: 80px; text-align: right; }
.status-pending { background: #fef3c7; color: #92400e; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-paid { background: #d1fae5; color: #065f46; }
.status-scheduled { background: #e0e7ff; color: #3730a3; }
.status-completed { background: #f3e8ff; color: #6b21a8; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.empty-mini { text-align: center; padding: 32px; color: #94a3b8; }
.empty-mini i { font-size: 32px; margin-bottom: 8px; display: block; }
.empty-mini p { margin: 0; font-size: 14px; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/therapists/detail.blade.php ENDPATH**/ ?>