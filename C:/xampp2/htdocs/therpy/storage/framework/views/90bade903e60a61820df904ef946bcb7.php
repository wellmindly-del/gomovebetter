<?php $__env->startSection('title', 'Booking Confirmed'); ?>

<?php $__env->startSection('content'); ?>


<canvas id="confetti-canvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9999;"></canvas>

<section class="success-hero">
    <div class="success-bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>
    
    <div class="wrap" style="max-width: 1010px; min-width: 900px;">
        <div class="success-card-premium" id="successCard">
            
            
            <div class="icon-wrapper">
                <div class="icon-ring ring-1"></div>
                <div class="icon-ring ring-2"></div>
                <div class="icon-ring ring-3"></div>
                <div class="success-icon-animated">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>

            
            <h1 class="success-title">
                <span class="title-word">Booking</span>
                <span class="title-word title-highlight">Confirmed!</span>
            </h1>
            
            <p class="success-subtitle">
                Your session with <strong><?php echo e($booking->therapistDetails->full_name ?? 'the professional'); ?></strong> is all set
            </p>

            
            <div class="booking-card-glass">
                <div class="card-glow"></div>
                
                
                <div class="therapist-mini">
                    <div class="mini-avatar">
                        <?php if($booking->therapistDetails && $booking->therapistDetails->profile_photo): ?>
                            <img src="<?php echo e(asset('public/'.$booking->therapistDetails->profile_photo)); ?>" alt="">
                        <?php else: ?>
                            <span><?php echo e(strtoupper(substr($booking->therapistDetails->first_name ?? 'T', 0, 1))); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mini-info">
                        <strong><?php echo e($booking->therapistDetails->full_name ?? 'Professional'); ?></strong>
                        <span><?php echo e($booking->therapistDetails->specialization ?? 'Therapist'); ?></span>
                    </div>
                </div>

                
                <div class="details-grid">
                    <div class="detail-item" style="--delay: 0.1s">
                        <div class="detail-icon">📅</div>
                        <div class="detail-text">
                            <span>Date</span>
                            <strong><?php echo e(date('d M Y', strtotime($booking->meeting_date))); ?></strong>
                        </div>
                    </div>
                    <div class="detail-item" style="--delay: 0.2s">
                        <div class="detail-icon">⏰</div>
                        <div class="detail-text">
                            <span>Time</span>
                            <strong><?php echo e($booking->meeting_slot); ?></strong>
                        </div>
                    </div>
                    <div class="detail-item" style="--delay: 0.3s">
                        <div class="detail-icon">📋</div>
                        <div class="detail-text">
                            <span>Status</span>
                            <?php if($booking->status == 'confirmed'): ?>
                                <span class="status-pill status-confirmed">Confirmed</span>
                            <?php elseif($booking->status == 'paid'): ?>
                                <span class="status-pill status-paid">Paid</span>
                            <?php else: ?>
                                <span class="status-pill"><?php echo e(ucfirst($booking->status)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="detail-item" style="--delay: 0.4s">
                        <div class="detail-icon">💰</div>
                        <div class="detail-text">
                            <span>Amount</span>
                            <strong class="price-tag">
                                <?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?>

                                <?php if($booking->discount_percentage > 0): ?>
                                    <span class="discount-badge">-<?php echo e($booking->discount_percentage); ?>%</span>
                                <?php endif; ?>
                            </strong>
                        </div>
                    </div>
                </div>

                
                <?php if($booking->discount_percentage > 0): ?>
                <div class="discount-banner">
                   
                   <?php
    $discountedPrice = $booking->price;

    $discountAmount = ($discountedPrice * $booking->discount_percentage) / (100 - $booking->discount_percentage);

    $originalPrice = $discountedPrice + $discountAmount;

    $saved = $originalPrice * $booking->discount_percentage / 100;
?> 
                   <span>
                        🎉 You saved <?php echo e($booking->currency); ?> <?php echo e(number_format($saved, 2)); ?> with coupon!
                    </span>

                </div>
                <?php endif; ?>

                
                <?php if($booking->status == 'confirmed'): ?>
                <div class="payment-section">
                    <div class="payment-pulse"></div>
                    <div class="payment-content">
                        <div class="payment-icon">🔒</div>
                        <div class="payment-text">
                            <h4>Secure Your Slot</h4>
                            <p>Complete payment to finalize your booking</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('stripe.payment', encryptId($booking->id))); ?>" class="btn-pay-premium">
                        <span class="pay-text">Pay Now</span>
                        <span class="pay-arrow">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <div class="pay-shine"></div>
                    </a>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="action-buttons">
                <a href="<?php echo e(route('patient')); ?>" class="btn-glow btn-dashboard">
                    <span>🏠</span>
                    My Dashboard
                </a>
                <a href="<?php echo e(route('therapists.all')); ?>" class="btn-glow btn-browse">
                    <span>🔍</span>
                    Browse More
                </a>
            </div>

            
            <div class="trust-badges">
                <div class="badge-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    <span>Secure Payment</span>
                </div>
                <div class="badge-divider"></div>
                <div class="badge-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>Verified Professional</span>
                </div>
                <div class="badge-divider"></div>
                <div class="badge-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>24/7 Support</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== HERO BACKGROUND ===== */
