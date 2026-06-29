<?php $__env->startSection('title', 'Find Support'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head">
    <div class="wrap">
        <span class="back"><a href="<?php echo e(route('home')); ?>">← Home</a></span>
        <h1>Find the support that fits your journey.</h1>
        <p>Every person's experience is different. Browse our network of trusted support professionals
           and find someone who understands what you're going through.</p>
    </div>
</div>

<section style="padding:30px 0 80px">
    <div class="wrap">

        <form method="GET" action="<?php echo e(route('therapists.all')); ?>" id="filterForm" onsubmit="event.preventDefault(); fetchResults(1);">
            
            
            <div class="searchbar">
                🔍<input 
                    type="text" 
                    name="search" 
                    placeholder="Search by journey, name or language…"
                    value="<?php echo e(request('search')); ?>"
                    autocomplete="off">
            </div>

            <button type="button" class="btn btn-ghost filter-toggle"
                    onclick="document.getElementById('filt').classList.toggle('show')">
                ⚙ Filters
            </button>

            <div class="find-layout">
                <aside class="filters" id="filt">
                    <div class="filter-card">

                        
                        <div class="fg">
                            <div class="fg-header">
                                <label>Journey / area</label>
                                <button type="button" class="reset-btn" onclick="resetGroup('specialization')">Reset</button>
                            </div>
                            <div class="fopts" id="specOpts">
                                <span class="fopt <?php echo e(!request('specialization') ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'specialization', '')">All</span>
                                <?php $__currentLoopData = $specializations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="fopt <?php echo e(request('specialization') == $spec ? 'on' : ''); ?>" 
                                          onclick="setFilter(this, 'specialization', '<?php echo e($spec); ?>')"><?php echo e($spec); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <?php
                            $selectedLangs = is_array(request('language')) ? request('language') : 
                                             (request('language') ? [request('language')] : []);
                        ?>

                        <div class="fg">
                            <div class="fg-header">
                                <label>Language</label>
                                <button type="button" class="reset-btn" onclick="resetGroup('language')">Reset</button>
                            </div>
                            <div class="fopts fopts-check" id="langOpts">
                                <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="fopt-check">
                                        <input type="checkbox" name="language[]" value="<?php echo e($lang); ?>" 
                                            <?php echo e(in_array($lang, $selectedLangs) ? 'checked' : ''); ?>>
                                        <span><?php echo e($lang); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php if(count($selectedLangs) > 0): ?>
                                <div class="selected-count"><?php echo e(count($selectedLangs)); ?> selected</div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="fg">
                            <div class="fg-header">
                                <label>Gender</label>
                                <button type="button" class="reset-btn" onclick="resetGroup('gender')">Reset</button>
                            </div>
                            <div class="fopts" id="genderOpts">
                                <span class="fopt <?php echo e(!request('gender') ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'gender', '')">Any</span>
                                <?php $__currentLoopData = $genders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="fopt <?php echo e(request('gender') == $g ? 'on' : ''); ?>" 
                                          onclick="setFilter(this, 'gender', '<?php echo e($g); ?>')"><?php echo e($g); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div class="fg">
                            <div class="fg-header">
                                <label>Availability</label>
                                <button type="button" class="reset-btn" onclick="resetGroup('availability')">Reset</button>
                            </div>
                            <div class="fopts" id="availOpts">
                                <span class="fopt <?php echo e(!request('availability') ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'availability', '')">Any</span>
                                <span class="fopt <?php echo e(request('availability') == 'This week' ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'availability', 'This week')">This week</span>
                                <span class="fopt <?php echo e(request('availability') == 'Evenings' ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'availability', 'Evenings')">Evenings</span>
                                <span class="fopt <?php echo e(request('availability') == 'Weekends' ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'availability', 'Weekends')">Weekends</span>
                            </div>
                        </div>

                        
                        <div class="fg">
                            <div class="fg-header">
                                <label>Experience</label>
                                <button type="button" class="reset-btn" onclick="resetGroup('experience')">Reset</button>
                            </div>
                            <div class="fopts" id="expOpts">
                                <span class="fopt <?php echo e(!request('experience') ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'experience', '')">Any</span>
                                <span class="fopt <?php echo e(request('experience') == '3+ yrs' ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'experience', '3+ yrs')">3+ yrs</span>
                                <span class="fopt <?php echo e(request('experience') == '7+ yrs' ? 'on' : ''); ?>" 
                                      onclick="setFilter(this, 'experience', '7+ yrs')">7+ yrs</span>
                            </div>
                        </div>

                    </div>
                </aside>

                
                <div class="find-grid" id="findGrid">
                    <?php echo $__env->make('customer.partials.therapist_cards', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            
            <input type="hidden" name="specialization" id="inp_specialization" value="<?php echo e(request('specialization')); ?>">
            <input type="hidden" name="gender" id="inp_gender" value="<?php echo e(request('gender')); ?>">
            <input type="hidden" name="availability" id="inp_availability" value="<?php echo e(request('availability')); ?>">
            <input type="hidden" name="experience" id="inp_experience" value="<?php echo e(request('experience')); ?>">
        </form>

    </div>
</section>

<style>
/* ============================================
   THERAPIST CARDS
============================================ */
.therapist-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    display: flex;
    gap: 16px;
    margin-bottom: 20px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.therapist-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.t-photo {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: #e8f5e9;
    display: flex;
    align-items: center;
    justify-content: center;
}
.t-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.photo-meta{
    margin-top:8px;
    font-size:13px;
}
.photo-meta span{
    display:block;
    margin-bottom:4px;
}
.t-placeholder {
    font-size: 32px;
    font-weight: 700;
    color: #4caf50;
}
.t-info { flex: 1; }
.t-info h4 {
    font-size: 18px;
    margin-bottom: 4px;
    color: #1a1a1a;
}
.t-spec {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
}
.t-meta {
    display: flex;
    gap: 14px;
    font-size: 13px;
    color: #555;
    margin-bottom: 10px;
    flex-wrap: wrap;
}
.t-bio {
    font-size: 13px;
    color: #777;
    line-height: 1.5;
    margin-bottom: 14px;
}
.t-actions {
    display: flex;
    gap: 10px;
}
.no-results {
    text-align: center;
    padding: 60px 20px;
    grid-column: 1 / -1;
}
.no-results h3 {
    font-size: 22px;
    margin-bottom: 10px;
    color: #333;
}
.no-results p {
    color: #888;
    margin-bottom: 20px;
}
#findGrid {
    transition: opacity 0.2s;
}

/* ============================================
   FILTER HEADER + RESET BUTTON
============================================ */
.fg-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}
.fg-header label {
    margin-bottom: 0;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}
