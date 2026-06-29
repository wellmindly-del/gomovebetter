<?php $__env->startSection('title', 'Booking Details #' . $booking->id); ?>
<?php $__env->startSection('page_title', 'Session Details #' . $booking->id); ?>

<?php $__env->startSection('content'); ?>


<div class="booking-hero">
    <div class="booking-hero-bg"></div>
    <div class="booking-hero-content">
        <div class="booking-id-large">
            <span class="id-label">Booking ID</span>
            <span class="id-number"><?php echo e($booking->id); ?></span>
        </div>
        <div class="booking-hero-meta">
            <div class="meta-item">
                <span class="meta-label">Status</span>
                <span class="status-badge-lg status-<?php echo e(strtolower($booking->status)); ?>"><?php echo e(ucfirst($booking->status)); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Date</span>
                <span class="meta-value"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('l, d M Y')); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Time</span>
                <span class="meta-value"><?php echo e($booking->meeting_slot); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Amount</span>
                <span class="meta-value amount-highlight"><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?></span>
            </div>
        </div>
    </div>
</div> 


<div class="timeline-section">
    <div class="timeline-track">
        <?php
            $steps = ['pending', 'confirmed', 'paid', 'completed'];
            $currentIndex = array_search(strtolower($booking->status), $steps);
            if ($currentIndex === false) $currentIndex = -1;
        ?>
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="timeline-node <?php echo e($index <= $currentIndex ? 'active' : ''); ?> <?php echo e($index == $currentIndex ? 'current' : ''); ?>">
                <div class="node-circle">
                    <?php if($index < $currentIndex): ?> <i class="fas fa-check"></i> <?php elseif($index == $currentIndex): ?> <i class="fas fa-circle"></i> <?php else: ?> <?php echo e($index + 1); ?> <?php endif; ?>
                </div>
                <span class="node-label"><?php echo e(ucfirst($step)); ?></span>
                <?php if($index == $currentIndex): ?>
                    <span class="node-time"><?php echo e($booking->updated_at->format('d M, h:i A')); ?></span>
                <?php endif; ?>
            </div>
            <?php if($index < count($steps) - 1): ?>
                <div class="timeline-connector <?php echo e($index < $currentIndex ? 'active' : ''); ?>"></div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="detail-layout">

    
    <div class="detail-col">

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon blue"><i class="fas fa-user"></i></div>
                <h3>Customer</h3>
                <a href="<?php echo e(route('admin.users.detail', $booking->customer_id)); ?>" class="view-all-link">View Profile <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="person-card">
                <div class="person-avatar">
                    <?php if($booking->customerDetails && $booking->customerDetails->profile_photo): ?>
                        <img src="<?php echo e(asset('public/'.$booking->customerDetails->profile_photo)); ?>" alt="">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div class="person-info">
                    <h4><?php echo e($booking->customer->name ?? 'N/A'); ?></h4>
                    <p><i class="fas fa-envelope"></i> <?php echo e($booking->customer->email ?? 'N/A'); ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo e($booking->customerDetails->phone_number ?? 'N/A'); ?></p>
                    <?php if($booking->customerDetails && $booking->customerDetails->city): ?>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo e($booking->customerDetails->city); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-user-md"></i></div>
                <h3>Support Professionals</h3>
                <a href="<?php echo e(route('admin.therapists.detail', $booking->therapistDetails->id ?? 0)); ?>" class="view-all-link">View Profile <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="person-card">
                <div class="person-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <?php if($booking->therapistDetails && $booking->therapistDetails->profile_photo): ?>
                        <img src="<?php echo e(asset('public/'.$booking->therapistDetails->profile_photo)); ?>" alt="">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr($booking->therapist->name ?? 'T', 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div class="person-info">
                    <h4><?php echo e($booking->therapist->name ?? 'N/A'); ?></h4>
                    <p><i class="fas fa-envelope"></i> <?php echo e($booking->therapist->email ?? 'N/A'); ?></p>
                    <p><i class="fas fa-stethoscope"></i> <?php echo e($booking->therapistDetails->specialization ?? 'General'); ?></p>
                    <p><i class="fas fa-rupee-sign"></i> <?php echo e($booking->therapistDetails->currency ?? 'INR'); ?> <?php echo e(number_format($booking->therapistDetails->fee ?? 0, 2)); ?>/session</p>
                </div>
            </div>
        </div>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon purple"><i class="fas fa-spa"></i></div>
                <h3>Service Details</h3>
            </div>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-key">Service</span>
                    <span class="info-value"><?php echo e($booking->service->service_name ?? 'General Support'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Duration</span>
                    <span class="info-value"><?php echo e($booking->therapistDetails->session_duration ?? '50'); ?> minutes</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Mode</span>
                    <span class="info-value"><?php echo e($booking->therapistDetails->mode_session ?? 'Online'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Meeting Date</span>
                    <span class="info-value"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Time Slot</span>
                    <span class="info-value"><?php echo e($booking->meeting_slot); ?></span>
                </div>
            </div>
        </div>

        
        <?php if($booking->notes): ?>
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-sticky-note"></i></div>
                <h3>Customer Notes</h3>
            </div>
            <div class="notes-box-admin">
                <?php echo e($booking->notes); ?>

            </div>
        </div>
        <?php endif; ?>


        
               
        <?php if($booking->customerReviewadmin): ?>
        <div class="detail-card-premium review-card-admin">
            <div class="card-premium-header">
                <div class="premium-icon orange"><i class="fas fa-star"></i></div>
                <h3>Customer's Review for Support Professionals</h3>
            </div>
            <div class="review-content-admin">
                <div class="stars-admin">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fas fa-star <?php echo e($i <= $booking->customerReviewadmin->rating ? 'filled' : ''); ?>"></i>
                    <?php endfor; ?>
                    <span class="rating-number"><?php echo e($booking->customerReviewadmin->rating); ?>/5</span>
                </div>
                <p class="review-text-admin"><?php echo e($booking->customerReviewadmin->review ?? 'No written review.'); ?></p>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                    <div style="width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 700;">
                        <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

                    </div>
                    <span style="font-size: 12px; color: #64748b;">By <?php echo e($booking->customer->name ?? 'Customer'); ?> · <?php echo e($booking->customerReviewadmin?->created_at?->format('d M Y') ?? 'N/A'); ?></span>
                </div>
            </div>
        </div>
        <?php else: ?>
            <?php if($booking->status === 'completed'): ?>
            <div class="detail-card-premium" style="border-top: 4px solid #e2e8f0; opacity: 0.7;">
                <div class="card-premium-header">
                    <div class="premium-icon" style="background: #e2e8f0; color: #94a3b8;"><i class="fas fa-star"></i></div>
                    <h3 style="color: #94a3b8;">Customer's Review</h3>
                </div>
                <div style="text-align: center; padding: 20px; color: #94a3b8; font-size: 14px;">
                    <i class="fas fa-clock" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                    Customer has not reviewed this Support Professionals yet
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>

                
        <?php if($booking->therapistReviewForCustomeradmin): ?>
        <div class="detail-card-premium review-card-admin" style="border-top-color: #10b981;">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-user-md"></i></div>
                <h3>Support Professionals's Review for Customer</h3>
            </div>
            <div class="review-content-admin">
                <div class="stars-admin">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fas fa-star <?php echo e($i <= $booking->therapistReviewForCustomeradmin->rating ? 'filled' : ''); ?>"></i>
                    <?php endfor; ?>
                    <span class="rating-number"><?php echo e($booking->therapistReviewForCustomeradmin->rating); ?>/5</span>
                </div>
                <p class="review-text-admin"><?php echo e($booking->therapistReviewForCustomeradmin->review ?? 'No written feedback.'); ?></p>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                    <div style="width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 700;">
                        <?php echo e(strtoupper(substr($booking->therapist->name ?? 'T', 0, 1))); ?>

                    </div>
                    <span style="font-size: 12px; color: #64748b;">By <?php echo e($booking->therapist->name ?? 'Therapist'); ?> · <?php echo e($booking->therapistReviewForCustomeradmin->created_at->format('d M Y')); ?></span>
                </div>
            </div>
        </div>
        <?php else: ?>
            <?php if($booking->status === 'completed'): ?>
            <div class="detail-card-premium" style="border-top: 4px solid #e2e8f0; opacity: 0.7;">
                <div class="card-premium-header">
                    <div class="premium-icon" style="background: #e2e8f0; color: #94a3b8;"><i class="fas fa-user-md"></i></div>
                    <h3 style="color: #94a3b8;">Support Professionals's Review</h3>
                </div>
                <div style="text-align: center; padding: 20px; color: #94a3b8; font-size: 14px;">
                    <i class="fas fa-clock" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                    Support Professionals has not reviewed this customer yet
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

    
    <div class="detail-col">

        
        <div class="detail-card-premium payment-highlight">
            <div class="card-premium-header">
                <div class="premium-icon green"><i class="fas fa-credit-card"></i></div>
                <h3>Payment Details</h3>
            </div>

                                <?php
    $discountedPrice = $booking->price; 

    $discountAmount = ($discountedPrice * $booking->discount_percentage) / (100 - $booking->discount_percentage);

    $originalPrice = $discountedPrice + $discountAmount;

    $saved = $originalPrice * $booking->discount_percentage / 100;
?>
            
            <div class="price-breakdown-admin">
                <div class="price-row-admin">
                    <span>Original Price</span>
                 
                  <span><?php echo e($booking->currency); ?> <?php echo e(number_format($originalPrice, 2)); ?></span>
                </div>
                <?php if($booking->discount_amount > 0): ?>
                <div class="price-row-admin discount">
                    <span>Discount (<?php echo e($booking->discount_percentage); ?>%)</span>
                 
                    <span>- <?php echo e($booking->currency); ?> <?php echo e(number_format($discountAmount, 2)); ?></span>

                </div>
                <?php endif; ?>
                <div class="price-row-admin total">
                    <span>Final Amount</span>
                  
                    <span><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->original_price, 2)); ?></span>

                </div>
            </div>

            <?php if($booking->payment): ?>
            <div class="transaction-details-admin">
                <h5>Transaction Info</h5>
                <div class="tx-grid">
                    <div class="tx-item">
                        <span class="tx-label">Payment ID</span>
                        <span class="tx-value"><?php echo e($booking->payment->payment_id ?? 'N/A'); ?></span>
                    </div>
                    <div class="tx-item">
                        <span class="tx-label">Order ID</span>
                        <span class="tx-value"><?php echo e($booking->payment->order_id ?? 'N/A'); ?></span>
                    </div>
                    <div class="tx-item">
                        <span class="tx-label">Status</span>
                        <span class="tx-status <?php echo e($booking->payment->status); ?>"><?php echo e(ucfirst($booking->payment->status)); ?></span>
                    </div>
                    <div class="tx-item">
                        <span class="tx-label">Method</span>
                        <span class="tx-value"><?php echo e(ucfirst($booking->payment->method ?? 'Online')); ?></span>
                    </div>
                  
                    <div class="tx-item">
                        <span class="tx-label">Paid At</span>
                        <span class="tx-value"><?php echo e($booking->payment->created_at ? $booking->payment->created_at->format('d M Y, h:i A') : 'Pending'); ?></span>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="no-payment">
                <i class="fas fa-clock"></i>
                <p>Payment not completed yet</p>
            </div>
            <?php endif; ?>
        </div>

        
        <?php if($booking->zoommetting): ?>
        <div class="detail-card-premium zoom-card">
            <div class="card-premium-header">
                <div class="premium-icon blue"><i class="fas fa-video"></i></div>
                <h3>Zoom Meeting</h3>
            </div>
            <div class="zoom-details">
                <div class="zoom-row">
                    <span>Meeting ID</span>
                    <strong><?php echo e($booking->zoommetting->meeting_id ?? 'N/A'); ?></strong>
                </div>
                <div class="zoom-row">
                    <span>Password</span>
                    <strong><?php echo e($booking->zoommetting->password ?? 'N/A'); ?></strong>
                </div>
                <div class="zoom-row">
                    <span>Start URL</span>
                    <a href="<?php echo e($booking->zoommetting->start_url); ?>" target="_blank" class="zoom-link">Open Host Link <i class="fas fa-external-link-alt"></i></a>
                </div>
                <div class="zoom-row">
                    <span>Join URL</span>
                    <a href="<?php echo e($booking->zoommetting->join_url); ?>" target="_blank" class="zoom-link">Open Client Link <i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="detail-card-premium">
            <div class="card-premium-header">
                <div class="premium-icon purple"><i class="fas fa-history"></i></div>
                <h3>Booking Timeline</h3>
            </div>
            <div class="timeline-vertical">
                <div class="timeline-event">
                    <div class="event-dot active"></div>
                    <div class="event-content">
                        <span class="event-title">Booking Created</span>
                        <span class="event-time"><?php echo e($booking->created_at->format('d M Y, h:i A')); ?></span>
                    </div>
                </div>
                <?php if($booking->status != 'pending'): ?>
                <div class="timeline-event">
                    <div class="event-dot <?php echo e(in_array(strtolower($booking->status), ['confirmed','paid','scheduled','completed']) ? 'active' : ''); ?>"></div>
                    <div class="event-content">
                        <span class="event-title">Confirmed by Support Professionals</span>
                        <span class="event-time"><?php echo e($booking->pay_link_date_time ? \Carbon\Carbon::parse($booking->pay_link_date_time)->format('d M Y, h:i A') : 'Pending'); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if(in_array(strtolower($booking->status), ['paid','scheduled','completed'])): ?>
                <div class="timeline-event">
                    <div class="event-dot active"></div>
                    <div class="event-content">
                        <span class="event-title">Payment Completed</span>
                        <span class="event-time"><?php echo e($booking->payment && $booking->payment->created_at ? $booking->payment->created_at->format('d M Y, h:i A') : 'N/A'); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if(in_array(strtolower($booking->status), ['scheduled','completed'])): ?>
                <div class="timeline-event">
                    <div class="event-dot active"></div>
                    <div class="event-content">
                        <span class="event-title">Meeting Scheduled</span>
                        <span class="event-time"><?php echo e($booking->updated_at->format('d M Y, h:i A')); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if(strtolower($booking->status) == 'completed'): ?>
                <div class="timeline-event">
                    <div class="event-dot active"></div>
                    <div class="event-content">
                        <span class="event-title">Session Completed</span>
                        <span class="event-time"><?php echo e($booking->updated_at->format('d M Y, h:i A')); ?></span>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
/* Booking Hero */
.booking-hero {
    position: relative;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #312e81 100%);
    border-radius: 20px;
    margin-bottom: 24px;
    overflow: hidden;
}
.booking-hero-bg {
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.booking-hero-content {
    position: relative;
    padding: 32px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    z-index: 1;
}
.booking-id-large {
    display: flex;
    flex-direction: column;
}
.id-label {
    font-size: 12px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}
.id-number {
    font-size: 36px;
    font-weight: 800;
    color: #fff;
    font-family: monospace;
}
.booking-hero-meta {
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
}
.meta-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.meta-label {
    font-size: 11px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}
.meta-value {
    font-size: 15px;
    color: #fff;
    font-weight: 700;
}
.amount-highlight {
    color: #34d399;
    font-size: 18px;
}
.status-badge-lg {
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: capitalize;
}
.status-badge-lg.status-pending { background: #fef3c7; color: #92400e; }
.status-badge-lg.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-badge-lg.status-paid { background: #d1fae5; color: #065f46; }
.status-badge-lg.status-scheduled { background: #e0e7ff; color: #3730a3; }
.status-badge-lg.status-completed { background: #f3e8ff; color: #6b21a8; }
.status-badge-lg.status-rejected { background: #fee2e2; color: #991b1b; }

/* Timeline Section */
.timeline-section {
    background: #fff;
    border-radius: 16px;
    padding: 28px;
    margin-bottom: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.timeline-track {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    position: relative;
}
.timeline-node {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 1;
    position: relative;
    z-index: 1;
}
.node-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    border: 3px solid #e2e8f0;
    transition: all 0.3s;
}
.timeline-node.active .node-circle {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #fff;
    border-color: #3b82f6;
}
.timeline-node.current .node-circle {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: #fff;
    border-color: #8b5cf6;
    box-shadow: 0 0 0 6px rgba(139,92,246,0.15);
    animation: pulse-admin 2s infinite;
}
@keyframes pulse-admin {
    0%, 100% { box-shadow: 0 0 0 6px rgba(139,92,246,0.15); }
    50% { box-shadow: 0 0 0 10px rgba(139,92,246,0.08); }
}
.node-label {
    font-size: 12px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: capitalize;
}
.timeline-node.active .node-label {
    color: #3b82f6;
}
.timeline-node.current .node-label {
    color: #8b5cf6;
}
.node-time {
    font-size: 11px;
    color: #94a3b8;
}
.timeline-connector {
    flex: 1;
    height: 3px;
    background: #e2e8f0;
    margin-top: 20px;
    border-radius: 2px;
}
.timeline-connector.active {
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
}

/* Layout */
.detail-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: start;
}
.detail-col {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Premium Cards */
.detail-card-premium {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    border: 1px solid #f1f5f9;
}
.card-premium-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f1f5f9;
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
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
}
.premium-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.premium-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.premium-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
.premium-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
.view-all-link {
    font-size: 13px;
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}
.view-all-link:hover { color: #2563eb; }

/* Person Card */
.person-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 8px 0;
}
.person-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 24px;
    font-weight: 700;
    overflow: hidden;
    flex-shrink: 0;
}
.person-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.person-info h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 6px 0;
}
.person-info p {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.person-info i {
    color: #3b82f6;
    font-size: 12px;
    width: 16px;
}

/* Info List */
.info-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
}
.info-row:last-child { border-bottom: none; }
.info-key {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
}
.info-value {
    font-size: 14px;
    color: #0f172a;
    font-weight: 600;
}

/* Notes */
.notes-box-admin {
    background: #fefce8;
    border: 1px solid #fde047;
    border-radius: 12px;
    padding: 16px;
    font-size: 14px;
    color: #713f12;
    line-height: 1.6;
}

/* Payment */
.payment-highlight {
    border-top: 4px solid #10b981;
}
.price-breakdown-admin {
    margin-bottom: 20px;
}
.price-row-admin {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    color: #475569;
    border-bottom: 1px dashed #e2e8f0;
}
.price-row-admin.discount {
    color: #10b981;
}
.price-row-admin.total {
    border-bottom: none;
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    padding-top: 12px;
    border-top: 2px solid #0f172a;
}
.transaction-details-admin {
    background: #f8fafc;
    border-radius: 12px;
    padding: 16px;
}
.transaction-details-admin h5 {
    margin: 0 0 12px 0;
    font-size: 13px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.tx-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.tx-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.tx-label {
    font-size: 11px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}
.tx-value {
    font-size: 13px;
    color: #0f172a;
    font-weight: 600;
    word-break: break-all;
}
.tx-status {
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-block;
    width: fit-content;
}
.tx-status.captured, .tx-status.paid, .tx-status.success {
    background: #d1fae5;
    color: #065f46;
}
.tx-status.pending, .tx-status.created {
    background: #fef3c7;
    color: #92400e;
}
.tx-status.failed {
    background: #fee2e2;
    color: #991b1b;
}
.no-payment {
    text-align: center;
    padding: 24px;
    color: #94a3b8;
}
.no-payment i {
    font-size: 32px;
    margin-bottom: 8px;
    display: block;
}
.no-payment p {
    margin: 0;
    font-size: 14px;
}

/* Zoom */
.zoom-card {
    border-top: 4px solid #3b82f6;
}
.zoom-details {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.zoom-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
    font-size: 14px;
}
.zoom-row:last-child { border-bottom: none; }
.zoom-row span {
    color: #64748b;
    font-weight: 500;
}
.zoom-row strong {
    color: #0f172a;
    font-weight: 700;
    font-family: monospace;
    font-size: 13px;
}
.zoom-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.zoom-link:hover { color: #2563eb; }

/* Review */
.review-card-admin {
    border-top: 4px solid #f59e0b;
}
.review-content-admin {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.stars-admin {
    display: flex;
    align-items: center;
    gap: 4px;
}
.stars-admin .fa-star {
    color: #e2e8f0;
    font-size: 16px;
}
.stars-admin .fa-star.filled {
    color: #f59e0b;
}
.rating-number {
    margin-left: 8px;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
}
.review-text-admin {
    font-size: 14px;
    color: #475569;
    line-height: 1.6;
    margin: 0;
    font-style: italic;
}
.review-date-admin {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
}

/* Vertical Timeline */
.timeline-vertical {
    display: flex;
    flex-direction: column;
    gap: 0;
    position: relative;
    padding-left: 8px;
}
.timeline-event {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 14px 0;
    position: relative;
}
.timeline-event:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 7px;
    top: 28px;
    bottom: -14px;
    width: 2px;
    background: #e2e8f0;
}
.event-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #e2e8f0;
    border: 3px solid #fff;
    box-shadow: 0 0 0 2px #e2e8f0;
    flex-shrink: 0;
    margin-top: 2px;
    z-index: 1;
}
.event-dot.active {
    background: #10b981;
    box-shadow: 0 0 0 2px #10b981;
}
.event-content {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.event-title {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
}
.event-time {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 1024px) {
    .detail-layout {
        grid-template-columns: 1fr;
    }
    .booking-hero-content {
        flex-direction: column;
        align-items: flex-start;
    }
    .booking-hero-meta {
        width: 100%;
        justify-content: space-between;
    }
    .timeline-track {
        overflow-x: auto;
        gap: 8px;
        padding-bottom: 8px;
    }
    .timeline-connector {
        min-width: 40px;
    }
}
@media (max-width: 640px) {
    .booking-hero-content {
        padding: 24px;
    }
    .id-number {
        font-size: 28px;
    }
    .booking-hero-meta {
        gap: 16px;
    }
    .tx-grid {
        grid-template-columns: 1fr;
    }
    .timeline-track {
        gap: 4px;
    }
    .node-circle {
        width: 36px;
        height: 36px;
        font-size: 12px;
    }
    .node-label {
        font-size: 10px;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/bookings/detail.blade.php ENDPATH**/ ?>