.success-hero {
    min-height: 100vh;
    background: linear-gradient(135deg, #1b6772 0%, #1a96aa 30%, #0c5c68 70%, #064e64 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.success-bg-shapes {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}
.shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.4;
    animation: float 20s infinite ease-in-out;
}
.shape-1 {
    width: 400px; height: 400px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: -10%; left: -10%;
    animation-delay: 0s;
}
.shape-2 {
    width: 300px; height: 300px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 60%; right: -5%;
    animation-delay: -5s;
}
.shape-3 {
    width: 250px; height: 250px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: -10%; left: 30%;
    animation-delay: -10s;
}
.shape-4 {
    width: 350px; height: 350px;
    background: linear-gradient(135deg, #43e97b, #38f9d7);
    top: 20%; right: 20%;
    animation-delay: -15s;
    opacity: 0.2;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -30px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
}

/* ===== SUCCESS CARD ===== */
.success-card-premium {
    min-width: 900px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 8px;
    padding: 48px 36px;
    box-shadow: 
        0 25px 80px rgba(0,0,0,0.3),
        0 0 0 1px rgba(255,255,255,0.1),
        inset 0 1px 0 rgba(255,255,255,0.5);
    position: relative;
    animation: cardEntry 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    transform-origin: center bottom;
}

@keyframes cardEntry {
    0% { opacity: 0; transform: translateY(60px) scale(0.9); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}

/* ===== ANIMATED ICON ===== */
.icon-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    margin: 0 auto 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.icon-ring {
    position: absolute;
    border-radius: 50%;
    border: 2px solid;
    animation: ringPulse 2s infinite;
}
.ring-1 {
    width: 100px; height: 100px;
    border-color: rgba(16, 185, 129, 0.3);
    animation-delay: 0s;
}
.ring-2 {
    width: 120px; height: 120px;
    border-color: rgba(16, 185, 129, 0.2);
    animation-delay: 0.5s;
}
.ring-3 {
    width: 140px; height: 140px;
    border-color: rgba(16, 185, 129, 0.1);
    animation-delay: 1s;
}

@keyframes ringPulse {
    0% { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(1.3); opacity: 0; }
}

.success-icon-animated {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    box-shadow: 0 10px 40px rgba(16, 185, 129, 0.4);
    animation: iconPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s both;
    position: relative;
    z-index: 2; 
}

@keyframes iconPop {
    0% { transform: scale(0) rotate(-180deg); }
    100% { transform: scale(1) rotate(0); }
}

.success-icon-animated svg {
    stroke-dasharray: 30;
    stroke-dashoffset: 30;
    animation: drawCheck 0.5s ease 0.8s forwards;
}

@keyframes drawCheck {
    to { stroke-dashoffset: 0; }
}

/* ===== TITLE ===== */
.success-title {
    font-size: 32px;
    font-weight: 800;
    text-align: center;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}
.title-word {
    display: inline-block;
    opacity: 0;
    animation: wordSlide 0.5s ease forwards;
}
.title-word:first-child {
    color: #1f2937;
    animation-delay: 0.5s;
}
.title-highlight {
    background: linear-gradient(135deg, #059669, #10b981);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation-delay: 0.7s;
}

@keyframes wordSlide {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.success-subtitle {
    text-align: center;
    color: #6b7280;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 32px;
    opacity: 0;
    animation: fadeSlide 0.6s ease 0.9s forwards;
}
.success-subtitle strong {
    color: #374151;
}

@keyframes fadeSlide {
    0% { opacity: 0; transform: translateY(10px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* ===== BOOKING CARD GLASS ===== */
.booking-card-glass {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 20px;
    padding: 24px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(226, 232, 240, 0.8);
    opacity: 0;
    animation: fadeSlide 0.6s ease 1.1s forwards;
}
.card-glow {
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(99,102,241,0.06) 0%, transparent 70%);
    pointer-events: none;
}

/* Therapist Mini */
.therapist-mini {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}
.mini-avatar {
    width: 52px; height: 52px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}
.mini-avatar img {
    width: 100%; height: 100%; object-fit: cover;
}
.mini-avatar span {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    font-size: 20px;
    font-weight: 700;
}
.mini-info { flex: 1; }
.mini-info strong {
    display: block;
    font-size: 16px;
    color: #1f2937;
    margin-bottom: 2px;
}
.mini-info span {
    font-size: 13px;
    color: #6b7280;
}

/* Details Grid */
.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 4px;
}
.detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
    opacity: 0;
    animation: fadeSlide 0.5s ease forwards;
    animation-delay: calc(1.2s + var(--delay));
}
.detail-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border-color: #cbd5e1;
}
.detail-icon {
    width: 40px; height: 40px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
}
.detail-text { flex: 1; }
.detail-text span {
    display: block;
    font-size: 11px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    margin-bottom: 2px;
}
.detail-text strong {
    font-size: 14px;
    color: #1f2937;
    font-weight: 700;
}

.status-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
.status-confirmed {
    background: #d1fae5;
    color: #065f46;
}
.status-paid {
    background: #dbeafe;
    color: #1e40af;
}

.price-tag {
    display: flex;
    align-items: center;
    gap: 8px;
}
.discount-badge {
    padding: 2px 8px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

/* Discount Banner */
.discount-banner {
    margin-top: 16px;
    padding: 12px 16px;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border-radius: 12px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    color: #92400e;
    border: 1px solid #fcd34d;
    animation: bannerPulse 2s infinite;
}

@keyframes bannerPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.4); }
    50% { box-shadow: 0 0 0 8px rgba(251, 191, 36, 0); }
}

/* ===== PAYMENT SECTION ===== */
.payment-section {
    margin-top: 20px;
    padding: 20px;
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    border-radius: 16px;
    border: 2px solid #86efac;
    position: relative;
    overflow: hidden;
}
.payment-pulse {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, rgba(16,185,129,0.1) 0%, transparent 70%);
    animation: pulseGlow 2s infinite;
}
@keyframes pulseGlow {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
}
.payment-content {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
    position: relative;
    z-index: 1;
}
.payment-icon {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px;
    box-shadow: 0 8px 24px rgba(16,185,129,0.3);
}
.payment-text h4 {
    font-size: 16px;
    color: #065f46;
    margin-bottom: 4px;
}
.payment-text p {
    font-size: 13px;
    color: #059669;
    margin: 0;
}

.btn-pay-premium {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 16px 28px;
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 700;
    font-size: 16px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
    box-shadow: 0 8px 32px rgba(16,185,129,0.35);
}
.btn-pay-premium:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(16,185,129,0.45);
}
.pay-text { position: relative; z-index: 2; }
.pay-arrow {
    position: relative;
    z-index: 2;
    transition: transform 0.3s;
}
.btn-pay-premium:hover .pay-arrow {
    transform: translateX(4px);
}
.pay-shine {
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}
.btn-pay-premium:hover .pay-shine {
    left: 100%;
}

