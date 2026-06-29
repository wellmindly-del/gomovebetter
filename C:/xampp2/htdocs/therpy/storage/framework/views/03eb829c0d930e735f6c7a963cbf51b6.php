<?php $__env->startSection('title', 'Session Details #' . $booking->id); ?>

<?php $__env->startSection('content'); ?>


<div class="ph-head" style="background: linear-gradient(135deg, #1565c0 0%, #1976d2 50%, #42a5f5 100%); position: relative; overflow: hidden;">
    
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -30px; left: 10%; width: 120px; height: 120px; background: rgba(255,255,255,0.08); border-radius: 50%;"></div>
    
    <div class="wrap" style="position: relative; z-index: 1;">
        <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
            <a href="<?php echo e(route('counsellor.bookings')); ?>" class="btn-back-counsellor">← Back to Sessions</a>
            <div>
                <h1 style="color:#fff; margin:0; font-size: 28px;">Booking Details</h1>
               
                <p style="color:rgba(255,255,255,0.85); margin:4px 0 0 0; font-size: 15px;">Complete client & payment information</p>
            </div>
            <span class="hero-status-counsellor status-<?php echo e(strtolower($booking->status)); ?>">
                <?php echo e(ucfirst($booking->status)); ?>

            </span>
        </div>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1100px;">

        
        <div class="timeline-card-counsellor">
            <div class="timeline-counsellor">
                <?php
                    $steps = ['pending', 'confirmed', 'paid', 'completed'];
                    $currentIndex = array_search(strtolower($booking->status), $steps);
                    if ($currentIndex === false) $currentIndex = -1;
                ?>
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="timeline-step-counsellor <?php echo e($index <= $currentIndex ? 'active' : ''); ?> <?php echo e($index == $currentIndex ? 'current' : ''); ?>">
                        <div class="step-dot-counsellor">
                            <?php if($index < $currentIndex): ?> ✓ <?php elseif($index == $currentIndex): ?> ● <?php else: ?> ○ <?php endif; ?>
                        </div>
                        <span class="step-label-counsellor"><?php echo e(ucfirst($step)); ?></span>
                    </div>
                    <?php if($index < count($steps) - 1): ?>
                        <div class="step-line-counsellor <?php echo e($index < $currentIndex ? 'active' : ''); ?>"></div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="detail-grid-counsellor">

            
            <div class="detail-left-counsellor">

                
                <div class="detail-card-counsellor client-card">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">👤</span>
                        <h3>Client Profile</h3>
                    </div>
                    <div class="client-profile">
                        <?php if($booking->customerDetails && $booking->customerDetails->profile_photo): ?>
                            <img src="<?php echo e(asset('public/'.$booking->customerDetails->profile_photo)); ?>" class="client-avatar-big">
                        <?php else: ?>
                            <div class="client-avatar-placeholder-big">
                                <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                        <div class="client-info">
                            <h4><?php echo e($booking->customer->name ?? 'Client'); ?></h4>
                            <p class="client-email"><?php echo e($booking->customer->email ?? ''); ?></p>
                            <p class="client-phone"><?php echo e($booking->customerDetails->phone_number ?? ''); ?></p>
                            <?php if($booking->userDetails && $booking->userDetails->gender): ?>
                                <span class="info-badge"><?php echo e(ucfirst($booking->userDetails->gender)); ?></span>
                            <?php endif; ?>
                            <?php if($booking->customerDetails && $booking->customerDetails->age): ?>
                                <span class="info-badge"><?php echo e($booking->customerDetails->age); ?> Years</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="detail-card-counsellor">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">📅</span>
                        <h3>Session Overview</h3>
                    </div>
                    <div class="info-grid-counsellor">
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Meeting Date</span>
                            <strong class="info-value-counsellor"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('l, d M Y')); ?></strong>
                        </div>
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Time Slot</span>
                            <strong class="info-value-counsellor"><?php echo e($booking->meeting_slot); ?></strong>
                        </div>
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Service</span>
                            <strong class="info-value-counsellor"><?php echo e($booking->service->service_name ?? 'General Support'); ?></strong>
                        </div>
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Duration</span>
                            <strong class="info-value-counsellor"><?php echo e($booking->therapistDetails->session_duration ?? '50'); ?> </strong>
                        </div>
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Mode</span>
                            <strong class="info-value-counsellor"><?php echo e($booking->therapistDetails->mode_session ?? 'Online'); ?></strong>
                        </div>
                        <div class="info-item-counsellor">
                            <span class="info-label-counsellor">Booked On</span>
                            <strong class="info-value-counsellor"><?php echo e($booking->created_at->format('d M Y, h:i A')); ?></strong>
                        </div>
                    </div>
                </div>

                
                <?php if($booking->notes): ?>
                <div class="detail-card-counsellor">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">📝</span>
                        <h3>Client Notes</h3>
                    </div>
                    <div class="notes-box-counsellor">
                        <?php echo e($booking->notes); ?>

                    </div>
                </div>
                <?php endif; ?>

                                
                <?php if($booking->status === 'completed'): ?>
                    <?php if($booking->customerReview): ?>
                        <div class="detail-card-counsellor review-card-counsellor">
                            <div class="card-header-counsellor">
                                <span class="card-icon-counsellor">⭐</span>
                                <h3>Your Review for Customer</h3>
                            </div>
                            <div class="review-content-counsellor">
                                <div class="stars-counsellor">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <span class="star-counsellor <?php echo e($i <= $booking->customerReview->rating ? 'filled' : ''); ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                                <p class="review-text-counsellor"><?php echo e($booking->customerReview->review ?? 'No written feedback.'); ?></p>
                                <span class="review-date-counsellor"><?php echo e($booking->customerReview->created_at->format('d M Y')); ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="detail-card-counsellor" style="border-top: 4px solid #f59e0b;">
                            <div class="card-header-counsellor">
                                <span class="card-icon-counsellor">⭐</span>
                                <h3>Rate Your Client</h3>
                            </div>
                            <form action="<?php echo e(route('counsellor.booking.review', $booking->id)); ?>" method="POST" id="reviewForm">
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

                                <div style="margin-bottom: 16px;">
                                    <textarea name="review" placeholder="Share your feedback about the client (optional)" 
                                        style="width: 100%; padding: 16px; border: 2px solid #e2e8f0; border-radius: 12px; font-family: inherit; resize: vertical; min-height: 100px; outline: none;"
                                        onfocus="this.style.borderColor='#1976d2'"
                                        onblur="this.style.borderColor='#e2e8f0'"
                                        maxlength="1000"></textarea>
                                </div>

                                <button type="submit" class="btn-start-zoom" style="width: 100%; border: none; cursor: pointer;">
                                    Submit Review
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                                
                <?php if($booking->therapistReview): ?>
                <div class="detail-card-counsellor review-card-counsellor">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">⭐</span>
                        <h3>Customer Review</h3>
                    </div>
                    <div class="review-content-counsellor">
                        <div class="stars-counsellor">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <span class="star-counsellor <?php echo e($i <= $booking->therapistReview->rating ? 'filled' : ''); ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="review-text-counsellor"><?php echo e($booking->therapistReview->review ?? 'No written feedback.'); ?></p>
                        <span class="review-date-counsellor"><?php echo e($booking->therapistReview->created_at->format('d M Y')); ?></span>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            
            <div class="detail-right-counsellor">

                
                <div class="detail-card-counsellor payment-card-counsellor">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">💰</span>
                        <h3>Payment & Earnings</h3>
                    </div>