.reset-btn {
    background: transparent;
    border: 1px solid #e0e0e0;
    color: #888;
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
}
.reset-btn:hover {
    background: #ff6b6b;
    color: #fff;
    border-color: #ff6b6b;
}
.selected-count {
    font-size: 12px;
    color: #4caf50;
    margin-top: 6px;
    font-weight: 500;
}

/* ============================================
   SINGLE SELECT PILLS
============================================ */
.fopts {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.fopt {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
    border: 1.5px solid #e0e0e0;
    background: #fff;
    color: #555;
    transition: all 0.2s;
    user-select: none;
}
.fopt:hover {
    border-color: #4caf50;
    color: #4caf50;
}
.fopt.on {
    background: #4caf50;
    color: #fff;
    border-color: #4caf50;
    box-shadow: 0 2px 8px rgba(76, 175, 80, 0.2);
}

/* ============================================
   CHECKBOX FILTERS (Language)
============================================ */
.fopts-check {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.fopt-check {
    position: relative;
    cursor: pointer;
    margin: 0;
}
.fopt-check input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
    margin: 0;
}
.fopt-check span {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    border: 1.5px solid #e0e0e0;
    background: #fff;
    color: #555;
    transition: all 0.2s;
    user-select: none;
}
.fopt-check:hover span {
    border-color: #4caf50;
    color: #4caf50;
}
.fopt-check input:checked + span {
    background: #4caf50;
    color: #fff;
    border-color: #4caf50;
    box-shadow: 0 2px 8px rgba(76, 175, 80, 0.2);
}
.fopt-check input:focus + span {
    outline: 2px solid #4caf50;
    outline-offset: 2px;
}

/* ============================================
   PAGINATION
============================================ */
.ajax-pagination {
    grid-column: 1 / -1;
    margin-top: 40px;
    display: flex;
    justify-content: center;
}
.ajax-pagination nav {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.ajax-pagination a,
.ajax-pagination span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 14px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
    border: 1.5px solid #e8e8e8;
    background: #fff;
    color: #555;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
.ajax-pagination a:hover {
    background: #f0f9f0;
    border-color: #4caf50;
    color: #4caf50;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.15);
}
.ajax-pagination span.active {
    background: #4caf50;
    color: #fff;
    border-color: #4caf50;
    font-weight: 600;
    box-shadow: 0 4px 16px rgba(76, 175, 80, 0.3);
    cursor: default;
}
.ajax-pagination span.disabled {
    color: #ccc;
    background: #f8f8f8;
    border-color: #e0e0e0;
    cursor: not-allowed;
}
.ajax-pagination a:first-child,
.ajax-pagination a:last-child,
.ajax-pagination span:first-child,
.ajax-pagination span:last-child {
    min-width: 90px;
    font-size: 13px;
}
.ajax-pagination a:focus-visible {
    outline: 2px solid #4caf50;
    outline-offset: 3px;
}

/* ============================================
   MOBILE
============================================ */
@media (max-width: 640px) {
    .therapist-card { 
        flex-direction: column; 
        align-items: center; 
        text-align: center; 
    }
    .t-actions { justify-content: center; }
    .t-meta { justify-content: center; }
    
    .ajax-pagination {
        margin-top: 24px;
    }
    .ajax-pagination a,
    .ajax-pagination span {
        min-width: 38px;
        height: 38px;
        font-size: 13px;
        padding: 0 10px;
    }
    .ajax-pagination a:first-child,
    .ajax-pagination a:last-child,
    .ajax-pagination span:first-child,
    .ajax-pagination span:last-child {
        min-width: 70px;
        font-size: 12px;
    }
    .ajax-pagination nav a:not(:first-child):not(:last-child):not(.active),
    .ajax-pagination nav span:not(:first-child):not(:last-child):not(.active) {
        display: none;
    }
}
</style>

<script>
let searchTimeout;
let currentController = null;

// ── Single Select Filter (Specialization, Gender, Availability, Experience) ──
function setFilter(el, key, value) {
    console.log('setFilter called:', key, value);
    
    // Update hidden input
    const hiddenInput = document.getElementById('inp_' + key);
    if (!hiddenInput) {
        console.error('Hidden input not found for:', key);
        return;
    }
    hiddenInput.value = value;
    
    // Update visual state
    const group = el.closest('.fopts');
    if (group) {
        group.querySelectorAll('.fopt').forEach(s => s.classList.remove('on'));
        el.classList.add('on');
    }
    
    fetchResults(1);
}

// ── Reset Single Group ──
function resetGroup(key) {
    console.log('resetGroup called:', key);
    
    if (key === 'language') {
        // Uncheck all language checkboxes
        document.querySelectorAll('#langOpts input[type="checkbox"]').forEach(cb => {
            cb.checked = false;
        });
        // Hide selected count
        const countDiv = document.querySelector('#langOpts').closest('.fg').querySelector('.selected-count');
        if (countDiv) countDiv.remove();
        
        fetchResults(1);
        return;
    }
    
    // Clear hidden input
    const hiddenInput = document.getElementById('inp_' + key);
    if (hiddenInput) hiddenInput.value = '';
    
    // Reset visual state to first option (Any/All)
    const groupId = key === 'specialization' ? 'specOpts' :
                    key === 'gender' ? 'genderOpts' :
                    key === 'availability' ? 'availOpts' : 'expOpts';
    
    const group = document.getElementById(groupId);
    if (group) {
        group.querySelectorAll('.fopt').forEach(s => s.classList.remove('on'));
        const firstOpt = group.querySelector('.fopt:first-child');
        if (firstOpt) firstOpt.classList.add('on');
    }
    
    fetchResults(1);
}

// ── Search debounce ──
const searchInput = document.querySelector('.searchbar input');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => fetchResults(1), 400);
    });
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimeout);
            fetchResults(1);
        }
    });
}

