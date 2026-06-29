<?php $__env->startSection('title', 'My Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
    <div class="wrap">
        <h1>Welcome, <?php echo e(Auth::user()->name); ?>!</h1>
        <p>Manage your support journey and upcoming sessions.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 900px;">


<div style="text-align: right; margin-bottom: 20px;">
    <a href="<?php echo e(route('customer.profile.edit')); ?>" class="btn btn-soft" style="background: linear-gradient(135deg, #43a047, #2e7d32); color: #fff; padding: 10px 24px; border-radius: 10px; text-decoration: none; font-weight: 600;">
        ✏️ Edit Profile
    </a>
</div>

        
        <div class="dash-stats">
            <a href="<?php echo e(route('my.bookings')); ?>">
            <div class="dash-stat-card">
                <span class="dash-stat-num"><?php echo e($bookings->count()); ?></span>
                <span class="dash-stat-label">Total Bookings</span>
            </div> 
            </a>
            <a href="<?php echo e(route('my.bookings')); ?>">
            <div class="dash-stat-card">
                <span class="dash-stat-num"><?php echo e($bookings->where('status', 'pending')->count()); ?></span>
                <span class="dash-stat-label">Pending</span>
            </div>
            </a>
            <a href="<?php echo e(route('my.bookings')); ?>">
            <div class="dash-stat-card">
                <span class="dash-stat-num"><?php echo e($bookings->whereIn('status', ['confirmed', 'scheduled'])->count()); ?></span>
                <span class="dash-stat-label">Confirmed</span>
            </div>
            </a>
            <a href="<?php echo e(route('my.bookings')); ?>">
            <div class="dash-stat-card">
                <span class="dash-stat-num"><?php echo e($bookings->where('status', 'completed')->count()); ?></span>
                <span class="dash-stat-label">Completed</span>
            </div>
            </a>
        </div>

        
        <h3 style="margin: 32px 0 16px; font-size: 20px;">Upcoming Sessions</h3>

        <?php
            $upcoming = $bookings->whereIn('status', ['pending', 'confirmed', 'scheduled'])->take(3);
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="upcoming-card">
                <div class="upcoming-info">
                    <h4><?php echo e($booking->therapistDetails->full_name ?? 'Support Professional'); ?></h4>
                    <p><?php echo e($booking->therapistDetails->specialization ?? ''); ?></p>
                    <div class="upcoming-meta">
                        <span>📅 <?php echo e(date('d M Y', strtotime($booking->meeting_date))); ?></span>
                        <span>🕐 <?php echo e($booking->meeting_slot); ?></span>
                        <span class="status-badge status-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span>
                    </div>
                </div>
                <div class="upcoming-actions">
                    <span class="btn btn-soft btn-sm">📅 <?php echo e(date('d M Y', strtotime($booking->meeting_date))); ?></span>
                    <span class="btn btn-primary btn-sm"><?php echo e(ucfirst($booking->status)); ?></span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <p>No upcoming sessions.</p>
                <a href="<?php echo e(route('therapists.all')); ?>" class="btn btn-primary btn-sm">Book Now</a>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 24px;">
            <a href="<?php echo e(route('my.bookings')); ?>" class="btn btn-ghost">View All Bookings →</a>
        </div>

    </div>
</section>

<style>
.dash-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}
.dash-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.dash-stat-num {
    display: block;
    font-size: 32px;
    font-weight: 700;
    color: #2e7d32;
    margin-bottom: 4px;
}
.dash-stat-label {
    font-size: 13px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.upcoming-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.upcoming-info h4 {
    font-size: 16px;
    margin-bottom: 4px;
}
.upcoming-info p {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
}
.upcoming-meta {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #555;
    flex-wrap: wrap;
}
.upcoming-actions {
    display: flex;
    gap: 8px;
}
.empty-state {
    text-align: center;
    padding: 40px;
    background: #fff;
    border-radius: 16px;
    color: #888;
}
.status-badge {
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}
@media (max-width: 640px) {
    .dash-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .upcoming-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .upcoming-actions {
        width: 100%;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/dashboard.blade.php ENDPATH**/ ?>