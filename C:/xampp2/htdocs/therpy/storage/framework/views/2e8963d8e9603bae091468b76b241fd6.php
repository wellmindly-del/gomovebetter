<?php $__env->startSection('title', 'Booking Details #' . $booking->id); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e75694 0%, #ca5c65 100%);">
    <div class="wrap">
        <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">  
            <a href="<?php echo e(route('my.bookings')); ?>" class="btn-back">← Back</a>
            <div>
                <h1 style="color:#fff; margin:0;">Booking Details</h1>
               
                <p style="color:rgba(255,255,255,0.85); margin:4px 0 0 0;">Session Details & Payment Info</p>
            </div>
            <span class="hero-status status-<?php echo e(strtolower($booking->status)); ?>">
                <?php echo e(ucfirst($booking->status)); ?>

            </span>
        </div>
    </div> 
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1100px;">

        
        <div class="timeline-card">
            <div class="timeline">
                <?php
                    $steps = ['pending', 'confirmed', 'paid', 'completed'];
                    $currentIndex = array_search(strtolower($booking->status), $steps);
                    if ($currentIndex === false) $currentIndex = -1;
                ?>
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="timeline-step <?php echo e($index <= $currentIndex ? 'active' : ''); ?> <?php echo e($index == $currentIndex ? 'current' : ''); ?>">
                        <div class="step-dot">
                            <?php if($index < $currentIndex): ?> ✓ <?php elseif($index == $currentIndex): ?> ● <?php else: ?> ○ <?php endif; ?>
                        </div>
                        <span class="step-label"><?php echo e(ucfirst($step)); ?></span>
                    </div>
                    <?php if($index < count($steps) - 1): ?>
                        <div class="step-line <?php echo e($index < $currentIndex ? 'active' : ''); ?>"></div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="detail-grid">

            
            <div class="detail-left">

                
                <div class="detail-card">
                    <div class="card-header">
                        <span class="card-icon">📅</span>
                        <h3>Session Overview</h3>
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Meeting Date</span>
                            <strong class="info-value"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('l, d M Y')); ?></strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Time Slot</span>
                            <strong class="info-value"><?php echo e($booking->meeting_slot); ?></strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Service</span>
                            <strong class="info-value"><?php echo e($booking->service->service_name ?? 'General Support'); ?></strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Duration</span>
                            <strong class="info-value"><?php echo e($booking->therapistDetails->session_duration ?? '50'); ?></strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Mode</span>
                            <strong class="info-value"><?php echo e($booking->therapistDetails->mode_session ?? 'Online'); ?></strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Booked On</span>
                            <strong class="info-value"><?php echo e($booking->created_at->format('d M Y, h:i A')); ?></strong>
                        </div>
                    </div>
                </div>

                
                <div class="detail-card therapist-card">
                    <div class="card-header">
                        <span class="card-icon">👨‍⚕️</span>
                        <h3>Support Professionals</h3>
                    </div>
                    <div class="therapist-profile">
                        <?php if($booking->therapistDetails && $booking->therapistDetails->profile_photo): ?>
                            <img src="<?php echo e(asset('public/'.$booking->therapistDetails->profile_photo)); ?>" class="therapist-avatar">
                        <?php else: ?>
                            <div class="therapist-avatar-placeholder">
                                <?php echo e(strtoupper(substr($booking->therapistDetails->first_name ?? 'T', 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                        <div class="therapist-info">
                            <h4><?php echo e($booking->therapistDetails->full_name ?? 'Support Professional'); ?></h4>
                            <p class="therapist-spec"><?php echo e($booking->therapistDetails->specialization ?? ''); ?></p>
                            <p class="therapist-meta">
                                <?php echo e($booking->therapistDetails->qualification ?? ''); ?> · 
                                <?php echo e($booking->therapistDetails->experience ?? ''); ?> Experience
                            </p>
                            <?php if($booking->therapistDetails->gender): ?>
                                <span class="lang-badge"><?php echo e(ucfirst($booking->therapistDetails->gender)); ?></span>
                            <?php endif; ?>
                            <?php if($booking->therapistDetails->language): ?>
                                <span class="lang-badge"><?php echo e($booking->therapistDetails->language); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <?php if($booking->notes): ?>
                <div class="detail-card">
                    <div class="card-header">
                        <span class="card-icon">📝</span>
                        <h3>Your Notes</h3>
                    </div>
                    <div class="notes-box">
                        <?php echo e($booking->notes); ?>

                    </div>
                </div>
                <?php endif; ?>

                                
                <?php if($booking->status === 'completed'): ?>
                    <?php if($booking->therapistReview): ?>
                        
                        <div class="detail-card review-card">
                            <div class="card-header">
                                <span class="card-icon">⭐</span>
                                <h3>Your Review</h3>
                            </div>
                            <div class="review-content">
                                <div class="stars">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <span class="star <?php echo e($i <= $booking->therapistReview->rating ? 'filled' : ''); ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                                <p class="review-text"><?php echo e($booking->therapistReview->review ?? 'No written review.'); ?></p>
                                <span class="review-date"><?php echo e($booking->therapistReview->created_at->format('d M Y')); ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        
                        <div class="detail-card" style="border-top: 4px solid #f59e0b;">
                            <div class="card-header">
                                <span class="card-icon">⭐</span>
                                <h3>Rate Your Support Professionals</h3>
                            </div>
                            <form action="<?php echo e(route('customer.booking.review', $booking->id)); ?>" method="POST" id="reviewForm">
                                <?php echo csrf_field(); ?>
                                <div style="text-align: center; margin-bottom: 20px;">
                                    <div class="star-rating" style="display: flex; justify-content: center; gap: 8px; font-size: 32px; cursor: pointer;">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <span class="star-input" data-value="<?php echo e($i); ?>" onclick="setRating(<?php echo e($i); ?>)" style="color: #e0e0e0; transition: color 0.2s;">★</span>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" name="rating" id="ratingInput" required>
                                    <div id="ratingText" style="margin-top: 8px; font-size: 14px; color: #666; font-weight: 600;"></div>
                                    <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div style="color: #ef4444; font-size: 13px; margin-top: 4px;"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="floating-field full-width textarea-field" style="margin-bottom: 16px;">
                                    <textarea name="review" class="form-input" placeholder=" " rows="4" style="padding: 16px; border: 2px solid #e2e8f0; border-radius: 12px; width: 100%; font-family: inherit; resize: vertical;" maxlength="1000"></textarea>
                                    <label style="position: absolute; left: 16px; top: 16px; color: #94a3b8; pointer-events: none; transition: all 0.2s;">Share your experience (optional)</label>
                                </div>

                                <button type="submit" class="btn-pay-big" style="width: 100%; border: none; cursor: pointer; font-family: inherit;">
                                    Submit Review
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if($booking->customerReview): ?>
                <div class="detail-card review-card">
                    <div class="card-header">
                        <span class="card-icon">⭐</span>
                        <h3>Counsellor Review</h3>
                    </div>
                    <div class="review-content">
                        <div class="stars">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <span class="star <?php echo e($i <= $booking->customerReview->rating ? 'filled' : ''); ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="review-text"><?php echo e($booking->customerReview->review ?? 'No written review.'); ?></p>
                        <span class="review-date"><?php echo e($booking->customerReview->created_at->format('d M Y')); ?></span>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            
            <div class="detail-right">

                
                <div class="detail-card payment-card">
                    <div class="card-header">
                        <span class="card-icon">💳</span>
                        <h3>Payment Details</h3>
                    </div>

                    <?php
    $discountedPrice = $booking->price;

    $discountAmount = ($discountedPrice * $booking->discount_percentage) / (100 - $booking->discount_percentage);

    $originalPrice = $discountedPrice + $discountAmount;

    $saved = $originalPrice * $booking->discount_percentage / 100;
?>
                    
                    <div class="price-breakdown">
                        <div class="price-row">
                            <span>Original Price</span>
                          
                            <span><?php echo e($booking->currency); ?> <?php echo e(number_format($originalPrice, 2)); ?></span>

                        </div>
                        <?php if($booking->discount_amount > 0): ?>
                        <div class="price-row discount">
                            <span>Discount (<?php echo e($booking->discount_percentage); ?>%)</span>
                          
                            <span>- <?php echo e($booking->currency); ?> <?php echo e(number_format($discountAmount, 2)); ?></span>

                        </div>
                        <?php endif; ?>
                        <div class="price-row total">
                            <span>Final Amount</span>
                          
                            <span><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->original_price, 2)); ?></span>

                        </div>
                    </div>

                    <?php if($booking->payment): ?>
                    <div class="transaction-box">
                        <div class="tx-row">
                            <span>Payment Status</span>
                            <span class="tx-status <?php echo e($booking->payment->status); ?>"><?php echo e(ucfirst($booking->payment->status)); ?></span>
                        </div>
                        <div class="tx-row">
                            <span>Payment ID</span>
                            <span class="tx-id"><?php echo e($booking->payment->payment_id ?? 'N/A'); ?></span>
                        </div>
                        <div class="tx-row">
                            <span>Order ID</span>
                            <span class="tx-id"><?php echo e($booking->payment->order_id ?? 'N/A'); ?></span>
                        </div>
                        <div class="tx-row">
                            <span>Method</span>
                            <span><?php echo e(ucfirst($booking->payment->method ?? 'Online')); ?></span>
                        </div>
                        <div class="tx-row">
                            <span>Paid At</span>
                            <span><?php echo e($booking->payment->updated_at ? $booking->payment->updated_at->format('d M Y, h:i A') : 'Pending'); ?></span>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="pending-payment">
                        <p>⏳ Payment pending. Complete payment to confirm your session.</p>
                        <?php if($booking->status === 'confirmed'): ?>
                            <a href="<?php echo e(route('razorpay.payment', encryptId($booking->id))); ?>" class="btn-pay-big">
                                💳 Pay Now — <?php echo e($booking->currency); ?> <?php echo e(number_format($booking->final_price, 2)); ?>

                            </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                
                <?php if(in_array($booking->status, ['paid', 'scheduled', 'completed'])): ?>
                <div class="detail-card meeting-card">
                    <div class="card-header">
                        <span class="card-icon">🎥</span>
                        <h3>Meeting Access</h3>
                    </div>
                    
                    <?php $zoom = $booking->zoommetting; ?>
                    <?php if($zoom): ?>
                        <div class="meeting-info">
                            <div class="meeting-row">
                                <span>Meeting ID</span>
                                <strong><?php echo e($zoom->meeting_id ?? 'N/A'); ?></strong>
                            </div>
                            <div class="meeting-row">
                                <span>Password</span>
                                <strong><?php echo e($zoom->password ?? 'N/A'); ?></strong>
                            </div>
                            <div class="meeting-row">
                                <span>Starts At</span>
                                <strong><?php echo e(\Carbon\Carbon::parse($booking->meeting_date . ' ' . explode(' - ', $booking->meeting_slot)[0])->format('d M Y, h:i A')); ?></strong>
                            </div>
                        </div>
                        <?php if($zoom->join_url): ?>
                            <a href="<?php echo e($zoom->join_url); ?>" target="_blank" class="btn-join-big">
                                🎥 Join Zoom Meeting
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p style="color:#888; text-align:center; padding:20px;">Meeting link will be generated shortly...</p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</section>

<style>
/* Header */
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: rgba(255,255,255,0.2);
    color: #fff;
    border-radius: 20px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    backdrop-filter: blur(10px);
    transition: all 0.2s;
}
.btn-back:hover {
    background: rgba(255,255,255,0.3);
}