/* ===== ACTION BUTTONS ===== */
.action-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
    opacity: 0;
    animation: fadeSlide 0.6s ease 1.5s forwards;
}
.btn-glow {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 20px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}
.btn-dashboard {
    background: linear-gradient(135deg, #1f2937, #0f172a);
    color: #fff;
    box-shadow: 0 4px 16px rgba(31,41,55,0.3);
}
.btn-dashboard:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(31,41,55,0.4);
}
.btn-browse {
    background: #fff;
    color: #4b5563;
    border: 2px solid #e5e7eb;
}
.btn-browse:hover {
    border-color: #6366f1;
    color: #6366f1;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(99,102,241,0.15);
}

/* ===== TRUST BADGES ===== */
.trust-badges {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
    opacity: 0;
    animation: fadeSlide 0.6s ease 1.7s forwards;
}
.badge-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
}
.badge-item svg {
    color: #10b981;
}
.badge-divider {
    width: 4px; height: 4px;
    background: #d1d5db;
    border-radius: 50%;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 480px) {
    .success-card-premium { padding: 32px 20px; border-radius: 20px; }
    .success-title { font-size: 24px; }
    .details-grid { grid-template-columns: 1fr; }
    .action-buttons { flex-direction: column; }
    .trust-badges { flex-wrap: wrap; gap: 12px; }
    .badge-divider { display: none; }
}
</style>

