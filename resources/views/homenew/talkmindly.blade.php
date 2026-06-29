@extends('homenew.template.layout')

@section('title', 'TalkMindly — Anonymous Student Space | WellMindly')

@section('content')
<style>
/* LOGIN POPUP */
.tm-login-popup{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999999;
    padding:20px;
}

.tm-login-popup.active{
    display:flex;
}

.tm-login-box{
    width:100%;
    max-width:360px;
    background:#fff;
    border-radius:24px;
    padding:32px 26px;
    text-align:center;
    position:relative;
    animation:tmPopup .25s ease;
}

@keyframes tmPopup{
    from{
        opacity:0;
        transform:scale(.9) translateY(10px);
    }
    to{
        opacity:1;
        transform:scale(1) translateY(0);
    }
}

.tm-popup-close{
    position:absolute;
    top:12px;
    right:12px;
    width:34px;
    height:34px;
    border:none;
    border-radius:50%;
    background:#f3f4f6;
    cursor:pointer;
    font-size:18px;
}

.tm-popup-icon{
    font-size:52px;
    margin-bottom:14px;
}

.tm-login-box h3{
    margin:0 0 10px;
    font-size:24px;
    color:#111827;
}

.tm-login-box p{
    margin:0 0 24px;
    color:#6b7280;
    line-height:1.6;
    font-size:14px;
}

.tm-popup-login-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:100%;
    height:50px;
    border-radius:14px;
    background:#0f4c3a;
    color:#fff;
    text-decoration:none;
    font-weight:700;
    transition:.2s;
}

.tm-popup-login-btn:hover{
    background:#0f6e56;
    color:#fff;
}
/* POPUP */
#tmLoginPopup {
    position: fixed;
    inset: 0;
    z-index: 99999;
}

.tm-popup-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(2px);
}

