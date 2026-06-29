@extends('homenew.template.layout')

@section('title', 'Aasra Circle')
@section('meta_description', 'A health challenge can change more than the body. Aasra Circle connects you with trusted support professionals who help you through the emotional side of the journey.')

@section('content')

{{-- ══════════════════════════════════════════════════════
     HOME PAGE
══════════════════════════════════════════════════════ --}}
<div class="page active" id="home">

    {{-- ── HERO ── --}}
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="wrap hero-in">
            <div>
                <span class="rec-pill">
                    <span class="dot"></span>
                    Built to work alongside doctors, &amp; hospitals & clinics
                </span>
                <h1>You don't have to <em>carry this</em> alone.</h1>
                <p class="sub">
                    A health challenge can change more than the body. Whether you're adjusting to a diagnosis,
                    living with pain, supporting a loved one, or navigating recovery — Aasra Circle connects
                    you with trusted support professionals who help you through the emotional side of the journey.
                </p>
                <div class="hero-cta">
                    <a class="btn btn-primary" href="{{ route('therapists.all') }}">Find Support →</a>
                    <a class="btn btn-ghost" style="cursor: pointer;" onclick="scrollTo2('how')">How It Works</a>
                </div>
            </div>
            <div class="hero-art">
                <div class="blob"></div>
                <svg viewBox="0 0 400 400" fill="none">
                    <g opacity=".9">
                        <circle cx="155" cy="150" r="34" fill="#5f7a66"/>
                        <path d="M110 300c0-40 25-66 45-66s45 26 45 66z" fill="#5f7a66"/>
                        <circle cx="250" cy="165" r="30" fill="#c98a3a" opacity=".85"/>
                        <path d="M212 300c0-36 22-58 38-58s38 22 38 58z" fill="#c98a3a" opacity=".85"/>
                        <path d="M150 230c30 26 70 26 100 2" stroke="#fff" stroke-width="6" stroke-linecap="round"/>
                    </g>
                </svg>
                <div class="float-card fc1">
                    <span class="ic">💬</span>
                    <div><b>Confidential</b><br><span class="muted">always private</span></div>
                </div>
                <div class="float-card fc2">
                    <span class="ic">🤍</span>
                    <div><b>Human support</b><br><span class="muted">not just sessions</span></div>
                </div>
            </div>
        </div>
    </section>
    {{-- END HERO --}}

    <div class="hero-subline">
        <div class="wrap">
            <p>Trusted support for patients, caregivers, and healthcare professionals navigating life's most challenging health journeys.</p>
        </div>
    </div>

    {{-- ── POSITIONING BANNER ── --}}
    <div class="posbar">
        <div class="wrap">
            Healthcare treats the condition. <b>Aasra Circle supports the person.</b>
        </div>
    </div>

    {{-- ── TRUST BAR ── --}}
    <div class="trust">
        <div class="wrap">
            <div class="trust-in">
                <div class="trust-label">Working alongside</div>
                <span>Doctors</span>
                <span>Hospitals</span>
                <span>Clinics</span>
                <span>Pain &amp; Rehab Centres</span>
                <span>Wellness Professionals</span>
            </div>
        </div>
    </div>

    {{-- ── WHY EXISTS ── --}}
    <section class="pad why-exist">
        <div class="wrap">
            <div class="why-grid">
                <div>
                    <span class="eyebrow">Why Aasra Circle exists</span>
                    <p class="why-lines">
                        <span class="q">A doctor helps treat the condition.</span>
                        <span class="q dim">But what about the fear?</span>
                        <span class="q dim">The uncertainty. The sleepless nights.</span>
                        <span class="q dim">The changes no one prepared you for.</span>
                    </p>
                    <p class="why-note">
                        These are the parts people carry silently. Aasra Circle was created for those moments
                        — to make sure no one navigates a health journey alone.
                    </p>
                </div>
                <div class="story-art">
                    <svg viewBox="0 0 400 300" style="width:100%;height:100%">
                        <circle cx="150" cy="120" r="42" fill="#5f7a66" opacity=".9"/>
                        <circle cx="255" cy="135" r="34" fill="#c98a3a" opacity=".8"/>
                        <path d="M120 290c0-48 38-70 72-70s72 22 72 70z" fill="#5f7a66" opacity=".4"/>
                        <path d="M150 200c34 24 74 24 108 0" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- ── WHO WE SUPPORT ── --}}
    <section class="pad">
        <div class="wrap">
            <div class="sec-head">
                <span class="eyebrow">Who we support</span>
                <h2>Illness touches more than one person.</h2>
            </div>
            <div class="grid who-grid">
                <div class="who-card">
                    <div class="ic" style="background:var(--sage-soft)">🌿</div>
                    <h3>Patients</h3>
                    <p>When illness, treatment, recovery, or lifestyle changes begin affecting your emotional wellbeing.</p>
                </div>
                <div class="who-card">
                    <div class="ic" style="background:var(--sand-tint)">🤲</div>
                    <h3>Caregivers</h3>
                    <p>When you're caring for everyone else — and forgetting yourself.</p>
                </div>
                <div class="who-card">
                    <div class="ic" style="background:#eef3ee">🏡</div>
                    <h3>Families</h3>
                    <p>When a loved one's health journey affects the whole household.</p>
                </div>
                <div class="who-card">
                    <div class="ic" style="background:#f3ece0">🩺</div>
                    <h3>Healthcare Professionals</h3>
                    <p>When patients need emotional support beyond the clinical setting.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── WHO WE SUPPORT ── --}}