<script>
// Confetti Animation
const canvas = document.getElementById('confetti-canvas');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const particles = [];
const colors = ['#10b981', '#059669', '#34d399', '#667eea', '#764ba2', '#f59e0b', '#ef4444', '#3b82f6'];

class Particle {
    constructor() {
        this.x = Math.random() * canvas.width;
        this.y = -10;
        this.size = Math.random() * 8 + 4;
        this.speedY = Math.random() * 3 + 2;
        this.speedX = Math.random() * 2 - 1;
        this.color = colors[Math.floor(Math.random() * colors.length)];
        this.rotation = Math.random() * 360;
        this.rotationSpeed = Math.random() * 4 - 2;
        this.opacity = 1;
    }
    update() {
        this.y += this.speedY;
        this.x += this.speedX;
        this.rotation += this.rotationSpeed;
        this.opacity -= 0.003;
    }
    draw() {
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate((this.rotation * Math.PI) / 180);
        ctx.globalAlpha = this.opacity;
        ctx.fillStyle = this.color;
        ctx.fillRect(-this.size/2, -this.size/2, this.size, this.size);
        ctx.restore();
    }
}

function createConfetti() {
    for (let i = 0; i < 5; i++) {
        particles.push(new Particle());
    }
}

function animateConfetti() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (let i = particles.length - 1; i >= 0; i--) {
        particles[i].update();
        particles[i].draw();
        if (particles[i].y > canvas.height || particles[i].opacity <= 0) {
            particles.splice(i, 1);
        }
    }
    requestAnimationFrame(animateConfetti);
} 

// Start confetti burst
for (let i = 0; i < 80; i++) {
    setTimeout(createConfetti, i * 30);
}
animateConfetti();

// Burst on click
document.getElementById('successCard').addEventListener('click', () => {
    for (let i = 0; i < 30; i++) {
        particles.push(new Particle());
    }
});

// Resize handler
window.addEventListener('resize', () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/booking-success.blade.php ENDPATH**/ ?>