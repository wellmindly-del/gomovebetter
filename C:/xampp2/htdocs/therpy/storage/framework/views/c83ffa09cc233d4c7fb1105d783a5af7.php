<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mindly Therapy Sessions - Payment</title>


<?php if(env('FREEPAY') != 1): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php endif; ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  
  body {
    font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    background: linear-gradient(135deg, #2c6429 0%, #1a7a9f 50%, #44b9dd 100%);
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
      radial-gradient(at 0% 0%, rgba(99,102,241,0.25) 0px, transparent 50%),
      radial-gradient(at 100% 0%, rgba(168,85,247,0.2) 0px, transparent 50%),
      radial-gradient(at 100% 100%, rgba(236,72,153,0.15) 0px, transparent 50%),
      radial-gradient(at 0% 100%, rgba(59,130,246,0.2) 0px, transparent 50%);
    pointer-events: none;
    z-index: 0;
  }
  
  /* Noise texture overlay */
  body::after {
    content: '';
    position: fixed;
    inset: 0;
    opacity: 0.03;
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
    opacity: 0.08; 
    pointer-events: none;
    filter: blur(40px);
    z-index: 0;
  }
  .shape-1 { 
    width: 400px; height: 400px; 
    background: linear-gradient(135deg, #818cf8, #c084fc); 
    top: -5%; left: -5%; 
    animation: float 18s ease-in-out infinite; 
  }
  .shape-2 { 
    width: 350px; height: 350px; 
    background: linear-gradient(135deg, #f472b6, #818cf8); 
    bottom: -10%; right: -5%; 
    animation: float 14s ease-in-out infinite reverse; 
  }
  .shape-3 { 
    width: 250px; height: 250px; 
    background: linear-gradient(135deg, #60a5fa, #a78bfa); 
    top: 40%; right: 10%; 
    animation: float 20s ease-in-out infinite 2s; 
  }

  .container {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 
      0 25px 80px rgba(0,0,0,0.35),
      0 0 0 1px rgba(255,255,255,0.1),
      inset 0 0 80px rgba(255,255,255,0.5);
    width: 100%; max-width: 1100px;
    position: relative; z-index: 10;
    animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    backdrop-filter: blur(20px);
  }
  
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(50px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }

  /* ── LEFT PANEL ── */
  .info {
    background: linear-gradient(180deg, rgba(248,250,252,0.9) 0%, rgba(241,245,249,0.8) 100%);
    padding: 2.5rem; 
    position: relative; 
    overflow: hidden;
    border-right: 1px solid rgba(226, 232, 240, 0.6);
  }
  
  .info::before {
    content: ''; 
    position: absolute; 
    top: -50px; 
    right: -50px;
    width: 200px; 
    height: 200px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12) 0%, rgba(168,85,247,0.08) 100%);
    border-radius: 50%;
    filter: blur(60px);
    pointer-events: none;
  }
  
  .logo-wrapper { 
    display: flex; 
    align-items: center; 
    gap: 14px; 
    margin-bottom: 2rem; 
    position: relative; 
    z-index: 1; 
    justify-content: center; 
  }
  .logo-wrapper img { 
    width: auto; 
    height: 56px; 
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(99,102,241,0.2);
    transition: transform 0.3s ease;
  }
  .logo-wrapper img:hover {
    transform: scale(1.05);
  }
  
  .info h2 { 
    font-size: 1.6rem; 
    font-weight: 800; 
    color: #0f172a; 
    margin-bottom: 0.75rem; 
    line-height: 1.3;
    letter-spacing: -0.02em;
  }
  .info > p { 
    color: #475569; 
    line-height: 1.7; 
    margin-bottom: 1.75rem; 
    font-size: 0.95rem; 
    font-weight: 400;
  }

  .therapist-card {
    background: linear-gradient(135deg, #1e5655 0%, #1a7a9f 50%, #44b9dd 100%);
    border-radius: 20px; 
    padding: 1.5rem; 
    margin-bottom: 1.75rem; 
    color: #fff;
    position: relative; 
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(79,70,229,0.3);
    border: 1px solid rgba(255,255,255,0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .therapist-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 50px rgba(79,70,229,0.4);
  }
  .therapist-card::before { 
    content: ''; 
    position: absolute; 
    top: -50%; 
    right: -50%; 
    width: 100%; 
    height: 100%; 
    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); 
    pointer-events: none; 
  }
  .therapist-card h4 { 
    font-size: 0.8rem; 
    font-weight: 600; 
    opacity: 0.85; 
    margin-bottom: 0.5rem; 
    text-transform: uppercase; 
    letter-spacing: 1px; 
  }
  .therapist-card .therapist-name { 
    font-size: 1.3rem; 
    font-weight: 800; 
    margin-bottom: 0.75rem;
    letter-spacing: -0.01em;
  }
  .therapist-card .specialization { 
    display: inline-flex; 
    align-items: center; 
    gap: 8px; 
    background: rgba(255,255,255,0.2); 
    padding: 8px 16px; 
    border-radius: 50px; 
    font-size: 0.85rem; 
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.15);
    font-weight: 500;
  }

  .features-list { 
    list-style: none; 
    margin-bottom: 1.75rem; 
  }
  .features-list li { 
    display: flex; 
    align-items: center; 
    gap: 14px; 
    padding: 12px 0; 
    color: #334155; 
    font-size: 0.9rem; 
    border-bottom: 1px solid rgba(226, 232, 240, 0.6);
    transition: transform 0.2s ease;
  }
  .features-list li:hover {
    transform: translateX(4px);
  }
  .features-list li:last-child { 
    border-bottom: none; 
  }
  .features-list li .icon { 
    width: 32px; 
    height: 32px; 
    background: linear-gradient(135deg, #ca285e 0%, #d2255f 100%); 
    border-radius: 10px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(16,185,129,0.25);
  }
  .features-list li .icon svg { 
    width: 16px; 
    height: 16px; 
    color: #fff; 
  }

  .booking-details { 
    background: rgba(255, 255, 255, 0.7); 
    border-radius: 20px; 
    padding: 1.5rem; 
    margin-bottom: 1.75rem; 
    border: 1px solid rgba(226, 232, 240, 0.8);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
  }
  .booking-details h3 { 
    font-size: 1rem; 
    font-weight: 700; 
    color: #0f172a; 
    margin-bottom: 1.25rem; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
  }
  .booking-details h3 svg { 
    width: 22px; 
    height: 22px; 
    color: #4f46e5; 
  }
  .detail-grid { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 12px; 
  }
  .detail-item { 
    background: #fff; 
    border-radius: 14px; 
    padding: 14px; 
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
    letter-spacing: 0.8px; 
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
    width: 16px; 
    height: 16px; 
    color: #4f46e5; 
  }
  .price-badge { 
    background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important; 
    color: #fff; 
    padding: 18px; 
    border-radius: 14px; 
    text-align: center;
    box-shadow: 0 8px 24px rgba(5,150,105,0.25);
    border: 1px solid rgba(255,255,255,0.2) !important;
  }
  .price-badge .label { 
    font-size: 0.8rem; 
    opacity: 0.9; 
    margin-bottom: 6px;
    color: rgba(255,255,255,0.9) !important;
  }
  .price-badge .amount { 
    font-size: 1.8rem; 
    font-weight: 800; 
    letter-spacing: -0.02em;
  }

  .social-links { 
    display: flex; 
    align-items: center; 
    gap: 14px; 
    padding-top: 1.25rem; 
    border-top: 1px solid rgba(226, 232, 240, 0.6); 
  }
  .social-links span { 
    font-size: 0.85rem; 
    color: #64748b; 
    font-weight: 500;
  }
  .social-links a { 
    width: 38px; 
    height: 38px; 
    background: #f1f5f9; 
    border-radius: 10px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    color: #64748b; 
    text-decoration: none; 
    transition: all 0.3s ease;
    border: 1px solid transparent;
  }
  .social-links a:hover { 
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); 
    color: #fff; 
    transform: translateY(-3px) scale(1.1);
    box-shadow: 0 8px 20px rgba(79,70,229,0.3);
    border-color: rgba(255,255,255,0.2);
  }
  .social-links a svg { 
    width: 18px; 
    height: 18px; 
  }

  /* ── RIGHT PANEL ── */
  .payment { 
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); 
    padding: 2.5rem; 
    position: relative; 
  }
  
  .payment-header { 
    margin-bottom: 1.75rem; 
  }
  .payment-header h3 { 
    font-size: 1.4rem; 
    font-weight: 800; 
    color: #0f172a; 
    margin-bottom: 0.5rem; 
    display: flex; 
    align-items: center; 
    gap: 12px; 
    letter-spacing: -0.02em;
  }
  .payment-header h3 svg { 
    width: 28px; 
    height: 28px; 
    color: #4f46e5; 
  }
  .payment-header p { 
    color: #64748b; 
    font-size: 0.9rem; 
    font-weight: 400;
  }

  .security-badge { 
    display: inline-flex; 
    align-items: center; 
    gap: 10px; 
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); 
    color: #059669; 
    padding: 10px 16px; 
    border-radius: 12px; 
    font-size: 0.8rem; 
    font-weight: 700; 
    margin-bottom: 1.5rem;
    border: 1px solid #a7f3d0;
    box-shadow: 0 2px 8px rgba(16,185,129,0.08);
  }
  .security-badge svg { 
    width: 18px; 
    height: 18px; 
  }

  .form-group { 
    margin-bottom: 1.25rem; 
  }
  .form-group label { 
    font-weight: 700; 
    display: block; 
    margin-bottom: 0.5rem; 
    color: #334155; 
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .form-group label .required { 
    color: #ef4444; 
    margin-left: 3px; 
  }
  .input-wrapper { 
    position: relative; 
  }
  .input-wrapper svg { 
    position: absolute; 
    left: 14px; 
    top: 50%; 
    transform: translateY(-50%); 
    width: 20px; 
    height: 20px; 
    color: #94a3b8; 
    pointer-events: none; 
    transition: color 0.2s ease; 
    z-index: 2;
  }
  .form-group input { 
    width: 100%; 
    padding: 14px 14px 14px 48px; 
    border: 2px solid #e2e8f0; 
    border-radius: 14px; 
    font-size: 0.95rem; 
    color: #0f172a; 
    background: #fff; 
    transition: all 0.3s ease;
    font-family: "Inter", sans-serif;
    font-weight: 500;
  }
  .form-group input:focus { 
    border-color: #818cf8; 
    outline: none; 
    box-shadow: 0 0 0 4px rgba(99,102,241,0.12); 
    background: #fff;
  }
  .form-group input:focus + svg,
  .input-wrapper:focus-within svg {
    color: #4f46e5;
  }
  .form-group input:disabled { 
    background: #f8fafc; 
    color: #64748b; 
    cursor: not-allowed;
    border-color: #e2e8f0;
  }
  .form-group input::placeholder { 
    color: #94a3b8;
    font-weight: 400;
  }
  .form-row { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 1rem; 
  }

  /* ── Razorpay Card Fields ── */
  .rzp-card-wrapper { 
    margin-bottom: 1.25rem; 
  }
  .rzp-card-wrapper label { 
    font-weight: 700; 
    display: block; 
    margin-bottom: 0.5rem; 
    color: #334155; 
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .rzp-card-wrapper label .required { 
    color: #ef4444; 
    margin-left: 3px; 
  }
  .rzp-card-box {
    padding: 16px 18px;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
  }
  .rzp-card-box:focus-within {
    border-color: #818cf8;
    box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
  }
  .rzp-card-row { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 14px; 
    margin-top: 14px; 
  }
  .rzp-card-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 0.95rem;
    color: #0f172a;
    background: transparent;
    font-family: "Inter", sans-serif;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 0;
  }
  .rzp-card-box input::placeholder { 
    color: #94a3b8;
    font-weight: 400;
    letter-spacing: normal;
  }
  .rzp-card-label { 
    font-size: 0.7rem; 
    color: #94a3b8; 
    text-transform: uppercase; 
    letter-spacing: 1px; 
    margin-bottom: 6px;
    font-weight: 700;
  }
  .rzp-divider { 
    border: none; 
    border-top: 1px solid #f1f5f9; 
    margin: 12px 0; 
  }

  /* Dev Mode Banner */
  .dev-mode-banner { 
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); 
    border: 2px solid #f59e0b; 
    border-radius: 14px; 
    padding: 14px 18px; 
    margin-bottom: 1.5rem; 
    display: flex; 
    align-items: center; 
    gap: 12px; 
    font-size: 0.85rem; 
    font-weight: 700; 
    color: #92400e;
    box-shadow: 0 4px 12px rgba(245,158,11,0.15);
  }
  .dev-mode-banner svg { 
    width: 22px; 
    height: 22px; 
    flex-shrink: 0; 
    color: #f59e0b; 
  }

  /* Payment Summary */
  .payment-summary { 
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); 
    border-radius: 20px; 
    padding: 1.5rem; 
    margin: 1.5rem 0; 
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
  }
  .payment-summary h4 { 
    font-size: 0.8rem; 
    font-weight: 800; 
    color: #64748b; 
    margin-bottom: 1.25rem; 
    text-transform: uppercase; 
    letter-spacing: 1.5px;
  }
  .summary-row { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    padding: 12px 0; 
    border-bottom: 1px dashed #e2e8f0; 
  }
  .summary-row:last-child { 
    border-bottom: none; 
    padding-top: 14px; 
    margin-top: 8px; 
    border-top: 2px solid #e2e8f0; 
    border-bottom: none;
  }
  .summary-row .label { 
    color: #475569; 
    font-size: 0.9rem;
    font-weight: 500;
  }
  .summary-row .value { 
    font-weight: 700; 
    color: #0f172a;
    font-size: 0.95rem;
  }
  .summary-row.total .label { 
    font-weight: 800; 
    color: #0f172a; 
    font-size: 1rem; 
  }
  .summary-row.total .value { 
    font-size: 1.6rem; 
    font-weight: 800; 
    background: linear-gradient(135deg, #0f3e52 0%, #11858b 100%); 
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
    background-clip: text;
    letter-spacing: -0.02em;
  }
  .discount-badge { 
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); 
    color: #b45309; 
    padding: 4px 10px; 
    border-radius: 6px; 
    font-size: 0.75rem; 
    font-weight: 800; 
    margin-left: 8px;
    border: 1px solid #f59e0b;
  }

  /* Pay Button */
  .pay-btn {
    width: 100%;
    background: linear-gradient(135deg, #1e5655 0%, #1a7a9f 50%, #44b9dd 100%);
    color: white; 
    border: none; 
    border-radius: 16px;
    padding: 18px 24px; 
    font-size: 1.05rem; 
    font-weight: 700;
    cursor: pointer; 
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 12px;
    position: relative; 
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(79,70,229,0.4);
    letter-spacing: 0.3px;
  }
  .pay-btn::before { 
    content: ''; 
    position: absolute; 
    top: 0; 
    left: -100%; 
    width: 100%; 
    height: 100%; 
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent); 
    transition: left 0.6s ease; 
  }
  .pay-btn:hover { 
    transform: translateY(-3px); 
    box-shadow: 0 16px 48px rgba(79,70,229,0.5); 
  }
  .pay-btn:hover::before { 
    left: 100%; 
  }
  .pay-btn:active { 
    transform: translateY(-1px); 
  }
  .pay-btn svg { 
    width: 22px; 
    height: 22px; 
  }
  .pay-btn:disabled { 
    opacity: 0.7; 
    cursor: not-allowed; 
    transform: none !important;
    box-shadow: 0 4px 16px rgba(79,70,229,0.2);
  }

  .payment-methods { 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 16px; 
    margin-top: 1.5rem; 
    padding-top: 1.5rem; 
    border-top: 1px solid #e2e8f0; 
  }
  .payment-methods span { 
    font-size: 0.75rem; 
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  .payment-methods .methods { 
    display: flex; 
    gap: 8px; 
  }
  .payment-methods .method-icon { 
    width: 42px; 
    height: 28px; 
    background: #fff; 
    border: 1.5px solid #e2e8f0; 
    border-radius: 6px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 0.65rem; 
    font-weight: 800; 
    color: #64748b;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    transition: all 0.2s ease;
  }
  .payment-methods .method-icon:hover {
    border-color: #818cf8;
    transform: translateY(-2px);
  }

  .trust-indicators { 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 24px; 
    margin-top: 1.25rem; 
  }
  .trust-item { 
    display: flex; 
    align-items: center; 
    gap: 8px; 
    font-size: 0.8rem; 
    color: #64748b;
    font-weight: 600;
  }
  .trust-item svg { 
    width: 16px; 
    height: 16px; 
    color: #10b981; 
  }

  .text-light { 
    color: white !important; 
  }

  @keyframes spin { 
    from { transform: rotate(0deg); } 
    to { transform: rotate(360deg); } 
  }

  /* Responsive */
  @media (max-width: 900px) {
    body { 
      padding: 20px; 
      align-items: flex-start; 
    }
    .container { 
      grid-template-columns: 1fr; 
      max-width: 500px; 
      border-radius: 24px;
    }
    .info { 
      border-bottom: 1px solid #e2e8f0; 
      border-right: none;
      padding: 2rem;
    }
    .payment {
      padding: 2rem;
    }
    .detail-grid, .rzp-card-row { 
      grid-template-columns: 1fr; 
    }
    .detail-item.full-width { 
      grid-column: span 1; 
    }
    .form-row { 
      grid-template-columns: 1fr; 
    }
    .floating-shape { 
      display: none; 
    }
    .trust-indicators {
      gap: 16px;
      flex-wrap: wrap;
    }
  }
  
  @media (max-width: 480px) {
    .info, .payment { 
      padding: 1.5rem; 
    }
    .info h2 { 
      font-size: 1.3rem; 
    }
    .payment-header h3 { 
      font-size: 1.15rem; 
    }
    .pay-btn { 
      padding: 16px; 
      font-size: 0.95rem; 
    }
    .payment-methods { 
      flex-direction: column; 
      gap: 10px; 
    }
    .trust-indicators { 
      flex-direction: column; 
      gap: 10px; 
      align-items: flex-start;
    }
    .therapist-card {
      padding: 1.25rem;
    }
    .therapist-card .therapist-name {
      font-size: 1.1rem;
    }
  }
</style>
</head>
<body>

<div class="floating-shape shape-1"></div>
<div class="floating-shape shape-2"></div>
<div class="floating-shape shape-3"></div>

<div class="container">

  
  <div class="info">
                <div class="logo-wrapper text-center">
               <?php $logo = get_setting('site_logo'); ?>
          <?php if($logo && file_exists(public_path('assets/img/'.$logo))): ?>
              <img src="<?php echo e(asset('public/assets/img/'.$logo)); ?>" alt="Logo" height="40" style="object-fit: contain;">
          <?php else: ?>
              <span style="font-weight: 700; font-size: 20px;"><?php echo e(get_setting('site_title', 'Your Brand')); ?></span>
          <?php endif; ?>
</div>

    <!-- <div class="logo-wrapper text-center">
      <img src="<?php echo e(url('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png')); ?>" alt="Mindly Logo">
    </div> -->

    <h2>Your Journey to Better Mental Health Starts Here</h2>
    <p>Take a meaningful step toward wellness. Our licensed therapists provide personalized online sessions designed around your unique needs.</p>

    <div class="therapist-card">
      <h4>Your Therapist</h4>
      <div class="therapist-name">Dr. <?php echo e($therapist['first_name']??''); ?> <?php echo e($therapist['middle_name']??''); ?> <?php echo e($therapist['last_name']??''); ?></div>
      <div class="specialization">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <?php echo e($therapist['specialization'] ?? 'Licensed Therapist'); ?>

      </div>
    </div>

    <ul class="features-list">
      <li><span class="icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span>Licensed & Certified Professional</li>
      <li><span class="icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span>Confidential & Secure Environment</li>
      <li><span class="icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span>Empathetic & Supportive Approach</li>
    </ul>

    <?php
      $timedata   = parseTimeSlots($booking->meeting_slot);
      $original   = $booking->price;
      $discount   = $booking->discount_percentage ?? 0;
      $currency   = $booking->currency ?? 'INR';
      $finalPrice = ($original > 0 && $discount > 0)
          ? ($original - ($original * $discount / 100)) : $original;
    ?>

    <div class="booking-details">
      <h3><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Session Details</h3>
      <div class="detail-grid">
        <div class="detail-item">
          <div class="label">Date</div>
          <div class="value"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><?php echo e($booking->meeting_date); ?></div>
        </div>
        <div class="detail-item">
          <div class="label">Duration</div>
          <div class="value"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><?php echo e($timedata['total_time']); ?> min</div>
        </div>
        <div class="detail-item full-width">
          <div class="label">Time Slot</div>
          <div class="value"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><?php echo e($timedata['start_time']); ?> - <?php echo e($timedata['end_time']); ?></div>
        </div>
        <div class="detail-item full-width price-badge">
          <div class="label text-light">Total Amount</div>
          <div class="amount"><?php echo e($currency); ?> <?php echo e(number_format($finalPrice, 2)); ?></div>
        </div>
      </div>
    </div>

    <div class="social-links">
      <span>Follow us:</span>
      <a href="#" title="Instagram"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
      <a href="#" title="Facebook"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
      <a href="#" title="LinkedIn"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
    </div>
  </div>

  
  <div class="payment">
    <div class="payment-header">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        Secure Payment
      </h3>
      <p>Complete your booking by entering your details below</p>
    </div>

    <div class="security-badge">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
      256-bit SSL Encrypted · Powered by Razorpay
    </div>

    
    <?php if($freepay == 1): ?>
    <div class="dev-mode-banner">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
      🧪 Dev Mode Active — No real payment will be charged
    </div>
    <?php endif; ?>

    <div id="payment-error" style="display:none;background:#fee2e2;color:#991b1b;padding:14px;border-radius:10px;margin-bottom:16px;font-size:14px;font-weight:500;"></div>

    
    <div class="form-group">
      <label>Full Name <span class="required">*</span></label>
      <div class="input-wrapper">
        <input type="text" id="rzp-name" placeholder="Enter your full name" value="<?php echo e($userdata['full_name']??''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      </div>
    </div>

    
    <div class="form-row">
      <div class="form-group">
        <label>Email Address <span class="required">*</span></label>
        <div class="input-wrapper">
          <input type="email" id="rzp-email" placeholder="your@email.com" value="<?php echo e($userdata['email']??''); ?>">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
      </div>
      <div class="form-group">
        <label>Phone Number <span class="required">*</span></label>
        <div class="input-wrapper">
          <input type="tel" id="rzp-phone" placeholder="+91 98765 43210" value="<?php echo e($userdata['phone_number']??''); ?>">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        </div>
      </div>
    </div>

    
    <div class="form-group">
      <label>Session Date</label>
      <div class="input-wrapper">
        <input type="text" value="<?php echo e($booking->meeting_date); ?>" disabled>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
      </div>
    </div>

    
    <div class="form-group">
      <label>Notes (Optional)</label>
      <div class="input-wrapper">
        <input type="text" id="rzp-notes" placeholder="Any special requests or concerns" value="<?php echo e($booking->notes??''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
      </div>
    </div>

    
    <?php if($freepay != 1): ?>
    <div class="rzp-card-wrapper">
      <label>Card Details <span class="required">*</span></label>
      <div class="rzp-card-box">
        <div class="rzp-card-label">Card Number</div>
        <input type="text" id="rzp-card-number" placeholder="1234 5678 9012 3456" maxlength="19" autocomplete="cc-number">
        <hr class="rzp-divider">
        <div class="rzp-card-row">
          <div>
            <div class="rzp-card-label">Expiry Date</div>
            <input type="text" id="rzp-card-expiry" placeholder="MM / YY" maxlength="7" autocomplete="cc-exp">
          </div>
          <div>
            <div class="rzp-card-label">CVV</div>
            <input type="password" id="rzp-card-cvv" placeholder="•••" maxlength="4" autocomplete="cc-csc">
          </div>
        </div>
      </div>
      <div id="card-errors" style="color:#ef4444;font-size:0.85rem;margin-top:8px;min-height:20px;"></div>
    </div>
    <?php endif; ?>

    
    <div class="payment-summary">
      <h4>Payment Summary</h4>
      <div class="summary-row">
        <span class="label">Session Fee</span>
        <span class="value"><?php echo e($currency); ?> <?php echo e(number_format($original, 2)); ?></span>
      </div>
      <?php if($discount > 0): ?>
      <div class="summary-row">
        <span class="label">Discount <span class="discount-badge"><?php echo e($discount); ?>% OFF</span></span>
        <span class="value" style="color:#10b981;">- <?php echo e($currency); ?> <?php echo e(number_format($original * $discount / 100, 2)); ?></span>
      </div>
      <?php endif; ?>
      <div class="summary-row total">
        <span class="label">Total Amount</span>
        <span class="value"><?php echo e($currency); ?> <?php echo e(number_format($finalPrice, 2)); ?></span>
      </div>
    </div>

    
    <button class="pay-btn" id="pay-btn" onclick="initiatePayment()">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
      <?php if($freepay == 1): ?>
        🧪 Simulate Payment (Dev Mode)
      <?php else: ?>
        Pay <?php echo e($currency); ?> <?php echo e(number_format($finalPrice, 2)); ?> Securely
      <?php endif; ?>
    </button>

    <div class="payment-methods">
      <span>Accepted:</span>
      <div class="methods">
        <div class="method-icon">VISA</div>
        <div class="method-icon">MC</div>
        <div class="method-icon">UPI</div>
        <div class="method-icon">NB</div>
      </div>
    </div>

    <div class="trust-indicators">
      <div class="trust-item"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>Secure Payment</div>
      <div class="trust-item"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>100% Safe</div>
      <div class="trust-item"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Instant Confirmation</div>
    </div>
  </div>

</div>

<script>
const FREEPAY    = <?php echo e($freepay == 1 ? 'true' : 'false'); ?>;
const ORDER_URL  = '<?php echo e(route("razorpay.payment.process", $code)); ?>';
const VERIFY_URL = '<?php echo e(route("razorpay.payment.verify_payment", $code)); ?>';
const CSRF       = '<?php echo e(csrf_token()); ?>';
const BTN        = document.getElementById('pay-btn');
const ORIG_HTML  = BTN.innerHTML;

// ── Card number formatting ──
<?php if($freepay != 1): ?>
document.getElementById('rzp-card-number')?.addEventListener('input', function(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0,16);
  e.target.value = v.replace(/(.{4})/g, '$1 ').trim();
});
document.getElementById('rzp-card-expiry')?.addEventListener('input', function(e) {
  let v = e.target.value.replace(/\D/g, '').substring(0,4);
  if (v.length >= 2) v = v.substring(0,2) + ' / ' + v.substring(2);
  e.target.value = v;
});
<?php endif; ?>

