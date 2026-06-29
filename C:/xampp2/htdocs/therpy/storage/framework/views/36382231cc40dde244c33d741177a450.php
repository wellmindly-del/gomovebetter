<?php $__env->startSection('title', 'Customer Details'); ?>
<?php $__env->startSection('page_title', 'Customer Profile'); ?>

<?php $__env->startSection('content'); ?>


<div class="profile-hero">
    <div class="profile-hero-bg"></div>
    <div class="profile-hero-content">
        <div class="profile-avatar-large">
            <?php if($user->detail && $user->detail->profile_photo): ?>
                <img src="<?php echo e(asset('public/'.$user->detail->profile_photo)); ?>" alt="">
            <?php else: ?>
                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1><?php echo e($user->name); ?></h1>
            <p class="profile-role">Customer</p>
            <div class="profile-meta">
                <span><i class="fas fa-envelope"></i> <?php echo e($user->email); ?></span>
                <span><i class="fas fa-phone"></i> <?php echo e($user->phone ?? 'N/A'); ?></span>
                <span><i class="fas fa-calendar"></i> Joined <?php echo e($user->created_at->format('M Y')); ?></span>
            </div>
        </div>
        <div class="profile-status-badge <?php echo e($user->is_active ? 'active' : 'inactive'); ?>">
            <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

        </div>
    </div>
</div>

