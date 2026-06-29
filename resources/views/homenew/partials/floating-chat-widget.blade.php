{{-- ═══════════════════════════════════════════════════════════════
     FLOATING CHAT WIDGET — COMPLETE CLEAN VERSION
     Usage: @include('partials.floating-chat-widget')
═══════════════════════════════════════════════════════════════ --}}
@auth
<style>
:root {
    --fcw-primary:      #06b6d4;
    --fcw-primary-dark: #0891b2;
    --fcw-grad:         linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --fcw-shadow:       0 20px 60px rgba(6,182,212,0.28);
    --fcw-radius:       20px;
    --fcw-w:            720px;
    --fcw-h:            560px;
    --fcw-left-w:       260px;
}

#fcwFileInput{
    display:none !important;
}

/* ── TRIGGER BUTTON — always bottom-left ── */
.fcw-trigger {
    position: fixed;
    bottom: 24px;
    left: 24px;
    right: auto;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}
.fcw-btn {
    width: 60px; height: 60px;
    border-radius: 50%;
    background: var(--fcw-grad);
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 8px 32px rgba(6,182,212,0.45);
    transition: all 0.3s cubic-bezier(.34,1.56,.64,1);
    position: relative; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-btn:hover { transform: scale(1.1) translateY(-2px); }
.fcw-btn svg { width: 26px; height: 26px; color: #fff; transition: all 0.3s; pointer-events: none; }
.fcw-btn .icon-close { display: none; }
.fcw-btn.open .icon-chat  { display: none; }
.fcw-btn.open .icon-close { display: block; }
.fcw-btn::before {
    content: '';
    position: absolute; inset: -4px; border-radius: 50%;
    background: var(--fcw-grad); opacity: 0; z-index: -1;
    animation: fcwPulse 2.5s ease-out infinite;
}
@keyframes fcwPulse {
    0%   { transform: scale(1); opacity: 0.5; }
    100% { transform: scale(1.65); opacity: 0; }
}
.fcw-trigger-badge {
    position: absolute; top: -5px; right: -5px;
    min-width: 20px; height: 20px; border-radius: 999px;
    background: #ef4444; color: #fff;
    font-size: 0.62rem; font-weight: 800;
    align-items: center; justify-content: center;
    padding: 0 5px; border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(239,68,68,0.4);
    display: none; z-index: 2;
}
.fcw-tooltip {
    background: #1f2937; color: #fff;
    font-size: 0.78rem; font-weight: 600;
    padding: 6px 14px; border-radius: 50px;
    white-space: nowrap; pointer-events: none;
    opacity: 0; transform: translateY(6px);
    transition: all 0.22s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.fcw-trigger:hover .fcw-tooltip { opacity: 1; transform: translateY(0); }

/* ── MAIN PANEL ── */
.fcw-panel {
    position: fixed;
    bottom: 96px; left: 24px; right: auto;
    width: var(--fcw-w); height: var(--fcw-h);
    max-width: calc(100vw - 48px);
    max-height: calc(100vh - 120px);
    background: #fff;
    border-radius: var(--fcw-radius);
    box-shadow: var(--fcw-shadow), 0 0 0 1px rgba(0,0,0,0.05);
    border: 1px solid #e5e7eb;
    z-index: 99998;
    display: flex; overflow: hidden;
    opacity: 0;
    transform: translateY(16px) scale(0.96);
    pointer-events: none;
    transition: all 0.28s cubic-bezier(.34,1.56,.64,1);
    transform-origin: bottom left;
}
.fcw-panel.open {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
}

/* ── LEFT PANE ── */
.fcw-left {
    width: var(--fcw-left-w);
    border-right: 1px solid #e5e7eb;
    display: flex; flex-direction: column;
    background: #f8fafc; flex-shrink: 0;
    transition: transform 0.28s ease, opacity 0.28s ease;
}
.fcw-left-header {
    padding: 14px 16px;
    background: var(--fcw-grad);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: space-between;
}
.fcw-left-header-info { display: flex; align-items: center; gap: 10px; }
.fcw-left-header-av {
    width: 34px; height: 34px; border-radius: 50%;
    background: rgba(255,255,255,0.25);
    border: 2px solid rgba(255,255,255,0.4);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: #fff;
    overflow: hidden; flex-shrink: 0;
}
.fcw-left-header-av img { width: 100%; height: 100%; object-fit: cover; }
.fcw-lh-name { font-size: 0.88rem; font-weight: 700; color: #fff; line-height: 1.2; }
.fcw-lh-sub  { font-size: 0.68rem; color: rgba(255,255,255,0.78); margin-top: 1px; }
.fcw-close-btn {
    width: 30px; height: 30px; border-radius: 50%;
    background: rgba(255,255,255,0.18); border: none;
    color: #fff; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-close-btn:hover { background: rgba(255,255,255,0.32); transform: rotate(90deg); }
.fcw-close-btn svg { width: 15px; height: 15px; pointer-events: none; }

/* Search */
.fcw-left-search { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; flex-shrink: 0; }
.fcw-sw {
    display: flex; align-items: center; gap: 8px;
    background: #fff; border-radius: 22px;
    padding: 7px 13px;
    border: 1.5px solid #e5e7eb; transition: all 0.2s;
}
.fcw-sw:focus-within { border-color: var(--fcw-primary); box-shadow: 0 0 0 3px rgba(6,182,212,0.1); }
.fcw-sw svg { width: 14px; height: 14px; color: #9ca3af; flex-shrink: 0; pointer-events: none; }
.fcw-sw input {
    background: transparent; border: none; outline: none;
    font-size: 0.8rem; color: #374151; width: 100%;
    -webkit-appearance: none;
}
.fcw-sw input::placeholder { color: #9ca3af; }

/* Contact list */
.fcw-contact-list { flex: 1; overflow-y: auto; -webkit-overflow-scrolling: touch; }
.fcw-contact-list::-webkit-scrollbar { width: 3px; }
.fcw-contact-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

.fcw-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; height: 100%;
    padding: 28px 16px; text-align: center; gap: 10px;
}
.fcw-empty-icon  { font-size: 38px; }
.fcw-empty-title { font-size: 0.85rem; font-weight: 700; color: #6b7280; }
.fcw-empty-sub   { font-size: 0.73rem; color: #9ca3af; line-height: 1.5; }

.fcw-ci {
    display: flex; align-items: center; gap: 10px; text-align: justify;
    padding: 10px 12px; cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s; position: relative;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-ci:hover  { background: #ecfeff; }
.fcw-ci.active { background: #ecfeff; border-left: 3px solid var(--fcw-primary); }
.fcw-ci-av {
    width: 38px; height: 38px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: #fff;
    flex-shrink: 0; position: relative;
} 
.fcw-ci-dot {
    position: absolute; bottom: 1px; right: 1px;
    width: 9px; height: 9px; border-radius: 50%;
    border: 2px solid #fff; background: #9ca3af; transition: background 0.3s;
}
.fcw-ci-dot.online  { background: #22c55e; }
.fcw-ci-dot.offline { background: #9ca3af; }
.fcw-ci-info { flex: 1; min-width: 0; }
.fcw-ci-name { font-size: 0.8rem; font-weight: 600; color: #1f2937; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.fcw-ci-prev { font-size: 0.68rem; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
.fcw-ci-meta { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; flex-shrink: 0; }
.fcw-ci-time { font-size: 0.62rem; color: #9ca3af; }
.fcw-ci-badge {
    background: var(--fcw-grad); color: #fff;
    font-size: 0.6rem; font-weight: 700;
    min-width: 17px; height: 17px; border-radius: 999px;
    display: flex; align-items: center; justify-content: center; padding: 0 4px;
}

/* ── RIGHT PANE ── */
.fcw-right {
    flex: 1; display: flex; flex-direction: column;
    min-width: 0; background: #fff; position: relative;
    transition: transform 0.28s ease, opacity 0.28s ease;
}

/* Chat header */
.fcw-chat-hdr {
    padding: 11px 14px;
    border-bottom: 1px solid #f0f0f0;
    display: flex; align-items: center; gap: 10px;
    flex-shrink: 0; background: #fff;
}
.fcw-chat-av {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.fcw-chat-name   { font-size: 0.87rem; font-weight: 700; color: #1f2937; }
.fcw-chat-status { font-size: 0.7rem; color: #9ca3af; display: flex; align-items: center; gap: 4px; }
.fcw-chat-status.online { color: #22c55e; }
.fcw-chat-status .fcw-hdot {
    width: 6px; height: 6px; border-radius: 50%;
    background: currentColor; display: inline-block; flex-shrink: 0;
}
.fcw-hdr-actions { display: flex; align-items: center; gap: 5px; margin-left: auto; }
.fcw-hbtn {
    width: 30px; height: 30px; border-radius: 8px;
    background: #f3f4f6; border: 1px solid #e5e7eb;
    color: #6b7280; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s; text-decoration: none; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-hbtn:hover { background: #ecfeff; color: var(--fcw-primary); border-color: var(--fcw-primary); }
.fcw-hbtn svg { width: 14px; height: 14px; pointer-events: none; }

/* Messages */
.fcw-msgs {
    flex: 1; overflow-y: auto; min-height: 0;
    padding: 12px 14px;
    display: flex; flex-direction: column; gap: 8px;
    background: #f8fafc;
    -webkit-overflow-scrolling: touch;
}
.fcw-msgs::-webkit-scrollbar { width: 3px; }
.fcw-msgs::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

.fcw-loading {
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 8px; padding: 40px 0;
}
.fcw-spinner {
    width: 22px; height: 22px;
    border: 2.5px solid #e5e7eb; border-top-color: var(--fcw-primary);
    border-radius: 50%; animation: fcwSpin 0.7s linear infinite;
}
@keyframes fcwSpin { to { transform: rotate(360deg); } }

.fcw-date-div { display: flex; align-items: center; gap: 8px; margin: 4px 0; }
.fcw-date-div::before, .fcw-date-div::after { content: ''; flex: 1; height: 1px; background: #e5e7eb; }
.fcw-date-div span {
    font-size: 0.64rem; color: #9ca3af; font-weight: 600;
    background: #f1f5f9; padding: 2px 10px; border-radius: 10px; white-space: nowrap;
}

.fcw-row { display: flex; gap: 7px; max-width: 85%; }
.fcw-row.incoming { align-self: flex-start; }
.fcw-row.outgoing { align-self: flex-end; flex-direction: row-reverse; }
.fcw-row-av {
    width: 24px; height: 24px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 9px; font-weight: 700; color: #fff;
    flex-shrink: 0; align-self: flex-end;
}
.fcw-row-body { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.fcw-bubble {
    padding: 8px 13px; border-radius: 16px;
    font-size: 0.8rem; line-height: 1.5; word-break: break-word;
}
.fcw-row.incoming .fcw-bubble {
    background: #fff; border: 1px solid #e5e7eb;
    border-bottom-left-radius: 4px; color: #374151;
}
.fcw-row.outgoing .fcw-bubble {
    background: var(--fcw-grad); color: #fff;
    border-bottom-right-radius: 4px;
    box-shadow: 0 2px 8px rgba(6,182,212,0.22);
}
.fcw-meta { font-size: 0.6rem; color: #9ca3af; display: flex; align-items: center; gap: 3px; }
.fcw-row.outgoing .fcw-meta { justify-content: flex-end; }
.fcw-tick { width: 12px; height: 12px; }
.fcw-tick.seen      { color: #22c55e; }
.fcw-tick.delivered { color: #9ca3af; }

/* Media */
.fcw-img { max-width: 170px; border-radius: 10px; cursor: pointer; display: block; }
.fcw-alink {
    display: flex; align-items: center; gap: 7px;
    font-size: 0.75rem; padding: 7px 11px;
    border-radius: 10px; text-decoration: none; max-width: 190px;
}
.fcw-row.incoming .fcw-alink { background: #fff; border: 1px solid #e5e7eb; color: #374151; }
.fcw-row.outgoing .fcw-alink { background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.2); }

/* Typing */
.fcw-typing-row { display: flex; gap: 7px; align-self: flex-start; }
.fcw-typing-bub {
    background: #fff; border: 1px solid #e5e7eb;
    border-radius: 14px; padding: 9px 12px;
    display: flex; gap: 3px; align-items: center;
}
.fcw-tdot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--fcw-primary); opacity: 0.4;
    animation: fcwBounce 1.2s infinite;
}
.fcw-tdot:nth-child(2) { animation-delay: 0.2s; }
.fcw-tdot:nth-child(3) { animation-delay: 0.4s; }
@keyframes fcwBounce { 0%,80%,100%{transform:translateY(0);opacity:0.4;} 40%{transform:translateY(-5px);opacity:1;} }

/* Empty chat */
.fcw-empty-chat {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 12px; color: #9ca3af; padding: 28px; text-align: center;
}
.fcw-empty-chat-ico   { font-size: 48px; opacity: 0.4; }
.fcw-empty-chat-title { font-size: 0.95rem; font-weight: 600; color: #6b7280; }
.fcw-empty-chat-sub   { font-size: 0.78rem; color: #9ca3af; line-height: 1.6; }

/* File chip */
.fcw-file-chip {
    padding: 7px 14px;
    background: #f0fdff; border-top: 1px dashed #cffafe;
    display: none; align-items: center; gap: 8px;
    font-size: 0.75rem; color: #0891b2; flex-shrink: 0;
}
.fcw-file-chip.active { display: flex; }
.fcw-file-chip button {
    width: 17px; height: 17px; border-radius: 50%;
    background: #0891b2; border: none; color: #fff;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 9px; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}

/* INPUT BAR — critical mobile fix */
.fcw-input-bar {
    padding: 10px 14px;
    border-top: 1px solid #e5e7eb;
    background: #fff;
    display: flex; align-items: center; gap: 8px;
    flex-shrink: 0;
    position: relative; z-index: 10;
    /* iOS safe area */
    padding-bottom: max(10px, env(safe-area-inset-bottom, 10px));
}
.fcw-attach-btn {
    width: 36px; height: 36px; border-radius: 50%;
    background: #f3f4f6; border: 1px solid #e5e7eb;
    color: #6b7280; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-attach-btn:hover { background: #ecfeff; color: var(--fcw-primary); border-color: var(--fcw-primary); }
.fcw-attach-btn svg { width: 15px; height: 15px; pointer-events: none; }

.fcw-input {
    flex: 1; min-width: 0;
    padding: 9px 14px;
    border: 1.5px solid #e5e7eb; border-radius: 22px;
    /* iOS 16px — zoom prevent */
    font-size: 16px; color: #1f2937; outline: none;
    background: #f9fafb; transition: all 0.2s; height: 40px;
    -webkit-appearance: none;
    -webkit-user-select: text; user-select: text;
    touch-action: auto;
}
.fcw-input:focus { border-color: var(--fcw-primary); background: #fff; box-shadow: 0 0 0 3px rgba(6,182,212,0.1); }
.fcw-input::placeholder { color: #9ca3af; }

.fcw-send-btn {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--fcw-grad); border: none; color: #fff;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transform: rotate(85deg);
    box-shadow: 0 3px 10px rgba(6,182,212,0.4);
    transition: all 0.2s; flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
.fcw-send-btn:hover   { transform: scale(1.08) rotate(85deg); }
.fcw-send-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.fcw-send-btn svg { width: 15px; height: 15px; pointer-events: none; }

/* ══════════════════════════════════════
   DESKTOP large screens
══════════════════════════════════════ */
@media (min-width: 1400px) {
    :root { --fcw-w: 800px; --fcw-h: 620px; --fcw-left-w: 280px; }
    .fcw-panel { bottom: 110px; left: 32px; }
    .fcw-trigger { bottom: 32px; left: 32px; }
}

/* ══════════════════════════════════════
   TABLET — 769 to 900
══════════════════════════════════════ */
@media (max-width: 900px) {
    :root { --fcw-left-w: 220px; }
}

/* ══════════════════════════════════════
   TABLET PORTRAIT — max 768px
══════════════════════════════════════ */
@media (max-width: 768px) {
    :root {
        --fcw-w: calc(100vw - 32px);
        --fcw-h: calc(100vh - 130px);
        --fcw-left-w: 210px;
    }
    .fcw-panel {
        bottom: 84px; left: 16px;
        max-width: none; max-height: none;
        border-radius: 16px;
    }
    .fcw-trigger { bottom: 16px; left: 16px; }
    .fcw-btn { width: 54px; height: 54px; }
    .fcw-btn svg { width: 22px; height: 22px; }
    .fcw-tooltip { display: none; }
}

/* ══════════════════════════════════════
   MOBILE — max 480px
   Full screen slide panels
══════════════════════════════════════ */
@media (max-width: 480px) {
    :root {
        --fcw-w: calc(100vw - 12px);
        --fcw-h: calc(100vh - 96px);
    }

    .fcw-trigger {
        bottom: 14px !important;
        left: 14px !important;
    }
    .fcw-btn { width: 52px !important; height: 52px !important; }

    .fcw-panel {
        position: fixed !important;
        bottom: 76px !important;
        left: 6px !important; right: 6px !important;
        width: auto !important;
        height: calc(100vh - 92px) !important;
        max-height: none !important; max-width: none !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        display: flex !important;
    }

    /* Left pane — absolute full screen */
    .fcw-left {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        border-right: none !important;
        z-index: 5 !important;
        border-radius: 16px !important;
        transition: transform 0.28s ease, opacity 0.28s ease !important;
        pointer-events: auto !important;
    }
    .fcw-left.slide-out {
        transform: translateX(-100%) !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    /* Right pane — absolute full screen, starts hidden */
    .fcw-right {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        z-index: 4 !important;
        border-radius: 16px !important;
        transform: translateX(100%) !important;
        opacity: 0 !important;
        pointer-events: none !important;
        transition: transform 0.28s ease, opacity 0.28s ease !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
    }
    .fcw-right.slide-in {
        transform: translateX(0) !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        z-index: 10 !important;
    }

    /* Messages scroll */
    .fcw-msgs {
        flex: 1 !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        min-height: 0 !important;
    }

    /* Input bar — bottom of right pane */
    .fcw-input-bar {
        position: relative !important;
        z-index: 15 !important;
        flex-shrink: 0 !important;
        pointer-events: auto !important;
        padding: 10px 12px !important;
        padding-bottom: max(10px, env(safe-area-inset-bottom, 10px)) !important;
    }

    /* Bigger tap targets */
    .fcw-attach-btn {
        width: 42px !important; height: 42px !important;
        min-width: 42px !important;
    }
    .fcw-send-btn {
        width: 44px !important; height: 44px !important;
        min-width: 44px !important;
    }
    .fcw-input {
        height: 42px !important;
        font-size: 16px !important;
    }

    /* File input — iOS compatible */
    #fcwFileInput {
        position: absolute !important;
        top: -9999px !important; left: -9999px !important;
        width: 1px !important; height: 1px !important;
        opacity: 0 !important;
    }
}

/* ══════════════════════════════════════
   ALL TOUCH DEVICES
══════════════════════════════════════ */
@media (hover: none) and (pointer: coarse) {
    .fcw-input-bar,
    .fcw-input,
    .fcw-send-btn,
    .fcw-attach-btn,
    .fcw-ci,
    .fcw-close-btn {
        pointer-events: auto !important;
        touch-action: manipulation;
    }
    .fcw-msgs, .fcw-contact-list {
        -webkit-overflow-scrolling: touch;
        overflow-y: auto;
    }
}
</style>

{{-- TRIGGER BUTTON --}}
<div class="fcw-trigger" id="fcwTrigger">
    <span class="fcw-tooltip">Talk Mindly</span>
    <button class="fcw-btn" id="fcwBtn" id="fcwToggleBtn" aria-label="Open chat">
        <svg class="icon-chat" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 12h.01M12 12h.01M16 12h.01M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/>
        </svg>
        <svg class="icon-close" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <span class="fcw-trigger-badge" id="fcwTriggerBadge"></span>
    </button>
</div>

{{-- PANEL --}}
<div class="fcw-panel" id="fcwPanel">

    {{-- LEFT PANE --}}
    <div class="fcw-left" id="fcwLeft">
        <div class="fcw-left-header">
            <div class="fcw-left-header-info">
                <div class="fcw-left-header-av">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('public/'.auth()->user()->profile_photo) }}" alt="">
                    @else
                        {{ strtoupper(substr(auth()->user()->nick_name ?? auth()->user()->full_name ?? 'U', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div class="fcw-lh-name">Messages</div>
                    <div class="fcw-lh-sub">{{ auth()->user()->nick_name ?? auth()->user()->full_name }}</div>
                </div>
            </div>
            <button class="fcw-close-btn" id="fcwCloseBtn" aria-label="Close">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="fcw-left-search">
            <div class="fcw-sw">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Search users..." id="fcwSearchInput"
                       autocomplete="off" inputmode="search">
            </div>
        </div>

        <div class="fcw-contact-list" id="fcwContactList">
            <div class="fcw-empty">
                <div class="fcw-spinner" style="width:20px;height:20px;"></div>
                <div class="fcw-empty-title">Loading...</div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANE --}}
    <div class="fcw-right" id="fcwRight">

        <div class="fcw-chat-hdr" id="fcwChatHdr" style="display:none;">
            <button class="fcw-hbtn" id="fcwBackBtn" aria-label="Back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <div class="fcw-chat-av" id="fcwChatAv" style="background:#06b6d4;">?</div>
            <div style="flex:1;min-width:0;">
                <div class="fcw-chat-name" id="fcwChatName">-</div>
                <div class="fcw-chat-status" id="fcwChatStatus">
                    <span class="fcw-hdot"></span>
                    <span id="fcwChatStatusTxt">Offline</span>
                </div>
            </div>
            <div class="fcw-hdr-actions">
                <a class="fcw-hbtn" id="fcwFullLink" href="{{ route('chat.index') }}" title="Full chat">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="fcw-empty-chat" id="fcwEmptyChat">
            <div class="fcw-empty-chat-ico">💬</div>
            <div class="fcw-empty-chat-title">Select a conversation</div>
            <div class="fcw-empty-chat-sub">Click any user to start chatting</div>
        </div>

        <div class="fcw-msgs" id="fcwMsgs" style="display:none;">
            <div class="fcw-loading"><div class="fcw-spinner"></div></div>
        </div>

        <div class="fcw-file-chip" id="fcwFileChip">
            <span id="fcwChipIco">📎</span>
            <span id="fcwChipName" style="flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span>
            <button id="fcwChipRemove">×</button>
        </div>

        <div class="fcw-input-bar" id="fcwInputBar" style="display:none;">
            <input type="file" id="fcwFileInput"
                   accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.7z">
            <button class="fcw-attach-btn" id="fcwAttachBtn" aria-label="Attach file">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
            </button>
            <input type="text" class="fcw-input" id="fcwMsgInput"
                   placeholder="Type a message..." inputmode="text" autocomplete="off">
            <button class="fcw-send-btn" id="fcwSendBtn" aria-label="Send">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </div>

    </div>
</div>

<script>
(function () {
'use strict';

const ME_ID  = {{ auth()->id() }};
const CSRF   = "{{ csrf_token() }}";

let isOpen        = false;
let currentChat   = null;
let lastMsgId     = 0;
let globalLast    = 0;
let pollTimer     = null;
let globTimer     = null;
let allUsers      = [];
let selectedFile  = null;
let isMobile      = false;

function checkMobile() { isMobile = window.innerWidth <= 480; }

/* ── ELEMENTS ── */
const $ = id => document.getElementById(id);
const panel      = $('fcwPanel');
const btn        = $('fcwBtn');
const leftPane   = $('fcwLeft');
const rightPane  = $('fcwRight');
const contactList= $('fcwContactList');
const msgs       = $('fcwMsgs');
const inputBar   = $('fcwInputBar');
const chatHdr    = $('fcwChatHdr');
const emptyChat  = $('fcwEmptyChat');
const msgInput   = $('fcwMsgInput');
const sendBtn    = $('fcwSendBtn');
const fileInput  = $('fcwFileInput');
const attachBtn  = $('fcwAttachBtn');
const fileChip   = $('fcwFileChip');
const chipName   = $('fcwChipName');
const chipIco    = $('fcwChipIco');
const chipRemove = $('fcwChipRemove');
const closeBtn   = $('fcwCloseBtn');
const backBtn    = $('fcwBackBtn');
const badge      = $('fcwTriggerBadge');
const searchInp  = $('fcwSearchInput');

/* ── TOGGLE ── */
function toggle() {
    isOpen = !isOpen;
    panel.classList.toggle('open', isOpen);
    btn.classList.toggle('open', isOpen);
    if (isOpen) {
        checkMobile();
        loadUsers();
        startGlobal();
    } else {
        stopPoll(); stopGlobal();
        if (isMobile) { leftPane.classList.remove('slide-out'); rightPane.classList.remove('slide-in'); }
    }
}

/* ── LOAD USERS ── */
function loadUsers() {
    contactList.innerHTML = '<div class="fcw-empty"><div class="fcw-spinner" style="width:20px;height:20px;"></div><div class="fcw-empty-title">Loading...</div></div>';
    fetch('{{ route("chat.widget.users") }}', {
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(d => { allUsers = d.users || []; renderList(allUsers); })
    .catch(() => {
        contactList.innerHTML = '<div class="fcw-empty"><div class="fcw-empty-icon">⚠️</div><div class="fcw-empty-title">Failed to load</div></div>';
    });
}

function getRiskBadge(risk) {
    risk = String(risk || '').trim().toLowerCase();
    const risks = {
        well:            { color: '#15803d', bg: '#dcfce7', text: 'Well' },
        low:             { color: '#2563eb', bg: '#dbeafe', text: 'Low' },
        moderate:        { color: '#d97706', bg: '#fef3c7', text: 'Moderate' },
        high:            { color: '#dc2626', bg: '#fee2e2', text: 'High' },
        'not attempted': { color: '#6b7280', bg: '#f3f4f6', text: ' ' }
    };
    return risks[risk] || { color: '#6b7280', bg: '#f3f4f6', text: risk || '' };
}

function renderList(users) {
    if (!users.length) {
        contactList.innerHTML = '<div class="fcw-empty"><div class="fcw-empty-icon">👤</div><div class="fcw-empty-title">No users found</div></div>';
        return;
    }
    contactList.innerHTML = users.map(u => `
        <div class="fcw-ci" data-id="${u.id}">
            <div class="fcw-ci-av" style="background:${u.color};">
                ${esc(u.initials)}
                <span class="fcw-ci-dot ${u.online?'online':'offline'}" id="fcw-dot-${u.id}"></span>
            </div>
            <div class="fcw-ci-info">
			{{--  <div class="fcw-ci-name">${esc(u.nick||u.name)}</div> --}}
				<div class="fcw-ci-name" style="display:flex;align-items:center;gap:6px;">
    ${esc(u.nick||u.name)}
    ${u.riskLevel ? `<span style="
        font-size:10px;
        padding:2px 7px;
        border-radius:20px;
        background:${getRiskBadge(u.riskLevel).bg};
        color:${getRiskBadge(u.riskLevel).color};
        font-weight:600;
        white-space:nowrap;>
    ">${getRiskBadge(u.riskLevel).text}</span>` : ''}
</div>
                <div class="fcw-ci-prev" id="fcw-prev-${u.id}">${esc(u.preview||'Click to chat')}</div>
            </div>
            <div class="fcw-ci-meta">
                <div class="fcw-ci-time" id="fcw-time-${u.id}">${esc(u.time||'')}</div>
                <div class="fcw-ci-badge" id="fcw-badge-${u.id}" style="display:none;"></div>
            </div>
        </div>`).join('');

    /* attach click listeners */
    contactList.querySelectorAll('.fcw-ci').forEach(el => {
        const u = users.find(x => x.id == el.dataset.id);
        if (!u) return;
        el.addEventListener('click', () => openChat(u.id, u.name, u.color, u.initials, u.role, u.nick));
        el.addEventListener('touchend', e => { e.preventDefault(); openChat(u.id, u.name, u.color, u.initials, u.role, u.nick); }, { passive: false });
    });
}

/* ── SEARCH FILTER ── */
searchInp.addEventListener('input', function() {
    const term = this.value.trim().toLowerCase();
    renderList(!term ? allUsers : allUsers.filter(u =>
        (u.name||'').toLowerCase().includes(term) ||
        (u.nick||'').toLowerCase().includes(term)
    ));
});

/* ── OPEN CHAT ── */
function openChat(id, name, color, initials, role, nick) {
    stopPoll();
    currentChat = { id, nick, color, initials, role };
    lastMsgId = 0;

    emptyChat.style.display = 'none';
    msgs.style.display      = 'flex';
    inputBar.style.display  = 'flex';
    chatHdr.style.display   = 'flex';

    const av = $('fcwChatAv');
    av.style.background  = color;
    av.textContent       = initials;
    $('fcwChatName').textContent    = nick || name;
    $('fcwChatStatus').className    = 'fcw-chat-status';
    $('fcwChatStatusTxt').textContent = 'Connecting...';

    contactList.querySelectorAll('.fcw-ci').forEach(el => el.classList.toggle('active', el.dataset.id == id));

    const b = $(`fcw-badge-${id}`);
    if (b) { b.style.display = 'none'; b.textContent = ''; }

    checkMobile();
    if (isMobile) {
        leftPane.classList.add('slide-out');
        rightPane.classList.add('slide-in');
        /* enforce after transition */
        setTimeout(() => {
            rightPane.style.zIndex       = '10';
            rightPane.style.pointerEvents = 'auto';
            inputBar.style.zIndex        = '15';
            inputBar.style.pointerEvents = 'auto';
        }, 300);
    }

    msgs.innerHTML = '<div class="fcw-loading"><div class="fcw-spinner"></div></div>';
    clearFile();

    fetch(`{{ url('chat/messages') }}/${id}`, {
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => { renderMsgs(data.messages||{}); if(data.online) updateStatus(data.online); startPoll(); })
    .catch(() => { msgs.innerHTML = '<div style="text-align:center;padding:24px;font-size:0.78rem;color:#9ca3af;">Could not load messages.</div>'; });
}

/* ── BACK ── */
function backToContacts() {
    stopPoll();
    currentChat = null;
    emptyChat.style.display = 'flex';
    msgs.style.display      = 'none';
    inputBar.style.display  = 'none';
    chatHdr.style.display   = 'none';
    contactList.querySelectorAll('.fcw-ci').forEach(el => el.classList.remove('active'));
    if (isMobile) {
        leftPane.classList.remove('slide-out');
        rightPane.classList.remove('slide-in');
        rightPane.style.zIndex = '';
        rightPane.style.pointerEvents = '';
        inputBar.style.zIndex  = '';
        inputBar.style.pointerEvents = '';
    }
}

/* ── RENDER MESSAGES ── */
function renderMsgs(grouped) {
    msgs.innerHTML = '';
    let maxId = 0;
    Object.entries(grouped).forEach(([date, list]) => {
        const d = document.createElement('div');
        d.className = 'fcw-date-div';
        d.innerHTML = `<span>${date}</span>`;
        msgs.appendChild(d);
        list.forEach(msg => { msgs.appendChild(buildRow(msg)); if(msg.id>maxId) maxId=msg.id; });
    });
    lastMsgId = maxId;
    if (maxId > globalLast) globalLast = maxId;

    const ti = document.createElement('div');
    ti.id = 'fcwTyping'; ti.className = 'fcw-typing-row'; ti.style.display = 'none';
    ti.innerHTML = `<div class="fcw-row-av" style="background:${currentChat?.color||'#06b6d4'};">${currentChat?.initials||'?'}</div>
        <div class="fcw-typing-bub"><div class="fcw-tdot"></div><div class="fcw-tdot"></div><div class="fcw-tdot"></div></div>`;
    msgs.appendChild(ti);
    scrollBottom();
}

function buildRow(msg) {
    const row = document.createElement('div');
    row.className = `fcw-row ${msg.direction}`;
    row.dataset.msgId = msg.id;
    let tick = '';
    if (msg.direction==='outgoing') {
        const cls = msg.seen==='1'?'seen':'delivered';
        tick = `<svg class="fcw-tick ${cls}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;
    }
    let body = '';
    if (msg.file_url) body += buildMedia(msg);
    if (msg.text)     body += `<div class="fcw-bubble">${esc(msg.text)}</div>`;
    row.innerHTML = `
        <div class="fcw-row-av" style="background:${msg.color};">${msg.initials}</div>
        <div class="fcw-row-body">${body}<div class="fcw-meta">${msg.time} ${tick}</div></div>`;
    return row;
}

function buildMedia(msg) {
    const type = msg.file_type||'file', url = msg.file_url, name = msg.file_name||'Attachment';
    if (type==='image')  return `<img class="fcw-img" src="${url}" alt="${esc(name)}" onclick="window.open('${url}','_blank')" loading="lazy">`;
    if (type==='video')  return `<video style="max-width:170px;border-radius:10px;" controls preload="metadata"><source src="${url}"><a href="${url}" target="_blank">Download</a></video>`;
    const icons = {pdf:'📄',doc:'📝',sheet:'📊',audio:'🎵',archive:'🗜️'};
    return `<a class="fcw-alink" href="${url}" download="${esc(name)}" target="_blank">${icons[type]||'📎'} <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(name)}</span></a>`;
}

/* ── FILE ── */
function clearFile() {
    selectedFile = null;
    fileInput.value = '';
    fileChip.classList.remove('active');
}

/* ── SEND ── */
function send() {
    const text = msgInput.value.trim();
    if (!text && !selectedFile) return;
    if (!currentChat) return;
    sendBtn.disabled = true;
    const fd = new FormData();
    fd.append('receiver_id', currentChat.id);
    fd.append('_token', CSRF);
    if (text)         fd.append('message', text);
    if (selectedFile) fd.append('file', selectedFile);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '{{ route("chat.message.send") }}', true);
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.onload = function() {
        sendBtn.disabled = false;
        let data; try { data=JSON.parse(xhr.responseText); } catch(e) { clearFile(); return; }
        if (data.success) {
            msgInput.value = '';
            clearFile();
            const typing = $('fcwTyping');
            msgs.insertBefore(buildRow(data.message), typing);
            if (data.message.id > lastMsgId)  lastMsgId  = data.message.id;
            if (data.message.id > globalLast) globalLast = data.message.id;
            scrollBottom();
            const prev = $(`fcw-prev-${currentChat.id}`);
            const time = $(`fcw-time-${currentChat.id}`);
            if (prev) prev.textContent = data.message.text || '📎 Attachment';
            if (time) time.textContent = 'Just now';
            const ci = contactList.querySelector(`.fcw-ci[data-id="${currentChat.id}"]`);
            if (ci && contactList.firstChild !== ci) contactList.insertBefore(ci, contactList.firstChild);
        }
    };
    xhr.onerror = () => { sendBtn.disabled = false; clearFile(); };
    xhr.send(fd);
}

/* ── POLL ── */
function startPoll()  { stopPoll(); pollTimer = setInterval(poll, 3000); }
function stopPoll()   { if(pollTimer) { clearInterval(pollTimer); pollTimer=null; } }

function poll() {
    if (!currentChat) return;
    fetch(`{{ url('chat/poll') }}/${currentChat.id}?after=${lastMsgId}`, {
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) return;
        const newMsgs = data.new_messages||[];
        if(newMsgs.length){
            const typing = $('fcwTyping');
            newMsgs.forEach(msg=>{
                if(!document.querySelector(`[data-msg-id="${msg.id}"]`)){
                    msgs.insertBefore(buildRow(msg), typing);
                    if(msg.id>lastMsgId)  lastMsgId  = msg.id;
                    if(msg.id>globalLast) globalLast = msg.id;
                }
            });
            scrollBottom();
            const last = newMsgs[newMsgs.length-1];
            const prev = $(`fcw-prev-${currentChat.id}`);
            const time = $(`fcw-time-${currentChat.id}`);
            if(prev) prev.textContent = last.text || '📎 Attachment';
            if(time) time.textContent = 'Just now';
            const ci = contactList.querySelector(`.fcw-ci[data-id="${currentChat.id}"]`);
            if(ci && contactList.firstChild!==ci) contactList.insertBefore(ci, contactList.firstChild);
        }
        (data.seen_message_ids||[]).forEach(id=>{
            const r=document.querySelector(`[data-msg-id="${id}"]`);
            const t=r?.querySelector('.fcw-tick');
            if(t){t.classList.remove('delivered');t.classList.add('seen');}
        });
        if(data.online) updateStatus(data.online);
    }).catch(()=>{});
}

/* ── GLOBAL POLL ── */
function startGlobal()  { stopGlobal(); globalPoll(); globTimer = setInterval(globalPoll, 6000); }
function stopGlobal()   { if(globTimer){clearInterval(globTimer);globTimer=null;} }

function globalPoll() {
    fetch(`{{ route('chat.global.poll') }}?after=${globalLast}`, {
        headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success) return;
        const total = data.total_unread||0;
        badge.textContent = total>99?'99+':total;
        badge.style.display = total>0?'flex':'none';
        const cu = data.contacts_unread||{};
        Object.entries(cu).forEach(([id,count])=>{
            const b=$(`fcw-badge-${id}`);
            if(!b) return;
            const isCurrent = currentChat && currentChat.id===parseInt(id);
            b.textContent   = count>0&&!isCurrent?(count>99?'99+':count):'';
            b.style.display = count>0&&!isCurrent?'flex':'none';
        });
        (data.new_messages||[]).forEach(msg=>{
            if(msg.id>globalLast) globalLast=msg.id;
            const prev=$(`fcw-prev-${msg.contact_id}`);
            const time=$(`fcw-time-${msg.contact_id}`);
            if(prev) prev.textContent=msg.preview||''; 
            if(time) time.textContent=msg.time||'';
            const ci=contactList.querySelector(`.fcw-ci[data-id="${msg.contact_id}"]`);
            if(ci&&contactList.firstChild!==ci) contactList.insertBefore(ci,contactList.firstChild);
        });
    }).catch(()=>{});
}

/* ── STATUS ── */
function updateStatus(info) {
    const el=$('fcwChatStatus'),txt=$('fcwChatStatusTxt');
    if(!el||!txt) return;
    el.className    = 'fcw-chat-status'+(info.online?' online':'');
    txt.textContent = info.online?'Online':(info.label||'Offline');
}

/* ── HELPERS ── */
function scrollBottom() {
    requestAnimationFrame(()=>{ if(msgs) msgs.scrollTop=msgs.scrollHeight; });
}
function esc(t) {
    if(!t) return '';
    return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); 
}

/* ══════════════════════════════════════
   EVENT LISTENERS — no inline onclick
══════════════════════════════════════ */

/* Toggle button */
function addTapListener(el, fn) {
    if (!el) return;
    el.addEventListener('click', fn);
    el.addEventListener('touchend', function(e) { e.preventDefault(); fn(); }, { passive: false });
}

addTapListener(btn, toggle);
addTapListener(closeBtn, toggle);
addTapListener(backBtn, backToContacts);

/* Send */
addTapListener(sendBtn, send);

/* Enter key */
msgInput.addEventListener('keydown', function(e) {
    if (e.key==='Enter'&&!e.shiftKey) { e.preventDefault(); send(); }
});

/* Input focus — scroll bottom on iOS keyboard */
msgInput.addEventListener('focus', function() {
    setTimeout(()=>{ scrollBottom(); }, 400);
}, { passive: true });

/* File attach */
attachBtn.addEventListener('click', function(e) { e.preventDefault(); fileInput.click(); });
attachBtn.addEventListener('touchend', function(e) { e.preventDefault(); fileInput.click(); }, { passive: false });

fileInput.addEventListener('change', function() {
    const file = this.files[0]; if(!file) return;
    if(file.size > 50*1024*1024) { alert('Max 50MB'); this.value=''; return; }
    selectedFile = file;
    chipName.textContent = file.name;
    chipIco.textContent  = file.type.startsWith('image/')?'🖼️':file.type.startsWith('video/')?'🎬':file.type.startsWith('audio/')?'🎵':'📎';
    fileChip.classList.add('active');
});

addTapListener(chipRemove, clearFile);

/* Outside click — close panel */
document.addEventListener('click', function(e) {
    if (isOpen && !e.target.closest('#fcwPanel') && !e.target.closest('#fcwTrigger')) toggle();
});

/* Resize */
window.addEventListener('resize', function() {
    const was = isMobile; checkMobile();
    if(was && !isMobile) {
        leftPane.classList.remove('slide-out');
        rightPane.classList.remove('slide-in');
        rightPane.style.zIndex=''; rightPane.style.pointerEvents='';
        inputBar.style.zIndex='';  inputBar.style.pointerEvents='';
    }
});

/* Visibility change */
document.addEventListener('visibilitychange', function() {
    if(document.hidden) { stopPoll(); stopGlobal(); }
    else { if(currentChat) startPoll(); startGlobal(); }
});

/* Init */
checkMobile();
globalPoll();
globTimer = setInterval(globalPoll, 8000);

})();
</script>

<script>
document.addEventListener('click', function(e){

    const btn = e.target.closest('#tmOpenChat');

    if(btn){

        const floatingBtn = document.getElementById('fcwBtn');

        if(floatingBtn){
            floatingBtn.click();
        }

    }

});
</script>

<script>
document.addEventListener('click', function(e){

    const btn = e.target.closest('#wellOpenChat');

    if(btn){

        const floatingBtn = document.getElementById('fcwBtn');

        if(floatingBtn){
            floatingBtn.click();
        }

    }

});
</script>
@endauth