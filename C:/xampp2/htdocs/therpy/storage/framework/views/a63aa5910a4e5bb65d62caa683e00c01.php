<?php $__env->startSection('title', 'Book Session'); ?>

<?php $__env->startSection('content'); ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="book-hero-compact">
    <div class="wrap">
        <button class="back-micro" onclick="history.back()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
        </button>
        <h1>Book Session</h1>
    </div>
</div>

<section class="pad-compact">
    <div class="wrap" style="max-width: 720px;">

        <div class="book-card-compact">

            
            <div class="therapist-bar">
                <div class="bar-avatar">
                    <?php if($therapist->profile_photo): ?>
                        <img src="<?php echo e(asset('public/'.$therapist->profile_photo)); ?>" alt="<?php echo e($therapist->full_name); ?>">
                    <?php else: ?>
                        <div class="bar-avatar-fallback"><?php echo e(strtoupper(substr($therapist->first_name, 0, 1))); ?></div>
                    <?php endif; ?>
                </div>
                <div class="bar-info">
                    <h4><?php echo e($therapist->full_name); ?></h4>
                    <span><?php echo e($therapist->specialization); ?></span>
                </div>
                <div class="bar-price">
                    <?php if($therapist->fee && $therapist->fee > 0): ?>
                        <strong id="bar-price-display"><?php echo e($therapist->currency ?? '₹'); ?><?php echo e(number_format($therapist->fee, 0)); ?></strong>
                        <small>/session</small>
                    <?php else: ?>
                        <strong>Free</strong>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(session('error')): ?>
                <div class="alert-micro error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('booking.store')); ?>" method="POST" id="bookingForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="therapist_id" value="<?php echo e($therapist->user_id); ?>">

                
                <?php if($therapist->fee && $therapist->fee > 0): ?>
                <div class="coupon-section" id="coupon-section">
                    <div class="coupon-header">
                        <span>🎫 Have a coupon?</span>
                        <span class="coupon-toggle" onclick="toggleCoupon()">Apply</span>
                    </div>
                    
                    
                    <div class="coupon-body" id="coupon-body" style="display:none;">
                        <div class="coupon-input-wrap">
                            <input type="text" id="coupon-code" placeholder="Enter code" maxlength="50" style="text-transform: uppercase;">
                            <button type="button" onclick="applyCoupon()" id="apply-btn">Apply</button>
                        </div>
                        <span class="coupon-error" id="coupon-error"></span>
                        <span class="coupon-hint">Try: SAVE20, FIRST50, WELCOME</span>
                    </div>

                    
                    <div class="coupon-applied" id="coupon-applied" style="display:none;">
                        <div class="coupon-tag-wrap">
                            <span class="coupon-tag-icon">✓</span>
                            <span class="coupon-tag-code" id="coupon-tag-code"></span>
                            <span class="coupon-tag-off" id="coupon-tag-off"></span>
                        </div>
                        <button type="button" onclick="removeCoupon()" class="coupon-remove">✕</button>
                    </div>
                </div>
                <?php endif; ?>

                
                <div class="form-grid-2">
                    
                    <div class="form-group-sm">
                        <label class="label-sm">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            Date
                        </label>
                        <input type="date" name="meeting_date" id="meeting_date" class="input-sm" min="<?php echo e(date('Y-m-d')); ?>" required>
                        <?php if($availableDays->count() > 0): ?>
                            <small class="hint-sm">Available: <?php echo e($availableDays->implode(', ')); ?></small>
                        <?php endif; ?>
                    </div>

                    
                    <div class="form-group-sm" id="slotField" style="display:none;">
                        <label class="label-sm">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                            </svg>
                            Time Slot
                        </label>
                        <div class="slots-micro" id="slotsContainer"></div>
                        <input type="hidden" name="meeting_slot" id="meeting_slot" required>
                    </div>
                </div>

                
                <div class="form-group-sm">
                    <label class="label-sm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Notes <span class="opt-sm">(optional)</span>
                    </label>
                    <textarea name="notes" rows="2" class="input-sm textarea-sm" placeholder="Anything to share..."><?php echo e(old('notes')); ?></textarea>
                </div>

                
                <div class="price-breakdown" id="price-breakdown">
                    <div class="pb-row">
                        <span>Session Fee</span>
                        <strong id="pb-original">₹<?php echo e(number_format($therapist->fee ?? 0, 2)); ?></strong>
                    </div>
                    <div class="pb-row pb-discount" id="pb-discount-row" style="display:none;">
                        <span>Discount</span>
                        <strong id="pb-discount">-₹0.00</strong>
                    </div>
                    <div class="pb-row pb-total">
                        <span>Total Payable</span>
                        <strong id="pb-final">₹<?php echo e(number_format($therapist->fee ?? 0, 2)); ?></strong>
                    </div>
                </div>

                
                <div class="sticky-bar">
                    <div class="bar-summary">
                        <div class="sum-item">
                            <span>Duration</span>
                            <strong>1 hr</strong>
                        </div>
                        <div class="sum-div"></div>
                        <div class="sum-item">
                            <span>You Pay</span>
                            <strong class="sum-price" id="sticky-price">
                                <?php if($therapist->fee && $therapist->fee > 0): ?>
                                    <?php echo e($therapist->currency ?? '₹'); ?><?php echo e(number_format($therapist->fee, 0)); ?>

                                <?php else: ?>
                                    Free
                                <?php endif; ?>
                            </strong>
                        </div>
                    </div>
                    <button type="submit" class="btn-confirm" id="submitBtn">
                        <span class="confirm-text">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                            Confirm
                        </span>
                        <span class="confirm-loader" style="display:none;">
                            <svg class="spin" width="18" height="18" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="60" stroke-dashoffset="20"/>
                            </svg>
                            Booking...
                        </span>
                    </button>
                </div>

                <p class="trust-line">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Complete Payment to Confirm Your Session
                </p>
            </form>
        </div>
    </div>
