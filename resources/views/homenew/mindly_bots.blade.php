@extends('homenew.template.layout')

@section('title', 'Mindly Bots — Your AI Companions | WellMindly')

@section('content')

<style>
.mb-hero {
    background: radial-gradient(ellipse 60vw 55vh at 0% 10%, rgba(230,180,255,0.38) 0%, transparent 55%),
                radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78,205,196,0.18) 0%, transparent 60%), #fff;
    padding: clamp(48px, 8vh, 100px) var(--pad-xl);
    text-align: center;
}
.mb-hero h1 {
    font-size: clamp(28px, 4.5vw, 58px);
    font-weight: 800;
    color: var(--black);
    line-height: 1.15;
    margin-bottom: 16px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}
.mb-hero .it-purple {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 500;
    color: var(--purple);
}
.mb-hero p {
    font-size: clamp(14px, 1.3vw, 19px);
    color: var(--gray);
    max-width: 640px;
    margin: 0 auto clamp(32px, 4vh, 48px);
    line-height: 1.7;
}

/* Grid layout for 10 bots */
.mb-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
    max-width: 1100px;
    margin: 0 auto clamp(32px, 4vh, 48px);
    padding: 0 var(--pad-xl);
}

.mb-card {
    background: #fff;
    border: 1.5px solid #f0e6f5;
    border-radius: 20px;
    padding: clamp(20px, 2.5vw, 28px) clamp(20px, 3vw, 32px);
    text-align: left;
    transition: transform .2s, box-shadow .2s;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.mb-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.08);
}

.mb-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
}

.mb-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.mb-card-title {
    font-size: 17px;
    font-weight: 700;
    color: var(--black);
    margin: 0;
}

.mb-card-subtitle {
    font-size: 12px;
    font-weight: 600;
    color: var(--purple);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 2px 0 0 0;
}

.mb-card-quote {
    font-family: 'Newsreader', serif;
    font-style: italic;
    font-size: clamp(15px, 1.4vw, 18px);
    color: #1a3a3a;
    line-height: 1.5;
    margin: 4px 0;
}

.mb-card-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 20px;
    border-radius: 50px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    font-size: 13px;
    font-weight: 600;
    color: var(--teal-dark);
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
    width: fit-content;
    margin-top: auto;
}
.mb-card-btn:hover {
    background: var(--teal-dark);
    color: #fff;
    border-color: var(--teal-dark);
}

.mb-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    border-radius: 50px;
    background: var(--teal-dark);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s, transform .15s;
    margin-top: 20px;
}
.mb-cta:hover {
    background: var(--teal);
    transform: translateY(-2px);
}

.mb-safety {
    margin-top: 20px;
    font-size: 13px;
    color: #94a3b8;
    letter-spacing: 0.02em;
}

@media (max-width: 768px) {
    .mb-hero { padding: 36px 20px; }
    .mb-grid { grid-template-columns: 1fr; padding: 0 20px; }
}
</style>

<section class="mb-hero">
    <h1>10 AI companions for every <span class="it-purple">moment of your mind.</span></h1>
    <p>Each bot is designed for a specific feeling. Pick the one that matches where you are right now — no judgment, no pressure.</p>
</section>

<div class="mb-grid">
    <!-- 1. WriteMindly -->
    <!-- <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #e0c3fc, #8ec5fc);">✍️</div>
            <div>
                <h3 class="mb-card-title">WriteMindly</h3>
                <p class="mb-card-subtitle">Express & Release</p>
            </div>
        </div>
        <div class="mb-card-quote">"Write exactly what your mind has been saying."</div>
        <a href="https://wellmindly.com/help/writemindly" class="mb-card-btn">💬 Start Chat</a>
    </div> -->

    <!-- 2. ResetMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">🔄</div>
            <div>
                <h3 class="mb-card-title">ResetMindly</h3>
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"What feels heaviest right now? What are you carrying?"</div>
        <a href="https://wellmindly.com/help/calmi" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 3. QuietMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #d4fc79, #96e6a1);">🤫</div>
            <div>
                <h3 class="mb-card-title">QuietMindly</h3>
                <p class="mb-card-subtitle">Identity & Tone</p>
            </div>
        </div>
        <div class="mb-card-quote">"Let's do this together. Quietly."</div>
        <a href="https://wellmindly.com/help/talk-quietly" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 4. ClarityMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #89f7fe, #66a6ff);">🔍</div>
            <div>
                <h3 class="mb-card-title">ClarityMindly</h3>
                <p class="mb-card-subtitle">Identity & Role</p>
            </div>
        </div>
        <div class="mb-card-quote">"What kind of life feels meaningful to me?"</div>
        <a href="https://wellmindly.com/help/clarity-talk" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 5. HeadMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #ff9a9e, #fecfef);">🧠</div>
            <div>
                <h3 class="mb-card-title">HeadMindly</h3>
                <p class="mb-card-subtitle">Identity & Role</p>
            </div>
        </div>
        <div class="mb-card-quote">"I just want to have a little bit lighter today."</div>
        <a href="https://wellmindly.com/help/heart-talk" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 6. ReflectMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #a1c4fd, #c2e9fb);">🪞</div>
            <div>
                <h3 class="mb-card-title">ReflectMindly</h3>
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"I just want to have a little bit lighter today."</div>
        <a href="https://wellmindly.com/help/reflect-space" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 7. ScrollMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #fbc2eb, #a6c1ee);">📱</div>
            <div>
                <h3 class="mb-card-title">ScrollMindly</h3>
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"I keep comparing my life to highlight reels."</div>
        <a href="https://wellmindly.com/help/scroll-chat
" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 8. UnplugMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #84fab0, #8fd3f4);">🔌</div>
            <div>
                <h3 class="mb-card-title">UnplugMindly</h3>
                <p class="mb-card-subtitle">Identity & Role</p>
            </div>
        </div>
        <div class="mb-card-quote">"I feel like I always have to stay immediately available."</div>
        <a href="https://wellmindly.com/help/feel-alone-chat" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 9. RestMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #e0c3fc, #8ec5fc);">🌙</div>
            <div>
                <h3 class="mb-card-title">RestMindly</h3>
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"I want to find a way to drift off peacefully."</div>
        <a href="https://wellmindly.com/help/mind-rest" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 10. BalanceMindly -->
    <div class="mb-card">
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #ffecd2, #fcb69f);">⚖️</div>
            <div>
                <h3 class="mb-card-title">BalanceMindly</h3> 
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"I feel like I am on an emotional rollercoaster."</div>
        <a href="https://wellmindly.com/help/mood" class="mb-card-btn">💬 Start Chat</a>
    </div>

    <!-- 11. SatisfiedMindly -->
    <div class="mb-card"> 
        <div class="mb-card-header">
            <div class="mb-avatar" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">✨</div>
            <div>
                <h3 class="mb-card-title">Safe Chat</h3>
                <p class="mb-card-subtitle">Identity & Purpose</p>
            </div>
        </div>
        <div class="mb-card-quote">"I'm ready to call it a cross line... I want to feel satisfied."</div>
        <a href="https://wellmindly.com/help/safe-chat" class="mb-card-btn">💬 Start Chat</a>
    </div>
</div>

<!-- <section style="text-align: center; padding-bottom: 60px;">
    <a href="{{ route('chat.index') }}" class="mb-cta">Explore All Bots</a>
    <div class="mb-safety">Anonymous sharing. Moderated for safety. Designed for kindness.</div>
</section> -->

@endsection