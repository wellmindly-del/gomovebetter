<?php $__env->startSection('title', 'Find Support'); ?>

<?php $__env->startSection('content'); ?>



<div class="ph-head">
    <div class="wrap">
        <span class="back" href="<?php echo e(route('home')); ?>">← Home</span>
        <h1>Find the support that fits your journey.</h1>
        <p>Every person's experience is different. Browse our network of trusted support professionals
           and find someone who understands what you're going through.</p>
    </div>
</div>

<section style="padding:30px 0 80px">
    <div class="wrap">

        
        <form method="GET" action="<?php echo e(route('therapists.all')); ?>" id="filterForm">
            <div class="searchbar">
                🔍<input 
                    type="text" 
                    name="search" 
                    placeholder="Search by journey, name or language…"
                    value="<?php echo e(request('search')); ?>"
                    onchange="this.form.submit()">
            </div>

            <button type="button" class="btn btn-ghost filter-toggle"
                    onclick="document.getElementById('filt').classList.toggle('show')">
                ⚙ Filters
            </button>

            <div class="find-layout">
                <aside class="filters" id="filt">
                    <div class="filter-card">

                        
                        <div class="fg">
                            <label>Journey / area</label>
                            <div class="fopts">
                                <span class="fopt <?php echo e(!request('specialization') ? 'on' : ''); ?>" 
                                      onclick="setFilter('specialization', '')">All</span>
                                <?php $__currentLoopData = $specializations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="fopt <?php echo e(request('specialization') == $spec ? 'on' : ''); ?>" 
                                          onclick="setFilter('specialization', '<?php echo e($spec); ?>')"><?php echo e($spec); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div class="fg">
                            <label>Language</label>
                            <div class="fopts">
                                <span class="fopt <?php echo e(!request('language') ? 'on' : ''); ?>" 
                                      onclick="setFilter('language', '')">Any</span>
                                      <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $displayLang = is_string($lang) && str_starts_with($lang, '[')
                                        ? implode(',', json_decode($lang, true))
                                        : $lang;
                                ?>

                                <span class="fopt <?php echo e(request('language') == $lang ? 'on' : ''); ?>"
                                    onclick="setFilter('language', '<?php echo e($lang); ?>')">
                                    <?php echo e($displayLang); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             
                            </div>
                        </div>

                        
                        <div class="fg">
                            <label>Gender</label>
                            <div class="fopts">
                                <span class="fopt <?php echo e(!request('gender') ? 'on' : ''); ?>" 
                                      onclick="setFilter('gender', '')">Any</span>
                                <?php $__currentLoopData = $genders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="fopt <?php echo e(request('gender') == $g ? 'on' : ''); ?>" 
                                          onclick="setFilter('gender', '<?php echo e($g); ?>')"><?php echo e($g); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div class="fg">
                            <label>Availability</label>
                            <div class="fopts">
                                <span class="fopt <?php echo e(!request('availability') ? 'on' : ''); ?>" 
                                      onclick="setFilter('availability', '')">Any</span>
                                <span class="fopt <?php echo e(request('availability') == 'This week' ? 'on' : ''); ?>" 
                                      onclick="setFilter('availability', 'This week')">This week</span>
                                <span class="fopt <?php echo e(request('availability') == 'Evenings' ? 'on' : ''); ?>" 
                                      onclick="setFilter('availability', 'Evenings')">Evenings</span>
                                <span class="fopt <?php echo e(request('availability') == 'Weekends' ? 'on' : ''); ?>" 
                                      onclick="setFilter('availability', 'Weekends')">Weekends</span>
                            </div>
                        </div>

                        
                        <div class="fg">
                            <label>Experience</label>
                            <div class="fopts">
                                <span class="fopt <?php echo e(!request('experience') ? 'on' : ''); ?>" 
                                      onclick="setFilter('experience', '')">Any</span>
                                <span class="fopt <?php echo e(request('experience') == '3+ yrs' ? 'on' : ''); ?>" 
                                      onclick="setFilter('experience', '3+ yrs')">3+ yrs</span>
                                <span class="fopt <?php echo e(request('experience') == '7+ yrs' ? 'on' : ''); ?>" 
                                      onclick="setFilter('experience', '7+ yrs')">7+ yrs</span>
                            </div>
                        </div>

                    </div>
                </aside>

                
                <div class="find-grid" id="findGrid">
                    <?php $__empty_1 = true; $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                       <div class="therapist-card">

    <div class="left-section">
        <div class="t-photo">
            <?php if($t->profile_photo): ?>
                <img src="<?php echo e(asset('public/'.$t->profile_photo)); ?>" alt="<?php echo e($t->full_name); ?>">
            <?php else: ?>
                <div class="t-placeholder"><?php echo e(strtoupper(substr($t->first_name,0,1))); ?></div>
            <?php endif; ?>
        </div>

        <div class="photo-meta">
            <span>⭐ <?php echo e($t->experience ?: '0'); ?></span>
            <span>💰 <?php echo e($t->fee ? '₹'.$t->fee : 'Free'); ?></span>
        </div>
    </div>

    <div class="t-info">
        <h4><?php echo e($t->full_name); ?></h4>
        <p class="t-spec"><?php echo e($t->specialization ?: 'Support Professional'); ?></p>

        <?php
        $languages = json_decode($t->language, true);
        ?>

        <div class="t-meta">
            <span>🌐 <?php echo e(is_array($languages) ? implode(', ', $languages) : ($t->language ?: 'English')); ?></span>
        </div>


        <p class="t-bio"><?php echo e(Str::limit($t->bio, 100)); ?></p>

        <div class="t-actions">
            <a href="<?php echo e(route('therapist.profile', $t->id)); ?>" class="btn btn-soft btn-sm">
                View Profile
            </a>

            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('booking.create', $t->user_id)); ?>" class="btn btn-primary btn-sm">
                    Book Session
                </a>
            <?php endif; ?> 

            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('booking.create', $t->user_id)); ?>"
                   class="btn btn-primary btn-sm">
                    Book Session
                </a>
            <?php endif; ?>
        </div>
    </div>

</div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="no-results">
                            <h3>No professionals found</h3>
                            <p>Try adjusting your filters or search terms.</p>
                            <a href="<?php echo e(route('therapists.all')); ?>" class="btn btn-ghost">Clear all filters</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <input type="hidden" name="specialization" id="inp_specialization" value="<?php echo e(request('specialization')); ?>">
            <input type="hidden" name="language" id="inp_language" value="<?php echo e(request('language')); ?>">
            <input type="hidden" name="gender" id="inp_gender" value="<?php echo e(request('gender')); ?>">
            <input type="hidden" name="availability" id="inp_availability" value="<?php echo e(request('availability')); ?>">
            <input type="hidden" name="experience" id="inp_experience" value="<?php echo e(request('experience')); ?>">
        </form>

    </div>
</section>

<style>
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
@media (max-width: 640px) {
    .therapist-card { flex-direction: column; align-items: center; text-align: center; }
    .t-actions { justify-content: center; }
    .t-meta { justify-content: center; }
}
</style>

<script>
function setFilter(key, value) {
    document.getElementById('inp_' + key).value = value;
    document.getElementById('filterForm').submit();
}

document.querySelector('.searchbar input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('filterForm').submit();
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/therapist.blade.php ENDPATH**/ ?>