<section class="pad support-section" id="who-we-support">
    <div class="wrap">

        {{-- Section Header --}}
        <div class="support-header">
            <span class="eyebrow">Who we support</span>
            <h2>Health Journeys We Commonly Support</h2>
            <p class="support-subtitle">
                Aasra Circle provides wellbeing support for people navigating a wide range of health experiences, including:
            </p>
        </div>

        {{-- Journeys Grid — 4 columns, 2 rows --}}
        <div class="journeys-grid">
            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#5f7a66" opacity="0.15"/>
                        <path d="M24 14v20M14 24h20" stroke="#5f7a66" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="24" cy="24" r="6" fill="#5f7a66" opacity="0.2"/>
                    </svg>
                </div>
                <h4>Cancer & Oncology</h4>
                <p>From diagnosis through treatment, recovery, and beyond</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#c98a3a" opacity="0.15"/>
                        <path d="M24 12c-6 0-10 5-10 10 0 8 10 16 10 16s10-8 10-16c0-5-4-10-10-10z" stroke="#c98a3a" stroke-width="2.5" fill="#c98a3a" fill-opacity="0.1"/>
                    </svg>
                </div>
                <h4>Chronic Illness</h4>
                <p>Living with and managing long-term conditions</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#5f7a66" opacity="0.15"/>
                        <path d="M24 12v8l6 6" stroke="#5f7a66" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="24" cy="24" r="14" stroke="#5f7a66" stroke-width="2" opacity="0.3"/>
                    </svg>
                </div>
                <h4>Cardiac Recovery</h4>
                <p>Emotional support after heart events and surgery</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#c98a3a" opacity="0.15"/>
                        <path d="M18 18c0-3 2.5-6 6-6s6 3 6 6c0 4-6 8-6 12" stroke="#c98a3a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="24" cy="34" r="2" fill="#c98a3a"/>
                    </svg>
                </div>
                <h4>Neurological Conditions</h4>
                <p>Navigating life with brain and nervous system conditions</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#5f7a66" opacity="0.15"/>
                        <path d="M14 30c4-8 8-12 10-12s2 4 6 4 6-4 6-4" stroke="#5f7a66" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M18 36c2-4 4-6 6-6s4 2 8 2" stroke="#5f7a66" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                    </svg>
                </div>
                <h4>Pain & Rehabilitation</h4>
                <p>Coping with persistent pain and recovery processes</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#c98a3a" opacity="0.15"/>
                        <circle cx="24" cy="20" r="8" stroke="#c98a3a" stroke-width="2.5"/>
                        <path d="M16 32c2-4 4-6 8-6s6 2 8 6" stroke="#c98a3a" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="24" cy="20" r="3" fill="#c98a3a" opacity="0.3"/>
                    </svg>
                </div>
                <h4>Fertility & Reproductive Health</h4>
                <p>Support through fertility treatments and reproductive journeys</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#5f7a66" opacity="0.15"/>
                        <path d="M24 12c-8 0-12 6-12 10 0 8 12 14 12 14s12-6 12-14c0-4-4-10-12-10z" stroke="#5f7a66" stroke-width="2.5" fill="#5f7a66" fill-opacity="0.1"/>
                        <path d="M20 22c2-2 6-2 8 0" stroke="#5f7a66" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <h4>Caregiver Stress</h4>
                <p>Support for those caring for loved ones</p>
            </div>

            <div class="journey-card">
                <div class="journey-icon">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#c98a3a" opacity="0.15"/>
                        <path d="M18 16l12 16M30 16L18 32" stroke="#c98a3a" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="24" cy="24" r="4" fill="#c98a3a" opacity="0.2"/>
                    </svg>
                </div>
                <h4>Grief & Life Transitions</h4>
                <p>Adjusting to loss, change, and new chapters</p>
            </div>
        </div>

        {{-- Bottom Note --}}
        <div class="support-note">
            <p>
                Support is always tailored to the individual and works alongside, not instead of, medical care.
            </p>
        </div>

        {{-- Doctor Hint --}}
        <div class="doctor-hint">
            <span class="hint-dot"></span>
            <p>Doctors think in patient categories. This makes referrals easier.</p>
        </div>

    </div>
</section>

    {{-- ── HOW IT WORKS ── --}}
    <section class="pad why-exist" id="how">
        <div class="wrap">
            <div class="sec-head center" style="margin:0 auto 44px">
                <span class="eyebrow">How it works</span>
                <h2>Support, in four gentle steps</h2>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="n"></div>
                    <h4>Receive a recommendation</h4>
                    <p>From your doctor or healthcare professional.</p>
                </div>
                <div class="step">
                    <div class="n"></div>
                    <h4>Choose who feels right</h4>
                    <p>Find a support professional who understands your journey.</p>
                </div>
                <div class="step">
                    <div class="n"></div>
                    <h4>Book confidentially</h4>
                    <p>A private session online, at a time that suits you.</p>
                </div>
                <div class="step">
                    <div class="n"></div>
                    <h4>Receive support throughout</h4>
                    <p>Stay supported across the whole journey, not just one moment.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── SUPPORT AREAS ── --}}
    <section class="pad">
        <div class="wrap">
            <div class="sec-head">
                <span class="eyebrow">Support areas</span>
                <h2>Support for exactly what you're facing</h2>
                <p>Tap an area to find professionals who understand it.</p>
            </div>
            {{-- Populated by JS: areaCards('areaGrid') --}}
            <div class="grid area-grid" id="areaGrid"></div>
        </div>
    </section>

    {{-- ── FEATURED PROFESSIONALS ── --}}
  {{--  <section style="padding-bottom:56px">
        <div class="wrap">
            <div class="sec-head">
                <span class="eyebrow">Featured</span>
                <h2>People ready to walk alongside you</h2>
            </div>
        </div>
        Populated by JS: featPros
        <div class="scroller" id="featPros"></div>
    </section> --}}

    {{-- ── DOCTOR QUOTES ── --}}
    <!-- <section class="pad docs">
        <div class="wrap">
            <span class="eyebrow">Why doctors recommend us</span>
            <h2 style="max-width:620px">Because healing extends beyond the consultation room.</h2>
            <div class="quote-grid">
                <div class="quote">
                    <p>"I can treat the illness. Aasra Circle helps my patients carry the fear that comes with it."</p>
                    <div class="who">
                        <span class="a av-1"></span>
                        <div><b>Dr. Amara Osei</b><small>Oncologist</small></div>
                    </div>
                </div>
                <div class="quote">
                    <p>"Recovery sticks when patients feel emotionally supported. I refer without hesitation."</p>
                    <div class="who">
                        <span class="a av-3"></span>
                        <div><b>Dr. Liam Carter</b><small>Rehabilitation Medicine</small></div>
                    </div>
                </div>
                <div class="quote">
                    <p>"Chronic pain is exhausting in ways scans never show. This fills a real gap in care."</p>
                    <div class="who">
                        <span class="a av-2"></span>
                        <div><b>Dr. Priya Nair</b><small>Pain Clinic Lead</small></div>
                    </div>
                </div>
            </div>
            <div class="mt2">
                <a class="btn btn-ghost" onclick="go('healthcare')">For healthcare professionals →</a>
            </div>
        </div>
    </section> -->

    {{-- ── WHY HEALTHCARE PROFESSIONALS REFER ── --}}
   <section class="pad refer-section">
    <div class="wrap">
        
        {{-- Section Header --}}
        <div class="sec-head">
            <span class="eyebrow">Why doctors refer</span>
            <h2>Why Healthcare Professionals Refer to Aasra Circle</h2>
        </div>
        
        {{-- Intro Text --}}
        <div class="refer-intro">
            <p>
                Patients often need more than medical treatment. They need someone to help them navigate uncertainty, 
                lifestyle changes, emotional overwhelm, caregiver stress, and the challenges that come with a health journey.
            </p>
            <p style="margin:0 auto;">
                Aasra Circle complements medical care by providing structured emotional and wellbeing support 
                while allowing healthcare professionals to remain focused on clinical treatment.
            </p>
        </div>

        {{-- Benefits Grid --}}
        <div class="refer-benefits">
            <div class="rb-card">
                <div class="rb-icon">💚</div>
                <p>Supports the emotional side of recovery</p>
            </div>
            <div class="rb-card">
                <div class="rb-icon">🤝</div>
                <p>Encourages patient engagement and adherence</p>
            </div>
            <div class="rb-card">
                <div class="rb-icon">🌿</div>
                <p>Helps caregivers manage stress and burnout</p>
            </div>
            <div class="rb-card">
                <div class="rb-icon">⚡</div>
                <p>Requires no additional workload from healthcare teams</p>
            </div>
            <div class="rb-card">
                <div class="rb-icon">📱</div>
                <p>Simple QR-based referral process</p>
            </div>
            <div class="rb-card">
                <div class="rb-icon">🛡️</div>
                <p>Non-medical, patient-centred support</p>
            </div>
        </div>

        {{-- CTA --}}
      {{-- <div class="refer-cta">
            <a class="btn btn-ghost" onclick="go('healthcare')">For healthcare professionals →</a>
        </div> its also work--}}

        <div class="refer-cta">
            <a class="btn btn-ghost" href="{{ route('healthcare') }}">For healthcare professionals →</a>
        </div>
        
    </div>