<?php
    $discountedPrice = $booking->price; 

    $discountAmount = ($discountedPrice * $booking->discount_percentage) / (100 - $booking->discount_percentage);

    $originalPrice = $discountedPrice + $discountAmount;

    $saved = $originalPrice * $booking->discount_percentage / 100;
?> 
                    
                    <div class="price-breakdown-counsellor">
                        <div class="price-row-counsellor">
                            <span>Session Fee</span>
                           
                            <span><?php echo e($booking->currency); ?> <?php echo e(number_format($originalPrice, 2)); ?></span>

                        </div>
                        <?php if($booking->discount_amount > 0): ?>
                        <div class="price-row-counsellor discount">
                            <span>Discount Applied</span>
                          
                            <span>- <?php echo e($booking->currency); ?> <?php echo e(number_format($discountAmount, 2)); ?></span>

                        </div>
                        <?php endif; ?>
                        <div class="price-row-counsellor total">
                            <span>Your Earning</span>
                          
                            <span><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->original_price, 2)); ?></span>

                        </div>
                    </div>

                    <?php if($booking->payment): ?>
                    <div class="transaction-box-counsellor">
                        <div class="tx-row-counsellor">
                            <span>Payment Status</span>
                            <span class="tx-status <?php echo e($booking->payment->status); ?>"><?php echo e(ucfirst($booking->payment->status)); ?></span>
                        </div>
                        <div class="tx-row-counsellor">
                            <span>Payment ID</span>
                            <span class="tx-id"><?php echo e($booking->payment->payment_id ?? 'N/A'); ?></span>
                        </div>
                        <div class="tx-row-counsellor">
                            <span>Order ID</span>
                            <span class="tx-id"><?php echo e($booking->payment->order_id ?? 'N/A'); ?></span>
                        </div>
                        <div class="tx-row-counsellor">
                            <span>Method</span>
                            <span><?php echo e(ucfirst($booking->payment->method ?? 'Online')); ?></span>
                        </div>
                        <div class="tx-row-counsellor">
                            <span>Paid At</span>
                            <span><?php echo e($booking->payment->updated_at ? $booking->payment->updated_at->format('d M Y, h:i A') : 'Pending'); ?></span>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="pending-payment-counsellor">
                        <p>⏳ Payment not received yet. Waiting for customer to complete payment.</p>
                    </div>
                    <?php endif; ?>
                </div>

                
                <?php if(in_array($booking->status, ['paid', 'scheduled', 'completed'])): ?>
                <div class="detail-card-counsellor meeting-card-counsellor">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">🎥</span>
                        <h3>Zoom Meeting</h3>
                    </div>
                    
                    <?php $zoom = $booking->zoommetting; ?>
                    <?php if($zoom): ?>
                        <div class="meeting-info-counsellor">
                            <div class="meeting-row-counsellor">
                                <span>Meeting ID</span>
                                <strong><?php echo e($zoom->meeting_id ?? 'N/A'); ?></strong>
                            </div>
                            <div class="meeting-row-counsellor">
                                <span>Password</span>
                                <strong><?php echo e($zoom->password ?? 'N/A'); ?></strong>
                            </div>
                            <div class="meeting-row-counsellor">
                                <span>Starts At</span>
                                <strong><?php echo e(\Carbon\Carbon::parse($booking->meeting_date . ' ' . explode(' - ', $booking->meeting_slot)[0])->format('d M Y, h:i A')); ?></strong>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px; margin-top: 16px;">
                            <?php if($zoom->start_url): ?>
                                <a href="<?php echo e($zoom->start_url); ?>" target="_blank" class="btn-start-zoom">
                                    🎙 Start as Host
                                </a>
                            <?php endif; ?>
                            <?php if($zoom->join_url): ?>
                                <a href="<?php echo e($zoom->join_url); ?>" target="_blank" class="btn-copy-link">
                                    Copy Client Link
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <?php if($booking->status === 'paid'): ?>
                            <p style="color:#666; text-align:center; padding:20px;">Click "Start Meeting" to generate Zoom link.</p>
                            <a href="<?php echo e(route('counsellor.booking.start.meeting', $booking->id)); ?>" class="btn-start-zoom" style="display: block; text-align: center;">
                                🎙 Generate Zoom Meeting
                            </a>
                        <?php else: ?>
                            <p style="color:#888; text-align:center; padding:20px;">Meeting link will appear here once generated.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <div class="detail-card-counsellor actions-card">
                    <div class="card-header-counsellor">
                        <span class="card-icon-counsellor">⚡</span>
                        <h3>Quick Actions</h3>
                    </div>
                    <div class="quick-actions">
                        <?php if($booking->status === 'pending'): ?>
                            <form action="<?php echo e(route('counsellor.booking.confirm', $booking->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-action confirm">✅ Confirm Booking</button>
                            </form>
                            <form action="<?php echo e(route('counsellor.booking.reject', $booking->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-action reject">❌ Reject Booking</button>
                            </form>
                        <?php elseif($booking->status === 'confirmed'): ?>
                            <div class="action-hint">
                                <span>⏳</span> Waiting for customer payment. You'll be notified once paid.
                            </div>
                        <?php elseif($booking->status === 'paid' || !$zoom): ?>
                            <a href="<?php echo e(route('counsellor.booking.start.meeting', $booking->id)); ?>" class="btn-action start">🎥 Start Zoom Meeting</a>
                        <?php elseif($booking->status === 'scheduled'): ?>
                            <div class="action-hint success">
                                <span>✅</span> Meeting is scheduled. Use Zoom card above to join.
                            </div>
                        <?php elseif($booking->status === 'completed'): ?>
                            <div class="action-hint success">
                                <span>🎉</span> Session completed. Earnings updated in your wallet.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<style>