// ── Language Checkbox Change ──
document.addEventListener('DOMContentLoaded', function() {
    const langCheckboxes = document.querySelectorAll('#langOpts input[type="checkbox"]');
    langCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            // Update selected count display
            updateLangCount();
            fetchResults(1);
        });
    });
    
    // Initial pagination attach
    attachPaginationListeners();
    
    // Initial lang count
    updateLangCount();
});

function updateLangCount() {
    const checked = document.querySelectorAll('#langOpts input[type="checkbox"]:checked');
    const fg = document.getElementById('langOpts').closest('.fg');
    let countDiv = fg.querySelector('.selected-count');
    
    if (checked.length > 0) {
        if (!countDiv) {
            countDiv = document.createElement('div');
            countDiv.className = 'selected-count';
            fg.appendChild(countDiv);
        }
        countDiv.textContent = checked.length + ' selected';
    } else if (countDiv) {
        countDiv.remove();
    }
}

// ── Main AJAX Fetch ──
function fetchResults(page = 1) {
    const form = document.getElementById('filterForm');
    if (!form) {
        console.error('Filter form not found!');
        return;
    }
    
    // Cancel previous request if still pending
    if (currentController) {
        currentController.abort();
    }
    currentController = new AbortController();
    
    const formData = new FormData(form);
    
    // Build clean params
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value && value.toString().trim() !== '') {
            params.append(key, value);
        }
    }
    
    // Remove page if going to page 1
    if (page === 1) {
        params.delete('page');
    } else {
        params.set('page', page);
    }
    
    const queryString = params.toString();
    const url = form.action + (queryString ? '?' + queryString : '');
    
    console.log('Fetching:', url);
    
    // Update URL without reload
    window.history.pushState({page: page}, '', url);
    
    // Loading state
    const grid = document.getElementById('findGrid');
    if (grid) {
        grid.style.opacity = '0.5';
        grid.style.pointerEvents = 'none';
    }
    
    fetch(url, {
        signal: currentController.signal,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        if (grid) {
            grid.innerHTML = data.html;
            grid.style.opacity = '1';
            grid.style.pointerEvents = 'auto';
        }
        attachPaginationListeners();
    })
    .catch(err => {
        if (err.name === 'AbortError') {
            console.log('Request cancelled');
            return;
        }
        console.error('AJAX Error:', err);
        if (grid) {
            grid.style.opacity = '1';
            grid.style.pointerEvents = 'auto';
        }
    });
}