</section>

    {{-- ── CAREGIVER INITIATIVE TEASER ── --}}
    <section class="pad">
        <div class="wrap">
            <div class="init-card">
                <div class="ring r1"></div>
                <span class="eyebrow" style="background:rgba(255,255,255,.2);color:#fff">
                    Our caregiver initiative
                </span>
                <h2>The people who care for everyone often care for themselves last.</h2>
                <p>
                    Caring for caregivers is part of our commitment to the community. Eligible caregivers
                    may access specially priced sessions, support programs, and wellbeing resources made just for them.
                </p>
                <a class="btn btn-ghost mt" style="cursor: pointer;" onclick="go('caregivers')">Explore Caregiver Support →</a>
            </div>
        </div>
    </section>

    {{-- ── SAFETY ── --}}
    <section class="pad why-exist">
        <div class="wrap">
            <div class="sec-head center" style="margin:0 auto 44px">
                <span class="eyebrow">Safe &amp; trusted</span>
                <h2>A space designed to feel safe</h2>
            </div>
            <div class="grid safe-grid">
                <div class="safe">
                    <div class="ic">🔒</div>
                    <h3>Confidential</h3>
                    <p>Everything you share stays private. Always.</p>
                </div>
                <div class="safe">
                    <div class="ic">💚</div>
                    <h3>Non-medical support</h3>
                    <p>Emotional support that works alongside — never replaces — your care.</p>
                </div>
                <div class="safe">
                    <div class="ic">✓</div>
                    <h3>Trusted professionals</h3>
                    <p>Every support professional is trained and vetted.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FINAL CTA ── --}}
    <section class="pad final">
        <div class="wrap">
            <div class="final-card">
                <span class="ring r1"></span>
                <span class="ring r2"></span>
                <h2>Support for the journey behind the diagnosis.</h2>
                <p>Take the first gentle step today. We'll be right here.</p>
                <a class="btn btn-ghost" href="{{ route('healthcare') }}">Find Your Support →</a>
            </div>
        </div>
    </section>

    {{-- ── WHY AaSRA CIRCLE EXISTS — FOUNDER STORY ── --}}
<section class="pad founder-section">
    <div class="wrap">
        
        <div class="founder-layout">
            
            {{-- Left: Visual / Quote Mark --}}
            <div class="founder-visual">
                <div class="founder-blob">
                    <svg viewBox="0 0 400 400" fill="none" style="width:100%;height:100%">
                        <circle cx="200" cy="200" r="160" fill="#5f7a66" opacity="0.08"/>
                        <circle cx="170" cy="160" r="55" fill="#5f7a66" opacity="0.9"/>
                        <circle cx="260" cy="180" r="45" fill="#c98a3a" opacity="0.85"/>
                        <path d="M130 340c0-55 42-80 70-80s70 25 70 80z" fill="#5f7a66" opacity="0.35"/>
                        <path d="M160 250c30 22 66 22 96 0" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="founder-quote-mark">"</div>
            </div>
            
            {{-- Right: Story Content --}}
            <div class="founder-content">
                <span class="eyebrow">Our story</span>
                <h2>Why Aasra Circle Exists</h2>
                
                <div class="founder-story-text">
                    <p>
                        We created Aasra Circle after repeatedly seeing a gap in healthcare.
                    </p>
                    <p>
                        People often receive excellent medical treatment, yet many continue to carry fear, uncertainty, loneliness, caregiver stress, and emotional overwhelm on their own.
                    </p>
                    <p>
                        We believe healthcare should support the whole person, not only the condition.
                    </p>
                    <p class="founder-closing">
                        Aasra Circle exists to ensure that no one has to navigate a health journey alone.
                    </p>
                </div>
                
               
            </div>
            
        </div>
          <div class="founder-signature">
                    <span class="sig-line"></span>
                    <p>The Aasra Circle Team</p>
                    <span class="sig-line"></span>
                </div>
        
    </div>
</section>

{{-- ── FAQ ── --}}
<section class="pad faq-section" id="faq">
    <div class="wrap">
        
        {{-- Section Header --}}
        <div class="faq-header">
            <span class="eyebrow">Common questions</span>
            <h2>What people often ask</h2>
            <p class="faq-subtitle">
                Gentle answers to help you take the next step with confidence.
            </p>
        </div>
        
        {{-- FAQ Accordion --}}
        <div class="faq-accordion">
            
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Is Aasra Circle a medical service?</span>
                    <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>No. Aasra Circle provides emotional and wellbeing support and does not diagnose, treat, or replace medical care.</p>
                    </div>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Do I need a doctor's referral?</span>
                    <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>No. You may join directly, although many people are referred by healthcare professionals.</p>
                    </div>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Can caregivers access support?</span>
                    <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>Yes. Caregivers are welcome to access support services.</p>
                    </div>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Is my information confidential?</span>
                    <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>Yes. Privacy and confidentiality are central to every support journey.</p>
                    </div>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Does Aasra Circle provide crisis intervention?</span>
                    <span class="faq-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>No. Individuals experiencing an emergency should contact emergency services or crisis support resources immediately.</p>
                        <a class="faq-link" onclick="go('immediate')">
                            <span>View crisis resources</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
        
        {{-- Bottom CTA --}}
        <div class="faq-cta">
            <p>Still have questions?</p>
            <a class="btn btn-primary" href="{{ ('contact') }}">Get in touch →</a>
        </div>
        
    </div>
</section>

</div>
{{-- END HOME PAGE --}}



