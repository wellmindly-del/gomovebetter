/* =====================================================
   Asra Circle — Main JavaScript
   ===================================================== */

// ── DATA ──────────────────────────────────────────────
const areas = [
  ["🌿","Living with chronic pain"],
  ["🎗️","Cancer & recovery"],
  ["🌸","Fertility & family-building"],
  ["🔄","Diagnosis adjustment"],
  ["🤲","Caregiver stress & burnout"],
  ["🩹","Recovery after surgery"],
  ["🕊️","Loss & grief"],
  ["🌊","Anxiety & overwhelm"],
  ["✨","Confidence rebuilding"],
  ["🌅","Major life transitions"]
];

const resources = [
  ["🌫️","Living with uncertainty","Finding steadiness when the future feels unclear."],
  ["🤲","Managing caregiver stress","Protecting your own wellbeing while caring for others."],
  ["🌅","Adapting to life after diagnosis","Gentle ways to adjust when everything changes."],
  ["🌱","Building resilience during recovery","Small daily anchors for the long road back."],
  ["💛","Supporting a loved one through illness","How to be present without burning out."],
  ["🌊","Emotional wellbeing during treatment","Carrying the emotional weight of treatment days."]
];

const resColors = [
  "var(--sage-soft)","var(--sand-tint)","#eef3ee",
  "var(--sage-tint)","#f3ece0","#eaf1ec"
];

// ── HELPERS ───────────────────────────────────────────
function areaCards(id, onclick) {
  const g = document.getElementById(id);
  if (!g) return;
  g.innerHTML = areas.map(a =>
    `<div class="area" onclick="${onclick}">
       <div class="em">${a[0]}</div>
       <span>${a[1]}</span>
     </div>`
  ).join('');
}

function proCard(p, wide) {
  return `<div class="${wide ? 'card' : 'pro'}" ${wide ? 'style="border-radius:34px;overflow:hidden"' : ''}>
    <div class="ph"><span class="avatar ${p[5]}"></span></div>
    <div class="body">
      <h4>${p[0]}</h4>
      <div class="spec">${p[1]}</div>
      <div class="meta">
        <span class="chip">${p[2]}</span>
        <span class="chip">${p[3]}</span>
      </div>
      <p class="bio">${p[4]}</p>
      <button class="btn btn-soft btn-block btn-sm" onclick="go('profile')">View Profile</button>
    </div>
  </div>`;
}

function buildSlots(id) {
  const slots = ["9:00","10:30","12:00","1:30","3:00","4:00","5:30","6:30"];
  const c = document.getElementById(id);
  if (!c) return;
  c.innerHTML = slots.map((s, i) =>
    `<div class="slot ${i === 5 ? 'on' : ''}"
      onclick="this.parentNode.querySelectorAll('.slot').forEach(x=>x.classList.remove('on'));this.classList.add('on')">
      ${s}
    </div>`
  ).join('');
}

// ── PAGE NAVIGATION ───────────────────────────────────
function go(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const el = document.getElementById(id);
  if (el) el.classList.add('active');
  window.scrollTo({ top: 0, behavior: 'instant' });
  document.querySelectorAll('.mobnav button').forEach(b =>
    b.classList.toggle('on', b.dataset.p === id)
  );
}

function scrollTo2(id) {
  const e = document.getElementById(id);
  if (e) e.scrollIntoView({ behavior: 'smooth' });
}

// ── BOOKING STEPS ─────────────────────────────────────
function bkStep(n) {
  document.querySelectorAll('.bk-step').forEach(s => s.classList.remove('active'));
  document.getElementById('bk' + n).classList.add('active');
  for (let i = 1; i <= 4; i++) {
    document.getElementById('sb' + i).classList.toggle('on', i <= n + 1);
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function pickFmt(el) {
  el.parentNode.querySelectorAll('.fmt').forEach(f => f.classList.remove('on'));
  el.classList.add('on');
}

// ── INIT ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
  // Build area grids
  areaCards('areaGrid', "go('find')");
  areaCards('refAreas', "go('healthcare')");

  // Build pro card scrollers & grids
  const featPros = document.getElementById('featPros');
  if (featPros) featPros.innerHTML = pros.map(p => proCard(p, false)).join('');

  // Build resources grid
  const resGrid = document.getElementById('resGrid');
  if (resGrid) {
    resGrid.innerHTML = resources.map((r, i) =>
      `<div class="res" onclick="go('resources')">
         <div class="cover" style="background:${resColors[i]}">${r[0]}</div>
         <div class="body">
           <h4>${r[1]}</h4>
           <p>${r[2]}</p>
           <span class="read">Read →</span>
         </div>
       </div>`
    ).join('');
  }

  // Build calendar slots
  ['profCal', 'bookCal', 'counCal'].forEach(buildSlots);

  // Filter option toggling
  document.querySelectorAll('.fg').forEach(g => {
    g.addEventListener('click', e => {
      if (e.target.classList.contains('fopt')) {
        g.querySelectorAll('.fopt').forEach(o => o.classList.remove('on'));
        e.target.classList.add('on');
      }
    });
  });
});