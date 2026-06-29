<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Welcome to Asra Circle</title>
<style>
    body, table, td, p, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }

    body {
        margin: 0 !important; padding: 0 !important;
        background-color: #096071;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    .wrap {
        width: 100%; max-width: 520px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    }

    /* Header */
    .hdr {
        background: linear-gradient(135deg, #0a7596 0%, #179ec7 100%);
        padding: 32px 28px;
        text-align: center;
        position: relative;
    }
    .hdr-orb {
        position: absolute; top: -60px; right: -60px;
        width: 180px; height: 180px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .badge {
        width: 64px; height: 64px;
        background: whitesmoke;
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
        border: 2px solid rgba(255,255,255,0.3);
        position: relative; z-index: 1;
    }
    .badge svg { width: 32px; height: 32px; color: #fff; }
    .hdr h1 {
        color: #fff; font-size: 22px; font-weight: 800;
        margin: 0 0 6px; letter-spacing: -0.02em;
        position: relative; z-index: 1;
    }
    .hdr p {
        color: rgba(255,255,255,0.85); font-size: 14px;
        margin: 0; font-weight: 500;
        position: relative; z-index: 1;
    }

    /* Body */
    .body {
        padding: 28px;
        background: #fff;
    }
    .hi {
        font-size: 15px; color: #334155;
        line-height: 1.6; margin: 0 0 20px;
    }
    .hi strong { color: #4f46e5; }

    /* Compact user info */
    .info-box {
        background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
        border-radius: 14px; padding: 16px;
        border: 1px solid #ddd6fe;
        margin-bottom: 20px;
    }
    .info-row {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 0; border-bottom: 1px solid #e0e7ff;
    }
    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-row:first-child { padding-top: 0; }
    .info-icon {
        width: 28px; height: 28px; min-width: 28px;
        background: linear-gradient(135deg, #0a8381 0%, #0d739c 100%);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
    }
    .info-icon svg { width: 14px; height: 14px; color: #fff; }
    .info-text { flex: 1; }
    .info-label {
        font-size: 10px; color: #8b5cf6;
        font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-val {
        font-size: 13px; color: #1e1b4b;
        font-weight: 700;
    }

    /* CTA */
    .cta-wrap { text-align: center; margin: 20px 0; }
    .cta {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, #078cc0 0%, #107da8 100%);
        color: #fff !important; text-decoration: none;
        padding: 14px 32px; border-radius: 12px;
        font-size: 14px; font-weight: 700;
        box-shadow: 0 6px 20px rgba(79,70,229,0.3);
    }
    .cta svg { width: 16px; height: 16px; }

    /* Quick tips - horizontal */
    .tips {
        display: flex; gap: 10px;
        margin: 20px 0;
    }
    .tip {
        flex: 1;
        background: #f8fafc;
        border-radius: 12px; padding: 14px 10px;
        text-align: center;
        border: 1px solid #e2e8f0;
    }
    .tip-icon { font-size: 24px; display: block; margin-bottom: 6px; }
    .tip h4 { font-size: 12px; font-weight: 700; color: #1e1b4b; margin: 0 0 2px; }
    .tip p { font-size: 11px; color: #64748b; margin: 0; line-height: 1.4; }

    /* Support line */
    .support {
        background: #fef3c7;
        border-radius: 10px; padding: 12px 16px;
        text-align: center;
        margin-top: 16px;
    }
    .support p {
        font-size: 12px; color: #92400e;
        margin: 0; font-weight: 600;
    }
    .support a {
        color: #92400e; text-decoration: underline;
        font-weight: 700;
    }

    /* Footer */
    .ftr {
        background: linear-gradient(135deg, #0a79a1 0%, #41a8d7 100%);
        padding: 20px 28px;
        text-align: center;
    }
    .ftr-brand {
        color: #fff; font-weight: 700; font-size: 14px;
        margin-bottom: 6px;
    }
    .ftr-text {
        color: rgba(255,255,255,0.5); font-size: 11px;
        margin: 0; line-height: 1.5;
    }

    /* Responsive */
    @media screen and (max-width: 520px) {
        .body, .hdr, .ftr { padding: 20px; }
        .hdr h1 { font-size: 20px; }
        .tips { flex-direction: column; }   
        .info-row { gap: 8px; }
    }
</style>
</head>
<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
        <tr><td align="center" style="padding: 10px 16px;">
            <div class="wrap"> 

                <!-- Header --> 
                <div class="hdr">
                    <div class="hdr-orb"></div>
                    <?php 
                    $logo = get_setting('site_logo'); 
                    ?>

                    <div class="badge">
<?php if($logo && file_exists(public_path('assets/img/'.$logo))): ?>
  <a href="<?php echo e(route('home')); ?>">  <img src="<?php echo e('http://127.0.0.1:8000/assets/img/' . $logo); ?>" alt="Logo" height="40" style="object-fit: contain;"> </a>
<?php else: ?>
  <a href="<?php echo e(route('home')); ?>">  <span style="font-weight: 700; font-size: 20px;"><?php echo e(get_setting('site_title', 'Your Brand')); ?></span></a>
<?php endif; ?>
                        <!-- <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg> -->
                    </div>
                    <h1>Welcome to Aasra Circle!</h1>
                    <p>Your account is ready</p>
                </div>

                <!-- Body -->
                <div class="body">

                    <p class="hi">
                        Hi <strong><?php echo e($user->name ?? 'N/A'); ?></strong>, your account has been created successfully. Here are your details:
                    </p>

                    <!-- Compact Info -->
                    <div class="info-box">
                        <div class="info-row">
                            <div class="info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="info-text">
                                <div class="info-label">Name</div>
                                <div class="info-val"><?php echo e($user->name ?? 'N/A'); ?></div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="info-text">
                                <div class="info-label">Email</div>
                                <div class="info-val"><?php echo e($user->email ?? 'N/A'); ?></div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div class="info-text">
                                <div class="info-label">Phone</div>
                                <div class="info-val"><?php echo e($user->phone ?? '—'); ?></div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="info-text">
                                <div class="info-label">Registered</div>
                                <div class="info-val"><?php echo e($user->created_at->format('M j, Y') ?? 'N/A'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="cta-wrap">
                        <a href="<?php echo e($loginUrl); ?>" class="cta">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Login to Your Account
                        </a>
                    </div>

                    <!-- 3 Tips Horizontal -->
                    <div class="tips">
                        <div class="tip">
                            <span class="tip-icon">🔍</span>
                            <h4>Find</h4>
                            <p>Browse Professionals</p>
                        </div>
                        <div class="tip">
                            <span class="tip-icon">📅</span>
                            <h4>Book</h4>
                            <p>Schedule sessions</p> 
                        </div>
                        <div class="tip">
                            <span class="tip-icon">💬</span>
                            <h4>Connect</h4>
                            <p>Start healing</p>
                        </div>
                    </div>

                    <!-- Support -->
                    <div class="support">
                        <p>Need help? <?php echo e($supportEmail); ?> Contact our support team</p>

                        <!-- <p>Need help? <a href="mailto:<?php echo e($supportEmail); ?>">Contact our support team</a></p> -->
                    </div>

                </div>

                <!-- Footer -->
                <div class="ftr">
                    <div class="ftr-brand">Asra Circle</div>
                    <p class="ftr-text">© <?php echo e(date('Y')); ?> Asra Circle ·</p>
                </div>

            </div>
        </td></tr>
    </table>
</body>
</html> <?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/emails/erp/user-registered.blade.php ENDPATH**/ ?>