{{-- ══════════════════════════════════════════════════════
     PROFILE PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="profile">
    <div class="wrap" style="padding-top:28px">
        <span class="back" onclick="go('find')">← Back to results</span>
        <div class="prof-layout">
            <div>
                <div class="prof-hero">
                    <span class="avatar av-1" style="border-radius:32px;width:120px;height:120px"></span>
                    <div>
                        <span class="chip">★ 4.9 · walked 120+ journeys</span>
                        <h1 style="margin:10px 0 4px">Meet Maya Fernandes</h1>
                        <p class="muted" style="font-weight:600;color:var(--sage-deep)">Cancer &amp; recovery journeys · Emotional overwhelm</p>
                        <p class="muted mt" style="font-size:15px">Supporting people through life's most challenging transitions with compassion, understanding, and practical guidance.</p>
                        <div class="tag-row mt">
                            <span class="chip">English</span>
                            <span class="chip">Portuguese</span>
                            <span class="chip">8 yrs</span>
                            <span class="chip">Online</span>
                        </div>
                    </div>
                </div>
                <div class="prof-block">
                    <h3>About</h3>
                    <p class="muted">I walk alongside people facing serious illness and the weight that comes with it. My role isn't to fix or advise medically — it's to make sure you never feel alone in the hardest moments. We move at your pace, with warmth and zero judgement.</p>
                </div>
                <div class="prof-block">
                    <h3>Who I work with</h3>
                    <p class="muted">Patients newly diagnosed, those in active treatment, survivors adjusting to life after, and family members carrying the journey too.</p>
                </div>
                <div class="prof-block">
                    <h3>Areas of support</h3>
                    <div class="tag-row">
                        <span class="chip">Cancer &amp; recovery</span>
                        <span class="chip">Emotional overwhelm</span>
                        <span class="chip">Fear &amp; uncertainty</span>
                        <span class="chip">Loss &amp; grief</span>
                    </div>
                </div>
                <div class="prof-block">
                    <h3>Availability</h3>
                    <p class="muted" style="margin-bottom:14px">Thu, June 5 · all times local</p>
                    <div class="cal" id="profCal"></div>
                </div>
                <div class="prof-block">
                    <h3>What people say</h3>
                    <div class="testi">
                        <div class="stars">★★★★★</div>
                        <p>"Maya gave me space to fall apart and somehow put me back together."</p>
                    </div>
                    <div class="testi">
                        <div class="stars">★★★★★</div>
                        <p>"Calm, kind, never rushed. Exactly what I needed after my diagnosis."</p>
                    </div>
                </div>
            </div>
            <div>
                <div class="booking-card">
                    <p class="muted" style="font-size:13px">Book a session</p>
                    <div class="price">Free<span style="font-size:14px;font-family:var(--sans);color:var(--ink-soft)"> first session</span></div>
                    <div style="margin:18px 0">
                        <div class="detail-row"><span>Format</span><b>Online video</b></div>
                        <div class="detail-row"><span>Length</span><b>50 minutes</b></div>
                        <div class="detail-row"><span>Next</span><b>Today, 4:00 PM</b></div>
                    </div>
                    <button class="btn btn-primary btn-block" onclick="go('booking')">Book a Session</button>
                    <button class="btn btn-soft btn-block" style="margin-top:10px" onclick="go('immediate')">Need support now?</button>
                </div>
            </div>
        </div>
    </div>
    <div style="height:60px"></div>
</div>


{{-- ══════════════════════════════════════════════════════
     BOOKING PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="booking">
    <div class="ph-head">
        <div class="wrap">
            <span class="back" onclick="go('profile')">← Back</span>
            <h1>Book your session</h1>
        </div>
    </div>
    <section style="padding:32px 0 80px">
        <div class="wrap" style="max-width:680px">
            <div class="steps-bar">
                <div class="sb on" id="sb1"><span class="num">1</span>Professional</div>
                <span class="sb-line"></span>
                <div class="sb on" id="sb2"><span class="num">2</span>Date &amp; time</div>
                <span class="sb-line"></span>
                <div class="sb" id="sb3"><span class="num">3</span>About you</div>
                <span class="sb-line"></span>
                <div class="sb" id="sb4"><span class="num">4</span>Confirm</div>
            </div>
            <div class="card" style="padding:30px">
                {{-- Step 1: Date & Time --}}
                <div class="bk-step active" id="bk1">
                    <div class="sess" style="border:none;margin-bottom:18px">
                        <span class="av avatar av-1" style="border-radius:14px"></span>
                        <div><b>Maya Fernandes</b><small>Cancer &amp; recovery · 50 min · Online</small></div>
                    </div>
                    <h3 style="font-size:21px;margin-bottom:8px">Choose a date &amp; time</h3>
                    <p class="muted" style="margin-bottom:16px">Thu, June 5</p>
                    <div class="cal" id="bookCal"></div>
                    <div class="field" style="margin-top:22px">
                        <label>Session format</label>
                        <div class="fmt-opts">
                            <div class="fmt on" onclick="pickFmt(this)">
                                <span class="em">🎥</span>
                                <b>Online video</b>
                                <small>From home, fully private</small>
                            </div>
                            <div class="fmt" onclick="pickFmt(this)">
                                <span class="em">📞</span>
                                <b>Voice call</b>
                                <small>Just talk, no camera</small>
                            </div>
                        </div>
                    </div>
                    <div class="flex mt2">
                        <button class="btn btn-primary" onclick="bkStep(2)">Continue →</button>
                    </div>
                </div>

                {{-- Step 2: About You --}}
                <div class="bk-step" id="bk2">
                    <h3 style="font-size:21px;margin-bottom:6px">A few gentle details</h3>
                    <p class="muted" style="margin-bottom:20px">Only what helps your professional support you.</p>
                    <div class="field"><label>First name</label><input placeholder="What should we call you?"></div>
                    <div class="field"><label>Email</label><input type="email" placeholder="you@email.com"></div>
                    <div class="field">
                        <label>What brings you here? <span class="muted">(optional)</span></label>
                        <textarea rows="3" placeholder="Share as little or as much as you like…"></textarea>
                    </div>
                    <div class="flex mt2">
                        <button class="btn btn-ghost" onclick="bkStep(1)">← Back</button>
                        <button class="btn btn-primary" onclick="bkStep(3)">Review →</button>
                    </div>
                </div>

                {{-- Step 3: Confirm --}}
                <div class="bk-step" id="bk3">
                    <h3 style="font-size:21px;margin-bottom:18px">Confirm your session</h3>
                    <div class="detail-row"><span>Professional</span><b>Maya Fernandes</b></div>
                    <div class="detail-row"><span>Date</span><b>Thursday, June 5</b></div>
                    <div class="detail-row"><span>Time</span><b>4:00 PM</b></div>
                    <div class="detail-row"><span>Format</span><b>Online video · 50 min</b></div>
                    <div class="detail-row"><span>Cost</span><b>Free first session</b></div>
                    <div class="flex mt2">
                        <button class="btn btn-ghost" onclick="bkStep(2)">← Back</button>
                        <button class="btn btn-primary" onclick="go('confirm')">Confirm booking</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     CONFIRMATION PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="confirm">
    <section style="padding:64px 0 90px">
        <div class="wrap">
            <div class="confirm">
                <div class="badge">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none">
                        <path d="M5 13l4 4L19 7" stroke="#5f7a66" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h1 style="font-size:38px">You're all set.</h1>
                <p class="muted mt" style="font-size:17px">
                    Maya is looking forward to walking alongside you.
                    Take a breath — you've taken a kind step for yourself.
                </p>
                <div class="card" style="padding:26px;text-align:left;margin:30px 0">
                    <div class="sess" style="border:none">
                        <span class="av avatar av-1" style="border-radius:14px"></span>
                        <div><b>Maya Fernandes</b><small>Cancer &amp; recovery support</small></div>
                    </div>
                    <div class="detail-row"><span>Date</span><b>Thursday, June 5 · 4:00 PM</b></div>
                    <div class="detail-row"><span>Format</span><b>Online video · 50 min</b></div>
                    <div class="detail-row" style="border:none"><span>Link</span><b>Sent to your email</b></div>
                </div>
                <div class="flex" style="justify-content:center">
                    <button class="btn btn-primary">📅 Add to calendar</button>
                    <button class="btn btn-ghost" style="background:#25d36622;color:#1a7a43;border-color:#25d36644">💬 WhatsApp support</button>
                </div>
                <p class="muted mt2" style="font-size:14px">
                    📧 A confirmation has been emailed to you. Reschedule any time from your dashboard.
                </p>
                <div class="mt2">
                    <button class="btn btn-soft" onclick="go('patient')">Go to my dashboard →</button>
                </div>
            </div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     HEALTHCARE PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="healthcare">
    <div class="ph-head">
        <div class="wrap">
            <span class="eyebrow">For healthcare professionals</span>
            <h1>Because healing extends<br>beyond the consultation room.</h1>
            <p>Healthcare professionals often witness the emotional impact of illness, recovery, chronic conditions,
               and caregiving. Aasra Circle provides a trusted support pathway that complements medical care.</p>
            <div class="flex mt2">
                <a class="btn btn-primary" onclick="go('contact')">Request partnership →</a>
                <a class="btn btn-ghost" onclick="scrollTo2('refproc')">How referrals work</a>
            </div>
        </div>
    </div>
    <section class="pad">
        <div class="wrap">
            <div class="sec-head">
                <span class="eyebrow">Why refer</span>
                <h2>Patients often need support with…</h2>
            </div>
            <div class="grid area-grid" id="refAreas"></div>
        </div>
    </section> 

    
    <section class="pad why-exist" id="refproc">
        <div class="wrap">
            <div class="sec-head center" style="margin:0 auto 44px">
                <span class="eyebrow">How referrals work</span>
                <h2>Simple. Safe. Patient-centered.</h2>
            </div>
            <div class="steps">
                <div class="step"><div class="n"></div><h4>Recommend Aasra Circle</h4><p>Mention us as a supportive next step.</p></div>
                <div class="step"><div class="n"></div><h4>Share a QR or card</h4><p>Hand over a referral card or scan code.</p></div>
                <div class="step"><div class="n"></div><h4>Patient books directly</h4><p>They choose who feels right, on their terms.</p></div>
                <div class="step"><div class="n"></div><h4>You continue clinical care</h4><p>We provide the emotional support layer.</p></div>
            </div>
            <div class="card" style="padding:34px;margin-top:36px">
                <div class="qr-box">
                    <div class="qr">
                        <svg viewBox="0 0 100 100">
                            <rect width="100" height="100" fill="#fff"/>
                            <g fill="#2c322d">
                                <rect x="6" y="6" width="22" height="22"/>
                                <rect x="12" y="12" width="10" height="10" fill="#fff"/>
                                <rect x="72" y="6" width="22" height="22"/>
                                <rect x="78" y="12" width="10" height="10" fill="#fff"/>
                                <rect x="6" y="72" width="22" height="22"/>
                                <rect x="12" y="78" width="10" height="10" fill="#fff"/>
                                <rect x="40" y="10" width="6" height="6"/>
                                <rect x="52" y="10" width="6" height="6"/>
                                <rect x="40" y="40" width="20" height="6"/>
                                <rect x="66" y="40" width="6" height="20"/>
                                <rect x="40" y="66" width="6" height="28"/>
                                <rect x="56" y="56" width="6" height="6"/>
                                <rect x="72" y="66" width="22" height="6"/>
                                <rect x="72" y="82" width="6" height="12"/>
                                <rect x="88" y="78" width="6" height="16"/>
                            </g>
                        </svg>
                    </div>
                    <div>
                        <h3 style="font-size:24px;margin-bottom:8px">Your clinic's referral kit</h3>
                        <p class="muted">Partner clinics receive printed referral cards and a unique QR code that takes patients straight to the right support — no logins, no admin, no clinical liability.</p>
                        <a class="btn btn-soft mt" onclick="go('contact')">Request your kit</a>
                    </div>
                </div>
            </div>
        </div>
        
    </section>



</div>


{{-- ══════════════════════════════════════════════════════
     CAREGIVERS PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="caregivers">
    <section class="cg-hero pad">
        <div class="wrap">
            <span class="eyebrow">For caregivers</span>
            <h1 style="font-size:clamp(32px,5.5vw,54px);max-width:760px">
                The people who care for everyone often care for themselves last.
            </h1>
            <p class="muted mt" style="font-size:18px;max-width:580px">
                Behind every patient is often someone carrying invisible weight. Caregiving can be deeply
                meaningful — but also exhausting, lonely, and overwhelming. You deserve support too.
            </p>
            <div class="cg-roles">
                <span class="chip">A spouse</span>
                <span class="chip">A parent</span>
                <span class="chip">A child</span>
                <span class="chip">A sibling</span>
                <span class="chip">A friend</span>
            </div>
            <a class="btn btn-amber mt" onclick="go('find')">Explore Caregiver Support →</a>
        </div>
    </section>
    <section class="pad">
        <div class="wrap">
            <div class="init-card">
                <span class="ring r1"></span><span class="ring r2"></span>
                <span class="eyebrow" style="background:rgba(255,255,255,.2);color:#fff">Our caregiver initiative</span>
                <h2>Because support should not stop with the patient.</h2>
                <p>At Aasra Circle, caring for caregivers is part of our commitment to the community. Through our caregiver support initiative, eligible caregivers may access:</p>
                <div class="init-perks">
                    <div class="perk">💛 Specially priced support sessions</div>
                    <div class="perk">🤝 Caregiver support programs</div>
                    <div class="perk">📣 Community wellbeing campaigns</div>
                    <div class="perk">📚 Resources made for caregivers</div>
                </div>
                <a class="btn btn-ghost" onclick="go('contact')">See if you're eligible →</a>
            </div>
        </div>
    </section>
    <section class="pad why-exist">
        <div class="wrap">
            <div class="story">
                <div class="story-art" style="background:linear-gradient(150deg,var(--sand),var(--sage-soft))"></div>
                <div>
                    <h3>You can't pour from an empty cup.</h3>
                    <p class="muted">Caregiver burnout is real, and it's quiet. Aasra Circle gives you a confidential space to set down the weight for a while — with someone who understands the exhaustion, the guilt, and the love all tangled together.</p>
                    <a class="btn btn-primary mt" onclick="go('find')">Find caregiver support →</a>
                </div>
            </div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     ABOUT PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="about">
    <div class="ph-head">
        <div class="wrap">
            <span class="eyebrow">Our story</span>
            <h1>Why Aasra Circle was created.</h1>
            <p>Modern healthcare has made extraordinary progress in treating illness. Yet many people still struggle with the emotional impact of what they're experiencing.</p>
        </div>
    </div>
    <section class="pad">
        <div class="wrap">
            <div class="story">
                <div class="story-art"></div>
                <div>
                    <h3>Bridging a real gap</h3>
                    <p class="muted">Patients often leave appointments carrying questions, fears, frustrations, and uncertainties that medicine alone cannot address. Aasra Circle was created to bridge that gap — not by replacing healthcare, not by providing medical treatment, but by offering compassionate human support alongside it.</p>
                    <p class="muted" style="font-family:var(--serif);font-style:italic;font-size:19px;color:var(--ink)">Because healing involves more than the body.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="pad why-exist">
        <div class="wrap">
            <div class="vm-grid">
                <div class="vm vision">
                    <h3>🌅 Our vision</h3>
                    <p>To ensure that no one has to navigate a health journey alone. We envision a world where emotional support becomes a natural part of healthcare — where every patient, caregiver, and family member has access to compassionate human support alongside medical care.</p>
                </div>
                <div class="vm mission">
                    <h3>🧭 Our mission</h3>
                    <p>Aasra Circle bridges the gap between healthcare and emotional wellbeing. We work alongside doctors, hospitals, clinics, and healthcare professionals to connect patients and caregivers with trusted support professionals. Our goal: to make support accessible when people need it most.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="pad final">
        <div class="wrap">
            <div class="final-card">
                <span class="ring r1"></span>
                <h2>Healthcare treats the condition. We support the person.</h2>
                <a class="btn btn-ghost mt" onclick="go('find')">Find support →</a>
            </div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     RESOURCES PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="resources">
    <div class="ph-head">
        <div class="wrap">
            <h1>Support, guidance &amp; practical insights.</h1>
            <p>Gentle reads to help you through the emotional side of a health journey — for patients, caregivers and families.</p>
        </div>
    </div>
    <section class="pad">
        <div class="wrap">
            {{-- Populated by JS --}}
            <div class="res-grid" id="resGrid"></div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     IMMEDIATE / URGENT HELP PAGE
══════════════════════════════════════════════════════ --}}
<div class="page" id="immediate">
    <section style="padding:40px 0 90px">
        <div class="wrap" style="max-width:720px">
            <span class="back" onclick="go('home')">← Home</span>
            <h1 style="font-size:38px;margin-bottom:8px">Need urgent help?</h1>
            <p class="muted" style="font-size:17px;margin-bottom:28px">
                Take a slow breath. If things feel overwhelming, support is available immediately below.
            </p>
            <div class="alert">
                <span class="ic">⚠️</span>
                <div>
                    <h3>If you or someone else may be at immediate risk of harm</h3>
                    <p class="muted">Please contact emergency services or a local crisis support service immediately. Aasra Circle is not an emergency or crisis intervention service.</p>
                </div>
            </div>
            <h3 style="font-size:22px;margin-bottom:14px">Emergency &amp; crisis support</h3>
            <div class="help-row">
                <div><b>Emergency services</b><p>Immediate danger — police, fire, ambulance</p></div>
                <a class="btn btn-primary btn-sm">Call 112 / 911</a>
            </div>
            <div class="help-row">
                <div><b>Crisis &amp; suicide support</b><p>Free, confidential, 24/7 listening support</p></div>
                <a class="btn btn-ghost btn-sm">Find your line</a>
            </div>
            <div class="help-row">
                <div><b>Domestic &amp; safety support</b><p>Confidential help if you feel unsafe</p></div>
                <a class="btn btn-ghost btn-sm">Get help</a>
            </div>
            <div class="card" style="padding:26px;margin-top:24px;background:var(--sage-tint);text-align:center">
                <p class="muted" style="margin-bottom:14px">When you're ready, a support professional can walk with you through what's ahead.</p>
                <button class="btn btn-primary" onclick="go('find')">Find ongoing support</button>
            </div>
        </div>
    </section>
</div>


{{-- ══════════════════════════════════════════════════════
     PATIENT DASHBOARD
══════════════════════════════════════════════════════ --}}
<div class="page" id="patient">
    <div class="wrap" style="padding:32px 0 90px">
        <p class="greet">Hello, Sam 🌿</p>
        <p class="muted" style="margin-bottom:28px">Here's your circle of support.</p>
        <div class="dash-layout">
            <aside class="side">
                <a class="on">🏠 Overview</a>
                <a>📅 Sessions</a>
                <a>📖 Resources</a>
                <a>💬 Messages</a>
                <a>⚙️ Settings</a>
                <a style="margin-top:8px;color:var(--sage-deep)" onclick="go('find')">＋ Find new support</a>
            </aside>
            <div>
                <div class="dcard" style="margin-bottom:18px">
                    <h4>📅 Upcoming session</h4>
                    <div class="sess">
                        <span class="av avatar av-1" style="border-radius:14px"></span>
                        <div><b>Maya Fernandes</b><small>Thu, June 5 · 4:00 PM · Online</small></div>
                        <span style="margin-left:auto"><button class="btn btn-soft btn-sm">Join</button></span>
                    </div>
                </div>
                <div class="dash-grid">
                    <div class="dcard">
                        <h4>🕊️ Past sessions</h4>
                        <div class="sess"><span class="av avatar av-3" style="border-radius:14px"></span><div><b>Maya Fernandes</b><small>May 28 · completed</small></div></div>
                        <div class="sess"><span class="av avatar av-3" style="border-radius:14px"></span><div><b>Maya Fernandes</b><small>May 21 · completed</small></div></div>
                    </div>
                    <div class="dcard">
                        <h4>📖 For you</h4>
                        <p class="muted" style="font-size:14px;margin-bottom:10px">Gentle reads, picked for your journey.</p>
                        <a class="chip" style="margin-bottom:8px;display:flex" onclick="go('resources')">Adapting to life after diagnosis</a>
                        <a class="chip" style="display:flex" onclick="go('resources')">Living with uncertainty</a>
                    </div>
                    <div class="dcard">
                        <h4>💬 Messages</h4>
                        <div class="sess" style="border:none">
                            <span class="av avatar av-1" style="border-radius:14px"></span>
                            <div><b>Maya</b><small>"Looking forward to Thursday 🌿"</small></div>
                        </div>
                    </div>
                    <div class="dcard" style="background:var(--sage-tint)">
                        <h4>🌱 A gentle reminder</h4>
                        <p class="muted" style="font-size:15px">You showed up for yourself this week. That counts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════════════════
     COUNSELOR / PROFESSIONAL DASHBOARD
══════════════════════════════════════════════════════ --}}
<div class="page" id="counselor">
    <div class="wrap" style="padding:32px 0 90px">
        <p class="greet">Welcome back, Maya</p>
        <p class="muted" style="margin-bottom:28px">3 sessions today · 2 new requests</p>
        <div class="dash-layout">
            <aside class="side">
                <a class="on">🏠 Overview</a>
                <a>📅 Appointments</a>
                <a>👋 Requests</a>
                <a>🕐 Availability</a>
                <a>📝 Notes</a>
                <a>👤 Profile</a>
            </aside>
            <div>
                <div class="dash-grid">
                    <div class="dcard">
                        <h4>📅 Today</h4>
                        <div class="sess">
                            <span class="av avatar av-2" style="border-radius:14px"></span>
                            <div><b>Sam R.</b><small>4:00 PM · Cancer journey · Online</small></div>
                            <span style="margin-left:auto"><button class="btn btn-soft btn-sm">Start</button></span>
                        </div>
                        <div class="sess">
                            <span class="av avatar av-4" style="border-radius:14px"></span>
                            <div><b>Dana K.</b><small>5:30 PM · Caregiver support</small></div>
                        </div>
                    </div>
                    <div class="dcard">
                        <h4>👋 New requests</h4>
                        <div class="sess">
                            <span class="av avatar av-5" style="border-radius:14px"></span>
                            <div><b>Anon · grief support</b><small>Prefers evenings</small></div>
                            <span style="margin-left:auto"><button class="btn btn-soft btn-sm">Accept</button></span>
                        </div>
                    </div>
                    <div class="dcard">
                        <h4>🕐 Availability</h4>
                        <p class="muted" style="font-size:14px;margin-bottom:12px">This week · 12 open slots</p>
                        <div class="cal" id="counCal"></div>
                    </div>
                    <div class="dcard">
                        <h4>👤 Profile</h4>
                        <p class="muted" style="font-size:14px;margin-bottom:6px">Visible · ★ 4.9 · 120+ journeys</p>
                        <div class="tag-row">
                            <span class="chip">Cancer</span>
                            <span class="chip">Grief</span>
                        </div>
                        <button class="btn btn-soft btn-sm" style="margin-top:14px">Edit profile</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>

.refer-section {
    padding: 0px 0;
    position: relative;
    overflow: hidden;
}

/* Soft organic background blob — matches your hero pattern */
.refer-section::before {
    content: '';
    position: absolute;
    top: -120px;
    right: -80px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(95, 122, 102, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.refer-section::after {
    content: '';
    position: absolute;
    bottom: -100px;
    left: -60px;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(201, 138, 58, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

/* ── Header ── */
.refer-header {
    text-align: center;
    margin-bottom: 48px;
    position: relative;
    z-index: 1;
}

.refer-header .eyebrow {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(95, 122, 102, 0.1);
    color: #5f7a66;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
    margin-bottom: 20px;
}

.refer-header h2 {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 700;
    color: #2c322d;
    line-height: 1.25;
    max-width: 680px;
    margin: 0 auto;
}

/* ── Intro Text ── */
.refer-intro {
    max-width: 1215px;
    margin: 0 0 56px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.refer-intro p {
    font-size: 17px;
    line-height: 1.75;
    color: #5a635c;
    margin: 0 0 18px 0;
}

.refer-intro p:last-child {
    margin: 0 auto;
    color: #4a534c;
    font-weight: 500;
}

/* ── Benefits Grid ── */
.refer-benefits {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 48px;
    position: relative;
    z-index: 1;
}

.rb-card {
    background: #fff;
    border-radius: 20px;
    padding: 28px 24px;
    text-align: center;
    border: 1px solid rgba(95, 122, 102, 0.08);
    box-shadow: 0 2px 16px rgba(44, 50, 45, 0.04);
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* Soft top accent line */
.rb-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 20%;
    right: 20%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #5f7a66, transparent);
    opacity: 0;
    transition: opacity 0.35s ease;
    border-radius: 0 0 4px 4px;
}

.rb-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(44, 50, 45, 0.1);
    border-color: rgba(95, 122, 102, 0.15);
}

.rb-card:hover::before {
    opacity: 0.4;
}

.rb-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 16px;
    background: linear-gradient(135deg, #f0f4f1 0%, #e8ede9 100%);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    transition: all 0.35s ease;
}

.rb-card:hover .rb-icon {
    background: linear-gradient(135deg, #5f7a66 0%, #4a6352 100%);
    transform: scale(1.08);
}

.rb-card:hover .rb-icon {
    /* Emoji color inversion trick for hover */
    filter: brightness(1.1);
}

.rb-card p {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #3a423d;
    line-height: 1.5;
}

/* ── CTA ── */
.refer-cta {
    text-align: center;
    position: relative;
    z-index: 1;
}

.refer-cta .btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border: 1.5px solid #5f7a66;
    color: #5f7a66;
    background: transparent;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.refer-cta .btn-ghost:hover {
    background: #5f7a66;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(95, 122, 102, 0.25);
}

/* ═══════════════════════════════════════════════════════
   RESPONSIVE
   ═══════════════════════════════════════════════════════ */

@media (max-width: 768px) {
    .refer-section {
        padding: 56px 0;
    }
    
    .refer-benefits {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    
    .rb-card {
        padding: 22px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        text-align: left;
    }
    
    .rb-icon {
        margin: 0;
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        font-size: 22px;
        border-radius: 14px;
    }
    
    .rb-card p {
        font-size: 14px;
    }
    
    .refer-intro p {
        font-size: 15px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .refer-benefits {
        grid-template-columns: repeat(2, 1fr);
    }
}


/* ═══════════════════════════════════════════════════════
   WHO WE SUPPORT — HEALTH JOURNEYS — AASRA CIRCLE THEME
   ═══════════════════════════════════════════════════════ */

.support-section {
    padding: 0px 0 15px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, #fafbf9 0%, #f5f7f4 100%);
}

/* Organic background shapes */
.support-section::before {
    content: '';
    position: absolute;
    top: 60px;
    left: -100px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(95, 122, 102, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.support-section::after {
    content: '';
    position: absolute;
    bottom: 40px;
    right: -80px;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(201, 138, 58, 0.05) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

/* ── Header ── */
.support-header {
    text-align: center;
    margin-bottom: 52px;
    position: relative;
    z-index: 1;
}

.support-header .eyebrow {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(95, 122, 102, 0.1);
    color: #5f7a66;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
    margin-bottom: 20px;
}

.support-header h2 {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 700;
    color: #2c322d;
    line-height: 1.25;
    max-width: 700px;
    margin: 0 auto 20px;
}

.support-subtitle {
    font-size: 17px;
    line-height: 1.7;
    color: #5a635c;
    max-width: 640px;
    margin: 0 auto;
}

/* ── Journeys Grid ── */
.journeys-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 44px;
    position: relative;
    z-index: 1;
}

.journey-card {
    background: #fff;
    border-radius: 20px;
    padding: 28px 22px;
    text-align: center;
    border: 1px solid rgba(95, 122, 102, 0.06);
    box-shadow: 0 2px 12px rgba(44, 50, 45, 0.03);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* Soft organic accent on hover */
.journey-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, #5f7a66, transparent);
    border-radius: 0 0 4px 4px;
    transition: width 0.4s ease;
    opacity: 0.5;
}

.journey-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 48px rgba(44, 50, 45, 0.08);
    border-color: rgba(95, 122, 102, 0.12);
}

.journey-card:hover::before {
    width: 60%;
}

/* Alternate card hover accent colors */
.journey-card:nth-child(even):hover::before {
    background: linear-gradient(90deg, transparent, #c98a3a, transparent);
}

.journey-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 18px;
    position: relative;
}

.journey-icon svg {
    width: 100%;
    height: 100%;
}

.journey-card h4 {
    margin: 0 0 8px 0;
    font-size: 15px;
    font-weight: 700;
    color: #2c322d;
    line-height: 1.3;
}

.journey-card p {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: #6b756d;
}

/* ── Bottom Note ── */
.support-note {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 28px;
    position: relative;
    z-index: 1;
}

.support-note p {
    font-size: 15px;
    line-height: 1.7;
    color: #5a635c;
    font-style: italic;
    font-family: var(--serif, Georgia, serif);
}

/* ── Doctor Hint ── */
.doctor-hint {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 16px 28px;
    background: rgba(95, 122, 102, 0.06);
    border-radius: 14px;
    max-width: fit-content;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    border: 1px dashed rgba(95, 122, 102, 0.15);
}

.hint-dot {
    width: 8px;
    height: 8px;
    background: #5f7a66;
    border-radius: 50%;
    flex-shrink: 0;
    animation: pulse-dot 2s ease-in-out infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.2); }
}

.doctor-hint p {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #4a6352;
    letter-spacing: 0.2px;
}

/* ═══════════════════════════════════════════════════════
   RESPONSIVE
   ═══════════════════════════════════════════════════════ */

@media (max-width: 1024px) {
    .journeys-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .support-section {
        padding: 56px 0;
    }

    .journeys-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .journey-card {
        padding: 22px 20px;
        display: flex;
        align-items: center;
        gap: 18px;
        text-align: left;
    }

    .journey-icon {
        margin: 0;
        flex-shrink: 0;
        width: 52px;
        height: 52px;
    }

    .journey-card h4 {
        font-size: 15px;
        margin-bottom: 4px;
    }

    .journey-card p {
        font-size: 13px;
    }

    .support-subtitle {
        font-size: 15px;
    }

    .doctor-hint {
        padding: 14px 20px;
        margin: 0 16px;
    }

    .doctor-hint p {
        font-size: 13px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .journey-card {
        padding: 24px 20px;
    }

    .journey-icon {
        width: 56px;
        height: 56px;
    }
}

/* ═══════════════════════════════════════════════════════
   WHY AASRA CIRCLE EXISTS — FOUNDER STORY — AASRA THEME
   ═══════════════════════════════════════════════════════ */

.founder-section {
    padding: 0px 0;
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, #f8faf7 0%, #f0f3ee 100%);
}

.founder-section::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -60px;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(95, 122, 102, 0.07) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.founder-section::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: -40px;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(201, 138, 58, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.founder-layout {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 1;
}

.founder-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}

.founder-blob {
    width: 320px;
    height: 320px;
    position: relative;
    animation: gentle-float 6s ease-in-out infinite;
}

@keyframes gentle-float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-12px) rotate(2deg); }
}

.founder-quote-mark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -60%);
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 180px;
    font-weight: 400;
    color: rgba(95, 122, 102, 0.12);
    line-height: 1;
    pointer-events: none;
    user-select: none;
}

.founder-content {
    padding-right: 20px;
}

.founder-content .eyebrow {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(95, 122, 102, 0.1);
    color: #5f7a66;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
    margin-bottom: 20px;
}

.founder-content h2 {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 700;
    color: #2c322d;
    line-height: 1.25;
    margin: 0 0 32px 0;
}

.founder-story-text {
    margin-bottom: 36px;
}

.founder-story-text p {
    font-size: 17px;
    line-height: 1.8;
    color: #4a534c;
    margin: 0 0 18px 0;
    font-family: Georgia, 'Times New Roman', serif;
    font-style: italic;
}

.founder-closing {
    font-size: 19px !important;
    font-weight: 600;
    color: #2c322d !important;
    font-style: normal !important;
    margin-top: 24px;
    padding-left: 20px;
    border-left: 3px solid #5f7a66;
}

.founder-signature {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-left: 420px;
}

.sig-line {
    display: block;
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #5f7a66, transparent);
    border-radius: 2px;
}

.founder-signature p {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #5f7a66;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

@media (max-width: 900px) {
    .founder-section { padding: 60px 0; }
    .founder-layout { grid-template-columns: 1fr; gap: 40px; text-align: center; }
    .founder-visual { min-height: 240px; order: -1; }
    .founder-blob { width: 220px; height: 220px; }
    .founder-quote-mark { font-size: 120px; }
    .founder-content { padding-right: 0; }
    .founder-story-text p { font-size: 16px; }
    .founder-closing { font-size: 17px !important; text-align: left; padding-left: 16px; }
    .founder-signature { justify-content: center; }
}

@media (max-width: 480px) {
    .founder-blob { width: 180px; height: 180px; }
    .founder-quote-mark { font-size: 90px; }
    .founder-story-text p { font-size: 15px; }
    .founder-closing { font-size: 16px !important; }
}

/* ═══════════════════════════════════════════════════════
   FAQ SECTION — AASRA CIRCLE THEME
   ═══════════════════════════════════════════════════════ */

.faq-section {
    padding: 80px 0;
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, #fafbf9 0%, #f5f7f4 100%);
}

.faq-section::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -60px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(95, 122, 102, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.faq-section::after {
    content: '';
    position: absolute;
    bottom: -40px;
    left: -40px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(201, 138, 58, 0.05) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.faq-header {
    text-align: center;
    margin-bottom: 52px;
    position: relative;
    z-index: 1;
}

.faq-header .eyebrow {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(95, 122, 102, 0.1);
    color: #5f7a66;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
    margin-bottom: 20px;
}

.faq-header h2 {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 700;
    color: #2c322d;
    line-height: 1.25;
    margin: 0 0 16px 0;
}

.faq-subtitle {
    font-size: 17px;
    line-height: 1.7;
    color: #5a635c;
    max-width: 480px;
    margin: 0 auto;
}

.faq-accordion {
    max-width: 720px;
    margin: 0 auto 48px;
    position: relative;
    z-index: 1;
}

.faq-item {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(95, 122, 102, 0.08);
    box-shadow: 0 2px 12px rgba(44, 50, 45, 0.03);
    margin-bottom: 14px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: rgba(95, 122, 102, 0.15);
    box-shadow: 0 4px 20px rgba(44, 50, 45, 0.06);
}

.faq-item.active {
    border-color: rgba(95, 122, 102, 0.2);
    box-shadow: 0 8px 32px rgba(44, 50, 45, 0.08);
}

.faq-question {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 28px;
    background: none;
    border: none;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    transition: all 0.3s ease;
}

.faq-question span:first-child {
    font-size: 16px;
    font-weight: 600;
    color: #2c322d;
    line-height: 1.4;
    flex: 1;
}

.faq-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: linear-gradient(135deg, #f0f4f1, #e8ede9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #5f7a66;
    flex-shrink: 0;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.faq-icon svg {
    width: 16px;
    height: 16px;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.faq-item.active .faq-icon {
    background: linear-gradient(135deg, #5f7a66, #4a6352);
    color: #fff;
    transform: rotate(45deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    opacity: 0;
}

.faq-item.active .faq-answer {
    max-height: 300px;
    opacity: 1;
}

.faq-answer-inner {
    padding: 0 28px 24px;
}

.faq-answer-inner p {
    margin: 0;
    font-size: 15px;
    line-height: 1.7;
    color: #4a534c;
}

.faq-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 14px;
    font-size: 14px;
    font-weight: 600;
    color: #5f7a66;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.faq-link:hover {
    color: #3d5244;
    gap: 10px;
}

.faq-link svg {
    width: 16px;
    height: 16px;
}

.faq-cta {
    text-align: center;
    position: relative;
    z-index: 1;
}

.faq-cta p {
    font-size: 15px;
    color: #6b756d;
    margin: 0 0 16px 0;
}

.faq-cta .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    background: linear-gradient(135deg, #5f7a66, #4a6352);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(95, 122, 102, 0.25);
}

.faq-cta .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(95, 122, 102, 0.35);
}

@media (max-width: 768px) {
    .faq-section { padding: 56px 0; }
    .faq-header h2 { font-size: 26px; }
    .faq-subtitle { font-size: 15px; }
    .faq-question { padding: 18px 20px; }
    .faq-question span:first-child { font-size: 15px; }
    .faq-answer-inner { padding: 0 20px 20px; }
    .faq-answer-inner p { font-size: 14px; }
    .faq-icon { width: 28px; height: 28px; }
    .faq-icon svg { width: 14px; height: 14px; }
}

.hero-subline {
    padding: 20px 0 28px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.hero-subline p {
    margin: 0;
    font-size: clamp(15px, 2vw, 18px);
    line-height: 1.6;
    color: #5a635c;
    font-weight: 500;
    max-width: 720px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .hero-subline { padding: 16px 0 24px; }
    .hero-subline p { font-size: 14px; padding: 0 16px; }
}

</style>

<script>
function toggleFaq(button) {
    const item = button.parentElement;
    const isActive = item.classList.contains('active');
    
    // Close all other items
    document.querySelectorAll('.faq-item.active').forEach(activeItem => {
        if (activeItem !== item) {
            activeItem.classList.remove('active');
        }
    });
    
    // Toggle current item
    item.classList.toggle('active', !isActive);
}
    </script>
@endsection 