<div class="detail-layout">

    
    <div class="detail-col">

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon blue"><i class="fas fa-user"></i></div>
                <h3>Personal Information</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Full Name</span>
                    <span class="info-value"><?php echo e($user->name); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Email</span>
                    <span class="info-value"><?php echo e($user->email); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Phone</span>
                    <span class="info-value"><?php echo e($user->phone ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Gender</span>
                    <span class="info-value"><?php echo e(ucfirst($user->detail->gender ?? 'Not specified')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Date of Birth</span>
                    <span class="info-value"><?php echo e($user->detail?->dob ? $user->detail->dob->format('d M Y') : 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Age</span>
                    <span class="info-value"><?php echo e($user->detail->age ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Nationality</span>
                    <span class="info-value"><?php echo e($user->detail->nationality ?? 'Not provided'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Address</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Address Line 1</span>
                    <span class="info-value"><?php echo e($user->address_line1 ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Address Line 2</span>
                    <span class="info-value"><?php echo e($user->address_line2 ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">City</span>
                    <span class="info-value"><?php echo e($user->city ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">State</span>
                    <span class="info-value"><?php echo e($user->state ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Country</span>
                    <span class="info-value"><?php echo e($user->country ?? 'Not provided'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Postal Code</span>
                    <span class="info-value"><?php echo e($user->postal_code ?? 'Not provided'); ?></span>
                </div>
            </div>
        </div>

        
        <?php if($user->detail && ($user->detail->emergency_name || $user->detail->emergency_phone)): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon red"><i class="fas fa-ambulance"></i></div>
                <h3>Emergency Contact</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Name</span>
                    <span class="info-value"><?php echo e($user->detail->emergency_name ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Phone</span>
                    <span class="info-value"><?php echo e($user->detail->emergency_phone ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Relation</span>
                    <span class="info-value"><?php echo e($user->detail->emergency_relation ?? 'N/A'); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    
    <div class="detail-col">

        
        <div class="mini-stats-grid">
            <div class="mini-stat">
                <div class="mini-stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <h4><?php echo e($user->therapyBookings->count()); ?></h4>
                    <p>Total Bookings</p>
                </div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <h4><?php echo e($user->therapyBookings->where('status', 'completed')->count()); ?></h4>
                    <p>Completed</p>
                </div>
            </div>
            <div class="mini-stat">
                <div class="mini-stat-icon purple"><i class="fas fa-wallet"></i></div>
                <div>
                  
                  <h4>
₹<?php echo e(number_format(
    $user->therapyBookings->sum(function ($booking) {
        return $booking->price - (($booking->price * $booking->discount_percentage) / 100);
    }),
    0
)); ?>

</h4>
                    <p>Total Spent</p>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-history"></i></div>
                <h3>Booking History</h3>
                <a href="<?php echo e(route('admin.bookings')); ?>?customer=<?php echo e($user->id); ?>" class="view-all-link">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="booking-history-list">
                <?php $__empty_1 = true; $__currentLoopData = $user->therapyBookings->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                    <p>No bookings yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($user->detail): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon purple"><i class="fas fa-sliders-h"></i></div>
                <h3>Preferences</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Looking For</span>
                    <span class="info-value"><?php echo e($user->detail->looking_for ?? 'Not specified'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Preferred Contact</span>
                    <span class="info-value"><?php echo e(ucfirst($user->detail->preferred_contact ?? 'Not specified')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Therapist Gender Preference</span>
                    <span class="info-value"><?php echo e(ucfirst($user->detail->therapist_gender ?? 'No preference')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Preferred Session Mode</span>
                    <span class="info-value"><?php echo e(ucfirst($user->detail->preferred_session_mode ?? 'Not specified')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Budget</span>
                    <span class="info-value"><?php echo e($user->detail->budget ?? 'Not specified'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Language Preference</span>
                    <span class="info-value"><?php echo e($user->detail->language_preference ?? 'Not specified'); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if($user->detail && ($user->detail->current_medications || $user->detail->prev_therapy_experience)): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon teal"><i class="fas fa-heartbeat"></i></div>
                <h3>Medical & Therapy History</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Current Medications</span>
                    <span class="info-value"><?php echo e($user->detail->current_medications ?? 'None'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Previous Therapy</span>
                    <span class="info-value"><?php echo e($user->detail->prev_therapy_experience ?? 'None'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Physical History</span>
                    <span class="info-value"><?php echo e($user->detail->physical_history ?? 'None'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Mental History</span>
                    <span class="info-value"><?php echo e($user->detail->mental_history ?? 'None'); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
/* Profile Hero */
.profile-hero {
    position: relative;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #312e81 100%);
    border-radius: 20px;
    margin-bottom: 28px;
    overflow: hidden;
}
.profile-hero-bg {
    position: absolute;
    top: -100px;
    right: -100px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(59,130,246,0.2) 0%, transparent 70%);
    border-radius: 50%;
}
.profile-hero-content {
    position: relative;
    display: flex;
    align-items: center;
    gap: 24px;
    padding: 40px;
    z-index: 1;
}
.profile-avatar-large {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 40px;
    font-weight: 800;
    border: 4px solid rgba(255,255,255,0.2);
    overflow: hidden;
    flex-shrink: 0;
}
.profile-avatar-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.profile-info h1 {
    color: #fff;
    font-size: 28px;
    font-weight: 800;
    margin: 0 0 4px 0;
}
.profile-role {
    color: #94a3b8;
    font-size: 15px;
    margin: 0 0 12px 0;
}
.profile-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.profile-meta span {
    color: #cbd5e1;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.profile-meta i {
    color: #60a5fa;
    font-size: 12px;
}
.profile-status-badge {
    margin-left: auto;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.profile-status-badge.active {
    background: rgba(16,185,129,0.2);
    color: #34d399;
    border: 1px solid rgba(16,185,129,0.3);
}
.profile-status-badge.inactive {
    background: rgba(239,68,68,0.2);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
}

/* Layout */
.detail-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media (max-width: 900px) {
    .detail-layout { grid-template-columns: 1fr; }
    .profile-hero-content { flex-direction: column; text-align: center; }
    .profile-status-badge { margin-left: 0; margin-top: 16px; }
    .profile-meta { justify-content: center; }
}

/* Premium Cards */
.detail-card-premium {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.2s;
}
.detail-card-premium:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.card-premium-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 2px solid #f8fafc;
}
.card-premium-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    flex: 1;
}
.premium-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
}
.premium-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.premium-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.premium-icon.red { background: linear-gradient(135deg, #ef4444, #dc2626); }
.premium-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
.premium-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
.premium-icon.teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }

.view-all-link {
    font-size: 13px;
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}
.view-all-link:hover { color: #1d4ed8; }

/* Info List */
.info-list { display: flex; flex-direction: column; gap: 14px; }
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
}
.info-key {
    font-size: 13px;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 140px;
}
.info-value {
    font-size: 14px;
    color: #334155;
    font-weight: 600;
    text-align: right;
    word-break: break-word;
}

/* Mini Stats */
.mini-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}
.mini-stat {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.mini-stat h4 {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
}
.mini-stat p {
    font-size: 12px;
    color: #94a3b8;
    margin: 2px 0 0 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.mini-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
}
.mini-stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.mini-stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.mini-stat-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

/* Booking History */
.booking-history-list { display: flex; flex-direction: column; gap: 12px; }
.history-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 16px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.2s;
}
.history-item:hover {
    background: #f1f5f9;
    transform: translateX(4px);
}
.history-main { flex: 1; display: flex; flex-direction: column; gap: 2px; }
.history-id {
    font-family: monospace;
    font-weight: 700;
    color: #3b82f6;
    font-size: 13px;
}
.history-service {
    font-size: 13px;
    color: #64748b;
}
.history-meta {
    display: flex;
    align-items: center;
    gap: 10px;
}
.history-date {
    font-size: 12px;
    color: #94a3b8;
}
.history-status {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    text-transform: capitalize;
}
.history-amount {
    font-weight: 700;
    color: #0f172a;
    font-size: 14px;
    min-width: 80px;
    text-align: right;
}

.status-pending { background: #fef3c7; color: #92400e; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-paid { background: #d1fae5; color: #065f46; }
.status-scheduled { background: #e0e7ff; color: #3730a3; }
.status-completed { background: #f3e8ff; color: #6b21a8; }
.status-rejected { background: #fee2e2; color: #991b1b; }

.empty-mini {
    text-align: center;
    padding: 32px;
    color: #94a3b8;
}
.empty-mini i {
    font-size: 32px;
    margin-bottom: 8px;
    display: block;
}
.empty-mini p {
    margin: 0;
    font-size: 14px;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/users/detail.blade.php ENDPATH**/ ?>