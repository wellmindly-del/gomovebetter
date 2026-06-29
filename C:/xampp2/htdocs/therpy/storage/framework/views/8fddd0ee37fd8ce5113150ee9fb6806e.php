<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful - Mindly Therapy Sessions</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { 
  box-sizing: border-box; 
  margin: 0;
  padding: 0;
}

body {
  font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
  background: linear-gradient(135deg, #1e5655 0%, #1a7a9f 50%, #44b9dd 100%);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
  position: relative;
  overflow-x: hidden;
}

/* Animated mesh background */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background: 
    radial-gradient(at 0% 0%, rgba(99,102,241,0.2) 0px, transparent 50%),
    radial-gradient(at 100% 0%, rgba(168,85,247,0.15) 0px, transparent 50%),
    radial-gradient(at 100% 100%, rgba(56,189,248,0.15) 0px, transparent 50%),
    radial-gradient(at 0% 100%, rgba(59,130,246,0.2) 0px, transparent 50%);
  pointer-events: none;
  z-index: 0;
}

/* Noise texture */
body::after {
  content: '';
  position: fixed;
  inset: 0;
  opacity: 0.025;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
  pointer-events: none;
  z-index: 0;
}

@keyframes float {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  33% { transform: translate(20px, -20px) rotate(2deg); }
  66% { transform: translate(-10px, 10px) rotate(-1deg); }
}

.floating-shape {
  position: fixed;
  border-radius: 50%;
  opacity: 0.06;
  pointer-events: none;
  filter: blur(60px);
  z-index: 0;
}