// ── Pagination click intercept ──
function attachPaginationListeners() {
    document.querySelectorAll('.ajax-pagination a').forEach(link => {
        // Remove old listener to avoid duplicates (simple approach)
        const newLink = link.cloneNode(true);
        link.parentNode.replaceChild(newLink, link);
        
        newLink.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            if (!href) return;
            
            const url = new URL(href, window.location.origin);
            const page = url.searchParams.get('page') || 1;
            fetchResults(page);
        });
    });
}

// ── Reset ALL filters ──
function resetAllFilters() {
    const form = document.getElementById('filterForm');
    if (!form) return;
    
    // Clear search
    const searchInput = form.querySelector('input[name="search"]');
    if (searchInput) searchInput.value = '';
    
    // Clear hidden inputs
    ['specialization', 'gender', 'availability', 'experience'].forEach(key => {
        const input = document.getElementById('inp_' + key);
        if (input) input.value = '';
    });
    
    // Uncheck all language checkboxes
    document.querySelectorAll('#langOpts input[type="checkbox"]').forEach(cb => {
        cb.checked = false;
    });
    updateLangCount();
    
    // Reset all visual states
    document.querySelectorAll('.fopts').forEach(group => {
        group.querySelectorAll('.fopt').forEach(opt => opt.classList.remove('on'));
        const first = group.querySelector('.fopt:first-child');
        if (first) first.classList.add('on');
    });
    
    fetchResults(1);
}

// ── Back/Forward button support ──
window.addEventListener('popstate', function() {
    location.reload();
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/therapist.blade.php ENDPATH**/ ?>