.hero-status {
    margin-left: auto;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: capitalize;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Timeline */
.timeline-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.timeline {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.timeline-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 1;
}
.step-dot {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    transition: all 0.3s;
}
.timeline-step.active .step-dot {
    background: #1976d2;
    color: #fff;
}
.timeline-step.current .step-dot { 
    background: #17afdd;
    color: #fff;
    box-shadow: 0 0 0 4px rgba(124,58,237,0.2);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 4px rgba(124,58,237,0.2); }
    50% { box-shadow: 0 0 0 8px rgba(124,58,237,0.1); }
}
.step-label {
    font-size: 12px;
    font-weight: 600;
    color: #999;
    text-transform: capitalize;
}
.timeline-step.active .step-label {
    color: #1976d2;
}
.timeline-step.current .step-label {
    color: #7c3aed;
}
.step-line {
    flex: 1;
    height: 3px;
    background: #e0e0e0;
    margin: 0 8px;
    margin-bottom: 24px;
    border-radius: 2px;
}
.step-line.active {
    background: linear-gradient(90deg, #1976d2, #7c3aed);
}

/* Grid Layout */
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    .timeline {
        overflow-x: auto;
        gap: 8px;
    }
}

/* Cards */
.detail-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: transform 0.2s;
}
.detail-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.card-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
}
.card-icon {
    font-size: 20px;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.info-label {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.info-value {
    font-size: 14px;
    color: #1a1a1a;
}

/* Therapist */
.therapist-profile {
    display: flex;
    align-items: center;
    gap: 16px;
}
.therapist-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e3f2fd;
}
.therapist-avatar-placeholder {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
    color: #fff;
}
.therapist-info h4 {
    margin: 0 0 4px 0;
    font-size: 18px;
    color: #1a1a1a;
}
.therapist-spec {
    margin: 0 0 6px 0;
    color: #7c3aed;
    font-weight: 600;
    font-size: 14px;
}
.therapist-meta {
    margin: 0;
    font-size: 13px;
    color: #888;
}
.lang-badge {
    display: inline-block;
    margin-top: 8px;
    padding: 4px 12px;
    background: #f3e8ff;
    color: #7c3aed;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

/* Notes */
.notes-box {
    background: #f8faf8;
    border-radius: 12px;
    padding: 16px;
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    border-left: 4px solid #1976d2;
}

/* Payment */
.payment-card {
    border-top: 4px solid #10b981;
}
.price-breakdown {
    margin-bottom: 20px;
}
.price-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    color: #555;
    border-bottom: 1px dashed #eee;
}
.price-row.discount {
    color: #10b981;
}
.price-row.total {
    border-bottom: none;
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
    padding-top: 12px;
    margin-top: 4px;
    border-top: 2px solid #1a1a1a;
}
.transaction-box {
    background: #f8faf8;
    border-radius: 12px;
    padding: 16px;
}
.tx-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 13px;
}
.tx-row span:first-child {
    color: #888;
}
.tx-status {
    padding: 2px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}