</section>

<style>
/* ===== COMPACT HERO ===== */
.book-hero-compact {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    padding: 24px 0 50px;
    position: relative;
}
.back-micro {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    color: #fff;
    border-radius: 10px;
    cursor: pointer;
    margin-bottom: 12px;
    transition: all 0.2s;
}
.back-micro:hover {
    background: rgba(255,255,255,0.2);
    transform: translateX(-2px);
}
.book-hero-compact h1 {
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.3px;
}

/* ===== COMPACT CARD ===== */
.pad-compact { padding: 0 0 40px; }
.book-card-compact {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    margin-top: -30px;
    position: relative;
    z-index: 10;
    overflow: hidden;
}

/* ===== THERAPIST BAR ===== */
.therapist-bar {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 24px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}
.bar-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    flex-shrink: 0;
}
.bar-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.bar-avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-size: 20px;
    font-weight: 700;
}
.bar-info {
    flex: 1;
    min-width: 0;
}
.bar-info h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.bar-info span {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}
.bar-price {
    text-align: right;
    flex-shrink: 0;
}
.bar-price strong {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: #059669;
    line-height: 1;
}
.bar-price small {
    font-size: 11px;
    color: #94a3b8;
    font-weight: 600;
}

/* ===== COUPON SECTION ===== */
.coupon-section {
    margin: 16px 24px 0;
    padding: 16px;
    background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
    border: 2px dashed #bbf7d0;
    border-radius: 14px;
    transition: all 0.3s;
}
.coupon-section.applied {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border-style: solid;
    border-color: #10b981;
}
.coupon-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.coupon-header span {
    font-size: 13px;
    font-weight: 600;
    color: #166534;
}
.coupon-toggle {
    color: #059669;
    cursor: pointer;
    font-weight: 700;
    padding: 4px 12px;
    background: #fff;
    border-radius: 8px;
    border: 1px solid #bbf7d0;
    transition: all 0.2s;
}
.coupon-toggle:hover {
    background: #dcfce7;
    transform: translateY(-1px);
}
.coupon-body {
    margin-top: 12px;
    animation: fadeIn 0.3s ease;
}
.coupon-input-wrap {
    display: flex;
    gap: 8px;
}
.coupon-input-wrap input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid #bbf7d0;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    color: #166534;
    background: #fff;
    transition: all 0.2s;
}
.coupon-input-wrap input:focus {
    outline: none;
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
}
.coupon-input-wrap input::placeholder {
    color: #86efac;
    font-weight: 500;
}
.coupon-input-wrap button {
    padding: 10px 20px;
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}
.coupon-input-wrap button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16,185,129,0.3);
}
.coupon-input-wrap button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}
.coupon-error {
    display: block;
    color: #ef4444;
    font-size: 12px;
    margin-top: 8px;
    font-weight: 600;
    min-height: 16px;
}
.coupon-hint {
    display: block;
    font-size: 11px;
    color: #86efac;
    margin-top: 6px;
    font-weight: 500;
}