/* Counsellor Blue Theme Header */
.btn-back-counsellor {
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
    border: 1px solid rgba(255,255,255,0.3);
}
.btn-back-counsellor:hover {
    background: rgba(255,255,255,0.35);
    color: #fff;
}

.hero-status-counsellor {
    margin-left: auto;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: capitalize;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Timeline */
.timeline-card-counsellor {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border-top: 4px solid #1976d2;
}
.timeline-counsellor {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.timeline-step-counsellor {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 1;
}
.step-dot-counsellor {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #e3f2fd;
    color: #90caf9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    transition: all 0.3s;
    border: 2px solid #e3f2fd;
}
.timeline-step-counsellor.active .step-dot-counsellor {
    background: #1976d2;
    color: #fff;
    border-color: #1976d2;
}
.timeline-step-counsellor.current .step-dot-counsellor {
    background: #1565c0;
    color: #fff;
    border-color: #1565c0;
    box-shadow: 0 0 0 4px rgba(25,118,210,0.2);
    animation: pulse-counsellor 2s infinite;
}
@keyframes pulse-counsellor {
    0%, 100% { box-shadow: 0 0 0 4px rgba(25,118,210,0.2); }
    50% { box-shadow: 0 0 0 8px rgba(25,118,210,0.1); }
}
.step-label-counsellor {
    font-size: 12px;
    font-weight: 600;
    color: #90caf9;
    text-transform: capitalize;
}
.timeline-step-counsellor.active .step-label-counsellor {
    color: #1976d2;
}
.timeline-step-counsellor.current .step-label-counsellor {
    color: #1565c0;
}
.step-line-counsellor {
    flex: 1;
    height: 3px;
    background: #e3f2fd;
    margin: 0 8px;
    margin-bottom: 24px;
    border-radius: 2px;
}
.step-line-counsellor.active {
    background: linear-gradient(90deg, #1976d2, #42a5f5);
}

/* Grid Layout */
.detail-grid-counsellor {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media (max-width: 768px) {
    .detail-grid-counsellor {
        grid-template-columns: 1fr;
    }
    .timeline-counsellor {
        overflow-x: auto;
        gap: 8px;
    }
}

/* Cards */
.detail-card-counsellor {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: all 0.2s;
    border: 1px solid rgba(0,0,0,0.04);
}
.detail-card-counsellor:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(25,118,210,0.1);
}
.card-header-counsellor {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e3f2fd;
}
.card-header-counsellor h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1565c0;
}
.card-icon-counsellor {
    font-size: 20px;
}

/* Client Profile */
.client-card {
    border-top: 4px solid #1976d2;
}
.client-profile {
    display: flex;
    align-items: center;
    gap: 16px;
}
.client-avatar-big {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e3f2fd;
    box-shadow: 0 4px 12px rgba(25,118,210,0.15);
}
.client-avatar-placeholder-big {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1976d2, #42a5f5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    box-shadow: 0 4px 12px rgba(25,118,210,0.15);
}
.client-info h4 {
    margin: 0 0 4px 0;
    font-size: 20px;
    color: #1a1a1a;
}
.client-email {
    margin: 0 0 4px 0;
    color: #666;
    font-size: 14px;
}
.client-phone {
    margin: 0 0 10px 0;
    color: #888;
    font-size: 13px;
}
.info-badge {
    display: inline-block;
    padding: 4px 12px;
    background: #e3f2fd;
    color: #1976d2;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    margin-right: 6px;
}

/* Info Grid */
.info-grid-counsellor {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.info-item-counsellor {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.info-label-counsellor {
    font-size: 12px;
    color: #90caf9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}
.info-value-counsellor {
    font-size: 14px;
    color: #1a1a1a;
    font-weight: 600;
}

/* Notes */
.notes-box-counsellor {
    background: #f5f9ff;
    border-radius: 12px;
    padding: 16px;
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    border-left: 4px solid #1976d2;
}

/* Payment */
.payment-card-counsellor {
    border-top: 4px solid #10b981;
}
.price-breakdown-counsellor {
    margin-bottom: 20px;
}
.price-row-counsellor {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    color: #555;
    border-bottom: 1px dashed #e3f2fd;
}
.price-row-counsellor.discount {
    color: #10b981;
}
.price-row-counsellor.total {
    border-bottom: none;
    font-size: 18px;
    font-weight: 700;
    color: #1565c0;
    padding-top: 12px;
    margin-top: 4px;
    border-top: 2px solid #1565c0;
}
.transaction-box-counsellor {
    background: #f5f9ff;
    border-radius: 12px;
    padding: 16px;
}
.tx-row-counsellor {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 13px;
}
.tx-row-counsellor span:first-child {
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
.pending-payment-counsellor {
    text-align: center;
    padding: 20px;
}
.pending-payment-counsellor p {
    color: #888;
    margin: 0;
}

/* Meeting */
.meeting-card-counsellor {
    border-top: 4px solid #7c3aed;
}
.meeting-info-counsellor {
    margin-bottom: 16px;
}
.meeting-row-counsellor {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    border-bottom: 1px solid #f0f0f0;
}
.meeting-row-counsellor span:first-child {
    color: #888;
}
.meeting-row-counsellor strong {
    color: #1a1a1a;
    font-weight: 600;
}
.btn-start-zoom {
    display: inline-block;
    text-align: center;
    padding: 12px 20px;
    background: linear-gradient(135deg, #1976d2, #1565c0);
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    box-shadow: 0 4px 16px rgba(25,118,210,0.3);
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    flex: 1;
}
.btn-start-zoom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(25,118,210,0.4);
}
.btn-copy-link {
    display: inline-block;
    text-align: center;
    padding: 12px 20px;
    background: #f5f9ff;
    color: #1976d2;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border: 1px solid #e3f2fd;
    transition: all 0.2s;
    flex: 1;
}
.btn-copy-link:hover {
    background: #e3f2fd;
}

/* Quick Actions */
.actions-card {
    border-top: 4px solid #f59e0b;
}
.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.btn-action {
    display: block;
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: all 0.2s;
}
.btn-action.confirm {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    box-shadow: 0 4px 12px rgba(16,185,129,0.3);
}
.btn-action.reject {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    box-shadow: 0 4px 12px rgba(239,68,68,0.3);
}
.btn-action.start {
    background: linear-gradient(135deg, #1976d2, #1565c0);
    color: #fff;
    box-shadow: 0 4px 12px rgba(25,118,210,0.3);
}
.btn-action:hover {
    transform: translateY(-2px);
    opacity: 0.95;
}
.action-hint {
    padding: 14px;
    background: #f5f9ff;
    border-radius: 12px;
    color: #666;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.action-hint.success {
    background: #ecfdf5;
    color: #065f46;
}

/* Review */
.review-card-counsellor {
    border-top: 4px solid #138293;
}
.review-content-counsellor {
    text-align: center;
}
.stars-counsellor {
    margin-bottom: 12px;
}
.star-counsellor {
    font-size: 24px;
    color: #e0e0e0;
}
.star-counsellor.filled {
    color: #f59e0b;
}
.review-text-counsellor {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 12px;
}
.review-date-counsellor {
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
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/counsellor/bookings/show.blade.php ENDPATH**/ ?>