.tx-status.success {
    background: #d1fae5;
    color: #065f46;
}
.tx-status.pending {
    background: #fef3c7;
    color: #92400e;
}
.tx-status.failed {
    background: #fee2e2;
    color: #991b1b;
}
.tx-id {
    font-family: monospace;
    font-size: 12px;
    color: #666;
    background: #fff;
    padding: 2px 8px;
    border-radius: 6px;
}
.pending-payment {
    text-align: center;
    padding: 20px;
}
.pending-payment p {
    color: #888;
    margin-bottom: 16px;
}
.btn-pay-big {
    display: inline-block;
    padding: 14px 28px;
    background: linear-gradient(135deg, #1976d2, #1565c0);
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    box-shadow: 0 4px 16px rgba(25,118,210,0.3);
    transition: all 0.2s;
}
.btn-pay-big:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(25,118,210,0.4);
}

/* Meeting */
.meeting-card {
    border-top: 4px solid #7c3aed;
}
.meeting-info {
    margin-bottom: 16px;
}
.meeting-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    border-bottom: 1px solid #f0f0f0;
}
.meeting-row span:first-child {
    color: #888;
}
.meeting-row strong {
    color: #1a1a1a;
    font-weight: 600;
}
.btn-join-big {
    display: block;
    text-align: center;
    padding: 14px;
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    box-shadow: 0 4px 16px rgba(124,58,237,0.3);
    transition: all 0.2s;
}
.btn-join-big:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(124,58,237,0.4);
}