.tm-popup-box {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 92%;
    max-width: 360px;
    background: #fff;
    border-radius: 18px;
    padding: 32px 26px 26px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

.tm-popup-close {
    position: absolute;
    top: 10px;
    right: 14px;
    border: none;
    background: none;
    font-size: 24px;
    cursor: pointer;
    color: #888;
}

.tm-popup-close:hover {
    color: #111;
}

.tm-popup-box h3 {
    margin-bottom: 10px;
    font-size: 22px;
    color: #111827;
}

.tm-popup-box p {
    font-size: 14px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 22px;
}

.tm-popup-login-btn {
    display: inline-block;
    background: #0f4c3a;
    color: #fff;
    padding: 12px 28px;
    border-radius: 999px;
    text-decoration: none;
    font-weight: 700;
}

.tm-popup-login-btn:hover {
    background: #0f6e56;
    color: #fff;
}
</style>


<style>
@import url('https://fonts.googleapis.com/css2?family=Newsreader:ital,wght@0,400;0,500;1,400;1,500&family=DM+Sans:wght@400;500;600;700&display=swap');

/* ── PAGE BACKGROUND ── */
.tm-hero {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    background:
        radial-gradient(ellipse 55% 45% at 0% 0%,   rgba(210,190,255,0.35) 0%, transparent 60%),
        radial-gradient(ellipse 45% 40% at 100% 0%,  rgba(180,230,220,0.30) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 50% 100%, rgba(230,245,240,0.25) 0%, transparent 70%),
        #f8f6ff;
    padding: 60px 24px 80px;
   /* text-align: center; */
    position: relative;
    overflow: hidden;
}

/* ── LEAF WATERMARKS ── */
.tm-leaf {
    position: absolute;
    bottom: 60px;
    width: 200px;
    height: 380px;
    opacity: 0.06;
    pointer-events: none;
    background: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M100 380 Q20 300 30 200 Q40 100 100 20 Q160 100 170 200 Q180 300 100 380Z' fill='%23166534'/%3E%3C/svg%3E") no-repeat center/contain;
}
.tm-leaf-l { left: -40px; }
.tm-leaf-r { right: -40px; transform: scaleX(-1); }

/* ── HEADING ── */
.tm-h1 {
    font-size: clamp(28px, 4.2vw, 54px);
    font-weight: 800;
    line-height: 1.13;
    color: #111827;
    max-width: 720px;
    margin: 0 auto 8px;
    letter-spacing: -0.5px;
}
.tm-h1 em {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 500;
    color: #eb4bae;
    display: block;
}

.tm-sub {
    font-size: clamp(14px, 1.35vw, 17px);
    color: #6b7280;
    max-width: 500px;
    margin: 18px auto 44px;
    line-height: 1.75;
}

/* ── TRUST BADGES CARD ── */
.tm-trust-card {
    display: flex;
    max-width: 640px;
    margin: 0 auto 52px;
    background: #ffffff;
    border: 1px solid #ede8f5;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(120,80,200,0.07), 0 1px 4px rgba(0,0,0,0.04);
    overflow: hidden;
}
.tm-trust-item {
    flex: 1;
    padding: 30px 16px 26px;
    text-align: center;
}
.tm-trust-item + .tm-trust-item {
    border-left: 1px solid #ede8f5;
}
.tm-trust-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.tm-trust-icon-wrap.violet { background: #ede9fe; }
.tm-trust-icon-wrap.rose   { background: #fce7f3; }
.tm-trust-icon-wrap.emerald{ background: #d1fae5; }

.tm-trust-label {
    font-size: 13.5px;
    font-weight: 600;
    color: #374151;
    margin-top: 2px;
}

/* ── SECTION LABEL ── */
.tm-section-label-wrap {
    max-width: 720px;
    margin: 0 auto 18px;
    text-align: left;
    padding: 0 8px;
}
.tm-section-label-wrap h3 {
    font-size: 15px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 8px;
}
.tm-section-underline {
    width: 36px;
    height: 3px;
    background: #7c3aed;
    border-radius: 2px;
}

/* ── QUOTE CARDS ── */
.tm-quote-cards {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 720px;
    margin: 0 auto 48px;
}
.tm-qcard {
    background: #ffffff;
    border: 1px solid #ede8f5;
    border-radius: 14px;
    padding: 18px 22px 16px;
    text-align: left;
    box-shadow: 0 1px 6px rgba(120,80,200,0.05);
    transition: box-shadow 0.2s;
}
.tm-qcard:hover {
    box-shadow: 0 4px 18px rgba(120,80,200,0.10);
}
.tm-qcard-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.tm-qmark {
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 32px;
    font-weight: 900;
    color: #c4b5fd;
    line-height: 1;
    flex-shrink: 0;
    margin-top: 2px;
    letter-spacing: -2px;
}
/* double quote mark */
.tm-qmark::after { content: '\201C\201C'; }

.tm-qcard-body { flex: 1; }

.tm-qcard-meta {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}
.tm-quote-text {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: clamp(14.5px, 1.45vw, 17px);
    color: #1f2937;
    line-height: 1.55;
    flex: 1;
}
.tm-timestamp {
    font-size: 12px;
    color: #9ca3af;
    white-space: nowrap;
    margin-left: 20px;
    margin-top: 2px;
    flex-shrink: 0;
}

/* feel button */
.tm-feel-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 16px;
    border-radius: 50px;
    border: 1px solid #ddd6fe;
    background: #ede9fe;
    font-size: 12.5px;
    font-weight: 600;
    color: #6d28d9;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: background 0.2s, color 0.2s;
    text-decoration: none;
}
.tm-feel-btn:hover {
    background: #7c3aed;
    color: #fff;
    border-color: #7c3aed;
}
.tm-feel-btn svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    flex-shrink: 0;
}

/* ── CTA ── */
.tm-cta-area {
    text-align: center;
    padding-top: 4px;
}
.tm-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 42px;
    border-radius: 50px;
    background: #0f4c3a;
    color: #fff;
    font-size: 15.5px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-decoration: none;
    font-family: 'DM Sans', sans-serif;
    transition: background 0.2s, transform 0.15s;
    letter-spacing: 0.1px;
}
.tm-cta-btn:hover {
    background: #0f6e56;
    transform: translateY(-2px);
    color: #fff;
}
.tm-cta-btn svg {
    width: 17px;
    height: 17px;
    stroke: #fff;
    fill: none;
    stroke-width: 2.2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

.tm-safety-note {
    margin-top: 16px;
    font-size: 12.5px;
    color: #9ca3af;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.tm-safety-note svg {
    width: 13px;
    height: 13px;
    stroke: #9ca3af;
    fill: none;
    stroke-width: 2;
    flex-shrink: 0;
}

/* ── RESPONSIVE ── */
@media (max-width: 640px) {
    .tm-hero { padding: 40px 16px 60px; }
    .tm-trust-card { flex-direction: column; }
    .tm-trust-item + .tm-trust-item { border-left: none; border-top: 1px solid #ede8f5; }
    .tm-qcard-meta { flex-wrap: wrap; gap: 6px; }
    .tm-timestamp { margin-left: 0; }
}
</style>

<section class="tm-hero" style="text-align:center;">

    {{-- Leaf watermarks --}}
    <div class="tm-leaf tm-leaf-l"></div>
    <div class="tm-leaf tm-leaf-r"></div>

    {{-- Heading --}} 
    <h1 class="tm-h1">
        What students don't say out loud,
        <em>they can share here.</em>
    </h1>

    {{-- Subtitle --}}
    <p class="tm-sub">
        TalkMindly is an anonymous space where students can express
        what they are feeling, read others' reflections, and feel less alone.
    </p>

    {{-- Trust Badges --}}
    <div class="tm-trust-card">

        <div class="tm-trust-item">
            <div class="tm-trust-icon-wrap violet">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="1.8" stroke-linecap="round">
                    <rect x="3" y="3" width="18" height="18" rx="9"/>
                    <circle cx="9" cy="9.5" r="1.2" fill="#7c3aed" stroke="none"/>
                    <circle cx="15" cy="9.5" r="1.2" fill="#7c3aed" stroke="none"/>
                    <path d="M9 14.5 Q12 16.5 15 14.5"/>
                </svg>
            </div>
            <div class="tm-trust-label">No names</div>
        </div>

        <div class="tm-trust-item">
            <div class="tm-trust-icon-wrap rose">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#db2777" stroke-width="1.8" stroke-linecap="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </div>
            <div class="tm-trust-label">No pressure</div>
        </div>

        <div class="tm-trust-item">
            <div class="tm-trust-icon-wrap emerald">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round">
                    <rect x="5" y="11" width="14" height="10" rx="2"/>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
            </div>
            <div class="tm-trust-label">No judgment</div>
        </div>

    </div> 
@if(Auth::check() && Auth::user()->role === 'user')
@include('homenew.partials.floating-chat-widget')
@endif
    {{-- Section Label --}}
    <div class="tm-section-label-wrap">
        <h3>Real thoughts. Real students. Real support.</h3>
        <div class="tm-section-underline"></div>
    </div>

    {{-- Quote Cards --}}  
    <div class="tm-quote-cards">

        <div class="tm-qcard">
            <div class="tm-qcard-row">
                <div class="tm-qmark"></div>
                <div class="tm-qcard-body">
                    <div class="tm-qcard-meta">
                        <div class="tm-quote-text">"I smile in class but feel empty at night."</div>
                        <span class="tm-timestamp">2h ago</span>
                    </div>
					{{--  <a href="{{ route('chat.index') }}" class="tm-feel-btn tm-login-check"> --}}
					<div class="tm-feel-btn tm-login-check" id="tmOpenChat">
                        <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        I feel this
                    </div>
                </div>
            </div>
        </div>

        <div class="tm-qcard">
            <div class="tm-qcard-row">
                <div class="tm-qmark"></div>
                <div class="tm-qcard-body">
                    <div class="tm-qcard-meta">
                        <div class="tm-quote-text">"Everyone thinks I'm doing well, but I'm tired."</div>
                        <span class="tm-timestamp">5h ago</span>
                    </div>
					{{--   <a href="{{ route('chat.index') }}" class="tm-feel-btn tm-login-check"> --}}
					<div class="tm-feel-btn tm-login-check" id="tmOpenChat">
                        <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        I feel this
                    </div>
                </div> 
            </div> 
        </div>

        <div class="tm-qcard">
            <div class="tm-qcard-row">
                <div class="tm-qmark"></div>
                <div class="tm-qcard-body">
                    <div class="tm-qcard-meta">
                        <div class="tm-quote-text">"I don't know how to explain what I feel."</div>
                        <span class="tm-timestamp">1d ago</span>
                    </div>
					{{--   <a href="{{ route('chat.index') }}" class="tm-feel-btn tm-login-check" > --}}
					<div class="tm-feel-btn tm-login-check" id="tmOpenChat">
                        <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        I feel this
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- CTA --}}
    <div class="tm-cta-area">
      <!--  <a href="{{ route('chat.index') }}" class="tm-cta-btn">
            <svg viewBox="0 0 24 24">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
            </svg>
            Enter TalkMindly
        </a> -->
		
		     <div class="tm-cta-btn tm-login-check" id="tmOpenChat">
    <svg viewBox="0 0 24 24">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
    </svg>
    Enter TalkMindly
</div>
        <div class="tm-safety-note">
            <svg viewBox="0 0 24 24">
                <rect x="5" y="11" width="14" height="10" rx="2"/>
                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
            </svg>
            Anonymous sharing. Moderated for safety. Designed for kindness.
        </div>
    </div>

<div class="tm-login-popup" id="tmLoginPopup">

    <div class="tm-login-box">

        <button class="tm-popup-close" id="tmPopupClose">×</button>

        <div class="tm-popup-icon">🔒</div>

        <h3>Please login first</h3>

        <p>
            You need to login before accessing TalkMindly.
        </p>

        <a href="{{ route('login') }}" class="tm-popup-login-btn">
            Login Now
        </a>

    </div>

</div>
</section>
@endsection
<script>
document.addEventListener("DOMContentLoaded", function () {

    const isLoggedIn = @json(Auth::check());
    const isUser = @json(Auth::check() && Auth::user()->role === 'user');

    const popup = document.getElementById('tmLoginPopup');
    const closeBtn = document.getElementById('tmPopupClose');

    const triggerButtons = document.querySelectorAll('.tm-login-check');

    triggerButtons.forEach(btn => {

        btn.addEventListener('click', function (e) {

            e.preventDefault();

            // ❌ NOT LOGGED IN → popup
            if (!isLoggedIn) {
                popup.classList.add('active');
                return;
            }

            // ❌ LOGGED IN BUT NOT USER → 403 PAGE
            if (!isUser) {
                window.location.href = "{{ route('403') }}";
                return;
            }

            // ✅ LOGGED IN + USER → OPEN CHAT
            const url = btn.getAttribute('data-url');

            if (url) {
                window.location.href = url;
            }

        });

    });

    // close popup
    closeBtn.addEventListener('click', function () {
        popup.classList.remove('active');
    });

    // outside click close
    popup.addEventListener('click', function (e) {
        if (e.target === popup) {
            popup.classList.remove('active');
        }
    });

});
</script>