function showError(msg) {
  const el = document.getElementById('payment-error');
  el.textContent = msg;
  el.style.display = 'block';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function setLoading() {
  BTN.disabled = true;
  BTN.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:22px;height:22px;animation:spin 1s linear infinite;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Processing...`;
}

function resetBtn() {
  BTN.disabled = false;
  BTN.innerHTML = ORIG_HTML;
}

async function initiatePayment() {
  const name  = document.getElementById('rzp-name').value.trim();
  const email = document.getElementById('rzp-email').value.trim();
  const phone = document.getElementById('rzp-phone').value.trim();
  const notes = document.getElementById('rzp-notes').value.trim();

  // Validation
  if (!name || !email || !phone) {
    Swal.fire({ icon: 'warning', title: 'Missing Information', text: 'Please fill all required fields.', confirmButtonColor: '#667eea' });
    return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    Swal.fire({ icon: 'error', title: 'Invalid Email', text: 'Please enter a valid email address.', confirmButtonColor: '#667eea' });
    return;
  }

  // Card validation — only in live mode
  if (!FREEPAY) {
    const cardNum = document.getElementById('rzp-card-number').value.replace(/\s/g,'');
    const expiry  = document.getElementById('rzp-card-expiry').value;
    const cvv     = document.getElementById('rzp-card-cvv').value;
    const errEl   = document.getElementById('card-errors');

    if (cardNum.length < 16) { errEl.textContent = 'Please enter a valid card number.'; return; }
    if (expiry.replace(/\s/g,'').length < 5) { errEl.textContent = 'Please enter a valid expiry date.'; return; }
    if (cvv.length < 3) { errEl.textContent = 'Please enter a valid CVV.'; return; }
    errEl.textContent = '';
  }

  setLoading();

  try {
    // Step 1: Create order on server
    const res  = await fetch(ORDER_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ name, email, phone, notes }),
    });
    const data = await res.json();

    if (data.error) { showError(data.message); resetBtn(); return; }

    // Step 2A: FREEPAY — skip Razorpay popup, go straight to verify
    if (FREEPAY || data.mode === 'test') {
      await verifyOnServer({
        razorpay_payment_id: 'dev_pay_' + Date.now(),
        razorpay_order_id:   data.order_id,
        razorpay_signature:  'dev_sig_test',
      });
      return;
    }

    // Step 2B: Open Razorpay Checkout popup
    const options = {
      key:         data.key,
      amount:      data.amount,
      currency:    data.currency,
      name:        data.name,
      description: data.description,
      order_id:    data.order_id,
      prefill:     data.prefill,
      theme:       { color: '#667eea' },
      handler: function(response) {
        verifyOnServer(response);
      },
      modal: {
        ondismiss: function() { resetBtn(); }
      }
    };

    const rzp = new Razorpay(options);
    rzp.open();

  } catch (err) {
    showError('Something went wrong: ' + err.message);
    resetBtn();
  }
}

async function verifyOnServer(response) {
  try {
    const vRes  = await fetch(VERIFY_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({
        razorpay_payment_id: response.razorpay_payment_id,
        razorpay_order_id:   response.razorpay_order_id,
        razorpay_signature:  response.razorpay_signature,
      }),
    });
    const vData = await vRes.json();

    if (vData.success) {
      Swal.fire({
        icon: 'success',
        title: 'Payment Successful!',
        text: FREEPAY ? 'Test payment completed!' : 'Your session has been booked. Check your email!',
        confirmButtonColor: '#667eea',
        allowOutsideClick: false,
      }).then(() => { window.location.href = vData.redirect; });
    } else {
      showError(vData.message ?? 'Verification failed. Please contact support.');
      resetBtn();
    }
  } catch (err) {
    showError('Verification error: ' + err.message);
    resetBtn();
  }
}
</script>

</body>
</html><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/razorpay-payment.blade.php ENDPATH**/ ?>