.shape-1 {
  width: 400px;
  height: 400px;
  background: linear-gradient(135deg, #818cf8, #c084fc);
  top: -5%;
  left: -5%;
  animation: float 18s ease-in-out infinite;
}

.shape-2 {
  width: 350px;
  height: 350px;
  background: linear-gradient(135deg, #38bdf8, #818cf8);
  bottom: -10%;
  right: -5%;
  animation: float 14s ease-in-out infinite reverse;
}

.shape-3 {
  width: 250px;
  height: 250px;
  background: linear-gradient(135deg, #a78bfa, #38bdf8);
  top: 40%;
  right: 10%;
  animation: float 20s ease-in-out infinite 2s;
}

.container {
  background: rgba(255, 255, 255, 0.97);
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 
    0 25px 80px rgba(0,0,0,0.35),
    0 0 0 1px rgba(255,255,255,0.1),
    inset 0 0 80px rgba(255,255,255,0.5);
  width: 100%;
  max-width: 650px;
  position: relative;
  z-index: 10;
  animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
  backdrop-filter: blur(20px);
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(50px) scale(0.98); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}

/* Success Header */
.success-header {
  background: linear-gradient(135deg, #10678d 0%, #109eda 50%, #0c5c76 100%);
  padding: 3rem 2rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.success-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
  pointer-events: none;
}

.success-header::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
}

.success-icon {
  width: 90px;
  height: 90px;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
  animation: pulse 2s ease-in-out infinite;
  backdrop-filter: blur(10px);
  border: 2px solid rgba(255,255,255,0.3);
  box-shadow: 0 8px 32px rgba(5,150,105,0.3);
}

@keyframes pulse {
  0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
  50% { transform: scale(1.05); box-shadow: 0 0 0 25px rgba(255,255,255,0); }
}

.success-icon svg {
  width: 50px;
  height: 50px;
  color: #fff;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
}

.success-header h1 {
  color: #fff;
  font-size: 1.8rem;
  font-weight: 800;
  margin-bottom: 0.5rem;
  letter-spacing: -0.02em;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.success-header p {
  color: rgba(255,255,255,0.9);
  font-size: 1rem;
  max-width: 400px;
  margin: 0 auto;
  line-height: 1.6;
  font-weight: 500;
}

/* Content Section */
.content {
  padding: 2.5rem;
}

.logo-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 2rem;
}

.logo-wrapper img {
  width: auto;
  height: 50px;
  border-radius: 12px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  transition: transform 0.3s ease;
}

.logo-wrapper img:hover {
  transform: scale(1.05);
}

/* Booking Confirmation Card */
.confirmation-card {
  background: linear-gradient(135deg, #0e7187 0%, #12cad1 50%, #0d8aa6 100%);
  border-radius: 20px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  color: #fff;
  position: relative;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(79,70,229,0.25);
  border: 1px solid rgba(255,255,255,0.2);
  transition: transform 0.3s ease;
}

.confirmation-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 50px rgba(79,70,229,0.35);
}

.confirmation-card::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
  pointer-events: none;
}

.confirmation-card h3 {
  font-size: 0.8rem;
  font-weight: 600;
  opacity: 0.85;
  margin-bottom: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.confirmation-card .booking-id {
  font-size: 1.1rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 10px;
  letter-spacing: -0.01em;
}

.confirmation-card .booking-id svg {
  width: 22px;
  height: 22px;
  flex-shrink: 0;
}

/* Therapist Info */
.therapist-info {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  border-radius: 20px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 18px;
  transition: all 0.3s ease;
}

.therapist-info:hover {
  border-color: #c7d2fe;
  box-shadow: 0 8px 24px rgba(99,102,241,0.1);
}

.therapist-avatar {
  width: 64px;
  height: 64px;
  background: linear-gradient(135deg, #1d7383 0%, #20b6b6 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 16px rgba(79,70,229,0.25);
  border: 3px solid #fff;
}

.therapist-avatar svg {
  width: 32px;
  height: 32px;
  color: #fff;
}

.therapist-details h4 {
  font-size: 1.05rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 4px;
}

.therapist-details p {
  font-size: 0.85rem;
  color: #64748b;
  margin: 0;
  font-weight: 500;
}

.therapist-details .specialization {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%);
  padding: 6px 14px;
  border-radius: 50px;
  font-size: 0.8rem;
  color: #1997be;
  font-weight: 600;
  margin-top: 8px;
  border: 1px solid #c7d2fe;
}

/* Details Section */
.details-section {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  border-radius: 20px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 4px 16px rgba(0,0,0,0.03);
}

.details-section h3 {
  font-size: 0.95rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1.25rem;
  display: flex;
  align-items: center;
  gap: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.details-section h3 svg {
  width: 22px;
  height: 22px;
  color: #178e9b;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.detail-item {
  background: #fff;
  border-radius: 14px;
  padding: 16px;
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.detail-item:hover {
  border-color: #818cf8;
  box-shadow: 0 8px 24px rgba(99,102,241,0.12);
  transform: translateY(-2px);
}

.detail-item.full-width {
  grid-column: span 2;
}

.detail-item .label {
  font-size: 0.7rem;
  color: #94a3b8;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 6px;
  font-weight: 700;
}

.detail-item .value {
  font-size: 0.9rem;
  font-weight: 700;
  color: #0f172a;
  display: flex;
  align-items: center;
  gap: 8px;
}

.detail-item .value svg {
  width: 18px;
  height: 18px;
  color: #108997;
  flex-shrink: 0;
}

/* Payment Badge */
.payment-badge {
  background: linear-gradient(135deg, #067e78 0%, #0d6176 100%) !important;
  color: #fff;
  padding: 20px;
  border-radius: 14px;
  text-align: center;
  grid-column: span 2;
  box-shadow: 0 8px 24px rgba(5,150,105,0.25);
  border: 1px solid rgba(255,255,255,0.2) !important;
}

.payment-badge .label {
  font-size: 0.8rem;
  opacity: 0.9;
  margin-bottom: 6px;
  color: rgba(255,255,255,0.9) !important;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.payment-badge .amount {
  font-size: 2rem;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
}

/* What's Next Section */
.whats-next {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  border-radius: 20px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 4px 16px rgba(0,0,0,0.03);
}

.whats-next h3 {
  font-size: 0.95rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1.25rem;
  display: flex;
  align-items: center;
  gap: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.whats-next h3 svg {
  width: 22px;
  height: 22px;
  color: #116b89;
}

.next-steps {
  list-style: none;
}

.next-steps li {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 14px 0;
  color: #475569;
  font-size: 0.9rem;
  border-bottom: 1px solid #e2e8f0;
  transition: all 0.2s ease;
}

.next-steps li:hover {
  background: rgba(255,255,255,0.5);
  margin: 0 -12px;
  padding-left: 12px;
  padding-right: 12px;
  border-radius: 10px;
}

.next-steps li:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.step-number {
  width: 32px;
  height: 32px;
  background: linear-gradient(135deg, #126183 0%, #179fcc 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: #fff;
  font-size: 0.85rem;
  font-weight: 700;
  box-shadow: 0 4px 12px rgba(79,70,229,0.25);
}

.step-content strong {
  color: #0f172a;
  display: block;
  margin-bottom: 3px;
  font-weight: 700;
  font-size: 0.95rem;
}

.step-content {
  line-height: 1.5;
  color: #64748b;
  font-weight: 500;
}

/* Action Buttons */
.action-buttons {
  display: flex;
  gap: 12px;
  margin-bottom: 1.5rem;
}

.btn {
  flex: 1;
  padding: 16px 24px;
  border-radius: 16px;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  text-decoration: none;
  border: none;
  letter-spacing: 0.3px;
}

.btn svg {
  width: 20px;
  height: 20px;
}

.btn-primary {
  background: linear-gradient(135deg, #157e95 0%, #0b8981 50%, #2a99df 100%);
  color: white;
  box-shadow: 0 8px 30px rgba(79,70,229,0.4);
  position: relative;
  overflow: hidden;
}

.btn-primary::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 48px rgba(79,70,229,0.5);
}

.btn-primary:hover::before {
  left: 100%;
}

.btn-primary:active {
  transform: translateY(-1px);
}

.btn-secondary {
  background: #fff;
  color: #237683;
  border: 2px solid #e0e7ff;
  box-shadow: 0 4px 16px rgba(0,0,0,0.04);
}

.btn-secondary:hover {
  background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
  border-color: #c4b5fd;
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(99,102,241,0.15);
}

/* Support Section */
.support-section {
  text-align: center;
  padding-top: 1.5rem;
  border-top: 1px solid #e2e8f0;
}

.support-section p {
  font-size: 0.9rem;
  color: #64748b;
  margin-bottom: 14px;
  font-weight: 500;
}

.support-links {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 24px;
}

.support-links a {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #19759d;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 600;
  transition: all 0.3s ease;
  padding: 8px 16px;
  border-radius: 10px;
}

.support-links a:hover {
  color: #7c3aed;
  background: #f5f3ff;
  transform: translateY(-2px);
}

.support-links a svg {
  width: 18px;
  height: 18px;
}

/* Trust Indicators */
.trust-indicators {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 28px;
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid #e2e8f0;
}

.trust-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
  color: #64748b;
  font-weight: 600;
}

.trust-item svg {
  width: 18px;
  height: 18px;
  color: #10b981;
}

/* Confetti Animation */
.confetti {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 1000;
  overflow: hidden;
}

.confetti-piece {
  position: absolute;
  width: 10px;
  height: 10px;
  background: #4f46e5;
  animation: confetti-fall 3.5s ease-out forwards;
  border-radius: 2px;
}

.confetti-piece:nth-child(2n) { background: #10b981; border-radius: 50%; }
.confetti-piece:nth-child(3n) { background: #f59e0b; width: 8px; height: 8px; }
.confetti-piece:nth-child(4n) { background: #ef4444; width: 12px; height: 6px; border-radius: 0; }
.confetti-piece:nth-child(5n) { background: #a855f7; width: 6px; height: 12px; }
.confetti-piece:nth-child(6n) { background: #38bdf8; border-radius: 50%; }

@keyframes confetti-fall {
  0% {
    opacity: 1;
    transform: translateY(-100px) rotate(0deg) scale(1);
  }
  50% {
    opacity: 1;
    transform: translateY(50vh) rotate(360deg) scale(1.2);
  }
  100% {
    opacity: 0;
    transform: translateY(110vh) rotate(720deg) scale(0.5);
  }
}

/* Responsive */
@media (max-width: 600px) {
  body { padding: 20px; align-items: flex-start; }
  
  .container { 
    border-radius: 24px; 
    box-shadow: 0 16px 48px rgba(0,0,0,0.3);
  }
  
  .success-header { padding: 2.5rem 1.5rem; }
  .success-header h1 { font-size: 1.5rem; }
  .success-icon { width: 76px; height: 76px; }
  .success-icon svg { width: 40px; height: 40px; }
  
  .content { padding: 1.5rem; }
  
  .detail-grid { grid-template-columns: 1fr; }
  .detail-item.full-width { grid-column: span 1; }
  .payment-badge { grid-column: span 1; }
  .payment-badge .amount { font-size: 1.6rem; }
  
  .action-buttons { flex-direction: column; }
  .btn { padding: 14px 20px; }
  
  .therapist-info { flex-direction: column; text-align: center; }
  
  .support-links { flex-direction: column; gap: 10px; }
  
  .trust-indicators { flex-direction: column; gap: 12px; }
  
  .floating-shape { display: none; }
  
  .next-steps li:hover {
    margin: 0;
    padding-left: 0;
    padding-right: 0;
  }
}
</style>
</head>
<body>

<!-- Floating Shapes -->
<div class="floating-shape shape-1"></div>
<div class="floating-shape shape-2"></div>
<div class="floating-shape shape-3"></div>

<!-- Confetti Container -->
<div class="confetti" id="confetti"></div>

<div class="container">
  <!-- Success Header -->
  <div class="success-header">
    <div class="success-icon">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
      </svg>
    </div>
    <h1>Payment Successful!</h1>
    <p>Your therapy session has been confirmed.<br>A confirmation email has been sent to your inbox.</p>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Logo -->
    <!-- <div class="logo-wrapper">
      <img src="<?php echo e(url('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png')); ?>" alt="Mindly Logo">
    </div> -->

    <!-- Booking Confirmation -->
    <div class="confirmation-card">
      <h3>Booking Confirmation</h3>
      <div class="booking-id">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Payment ID: <?php echo e($stripeTransaction->stripe_id ?? $payment->payment_id ?? $payment->order_id ?? 'N/A'); ?>

      </div>
    </div>

    <!-- Therapist Info -->
    <div class="therapist-info">
      <div class="therapist-avatar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
      </div>
      <div class="therapist-details">
        <h4>Dr. <?php echo e($therapist['first_name']??''); ?> <?php echo e($therapist['middle_name']??''); ?> <?php echo e($therapist['last_name']??''); ?></h4>
        <p>Your Therapist</p>
        <span class="specialization">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
          <?php echo e($therapist['specialization'] ?? 'Licensed Therapist'); ?>

        </span>
      </div>
    </div>

    <!-- Session Details -->
    <?php $timedata = parseTimeSlots($booking->meeting_slot); ?>
    <?php
      $currency = $booking->currency ?? 'INR';
      $currencySymbol = get_currency_symbole($currency);

         $original   = $booking->price;
      $discount   = $booking->discount_percentage ?? 0; 
      $finalPrice = ($original > 0 && $discount > 0)
          ? ($original - ($original * $discount / 100)) : $original;


    ?>





    <div class="details-section">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Session Details
      </h3>
      
      <div class="detail-grid">
        <div class="detail-item">
          <div class="label">Your Name</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <?php echo e($userdata['full_name'] ?? 'Guest'); ?>

          </div>
        </div>

        <div class="detail-item">
          <div class="label">Email</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <?php echo e($userdata['email'] ?? '-'); ?>

          </div>
        </div>
        
        <div class="detail-item">
          <div class="label">Session Date</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?>

          </div>
        </div>
        
        <div class="detail-item">
          <div class="label">Duration</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?php echo e($timedata['total_time']); ?> minutes
          </div>
        </div>
        
        <div class="detail-item full-width"> 
          <div class="label">Time Slot</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?php echo e($timedata['start_time']); ?> - <?php echo e($timedata['end_time']); ?>

          </div>
        </div>
         
        <div class="payment-badge">
          <div class="label">Amount Paid</div>
          <div class="amount"><?php echo e($currency); ?> <?php echo e($original); ?></div>
        </div>
      </div>
    </div>

    <!-- What's Next -->
    <div class="whats-next">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
        </svg>
        What's Next?
      </h3>
      <ul class="next-steps">
        <li>
          <span class="step-number">1</span>
          <div class="step-content">
            <strong>Check Your Email</strong>
            You'll receive a confirmation email with session details and joining link.
          </div>
        </li>
        <li>
          <span class="step-number">2</span>
          <div class="step-content">
            <strong>Prepare for Your Session</strong>
            Find a quiet, private space where you feel comfortable talking.
          </div>
        </li>
        <li>
          <span class="step-number">3</span>
          <div class="step-content">
            <strong>Join on Time</strong>
            Click the meeting link 5 minutes before your scheduled session.
          </div>
        </li>
      </ul>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
      <a href="<?php echo e(route('home')); ?>" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Go to Home
      </a>
      <a href="<?php echo e(route('my.bookings')); ?>" class="btn btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        My Bookings
      </a>
    </div>

    <!-- Support Section -->
    <div class="support-section">
      <p>Need help or have questions?</p>
      <div class="support-links">
        <a href="mailto:support@mindly.in">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          support@mindly.in
        </a>
        <a href="tel:+919876543210">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
          </svg>
          +91 98765 43210
        </a>
      </div>
    </div>

    <!-- Trust Indicators -->
    <div class="trust-indicators">
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        Secure & Confidential
      </div>
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        100% Safe
      </div>
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Session Confirmed
      </div>
    </div>
  </div>
</div>

<script>
// Confetti Animation on Page Load
document.addEventListener('DOMContentLoaded', function() {
  const confettiContainer = document.getElementById('confetti');
  const colors = ['#4f46e5', '#7c3aed', '#10b981', '#f59e0b', '#ef4444', '#38bdf8', '#a855f7'];
  
  for (let i = 0; i < 60; i++) {
    const confetti = document.createElement('div');
    confetti.className = 'confetti-piece';
    confetti.style.left = Math.random() * 100 + '%';
    confetti.style.animationDelay = Math.random() * 2.5 + 's';
    confetti.style.animationDuration = (Math.random() * 2 + 2.5) + 's';
    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
    confetti.style.width = (Math.random() * 10 + 5) + 'px';
    confetti.style.height = (Math.random() * 10 + 5) + 'px';
    confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
    confettiContainer.appendChild(confetti);
  }

  // Remove confetti after animation
  setTimeout(() => {
    confettiContainer.innerHTML = '';
  }, 6000);
});
</script>

</body>
</html><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/payments/sucess_payment.blade.php ENDPATH**/ ?>