/* Review */
.review-card {
    border-top: 4px solid #13616d;
}
.review-content {
    text-align: center;
}
.stars {
    margin-bottom: 12px;
}
.star {
    font-size: 24px;
    color: #e0e0e0;
}
.star.filled {
    color: #f59e0b;
}
.review-text {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 12px;
}
.review-date {
    font-size: 12px;
    color: #888;
}

/* Status Colors */
.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-paid { background: #d1fae5; color: #065f46; }
.status-scheduled { background: #e0e7ff; color: #3730a3; }
.status-completed { background: #f3e8ff; color: #6b21a8; }
.status-rejected { background: #fee2e2; color: #991b1b; }
</style>

<script>
    function setRating(value) {
        document.getElementById('ratingInput').value = value;
        const stars = document.querySelectorAll('.star-input');
        const texts = ['Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
        
        stars.forEach((star, index) => {
            if (index < value) {
                star.style.color = '#f59e0b';
            } else {
                star.style.color = '#e0e0e0';
            }
        });
        
        document.getElementById('ratingText').textContent = texts[value - 1];
    }

    // Hover effect
    document.querySelectorAll('.star-input').forEach(star => {
        star.addEventListener('mouseenter', function() {
            const val = parseInt(this.dataset.value);
            document.querySelectorAll('.star-input').forEach((s, i) => {
                s.style.color = i < val ? '#fbbf24' : '#e0e0e0';
            });
        });
        
        star.addEventListener('mouseleave', function() {
            const currentVal = parseInt(document.getElementById('ratingInput').value) || 0;
            document.querySelectorAll('.star-input').forEach((s, i) => {
                s.style.color = i < currentVal ? '#f59e0b' : '#e0e0e0';
            });
        });
    });

    // Form validation
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        const rating = document.getElementById('ratingInput').value;
        if (!rating) {
            e.preventDefault();
            alert('Please select a star rating!');
            return false;
        }
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/bookings/show.blade.php ENDPATH**/ ?>