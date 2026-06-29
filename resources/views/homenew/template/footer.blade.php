{{-- =============================================
     FILE: resources/views/homenew/template/footer.blade.php
     Footer Component – Grid Fixed + Social Icons
     ============================================= --}}

<style>
    /* ===== CSS Overrides to fix grid without touching metadata ===== */
    .wm-footer-inner {
        grid-template-columns: 1.4fr 0.9fr 0.9fr 0.9fr 0.9fr 1.2fr !important;
        gap: 20px !important;
        padding: 50px 40px 40px !important;
    }
    @media (max-width: 1200px) {
        .wm-footer-inner {
            grid-template-columns: 1fr 1fr 1fr !important;
            gap: 30px !important;
            padding: 40px 30px !important;
        }
        .wm-f-brand { grid-column: span 3; text-align: center; }
        .wm-f-brand .wm-f-desc { margin: 0 auto 16px; }
        .wm-f-brand-socials { justify-content: center; }
        .wm-f-col-subscribe { grid-column: span 3; text-align: center; }
        .wm-f-email-row { margin: 0 auto; }
        .wm-f-contact-line { text-align: center; }
    }
    @media (max-width: 768px) {
        .wm-footer-inner {
            display: flex !important;
            flex-direction: column !important;
            gap: 0 !important;
            padding: 0 !important;
        }
        .wm-f-brand { grid-column: auto; }
        .wm-f-col-subscribe { grid-column: auto; }
    }

    /* Social icons – desktop pe bhi show karo */
    .wm-f-brand-socials {
        display: flex !important;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }
    .wm-f-social-circle svg {
        width: 16px;
        height: 16px;
    }
  /* Disclaimer Highlight - Exact match to first image */
    .wm-f-disclaimer {
        background: linear-gradient(135deg, #fff8e7, #fff3d6);
        color: #1a4d4d;
        border: 1.5px solid #ffd699;
        padding: 0;
        margin: 20px 0;
        border-radius: 20px;
        font-size: 15px;
        font-weight: 500;
        box-shadow: 0 8px 30px rgba(255, 183, 77, 0.15);
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden; 
        max-width: 1100px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Decorative corner hearts */
    /* .wm-f-disclaimer::before {
        content: '';
        position: absolute;
        top: 0px;
        right: 35px;
        width: 18px;
        height: 18px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ff6b8a' stroke-width='1.5'%3E%3Cpath d='M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z'/%3E%3C/svg%3E") no-repeat center;
        background-size: contain;
        opacity: 0.6;
    }
    .wm-f-disclaimer::after {
        content: '';
        position: absolute;
        top: 17px;
        right: 18px;
        width: 14px; 
        height: 14px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ff6b8a' stroke-width='1.5'%3E%3Cpath d='M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z'/%3E%3C/svg%3E") no-repeat center;
        background-size: contain;
        opacity: 0.4;
    } */

    /* Warning icon circle */
    .warning-icon-wrapper {
        flex-shrink: 0;
        width: 90px;
        display: flex; 
        align-items: center;
        justify-content: center;
        padding: 20px 10px 20px 25px;
    }
    .warning-icon-circle {
        width: 56px;
        height: 56px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(255, 183, 77, 0.3);
        position: relative;
    }
    .warning-icon-circle::before {
        content: '';
        position: absolute;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        border: 2px solid rgba(255, 183, 77, 0.2);
        animation: pulse-ring 2s ease-out infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.8); opacity: 1; }
        100% { transform: scale(1.3); opacity: 0; }
    }
    .warning-icon {
        font-size: 28px;
        line-height: 1;
    }

    /* Text content */
    .disclaimer-text {
        flex: 1;
        padding: 20px 15px 20px 5px;
        text-align: left;
    }
    .disclaimer-text .title {
        font-size: 18px;
        font-weight: 700;
        color: #0d4f4f;
        margin-bottom: 6px;
        line-height: 1.4;
    }
    .disclaimer-text .subtitle {
        font-size: 14px;
        color: #2d5a5a;
        line-height: 1.5;
        margin-bottom: 4px;
    }
    .disclaimer-text .subtitle a {
        color: #e91e63;
        text-decoration: none;
        font-weight: 600;
    }
    .disclaimer-text .subtitle a:hover {
        text-decoration: underline;
    }

    /* Vertical divider */
    .divider {
        width: 1px;
        height: 60px;
        background: linear-gradient(to bottom, transparent, #d4a574, transparent);
        margin: 0 15px;
        flex-shrink: 0;
    }

    /* Emergency button */
    .emergency-wrapper {
        flex-shrink: 0;
        padding: 20px 25px 20px 10px;
    }
    .emergency-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #ff3366, #ff1744);
        color: #fff;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 50px;
        font-size: 15px;
        font-weight: 600;
        box-shadow: 0 6px 20px rgba(255, 23, 68, 0.3);
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    .emergency-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 23, 68, 0.4);
    }
    .emergency-btn .btn-icon {
        font-size: 18px;
    }
    .emergency-btn .arrow {
        font-size: 16px;
        margin-left: 4px;
    }

    /* Footer divider with heart */
    .footer-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: -7px auto;
        max-width: 1100px;
        gap: 15px;
    }
    .footer-divider .line {
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, transparent, #c8d6d6, transparent);
    }
    .footer-divider .heart {
        color: #4a9b9b;
        font-weight: 900;
        font-size: 18px;
    }

    /* Footer text */
    .footer-text {
        text-align: center;
        color: #888;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
        margin-bottom:15px;
    }
    .footer-text .leaf {
        color: #7ab8b8;
        font-size: 16px;
    }
    .footer-text .dot {
        color: #ccc;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .wm-f-disclaimer {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }
        .warning-icon-wrapper {
            padding: 10px;
        }
        .disclaimer-text {
            text-align: center;
            padding: 10px;
        }
        .divider {
            display: none;
        }
        .emergency-wrapper {
            padding: 10px;
        }
    }

    .uni {
        color: white;
        font-size: 0.83rem;
        font-weight: 600;
        background: #69c5ca;
        padding: 10px 15px;
        border-radius: 25px;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        display: inline-block;
        margin-left: auto;
    }
    .uni-wrapper {
        align-items: center;
        justify-content: flex-end;
        margin-top: 15px;
        padding: 0 10px;
    }
    .uni:hover {
        background: #caabd5;
        transform: scale(1.05) translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    .emergency-wrapper { text-align: center; margin-top: 10px; }
    .emergency-btn {
        display: inline-block;
        padding: 12px 26px;
        font-size: 15px;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        border-radius: 50px;
        background: #ff003c;
        position: relative;
        letter-spacing: 0.5px;
        transition: 0.3s ease;
        box-shadow: 0 0 5px #ff003c, 0 0 8px #ff003c, 0 0 15px #ff003c, 0 0 30px #ff003c;
        animation: pulseGlow 1.5s infinite alternate;
    }
    .emergency-btn:hover {
        transform: scale(1);
        box-shadow: 0 0 10px #ff003c, 0 0 20px #ff003c, 0 0 40px #ff003c, 0 0 80px #ff003c;
    }
    @keyframes pulseGlow {
        from { box-shadow: 0 0 5px #ff003c, 0 0 10px #ff003c, 0 0 20px #ff003c; }
        to   { box-shadow: 0 0 10px #ff003c, 0 0 20px #ff003c, 0 0 30px #ff003c; }
    }

    /* Contact info */
    .wm-f-contact-line {
        font-size: 0.78rem;
        color: #748397;
        margin-top: 12px;
        line-height: 1.7;
    }
    .wm-f-contact-line a {
        color: #13b9dd;
        text-decoration: none;
    }
    .wm-f-contact-line a:hover { text-decoration: underline; }

    @media (max-width: 768px) {

    .wm-footer-inner {
        display: flex !important;
        flex-direction: column !important;
        gap: 20px !important;
        padding: 25px 20px !important;
    }

    /* ALL footer columns */
    .wm-f-col,
    .wm-f-brand,
    .wm-f-col-subscribe {
        width: 100% !important;
        text-align: center;
        padding: 0;
    }

    /* Heading spacing */
    .wm-f-heading {
        margin-bottom: 12px;
        font-size: 1rem;
    }

    /* List reset */
    .wm-f-list {
        padding: 0;
        margin: 0;
        list-style: none;
		display: grid;
        grid-template-columns: repeat(3, 4fr);
		text-align: left;
    }

    .wm-f-list li {
        margin-bottom: 10px;
    }

    .wm-f-list li a {
        display: inline-block;
        font-size: 0.92rem;
    }

    /* Social center */
    .wm-f-brand-socials {
        justify-content: center;
		padding-bottom: 15px;
    }

    /* Email box responsive */
    .wm-f-email-row {
        width: 100%;
        flex-direction: column;
        gap: 10px;
    }


    /* Contact line */
    .wm-f-contact-line {
        text-align: center;
    }
}

/* Mobile */
@media (max-width: 768px){
    .wm-f-email-row{
        display: flex;
        flex-direction: row;
    }
}
</style>

<footer class="wm-footer">

    {{-- TOP SECTION — 6 Column Grid --}}
    <div class="wm-footer-inner">

        {{-- COL 1: Brand --}}
        <div class="wm-f-brand">
         <!--   <a href="{{ route('wellmindly') }}" class="wm-f-logo">
                <div class="wm-f-logo-top">well<span class="wm-f-logo-dot"></span></div>
                <div class="wm-f-logo-mindly">mindly</div>
            </a> -->
			
			<a href="{{ route('wellmindly') }}">
		<img src="{{ asset('public/assets/img/wellmindly.png') }}"  alt="wellmindly" style="height:70px; width:150px; padding: 3px;">
            </a>

            <p class="wm-f-desc">
                Your digital sanctuary for mental wellness and emotional balance. Find your center, anywhere.
            </p>

            {{-- Social Icons with Dummy URLs --}}
			
			@if(
    get_site_data_info('instagram') ||
    get_site_data_info('facebook') ||
    get_site_data_info('linkedin')
)

<div class="wm-f-brand-socials">

    @if(get_site_data_info('instagram'))
    <a href="{{ get_site_data_info('instagram') }}"
       target="_blank"
       class="wm-f-social-circle"
       aria-label="Instagram">

      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                    </svg>

    </a>
    @endif


    @if(get_site_data_info('facebook'))
    <a href="{{ get_site_data_info('facebook') }}"
       target="_blank"
       class="wm-f-social-circle"
       aria-label="Facebook">

     <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                    </svg>

    </a>
    @endif


    @if(get_site_data_info('linkedin'))
    <a href="{{ get_site_data_info('linkedin') }}"
       target="_blank"
       class="wm-f-social-circle"
       aria-label="LinkedIn">

          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                        <rect x="2" y="9" width="4" height="12"/>
                        <circle cx="4" cy="4" r="2"/>
                    </svg> 

    </a>
    @endif

</div>

@endif
        </div>

        {{-- COL 2: Navigation --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Navigation</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('wellmindly') }}">Home</a></li>
                <li><a href="{{ route('service.new') }}">How It Works</a></li>
                <li><a href="{{ route('talkmindly') }}">TalkMindly</a></li>
                <!-- <li><a href="{{ route('for-universities') }}">For Universities</a></li> -->
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('blogs') }}">Reflections</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        {{-- COL 3: Legal --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Legal</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('privacy-policies') }}">Privacy Policy</a></li>
                <li><a href="{{ route('term-services') }}">Terms</a></li>
                <li><a href="{{ route('cookie-policy') }}">Cookie Policy</a></li>
                <li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
            </ul>
        </div>

        {{-- COL 4: Support --}} 
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Support</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('faqs') }}">FAQ</a></li>
                <li><a href="{{ route('contact') }}">Support Center</a></li>
                <li><a href="{{ route('therapists.all') }}">Counsellors</a></li>
                <li><a href="{{ route('emergency-helplines') }}">Immediate Support</a></li>
                <li><a href="{{ route('resources.chat') }}">Resources</a></li>

            </ul>
        </div>

        {{-- COL 5: Join --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Join</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('customer-registration-form') }}">Customer Registration</a></li>
                <li><a href="{{ route('therapist-registration-form') }}">Counsellor Registration</a></li>
                <!-- <li><a href="{{ route('university.login') }}">University Login</a></li> -->
                <!-- <li><a href="{{ route('create.university') }}">Register as University</a></li> -->
            </ul>
        </div>

        {{-- COL 6: Stay Connected --}}
        <div class="wm-f-col-subscribe">
            <h4 class="wm-f-heading">Stay Connected</h4>
            <p class="wm-f-subscribe-text">
                Receive weekly mindfulness prompts in your inbox.
            </p>
            <div class="wm-f-email-row">
                <input type="email" id="footer-newsletter-email" class="wm-f-email-input" placeholder="email address">
                <input type="hidden" id="footer-newsletter-source" value="footer">
                <button class="wm-f-email-btn" id="footer-newsletter-btn">→</button>
            </div>
			
			            <p id="footer-newsletter-msg" style="font-size: 0.78rem; margin-top: 8px; min-height: 18px; display: none;"></p>

            <div class="wm-f-contact-line">
                <strong style="color: #035c59;">Start the right conversation</strong><br>
                <a href="mailto:info@wellmindly.com">info@wellmindly.com</a><br>
                <span style="font-size: 0.7rem; color: #94a3b8;">
                    For students: Start with the 2-minute check-in<br>
                    For universities: Request a partnership conversation<br>
                    For counselors: Register interest to collaborate
                </span>
            </div>

        </div>

    </div> 

    <!-- Disclaimer -->
    <div class="wm-f-disclaimer">
        <div class="warning-icon-wrapper">
            <div class="warning-icon-circle">
                <span class="warning-icon">⚠️</span>
            </div>
        </div>
        <div class="disclaimer-text">
            <div class="title">WellMindly is a non-medical platform for emotional wellbeing support.</div>
            <div class="subtitle">It is not an emergency service and does not provide diagnosis or treatment.</div>
            <div class="subtitle">For urgent support, visit <a href="{{ route('emergency-helplines') }}">Immediate Support</a>.</div>
        </div>
        <div class="divider"></div>
        <div class="emergency-wrapper">
            <a href="{{ route('emergency-helplines') }}" class="emergency-btn">
                <span class="btn-icon">🚨</span>
                Immediate Support
                <span class="arrow">→</span>
            </a>
        </div>
    </div>

    <!-- Footer Divider -->
    <div class="footer-divider">
        <div class="line"></div>
        <div class="heart">♡</div>
        <div class="line"></div>
    </div>

    <!-- Footer -->
    <div class="footer-text">
        <span class="leaf">🌿</span>
        <span class="dot">•</span>
        <span>© 2026 wellmindly. Find Your Balance.</span>
        <span class="dot">•</span>
        <span class="leaf">🌿</span>
    </div>

    {{-- Divider --}}
    <!-- <div class="wm-f-divider"></div>

    {{-- Bottom --}}
    <div class="wm-f-bottom">
        <p class="wm-f-copy">© 2026 wellmindly. Find Your Balance.</p>
        <div class="wm-f-bottom-icons"></div>
    </div> -->

</footer>