/* Applied Coupon */
.coupon-applied {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
    animation: fadeIn 0.3s ease;
}
.coupon-tag-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}
.coupon-tag-icon {
    width: 28px;
    height: 28px;
    background: #10b981;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
}
.coupon-tag-code {
    padding: 6px 14px;
    background: #1f2937;
    color: #fff;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
}
.coupon-tag-off {
    color: #059669;
    font-weight: 800;
    font-size: 14px;
}
.coupon-remove {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #fee2e2;
    color: #991b1b;
    border: none;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.coupon-remove:hover {
    background: #fecaca;
    transform: scale(1.1);
}

/* ===== ALERT ===== */
.alert-micro {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 16px 24px 0;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
}
.alert-micro.error {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}
.alert-micro svg { flex-shrink: 0; }

/* ===== FORM ===== */
form { padding: 20px 24px 24px; }
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}
.form-group-sm { margin-bottom: 16px; }
.label-sm {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.label-sm svg { color: #6366f1; }
.opt-sm { color: #94a3b8; text-transform: none; font-weight: 500; margin-left: 4px; }

.input-sm {
    width: 100%;
    padding: 12px 14px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    font-family: inherit;
    color: #0f172a;
    background: #f8fafc;
    box-sizing: border-box;
    transition: all 0.3s;
}
.input-sm:focus {
    outline: none;
    border-color: #6366f1;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
}
.textarea-sm {
    resize: none;
    line-height: 1.5;
}
.hint-sm {
    display: block;
    margin-top: 6px;
    font-size: 11px;
    color: #059669;
    font-weight: 600;
    background: #f0fdf4;
    padding: 6px 10px;
    border-radius: 8px;
    border: 1px solid #bbf7d0;
}

/* ===== PRICE BREAKDOWN ===== */
.price-breakdown {
    margin: 20px 0;
    padding: 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 16px;
    border: 1px solid #e2e8f0;
}
.pb-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
}
.pb-row:last-child { border-bottom: none; }
.pb-row span {
    font-size: 14px;
    color: #64748b;
    font-weight: 500;
}
.pb-row strong {
    font-size: 15px;
    color: #0f172a;
    font-weight: 700;
}
.pb-discount {
    color: #059669 !important;
}
.pb-discount strong {
    color: #059669;
    background: #d1fae5;
    padding: 4px 12px;
    border-radius: 8px;
}
.pb-total {
    padding-top: 14px;
    margin-top: 4px;
    border-top: 2px solid #e2e8f0;
}
.pb-total span {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}
.pb-total strong {
    font-size: 22px;
    font-weight: 800;
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== SLOTS MICRO ===== */
.slots-micro {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    max-height: 140px;
    overflow-y: auto;
    padding-right: 4px;
}
.slots-micro::-webkit-scrollbar { width: 4px; }
.slots-micro::-webkit-scrollbar-track { background: transparent; }
.slots-micro::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

.slot-micro {
    padding: 8px 14px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    font-family: inherit;
    color: #475569;
    transition: all 0.2s;
    white-space: nowrap;
}
.slot-micro:hover:not(.selected) {
    border-color: #6366f1;
    color: #6366f1;
    background: #f5f3ff;
}
.slot-micro.selected {
    border-color: transparent;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(102,126,234,0.25);
}
.slots-skeleton-micro {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.slot-micro.slot-booked {
    position: relative;
    background: #fef2f2;
    border-color: #fecaca;
    color: #ef4444;
    cursor: not-allowed;
    opacity: 0.75;
}
.slot-micro.slot-booked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 8px;
    right: 8px;
    height: 1.5px;
    background: #ef4444;
    transform: translateY(-50%);
}
.skel-micro {
    width: 80px;
    height: 36px;
    background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
    background-size: 200% 100%;
    border-radius: 10px;
    animation: shimmer 1.5s infinite;
}
@keyframes shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
.slots-empty-micro {
    width: 100%;
    padding: 16px;
    text-align: center;
    color: #94a3b8;
    font-size: 13px;
    font-weight: 500;
    background: #f8fafc;
    border-radius: 10px;
    border: 2px dashed #e2e8f0;
}
.slots-error-micro {
    width: 100%;
    padding: 12px;
    text-align: center;
    color: #b91c1c;
    font-size: 13px;
    font-weight: 600;
    background: #fef2f2;
    border-radius: 10px;
}

/* ===== STICKY BOTTOM BAR ===== */
.sticky-bar {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-top: 20px;
    padding: 16px 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    border-radius: 16px;
}
.bar-summary {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
}
.sum-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.sum-item span {
    font-size: 11px;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.sum-item strong {
    font-size: 16px;
    color: #0f172a;
    font-weight: 700;
}
.sum-price {
    font-size: 20px !important;
    font-weight: 800 !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.sum-price.discounted {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
}
.sum-div {
    width: 1px;
    height: 32px;
    background: #e2e8f0;
}
.btn-confirm {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 28px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
    flex-shrink: 0;
}
.btn-confirm:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102,126,234,0.3);
}
.btn-confirm:disabled {
    opacity: 0.8;
    cursor: not-allowed;
}
.confirm-text, .confirm-loader {
    display: flex;
    align-items: center;
    gap: 8px;
}
.spin {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ===== TRUST LINE ===== */
.trust-line {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    margin-top: 14px;
    margin-bottom: 0;
    font-weight: 500;
}
.trust-line svg { color: #10b981; }

/* ===== ANIMATIONS ===== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 640px) {
    .form-grid-2 { grid-template-columns: 1fr; gap: 12px; }
    .therapist-bar { padding: 16px 20px; }
    form { padding: 16px 20px 20px; }
    .sticky-bar { flex-direction: column; gap: 12px; }
    .bar-summary { width: 100%; justify-content: space-between; }
    .btn-confirm { width: 100%; }
    .slots-micro { max-height: 120px; }
    .coupon-section { margin: 12px 16px 0; }
    .price-breakdown { padding: 16px; }
}
</style>

<script>
const therapistId = <?php echo e($therapist->user_id); ?>;
const BASE_PRICE = <?php echo e($therapist->fee ?? 0); ?>;
let currentPrice = BASE_PRICE;

// Toggle coupon input
function toggleCoupon() {
    const body = document.getElementById('coupon-body');
    body.style.display = body.style.display === 'none' ? 'block' : 'none';
    if (body.style.display === 'block') {
        setTimeout(() => document.getElementById('coupon-code').focus(), 100);
    }
}

// Apply coupon
function applyCoupon() {
    const code = document.getElementById('coupon-code').value.trim();
    const btn = document.getElementById('apply-btn');
    const error = document.getElementById('coupon-error');
    
    if (!code) {
        error.textContent = 'Enter a coupon code';
        shake(document.getElementById('coupon-code'));
        return;
    }
    
    btn.textContent = '...';
    btn.disabled = true;
    error.textContent = '';
    
    fetch('<?php echo e(route("coupon.apply")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({
            code: code,
            therapist_id: therapistId,
            price: BASE_PRICE
        })
    })
    .then(r => r.json())
    .then(data => {
        btn.textContent = 'Apply';
        btn.disabled = false;
        
        if (data.success) {
            // Hide input, show applied
            document.getElementById('coupon-body').style.display = 'none';
            document.getElementById('coupon-applied').style.display = 'flex';
            document.getElementById('coupon-tag-code').textContent = data.code;
            document.getElementById('coupon-tag-off').textContent = data.discount_percent + '% OFF';
            document.getElementById('coupon-section').classList.add('applied');
            
            // Update prices
            currentPrice = data.final_price;
            updatePrices(data.original_price, data.discount_amount, data.final_price, data.discount_percent);
            
            // Toast
            Swal.fire({
                toast: true, position: 'top-end', icon: 'success',
                title: data.discount_percent + '% discount applied!',
                showConfirmButton: false, timer: 3000,
                background: '#ecfdf5', color: '#065f46', iconColor: '#10b981',
                customClass: { popup: 'premium-toast' }
            });
        } else {
            error.textContent = data.message;
            shake(document.getElementById('coupon-code'));
        }
    })
    .catch(() => {
        btn.textContent = 'Apply';
        btn.disabled = false;
        error.textContent = 'Something went wrong';
    });
}

// Remove coupon
function removeCoupon() {
    fetch('<?php echo e(route("coupon.remove")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        }
    })
    .then(() => {
        document.getElementById('coupon-body').style.display = 'block';
        document.getElementById('coupon-applied').style.display = 'none';
        document.getElementById('coupon-code').value = '';
        document.getElementById('coupon-section').classList.remove('applied');
        document.getElementById('coupon-error').textContent = '';
        
        currentPrice = BASE_PRICE;
        updatePrices(BASE_PRICE, 0, BASE_PRICE, 0);
    });
}

// Update all price displays
function updatePrices(original, discount, final, percent) {
    // Price breakdown
    document.getElementById('pb-original').textContent = '₹' + original.toFixed(2);
    
    const discountRow = document.getElementById('pb-discount-row');
    if (discount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('pb-discount').textContent = '-₹' + discount.toFixed(2) + ' (' + percent + '%)';
    } else {
        discountRow.style.display = 'none';
    }
    
    document.getElementById('pb-final').textContent = '₹' + final.toFixed(2);
    
    // Sticky bar
    const stickyPrice = document.getElementById('sticky-price');
    stickyPrice.textContent = '₹' + Math.round(final);
    if (discount > 0) {
        stickyPrice.classList.add('discounted');
    } else {
        stickyPrice.classList.remove('discounted');
    }
    
    // Bar price display
    const barPrice = document.getElementById('bar-price-display');
    if (barPrice) {
        if (discount > 0) {
            barPrice.innerHTML = '<span style="text-decoration:line-through;color:#94a3b8;font-size:14px;">₹' + Math.round(original) + '</span> ₹' + Math.round(final);
        } else {
            barPrice.textContent = '₹' + Math.round(final);
        }
    }
}

// Shake animation
function shake(el) {
    el.style.animation = 'shake 0.4s ease';
    setTimeout(() => el.style.animation = '', 400);
}

// Existing slot logic
document.getElementById('meeting_date').addEventListener('change', function () {
    const date = this.value;
    if (!date) return;

    const slotField   = document.getElementById('slotField');
    const container   = document.getElementById('slotsContainer');
    const hiddenInput = document.getElementById('meeting_slot');

    hiddenInput.value = '';
    slotField.style.display = 'block';
    
    container.innerHTML = `
        <div class="slots-skeleton-micro">
            <div class="skel-micro"></div>
            <div class="skel-micro"></div>
            <div class="skel-micro"></div>
            <div class="skel-micro"></div>
            <div class="skel-micro"></div>
        </div>
    `;

    fetch(`/api/get-slots?therapist_id=${therapistId}&date=${encodeURIComponent(date)}`)
        .then(res => {
            if (!res.ok) throw new Error('Server error');
            return res.json();
        })
        .then(slots => {
            container.innerHTML = '';

            if (!slots.length) {
                container.innerHTML = '<p class="slots-empty-micro">No slots for this date</p>';
                return;
            }

            slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'slot-micro';
            btn.textContent = slot.label;
            btn.dataset.slot = slot.label;

            if (slot.booked) {
                btn.disabled = true;
                btn.classList.add('slot-booked');
            } else {
                btn.addEventListener('click', function () {
                    container.querySelectorAll('.slot-micro')
                        .forEach(b => b.classList.remove('selected'));
                    this.classList.add('selected');
                    hiddenInput.value = this.dataset.slot;
                });
            }

            container.appendChild(btn);
        });

            // slots.forEach(slot => {
            //     const btn = document.createElement('button');
            //     btn.type = 'button';
            //     btn.className = 'slot-micro';
            //     btn.textContent = slot.label;
            //     btn.dataset.slot = slot.label;

            //     btn.addEventListener('click', function () {
            //         container.querySelectorAll('.slot-micro').forEach(b => b.classList.remove('selected'));
            //         this.classList.add('selected');
            //         hiddenInput.value = this.dataset.slot;
            //     });

            //     container.appendChild(btn);
            // });
        })
        .catch(() => {
            container.innerHTML = '<p class="slots-error-micro">Failed to load slots</p>';
        });
});

document.getElementById('bookingForm').addEventListener('submit', function (e) {
    const slot = document.getElementById('meeting_slot').value;
    const date = document.getElementById('meeting_date').value;

    if (!date) {
        e.preventDefault();
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Select a date', showConfirmButton: false, timer: 2000 });
        return;
    }
    if (!slot) {
        e.preventDefault();
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Select a time slot', showConfirmButton: false, timer: 2000 });
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.querySelector('.confirm-text').style.display = 'none';
    btn.querySelector('.confirm-loader').style.display = 'flex';
});

// Enter key on coupon input
document.getElementById('coupon-code')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        applyCoupon();
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/booking.blade.php ENDPATH**/ ?>